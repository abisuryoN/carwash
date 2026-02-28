<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table      = 'bookings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'booking_code', 'customer_id', 'customer_name', 'customer_phone',
        'plate_number', 'vehicle_type', 'package_id', 'booking_date',
        'booking_time', 'status', 'payment_method', 'total_price', 'notes',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Generate unique booking code like CW-20260228-001
     */
    public function generateCode(): string
    {
        $date = date('Ymd');
        $last = $this->like('booking_code', "CW-{$date}", 'after')
                     ->orderBy('id', 'DESC')
                     ->first();

        $seq = 1;
        if ($last) {
            $parts = explode('-', $last['booking_code']);
            $seq = (int) end($parts) + 1;
        }

        return sprintf('CW-%s-%03d', $date, $seq);
    }

    /**
     * Get bookings with package info
     */
    public function getWithPackage($id = null)
    {
        $builder = $this->select('bookings.*, packages.name as package_name, packages.vehicle_type as pkg_vehicle')
                        ->join('packages', 'packages.id = bookings.package_id', 'left');

        if ($id) {
            return $builder->where('bookings.id', $id)->first();
        }

        return $builder->orderBy('bookings.created_at', 'DESC')->findAll();
    }

    /**
     * Get bookings by customer
     */
    public function getByCustomer(string $customerId): array
    {
        return $this->select('bookings.*, packages.name as package_name')
                    ->join('packages', 'packages.id = bookings.package_id', 'left')
                    ->where('bookings.customer_id', $customerId)
                    ->orderBy('bookings.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get bookings by date
     */
    public function getByDate(string $date): array
    {
        return $this->select('bookings.*, packages.name as package_name')
                    ->join('packages', 'packages.id = bookings.package_id', 'left')
                    ->where('bookings.booking_date', $date)
                    ->orderBy('bookings.booking_time', 'ASC')
                    ->findAll();
    }

    /**
     * Count bookings by status for today
     */
    public function countTodayByStatus(string $status): int
    {
        return $this->where('booking_date', date('Y-m-d'))
                    ->where('status', $status)
                    ->countAllResults();
    }

    /**
     * Get today's total revenue
     */
    public function getTodayRevenue(): int
    {
        $result = $this->selectSum('total_price')
                       ->where('booking_date', date('Y-m-d'))
                       ->where('status', 'selesai')
                       ->first();
        return (int) ($result['total_price'] ?? 0);
    }

    /**
     * Get monthly revenue data for chart
     */
    public function getMonthlyRevenue(int $year = 0): array
    {
        if ($year === 0) $year = (int) date('Y');

        $db = \Config\Database::connect();
        $builder = $db->table('bookings');
        $result = $builder->select("MONTH(booking_date) as month, SUM(total_price) as revenue, COUNT(*) as total_bookings")
                          ->where('YEAR(booking_date)', $year)
                          ->where('status', 'selesai')
                          ->groupBy('MONTH(booking_date)')
                          ->orderBy('month', 'ASC')
                          ->get()
                          ->getResultArray();

        $data = array_fill(1, 12, ['revenue' => 0, 'total_bookings' => 0]);
        foreach ($result as $row) {
            $data[(int)$row['month']] = [
                'revenue'        => (int) $row['revenue'],
                'total_bookings' => (int) $row['total_bookings'],
            ];
        }
        return $data;
    }

    /**
     * Get daily report
     */
    public function getDailyReport(string $date): array
    {
        return $this->select('bookings.*, packages.name as package_name')
                    ->join('packages', 'packages.id = bookings.package_id', 'left')
                    ->where('bookings.booking_date', $date)
                    ->orderBy('bookings.booking_time', 'ASC')
                    ->findAll();
    }

    /**
     * Get monthly report summary
     */
    public function getMonthlyReport(int $year, int $month): array
    {
        return $this->select('bookings.*, packages.name as package_name')
                    ->join('packages', 'packages.id = bookings.package_id', 'left')
                    ->where('YEAR(bookings.booking_date)', $year)
                    ->where('MONTH(bookings.booking_date)', $month)
                    ->orderBy('bookings.booking_date', 'ASC')
                    ->findAll();
    }
}
