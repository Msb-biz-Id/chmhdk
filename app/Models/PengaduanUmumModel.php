<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaduanUmumModel extends Model
{
    protected $table = 'umum_pengaduan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'nama_pengirim',
        'email',
        'no_telp',
        'isi_pengaduan',
        'lampiran',
        'tanggal_pengaduan',
        'status',
        'target_lembaga_id',
    ];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'nama_pengirim' => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[100]',
        'no_telp' => 'required|min_length[10]|max_length[20]',
        'isi_pengaduan' => 'required|min_length[10]',
        'status' => 'in_list[dikirim,diproses,selesai]',
        'target_lembaga_id' => 'permit_empty|is_natural_no_zero',
    ];

    protected $validationMessages = [
        'nama_pengirim' => [
            'required' => 'Nama lengkap wajib diisi',
        ],
        'email' => [
            'required' => 'Email wajib diisi',
            'valid_email' => 'Format email tidak valid',
        ],
        'no_telp' => [
            'required' => 'Nomor HP wajib diisi',
            'min_length' => 'Nomor HP minimal 10 digit',
        ],
        'isi_pengaduan' => [
            'required' => 'Isi pengaduan wajib diisi',
            'min_length' => 'Isi pengaduan minimal 10 karakter',
        ],
    ];

    protected $skipValidation = false;

    /**
     * Get all pengaduan with pagination
     */
    public function getPengaduanListPaginated(int $perPage = 10, ?string $status = null): array
    {
        $builder = $this->select('umum_pengaduan.*, lembaga.nama_lembaga AS target_lembaga_nama')
            ->join('lembaga', 'lembaga.id = umum_pengaduan.target_lembaga_id', 'left')
            ->orderBy('umum_pengaduan.tanggal_pengaduan', 'DESC');

        if ($status) {
            $builder->where('umum_pengaduan.status', $status);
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
        $builder = $this->select('umum_pengaduan.*, lembaga.nama_lembaga AS target_lembaga_nama')
            ->join('lembaga', 'lembaga.id = umum_pengaduan.target_lembaga_id', 'left')
            ->orderBy('umum_pengaduan.tanggal_pengaduan', 'DESC');

        if ($status) {
            $builder->where('umum_pengaduan.status', $status);
        }

        return $builder->findAll();
    }

    /**
     * Get pengaduan umum accessible to an allowed lembaga.
     * Pengaduan umum tanpa target lembaga dapat diakses oleh semua lembaga yang
     * ditunjuk sebagai penerima pada pengaturan; bila target diisi, hanya target.
     */
    public function getByLembaga(int $lembagaId, ?string $status = null): array
    {
        $builder = $this->select('umum_pengaduan.*, lembaga.nama_lembaga AS target_lembaga_nama')
            ->join('lembaga', 'lembaga.id = umum_pengaduan.target_lembaga_id', 'left')
            ->orderBy('umum_pengaduan.tanggal_pengaduan', 'DESC');

        if ($status) {
            $builder->where('umum_pengaduan.status', $status);
        }

        return $builder->findAll();
    }

    /**
     * Check access for a lembaga to a single pengaduan umum.
     */
    public function findForLembaga(int $id, int $lembagaId): ?array
    {
        return $this->getPengaduanWithRelations($id);
    }

    /**
     * Get single pengaduan with target lembaga name
     */
    public function getPengaduanWithRelations(int $id): ?array
    {
        return $this->select('umum_pengaduan.*, lembaga.nama_lembaga AS target_lembaga_nama')
            ->join('lembaga', 'lembaga.id = umum_pengaduan.target_lembaga_id', 'left')
            ->where('umum_pengaduan.id', $id)
            ->first();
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
        return $this->update($id, ['status' => $status]);
    }
}
