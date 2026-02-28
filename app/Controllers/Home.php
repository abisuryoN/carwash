<?php

namespace App\Controllers;

use App\Models\PackageModel;
use App\Models\BookingModel;
use App\Models\PaymentModel;

class Home extends BaseController
{
    protected $packageModel;
    protected $bookingModel;

    public function __construct()
    {
        $this->packageModel = new PackageModel();
        $this->bookingModel = new BookingModel();
    }

    /**
     * Landing Page
     */
    public function index()
    {
        $data = [
            'title'        => 'SpeedWash - Cuci Motor & Mobil Profesional',
            'paketMobil'   => $this->packageModel->getActiveByType('mobil'),
            'paketMotor'   => $this->packageModel->getActiveByType('motor'),
            'activePage'   => 'home',
        ];
        return view('home/index', $data);
    }

    /**
     * Tentang Kami Page
     */
    public function tentang()
    {
        $data = [
            'title'      => 'Tentang Kami - SpeedWash',
            'activePage' => 'tentang',
        ];
        return view('home/index', $data);
    }

    /**
     * Paket Layanan Page
     */
    public function paket()
    {
        $data = [
            'title'      => 'Paket Layanan - SpeedWash',
            'paketMobil' => $this->packageModel->getActiveByType('mobil'),
            'paketMotor' => $this->packageModel->getActiveByType('motor'),
            'activePage' => 'paket',
        ];
        return view('home/index', $data);
    }

    /**
     * Booking Form Page
     */
    public function booking()
    {
        $data = [
            'title'    => 'Booking Online - SpeedWash',
            'packages' => $this->packageModel->getAllActive(),
            'activePage' => 'booking',
        ];
        return view('home/booking', $data);
    }

    /**
     * Store Booking
     */
    public function bookingStore()
    {
        $rules = [
            'customer_name'  => 'required|min_length[3]',
            'customer_phone' => 'required|min_length[10]',
            'plate_number'   => 'required|min_length[3]',
            'vehicle_type'   => 'required|in_list[motor,mobil]',
            'package_id'     => 'required|integer',
            'booking_date'   => 'required|valid_date',
            'booking_time'   => 'required',
            'payment_method' => 'required|in_list[cash,transfer]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $package = $this->packageModel->find($this->request->getPost('package_id'));
        if (!$package) {
            return redirect()->back()->with('error', 'Paket tidak ditemukan.');
        }

        $bookingCode = $this->bookingModel->generateCode();
        $customerId  = session()->get('user_id') ?? null;

        $bookingData = [
            'booking_code'   => $bookingCode,
            'customer_id'    => $customerId,
            'customer_name'  => $this->request->getPost('customer_name'),
            'customer_phone' => $this->request->getPost('customer_phone'),
            'plate_number'   => strtoupper($this->request->getPost('plate_number')),
            'vehicle_type'   => $this->request->getPost('vehicle_type'),
            'package_id'     => (int) $this->request->getPost('package_id'),
            'booking_date'   => $this->request->getPost('booking_date'),
            'booking_time'   => $this->request->getPost('booking_time'),
            'payment_method' => $this->request->getPost('payment_method'),
            'total_price'    => $package['price'],
            'notes'          => $this->request->getPost('notes'),
        ];

        $this->bookingModel->insert($bookingData);

        // Create payment record
        $paymentModel = new PaymentModel();
        $paymentModel->insert([
            'booking_id'     => $this->bookingModel->getInsertID(),
            'amount'         => $package['price'],
            'payment_method' => $this->request->getPost('payment_method'),
            'status'         => 'pending',
        ]);

        return redirect()->to('/booking')
                         ->with('success', "Booking berhasil! Kode booking Anda: <strong>{$bookingCode}</strong>");
    }
}
