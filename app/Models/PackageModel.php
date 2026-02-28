<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table      = 'packages';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'vehicle_type', 'name', 'price', 'description', 'photo', 'is_active',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function getActiveByType(string $type): array
    {
        return $this->where('vehicle_type', $type)
                    ->where('is_active', 1)
                    ->orderBy('price', 'ASC')
                    ->findAll();
    }

    public function getAllActive(): array
    {
        return $this->where('is_active', 1)
                    ->orderBy('vehicle_type', 'ASC')
                    ->orderBy('price', 'ASC')
                    ->findAll();
    }

    public function getAllPackages(): array
    {
        return $this->orderBy('vehicle_type', 'ASC')
                    ->orderBy('price', 'ASC')
                    ->findAll();
    }
}
