<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Models\PackageModel;

class CustomerDashboard extends BaseController
{
    protected $bookingModel;
    protected $paymentModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->paymentModel = new PaymentModel();
    }

    /**
     * Customer Dashboard
     */
    public function index()
    {
        $customerId = session()->get('user_id');
        $bookings   = $this->bookingModel->getByCustomer($customerId);

        $data = [
            'title'    => 'Dashboard - SpeedWash',
            'bookings' => $bookings,
            'stats'    => [
                'total'    => count($bookings),
                'menunggu' => count(array_filter($bookings, fn($b) => $b['status'] === 'menunggu')),
                'diproses' => count(array_filter($bookings, fn($b) => $b['status'] === 'diproses')),
                'selesai'  => count(array_filter($bookings, fn($b) => $b['status'] === 'selesai')),
            ],
        ];

        return view('customer/dashboard', $data);
    }

    /**
     * Booking History
     */
    public function bookings()
    {
        return $this->index();
    }

    /**
     * Invoice View
     */
    public function invoice($id)
    {
        $booking = $this->bookingModel->getWithPackage($id);

        if (!$booking || $booking['customer_id'] !== session()->get('user_id')) {
            return redirect()->to('/customer/dashboard')->with('error', 'Booking tidak ditemukan.');
        }

        $payment = $this->paymentModel->getByBooking($id);

        $data = [
            'title'   => 'Invoice - SpeedWash',
            'booking' => $booking,
            'payment' => $payment,
        ];

        return view('customer/invoice', $data);
    }
}
