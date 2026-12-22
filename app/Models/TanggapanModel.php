<?php

namespace App\Models;

use CodeIgniter\Model;

class TanggapanModel extends Model
{
    protected $table = 'tanggapan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'pengaduan_id',
        'pengaduan_type',
        'tanggapan',
        'lampiran',
        'oleh_id',
        'oleh_role',
        'created_at'
    ];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'pengaduan_id' => 'required|is_natural_no_zero',
        'pengaduan_type' => 'required|in_list[mahasiswa,umum]',
        'tanggapan' => 'required|min_length[1]',
        'oleh_role' => 'required|in_list[admin,lembaga,mahasiswa,rektorat]',
    ];

    protected $validationMessages = [
        'tanggapan' => [
            'required' => 'Isi tanggapan wajib diisi',
            'min_length' => 'Tanggapan minimal 1 karakter',
        ],
    ];

    protected $beforeInsert = ['setCreatedAt'];

    protected $skipValidation = false;

    /**
     * Get tanggapan by pengaduan ID
     */
    public function getByPengaduan(int $pengaduanId, string $jenisPengaduan = 'mahasiswa'): array
    {
        return $this->select('tanggapan.*, lembaga.nama_lembaga')
                    ->join('lembaga', 'lembaga.id = tanggapan.oleh_id', 'left')
                    ->where('pengaduan_id', $pengaduanId)
                    ->where('pengaduan_type', $jenisPengaduan)
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    public function createAdminTanggapan(int $pengaduanId, string $jenisPengaduan, string $isiTanggapan, ?string $lampiran = null): bool
    {
        return $this->insert([
            'pengaduan_id' => $pengaduanId,
            'pengaduan_type' => $jenisPengaduan,
            'oleh_id' => null,
            'tanggapan' => $isiTanggapan,
            'lampiran' => $lampiran,
            'oleh_role' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function createLembagaTanggapan(int $pengaduanId, int $lembagaId, string $isiTanggapan, ?string $lampiran = null): bool
    {
        return $this->insert([
            'pengaduan_id' => $pengaduanId,
            'pengaduan_type' => 'mahasiswa',
            'oleh_id' => $lembagaId,
            'tanggapan' => $isiTanggapan,
            'lampiran' => $lampiran,
            'oleh_role' => 'lembaga',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    protected function setCreatedAt(array $data): array
    {
        $data['data']['created_at'] = date('Y-m-d H:i:s');
        return $data;
    }

    /**
     * Create tanggapan from mahasiswa (pengadu)
     */
    public function createMahasiswaTanggapan(int $pengaduanId, int $mahasiswaId, string $isiTanggapan, ?string $lampiran = null): bool
    {
        return $this->insert([
            'pengaduan_id' => $pengaduanId,
            'pengaduan_type' => 'mahasiswa',
            'oleh_id' => $mahasiswaId,
            'tanggapan' => $isiTanggapan,
            'lampiran' => $lampiran,
            'oleh_role' => 'mahasiswa',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Create tanggapan from rektorat
     */
    public function createRektoratTanggapan(int $pengaduanId, string $jenisPengaduan, string $isiTanggapan, ?string $lampiran = null): bool
    {
        return $this->insert([
            'pengaduan_id' => $pengaduanId,
            'pengaduan_type' => $jenisPengaduan,
            'oleh_id' => null,
            'tanggapan' => $isiTanggapan,
            'lampiran' => $lampiran,
            'oleh_role' => 'rektorat',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get full conversation with user info
     */
    public function getConversation(int $pengaduanId, string $jenisPengaduan = 'mahasiswa'): array
    {
        $results = $this->where('pengaduan_id', $pengaduanId)
            ->where('pengaduan_type', $jenisPengaduan)
            ->orderBy('created_at', 'ASC')
            ->findAll();
        
        $db = \Config\Database::connect();
        
        foreach ($results as &$row) {
            $nama = 'Unknown';
            $role = $row['oleh_role'];
            
            if ($role === 'lembaga' && !empty($row['oleh_id'])) {
                $lembaga = $db->table('lembaga')->getWhere(['id' => $row['oleh_id']])->getRowArray();
                $nama = $lembaga['nama_lembaga'] ?? 'Lembaga';
            } elseif ($role === 'mahasiswa' && !empty($row['oleh_id'])) {
                $mhs = $db->table('mahasiswa')->getWhere(['id' => $row['oleh_id']])->getRowArray();
                $nama = $mhs['nama_lengkap'] ?? 'Mahasiswa';
            } elseif ($role === 'admin') {
                $nama = 'Admin';
            } elseif ($role === 'rektorat') {
                $rektorat = $db->table('rektorat')->getWhere(['id' => $row['oleh_id']])->getRowArray();
                $nama = $rektorat['nama_lengkap'] ?? 'Rektorat';
            }
            
            $row['nama_pengirim'] = $nama;
            $row['role_pengirim'] = ucfirst($role);
        }
        
        return $results;
    }
}
