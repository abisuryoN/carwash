<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Models\PackageModel;
use App\Models\UserModel;

class AdminDashboard extends BaseController
{
    protected $bookingModel;
    protected $paymentModel;
    protected $packageModel;
    protected $userModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->paymentModel = new PaymentModel();
        $this->packageModel = new PackageModel();
        $this->userModel    = new UserModel();
    }

    // ================================================================
    // DASHBOARD
    // ================================================================
    public function index()
    {
        $today = date('Y-m-d');
        $todayBookings = $this->bookingModel->getByDate($today);

        $data = [
            'title'  => 'Admin Dashboard - SpeedWash',
            'stats'  => [
                'today_total'    => count($todayBookings),
                'today_menunggu' => $this->bookingModel->countTodayByStatus('menunggu'),
                'today_diproses' => $this->bookingModel->countTodayByStatus('diproses'),
                'today_selesai'  => $this->bookingModel->countTodayByStatus('selesai'),
                'today_revenue'  => $this->bookingModel->getTodayRevenue(),
            ],
            'recentBookings' => array_slice($todayBookings, 0, 10),
        ];

        return view('admin/dashboard', $data);
    }

    /**
     * Chart Data API
     */
    public function chartData()
    {
        $year = $this->request->getGet('year') ?? date('Y');
        $data = $this->bookingModel->getMonthlyRevenue((int) $year);

        return $this->response->setJSON([
            'labels'   => ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            'revenue'  => array_column(array_values($data), 'revenue'),
            'bookings' => array_column(array_values($data), 'total_bookings'),
        ]);
    }

    // ================================================================
    // BOOKING MANAGEMENT
    // ================================================================
    public function bookings()
    {
        $status = $this->request->getGet('status');
        $date   = $this->request->getGet('date') ?? date('Y-m-d');

        $builder = $this->bookingModel->select('bookings.*, packages.name as package_name')
                        ->join('packages', 'packages.id = bookings.package_id', 'left');

        if ($status) {
            $builder->where('bookings.status', $status);
        }
        if ($date) {
            $builder->where('bookings.booking_date', $date);
        }

        $bookings = $builder->orderBy('bookings.booking_time', 'ASC')->findAll();

        // Reset model state for next query
        $this->bookingModel->builder()->resetQuery();

        $data = [
            'title'    => 'Manajemen Booking - SpeedWash',
            'bookings' => $bookings,
            'filter_status' => $status,
            'filter_date'   => $date,
        ];

        return view('admin/bookings', $data);
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        $allowed = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];

        if (!in_array($status, $allowed)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $this->bookingModel->update($id, ['status' => $status]);

        // If completed, auto-confirm payment for cash
        if ($status === 'selesai') {
            $payment = $this->paymentModel->getByBooking($id);
            if ($payment && $payment['status'] === 'pending') {
                $this->paymentModel->confirmPayment($payment['id'], session()->get('user_id'));
            }
        }

        return redirect()->back()->with('success', 'Status booking berhasil diupdate.');
    }

    public function confirmPayment($id)
    {
        $payment = $this->paymentModel->getByBooking($id);
        if (!$payment) {
            return redirect()->back()->with('error', 'Payment tidak ditemukan.');
        }

        $this->paymentModel->confirmPayment($payment['id'], session()->get('user_id'));
        return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function receipt($id)
    {
        $booking = $this->bookingModel->getWithPackage($id);
        if (!$booking) {
            return redirect()->back()->with('error', 'Booking tidak ditemukan.');
        }

        $payment = $this->paymentModel->getByBooking($id);

        $data = [
            'title'   => 'Struk - SpeedWash',
            'booking' => $booking,
            'payment' => $payment,
        ];

        return view('admin/receipt', $data);
    }

    // ================================================================
    // PACKAGE MANAGEMENT
    // ================================================================
    public function packages()
    {
        $data = [
            'title'    => 'Manajemen Paket - SpeedWash',
            'packages' => $this->packageModel->getAllPackages(),
        ];
        return view('admin/packages', $data);
    }

    public function packageStore()
    {
        $rules = [
            'vehicle_type' => 'required|in_list[motor,mobil]',
            'name'         => 'required|min_length[3]',
            'price'        => 'required|numeric',
            'description'  => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $packageData = [
            'vehicle_type' => $this->request->getPost('vehicle_type'),
            'name'         => $this->request->getPost('name'),
            'price'        => $this->request->getPost('price'),
            'description'  => $this->request->getPost('description'),
        ];

        // Handle photo upload
        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            $newName = $photo->getRandomName();
            $photo->move('uploads/packages', $newName);
            $packageData['photo'] = $newName;
        }

        $this->packageModel->insert($packageData);
        return redirect()->back()->with('success', 'Paket berhasil ditambahkan.');
    }

    public function packageUpdate($id)
    {
        $packageData = [
            'vehicle_type' => $this->request->getPost('vehicle_type'),
            'name'         => $this->request->getPost('name'),
            'price'        => $this->request->getPost('price'),
            'description'  => $this->request->getPost('description'),
            'is_active'    => $this->request->getPost('is_active') ?? 1,
        ];

        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            $newName = $photo->getRandomName();
            $photo->move('uploads/packages', $newName);
            $packageData['photo'] = $newName;
        }

        $this->packageModel->update($id, $packageData);
        return redirect()->back()->with('success', 'Paket berhasil diupdate.');
    }

    public function packageDelete($id)
    {
        $this->packageModel->delete($id);
        return redirect()->back()->with('success', 'Paket berhasil dihapus.');
    }

    // ================================================================
    // REPORTS
    // ================================================================
    public function reports()
    {
        $data = [
            'title' => 'Laporan - SpeedWash',
        ];
        return view('admin/reports', $data);
    }

    public function reportData()
    {
        $type  = $this->request->getGet('type') ?? 'daily';
        $date  = $this->request->getGet('date') ?? date('Y-m-d');
        $month = $this->request->getGet('month') ?? date('m');
        $year  = $this->request->getGet('year') ?? date('Y');

        if ($type === 'daily') {
            $bookings = $this->bookingModel->getDailyReport($date);
            $total = array_sum(array_column(array_filter($bookings, fn($b) => $b['status'] === 'selesai'), 'total_price'));
        } else {
            $bookings = $this->bookingModel->getMonthlyReport((int)$year, (int)$month);
            $total = array_sum(array_column(array_filter($bookings, fn($b) => $b['status'] === 'selesai'), 'total_price'));
        }

        return $this->response->setJSON([
            'bookings'      => $bookings,
            'total_revenue' => $total,
            'total_count'   => count($bookings),
        ]);
    }

    // ================================================================
    // USER MANAGEMENT
    // ================================================================
    public function users()
    {
        $data = [
            'title' => 'Manajemen User - SpeedWash',
            'users' => $this->userModel->getStaff(),
        ];
        return view('admin/users', $data);
    }

    public function userStore()
    {
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'phone'    => 'permit_empty',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,kasir]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
            'password' => $this->request->getPost('password'),
            'role'     => $this->request->getPost('role'),
        ]);

        return redirect()->back()->with('success', 'User berhasil ditambahkan.');
    }

    public function userUpdate($id)
    {
        $userData = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'role'  => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $userData['password'] = $password;
        }

        $this->userModel->update($id, $userData);
        return redirect()->back()->with('success', 'User berhasil diupdate.');
    }

    public function userDelete($id)
    {
        $this->userModel->delete($id);
        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }
}
