<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['username', 'password', 'nama_lengkap', 'email'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[admin.username,id,{id}]',
        'password' => 'permit_empty|min_length[6]',
        'nama_lengkap' => 'required|min_length[3]|max_length[100]',
    ];

    protected $validationMessages = [
        'username' => [
            'required' => 'Username wajib diisi',
            'is_unique' => 'Username sudah digunakan',
        ],
        'nama_lengkap' => [
            'required' => 'Nama lengkap wajib diisi',
        ],
    ];

    protected $skipValidation = false;

    /**
     * Get admin by username
     */
    public function getByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Verify admin login
     */
    public function verifyLogin(string $username, string $password): ?array
    {
        $admin = $this->getByUsername($username);
        
        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }
        
        return null;
    }


    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }
        return $data;
    }

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];
}
