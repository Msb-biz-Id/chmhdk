<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaduanMahasiswaModel extends Model
{
    protected $table = 'pengaduan_mahasiswa';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'mahasiswa_id',
        'target_lembaga_id',
        'isi_pengaduan',
        'lampiran',
        'tanggal_pengaduan',
        'status',
        'updated_at'
    ];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'mahasiswa_id' => 'required|is_natural_no_zero',
        'target_lembaga_id' => 'permit_empty|is_natural_no_zero',
        'isi_pengaduan' => 'required|min_length[10]',
        'status' => 'in_list[dikirim,diproses,selesai]',
    ];

    protected $validationMessages = [
        'isi_pengaduan' => [
            'required' => 'Isi pengaduan wajib diisi',
            'min_length' => 'Isi pengaduan minimal 10 karakter',
        ],
    ];

    protected $skipValidation = false;

    /**
     * Get pengaduan with mahasiswa and lembaga info
     */
    public function getPengaduanWithRelations(int $id): ?array
    {
        return $this->select('pengaduan_mahasiswa.*, 
                              mahasiswa.nama_lengkap, mahasiswa.nim, mahasiswa.prodi, mahasiswa.email,
                              lembaga.nama_lembaga AS target_lembaga_nama')
                    ->join('mahasiswa', 'mahasiswa.id = pengaduan_mahasiswa.mahasiswa_id')
                    ->join('lembaga', 'lembaga.id = pengaduan_mahasiswa.target_lembaga_id', 'left')
                    ->where('pengaduan_mahasiswa.id', $id)
                    ->first();
    }

    /**
     * Get all pengaduan with pagination and relations
     */
    public function getPengaduanListPaginated(int $perPage = 10, ?string $status = null): array
    {
        $builder = $this->select('pengaduan_mahasiswa.*, 
                                   mahasiswa.nama_lengkap, mahasiswa.nim, mahasiswa.prodi,
                                   lembaga.nama_lembaga AS target_lembaga_nama')
                        ->join('mahasiswa', 'mahasiswa.id = pengaduan_mahasiswa.mahasiswa_id')
                        ->join('lembaga', 'lembaga.id = pengaduan_mahasiswa.target_lembaga_id', 'left')
                        ->orderBy('pengaduan_mahasiswa.tanggal_pengaduan', 'DESC');
        
        if ($status) {
            $builder->where('pengaduan_mahasiswa.status', $status);
        }

        return [
            'data' => $builder->paginate($perPage),
            'pager' => $this->pager,
        ];
    }

    /**
     * Get all pengaduan without pagination
     */
    public function getPengaduanList(?string $status = null): array
    {
        $builder = $this->select('pengaduan_mahasiswa.*, 
                                   mahasiswa.nama_lengkap, mahasiswa.nim, mahasiswa.prodi,
                                   lembaga.nama_lembaga AS target_lembaga_nama')
                        ->join('mahasiswa', 'mahasiswa.id = pengaduan_mahasiswa.mahasiswa_id')
                        ->join('lembaga', 'lembaga.id = pengaduan_mahasiswa.target_lembaga_id', 'left')
                        ->orderBy('pengaduan_mahasiswa.tanggal_pengaduan', 'DESC');
        
        if ($status) {
            $builder->where('pengaduan_mahasiswa.status', $status);
        }

        return $builder->findAll();
    }

    /**
     * Get pengaduan by mahasiswa ID
     */
    public function getByMahasiswa(int $mahasiswaId): array
    {
        return $this->select('pengaduan_mahasiswa.*, lembaga.nama_lembaga AS target_lembaga_nama')
                    ->join('lembaga', 'lembaga.id = pengaduan_mahasiswa.target_lembaga_id', 'left')
                    ->where('mahasiswa_id', $mahasiswaId)
                    ->orderBy('tanggal_pengaduan', 'DESC')
                    ->findAll();
    }

    /**
     * Get pengaduan by lembaga ID (targeted to this lembaga)
     */
    public function getByLembaga(int $lembagaId): array
    {
        return $this->select('pengaduan_mahasiswa.*, mahasiswa.nama_lengkap, mahasiswa.nim, mahasiswa.prodi')
                    ->join('mahasiswa', 'mahasiswa.id = pengaduan_mahasiswa.mahasiswa_id')
                    ->where('target_lembaga_id', $lembagaId)
                    ->orderBy('tanggal_pengaduan', 'DESC')
                    ->findAll();
    }

    /**
     * Get statistics
     */
    public function getStatistics(): array
    {
        $db = \Config\Database::connect();
        $table = $this->table;
        
        $total = $db->table($table)->countAllResults();
        $dikirim = $db->table($table)->where('status', 'dikirim')->countAllResults();
        $diproses = $db->table($table)->where('status', 'diproses')->countAllResults();
        $selesai = $db->table($table)->where('status', 'selesai')->countAllResults();

        return [
            'total' => $total,
            'dikirim' => $dikirim,
            'diproses' => $diproses,
            'selesai' => $selesai,
        ];
    }

    /**
     * Update status
     */
    public function updateStatus(int $id, string $status): bool
    {
        return $this->update($id, [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get pengaduan by ID for detail view
     */
    public function getById(int $id): ?array
    {
        return $this->select('pengaduan_mahasiswa.*, 
            mahasiswa.nama_lengkap, mahasiswa.nim, mahasiswa.prodi, mahasiswa.email,
            lembaga.nama_lembaga AS target_lembaga_nama')
            ->join('mahasiswa', 'mahasiswa.id = pengaduan_mahasiswa.mahasiswa_id')
            ->join('lembaga', 'lembaga.id = pengaduan_mahasiswa.target_lembaga_id', 'left')
            ->where('pengaduan_mahasiswa.id', $id)
            ->first();
    }
}
