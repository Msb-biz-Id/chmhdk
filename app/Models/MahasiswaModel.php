<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['nim', 'nama_lengkap', 'prodi', 'email', 'password'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'nim' => 'required|min_length[5]|max_length[20]|is_unique[mahasiswa.nim,id,{id}]',
        'nama_lengkap' => 'required|min_length[3]|max_length[100]',
        'prodi' => 'required|max_length[100]',
        'email' => 'required|valid_email|max_length[100]',
        'password' => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]',
    ];

    protected $validationMessages = [
        'nim' => [
            'required' => 'NIM wajib diisi',
            'is_unique' => 'NIM sudah terdaftar',
        ],
        'nama_lengkap' => [
            'required' => 'Nama lengkap wajib diisi',
        ],
        'prodi' => [
            'required' => 'Program studi wajib dipilih',
        ],
        'email' => [
            'required' => 'Email wajib diisi untuk verifikasi',
            'valid_email' => 'Format email tidak valid',
        ],
        'password' => [
            'required' => 'Password wajib diisi',
            'min_length' => 'Password minimal 8 karakter',
            'regex_match' => 'Password harus kombinasi Huruf Besar, Kecil, Angka, dan Simbol',
        ],
    ];

    protected $skipValidation = false;

    /**
     * Get mahasiswa by NIM
     */
    public function getByNim(string $nim): ?array
    {
        return $this->where('nim', $nim)->first();
    }

    /**
     * Verify mahasiswa login
     */
    public function verifyLogin(string $nim, string $password): ?array
    {
        $mahasiswa = $this->getByNim($nim);
        
        if ($mahasiswa && password_verify($password, $mahasiswa['password'])) {
            return $mahasiswa;
        }
        
        return null;
    }

    /**
     * Get available prodi list
     */
    public static function getProdiList(): array
    {
        return [
            'Sistem Informasi',
            'Bisnis Digital',
            'Manajemen Ritel',
            'Kewirausahaan',
            'Desain Komunikasi Visual',
        ];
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
