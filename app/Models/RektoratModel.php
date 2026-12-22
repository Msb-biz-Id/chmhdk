<?php

namespace App\Models;

use CodeIgniter\Model;

class RektoratModel extends Model
{
    protected $table = 'rektorat';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['username', 'password', 'nama_lengkap', 'email', 'jabatan'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[rektorat.username,id,{id}]',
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

    public function getByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }

    public function verifyLogin(string $username, string $password): ?array
    {
        $rektorat = $this->getByUsername($username);
        
        if ($rektorat && password_verify($password, $rektorat['password'])) {
            return $rektorat;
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