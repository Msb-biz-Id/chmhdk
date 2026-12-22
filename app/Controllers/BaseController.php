<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        $this->helpers = ['form', 'url', 'attachment'];

        parent::initController($request, $response, $logger);

        $this->session = service('session');
    }

    /**
     * Log activity to database
     * 
     * @param string $action Action key (e.g. USER_LOGIN, PENGADUAN_CREATE)
     * @param string $description Human readable description
     * @param array $data Additional context data
     */
    protected function logActivity(string $action, string $description, array $data = [])
    {
        try {
            $userType = 'guest';
            $userId = 0;
            $userName = 'Guest';

            if (session()->get('admin_id')) {
                $userType = 'admin';
                $userId = session()->get('admin_id');
                $userName = session()->get('admin_nama');
            } elseif (session()->get('lembaga_id')) {
                $userType = 'lembaga';
                $userId = session()->get('lembaga_id');
                $userName = session()->get('lembaga_nama');
            } elseif (session()->get('mahasiswa_id')) {
                $userType = 'mahasiswa';
                $userId = session()->get('mahasiswa_id');
                $userName = session()->get('mahasiswa_nama');
            }

            $activityLogModel = new \App\Models\ActivityLogModel();
            $activityLogModel->logActivity($userType, (int)$userId, $userName, $action, $description, $data);
        } catch (\Exception $e) {
            log_message('error', 'Failed to log activity: ' . $e->getMessage());
        }
    }

    /**
     * Delete files attached to tanggapan of a pengaduan.
     */
    protected function deleteTanggapanFiles(int $pengaduanId, string $type): void
    {
        try {
            $tanggapanModel = new \App\Models\TanggapanModel();
            $rows = $tanggapanModel->where('pengaduan_id', $pengaduanId)->where('pengaduan_type', $type)->findAll();
            foreach ($rows as $row) {
                \App\Libraries\UploadService::deleteAll($row['lampiran'] ?? null);
            }
        } catch (\Throwable $e) {
            log_message('error', 'deleteTanggapanFiles: ' . $e->getMessage());
        }
    }
}