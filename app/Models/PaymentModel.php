<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table      = 'payments';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'booking_id', 'amount', 'payment_method', 'status',
        'confirmed_by', 'confirmed_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getByBooking(int $bookingId)
    {
        return $this->where('booking_id', $bookingId)->first();
    }

    public function confirmPayment(int $id, string $confirmedBy): bool
    {
        return $this->update($id, [
            'status'       => 'confirmed',
            'confirmed_by' => $confirmedBy,
            'confirmed_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
