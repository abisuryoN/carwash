<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = false;

    protected $returnType     = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id', 'name', 'email', 'phone', 'password',
        'role', 'is_active', 'last_login',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $beforeInsert = ['generateUuid', 'hashPassword'];
    protected $beforeUpdate = ['hashPasswordOnUpdate'];

    protected function generateUuid(array $data): array
    {
        if (empty($data['data']['id'])) {
            $data['data']['id'] = sprintf(
                '%s-%s-%s-%s-%s',
                bin2hex(random_bytes(4)),
                bin2hex(random_bytes(2)),
                bin2hex(random_bytes(2)),
                bin2hex(random_bytes(2)),
                bin2hex(random_bytes(6))
            );
        }
        return $data;
    }

    protected function hashPassword(array $data): array
    {
        if (!empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    protected function hashPasswordOnUpdate(array $data): array
    {
        if (!empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['data']['password']);
        }
        return $data;
    }

    public function getAllUsers(): array
    {
        return $this->select('id, name, email, phone, role, is_active, last_login, created_at')
                    ->orderBy('role', 'ASC')
                    ->orderBy('name', 'ASC')
                    ->findAll();
    }

    public function getStaff(): array
    {
        return $this->whereIn('role', ['admin', 'kasir'])
                    ->orderBy('role', 'ASC')
                    ->findAll();
    }

    public function findByEmail(string $email)
    {
        return $this->where('email', $email)
                    ->where('deleted_at IS NULL')
                    ->first();
    }

    public function countByRole(string $role): int
    {
        return $this->where('role', $role)->countAllResults();
    }
}