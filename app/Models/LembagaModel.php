<?php

namespace App\Models;

use CodeIgniter\Model;

class LembagaModel extends Model
{
    protected $table = 'lembaga';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['username', 'password', 'nama_lembaga', 'email'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[lembaga.username,id,{id}]',
        'password' => 'permit_empty|min_length[6]',
        'nama_lembaga' => 'required|min_length[3]|max_length[100]',
    ];

    protected $validationMessages = [
        'username' => [
            'required' => 'Username wajib diisi',
            'is_unique' => 'Username sudah digunakan',
        ],
        'nama_lembaga' => [
            'required' => 'Nama lembaga wajib diisi',
        ],
    ];

    protected $skipValidation = false;

    /**
     * Get lembaga by username
     */
    public function getByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Verify lembaga login
     */
    public function verifyLogin(string $username, string $password): ?array
    {
        $lembaga = $this->getByUsername($username);
        
        if ($lembaga && password_verify($password, $lembaga['password'])) {
            return $lembaga;
        }
        
        return null;
    }

    /**
     * Get all lembaga for dropdown
     */
    public function getAllForDropdown(): array
    {
        return $this->select('id, nama_lembaga')
                    ->orderBy('nama_lembaga', 'ASC')
                    ->findAll();
    }

    /**
     * Hash password before insert/update
     */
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
