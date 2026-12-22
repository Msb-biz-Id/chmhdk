<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaduanStatusLogModel extends Model
{
    protected $table = 'pengaduan_status_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'pengaduan_id', 'pengaduan_type', 'status_from', 
        'status_to', 'keterangan', 'petugas_id', 'petugas_role'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // No updated field

    /**
     * Log a status change
     */
    public function log(
        int $pengaduanId, 
        string $statusFrom, 
        string $statusTo, 
        ?string $keterangan = null, 
        string $type = 'mahasiswa'
    ): bool {
        $session = session();
        $petugasId = 0;
        $petugasRole = 'system';

        if ($session->get('admin_logged_in')) {
            $petugasId = $session->get('admin_id');
            $petugasRole = 'admin';
        } elseif ($session->get('lembaga_logged_in')) {
            $petugasId = $session->get('lembaga_id');
            $petugasRole = 'lembaga';
        } elseif ($session->get('mahasiswa_logged_in')) {
            $petugasId = $session->get('mahasiswa_id');
            $petugasRole = 'mahasiswa';
        }

        return (bool)$this->insert([
            'pengaduan_id'   => $pengaduanId,
            'pengaduan_type' => $type,
            'status_from'    => $statusFrom,
            'status_to'      => $statusTo,
            'keterangan'     => $keterangan,
            'petugas_id'     => $petugasId,
            'petugas_role'   => $petugasRole,
        ]);
    }

    /**
     * Get logs for a specific pengaduan
     */
    public function getHistory(int $pengaduanId, string $type = 'mahasiswa'): array
    {
        $builder = $this->where('pengaduan_id', $pengaduanId)
                        ->where('pengaduan_type', $type)
                        ->orderBy('created_at', 'ASC');
        
        return $builder->findAll();
    }
}
