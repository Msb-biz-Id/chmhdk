<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table = 'activity_logs';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'user_type', 'user_id', 'user_name', 
        'action', 'description', 'ip_address', 
        'user_agent', 'data'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = null;

    /**
     * Log an activity
     */
    public function logActivity(
        $userType,
        $userId,
        $userName,
        $action,
        $description,
        array $data = []
    ): bool {
        $request = service('request');
        $ipAddress = $request->getIPAddress() ?? '0.0.0.0';
        $userAgent = $request->getUserAgent()->getAgentString() ?? 'Unknown';
        
        $userId = is_numeric($userId) ? (int)$userId : 0;
        $userName = $userName ?? 'Unknown';

        return $this->db->table($this->table)->insert([
            'user_type' => $userType ?? 'system',
            'user_id' => $userId,
            'user_name' => $userName,
            'action' => $action,
            'description' => $description,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'data' => !empty($data) ? json_encode($data) : null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Log login attempt
     */
    public function logLogin(string $userType, int $userId, string $userName, bool $success): bool
    {
        return $this->logActivity(
            $userType,
            $userId,
            $userName,
            $success ? 'LOGIN_SUCCESS' : 'LOGIN_FAILED',
            $success ? 'Berhasil login' : 'Gagal login'
        );
    }

    /**
     * Log logout
     */
    public function logLogout(string $userType, int $userId, string $userName): bool
    {
        return $this->logActivity($userType, $userId, $userName, 'LOGOUT', 'Logout dari sistem');
    }

    /**
     * Log pengaduan action
     */
    public function logPengaduan(
        string $userType,
        int $userId,
        string $userName,
        string $action,
        int $pengaduanId
    ): bool {
        $actions = [
            'CREATE' => 'Membuat pengaduan baru',
            'UPDATE' => 'Memperbarui pengaduan',
            'DELETE' => 'Menghapus pengaduan',
            'RESPOND' => 'Memberikan tanggapan',
            'STATUS_CHANGE' => 'Mengubah status pengaduan',
        ];

        return $this->logActivity(
            $userType,
            $userId,
            $userName,
            'PENGADUAN_' . $action,
            $actions[$action] ?? $action,
            ['pengaduan_id' => $pengaduanId]
        );
    }

    /**
     * Get recent activities
     */
    public function getRecent(int $limit = 20): array
    {
        return $this->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Get activities by user
     */
    public function getByUser(string $userType, int $userId, int $limit = 50): array
    {
        return $this->where('user_type', $userType)
                    ->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Get activities with pagination
     */
    public function getActivitiesPaginated(int $perPage = 20, ?string $userType = null): array
    {
        $builder = $this->orderBy('created_at', 'DESC');
        
        if ($userType) {
            $builder->where('user_type', $userType);
        }

        return [
            'data' => $builder->paginate($perPage),
            'pager' => $this->pager,
        ];
    }

    /**
     * Get all activities without pagination
     */
    public function getActivities(?string $userType = null): array
    {
        $builder = $this->orderBy('created_at', 'DESC');
        
        if ($userType) {
            $builder->where('user_type', $userType);
        }

        return $builder->findAll();
    }

    /**
     * Clean old logs
     */
    public function cleanOld(int $daysToKeep = 90): int
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$daysToKeep} days"));
        
        $builder = $this->builder();
        $builder->where('created_at <', $cutoffDate);
        $deleted = $builder->countAllResults(false);
        $builder->delete();
        
        return $deleted;
    }
}
