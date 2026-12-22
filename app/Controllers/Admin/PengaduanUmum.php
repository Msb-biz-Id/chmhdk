<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengaduanUmumModel;
use App\Models\TanggapanModel;
use App\Models\PengaduanStatusLogModel;
use App\Libraries\EmailService;
use App\Libraries\Security;

class PengaduanUmum extends BaseController
{
    protected $pengaduanModel;
    protected $tanggapanModel;
    protected $statusLogModel;
    protected $emailService;
    protected $security;

    public function __construct()
    {
        $this->pengaduanModel = new PengaduanUmumModel();
        $this->tanggapanModel = new TanggapanModel();
        $this->statusLogModel = new PengaduanStatusLogModel();
        $this->emailService = new EmailService();
        $this->security = new Security();
    }

    /**
     * List all pengaduan umum
     */
    public function index()
    {
        $status = $this->request->getGet('status');
        $pengaduans = $this->pengaduanModel->getPengaduanList($status);

        return view('admin/pengaduan/umum', [
            'title' => 'Pengaduan Umum - Admin',
            'pengaduans' => $pengaduans,
            'currentStatus' => $status,
        ]);
    }

    /**
     * Show single pengaduan detail
     */
    public function show($id)
    {
        $pengaduan = $this->pengaduanModel->getPengaduanWithRelations($id);

        if (!$pengaduan) {
            return redirect()->to('/admin/pengaduan-umum')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->getByPengaduan($id, 'umum');
        $history = $this->statusLogModel->getHistory($id, 'umum');

        return view('admin/pengaduan/show_umum', [
            'title' => 'Detail Pengaduan Umum - Admin',
            'pengaduan' => $pengaduan,
            'tanggapans' => $tanggapans,
            'history' => $history,
            'lembagas' => (new \App\Models\LembagaModel())->orderBy('nama_lembaga', 'ASC')->findAll(),
        ]);
    }

    /**
     * Delete pengaduan umum
     */
    public function delete($id)
    {
        $pengaduan = $this->pengaduanModel->find($id);

        if (!$pengaduan) {
            return redirect()->to('/admin/pengaduan-umum')->with('error', 'Pengaduan tidak ditemukan.');
        }

        // Delete status logs
        $this->statusLogModel->where('pengaduan_id', $id)->where('pengaduan_type', 'umum')->delete();
        
        // Delete related tanggapan first
        $this->deleteTanggapanFiles($id, 'umum');
        $this->tanggapanModel->where('pengaduan_id', $id)->where('pengaduan_type', 'umum')->delete();

        \App\Libraries\UploadService::deleteAll($pengaduan['lampiran'] ?? null);

        if ($this->pengaduanModel->delete($id)) {
            $this->logActivity('PENGADUAN_UMUM_DELETE', "Menghapus pengaduan umum #{$id}", ['id' => $id]);
            return redirect()->to('/admin/pengaduan-umum')->with('success', 'Pengaduan berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Gagal menghapus pengaduan.');
    }

    /**
     * Update pengaduan umum status
     */
    public function update($id)
    {
        $pengaduan = $this->pengaduanModel->find($id);

        if (!$pengaduan) {
            return redirect()->to('/admin/pengaduan-umum')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $oldStatus = $pengaduan['status'];
        $newStatus = $this->request->getPost('status');
        $allowedStatuses = ['dikirim', 'diproses', 'selesai'];

        if (!in_array($newStatus, $allowedStatuses)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $updateData = [];
        $targetLembaga = $this->request->getPost('target_lembaga_id');
        if ($targetLembaga !== null && $targetLembaga !== '') {
            $lembaga = (new \App\Models\LembagaModel())->find((int) $targetLembaga);
            if (!$lembaga) {
                return redirect()->back()->with('error', 'Lembaga tujuan tidak valid.');
            }
            $updateData['target_lembaga_id'] = (int) $targetLembaga;
        }

        if ($oldStatus !== $newStatus) {
            $updateData['status'] = $newStatus;
        }

        if (empty($updateData)) {
            return redirect()->back()->with('info', 'Tidak ada perubahan.');
        }

        if ($this->pengaduanModel->update($id, $updateData)) {
            if ($oldStatus !== $newStatus) {
                $this->statusLogModel->log($id, $oldStatus, $newStatus, 'Perubahan status manual oleh admin.', 'umum');

                // Send email notification
                if ($this->emailService->isConfigured()) {
                    $this->emailService->sendStatusUpdate(
                        $pengaduan['email'],
                        $pengaduan['nama_pengirim'],
                        ['id' => $id],
                        $newStatus
                    );
                }
            }

            if (isset($updateData['target_lembaga_id'])) {
                $this->statusLogModel->log($id, $oldStatus, $oldStatus, 'Lembaga tujuan diubah oleh admin.', 'umum');
                $this->logActivity('PENGADUAN_UMUM_TARGET_UPDATE', "Mengubah lembaga tujuan pengaduan umum #{$id}", ['id' => $id, 'target' => $updateData['target_lembaga_id']]);
            }

            if ($oldStatus !== $newStatus) {
                $this->logActivity('PENGADUAN_UMUM_STATUS_UPDATE', "Mengubah status pengaduan umum #{$id} dari {$oldStatus} ke {$newStatus}", ['id' => $id, 'old' => $oldStatus, 'new' => $newStatus]);
            }

            return redirect()->back()->with('success', 'Pengaduan berhasil diperbarui.');
        }

        return redirect()->back()->with('error', 'Gagal memperbarui pengaduan.');
    }

    /**
     * Create tanggapan for pengaduan umum
     */
    public function createTanggapan($id)
    {
        $rules = [
            'tanggapan' => 'required|min_length[5]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pengaduan = $this->pengaduanModel->find($id);
        
        if (!$pengaduan) {
            return redirect()->back()->with('error', 'Pengaduan tidak ditemukan.');
        }

        $isiTanggapan = \App\Libraries\Sanitizer::clean((string) $this->request->getPost('tanggapan'));

        $upload = (new \App\Libraries\UploadService())->handle($this->request->getFiles()['lampiran'] ?? null, 'tanggapan_umum', $this->security);
        if (!$upload['valid']) {
            return redirect()->back()->with('error', $upload['error']);
        }
        $lampiran = \App\Libraries\UploadService::encode($upload['files']);

        if ($this->tanggapanModel->createAdminTanggapan($id, 'umum', $isiTanggapan, $lampiran)) {
            // Update status to 'diproses' if still 'dikirim'
            if ($pengaduan['status'] === 'dikirim') {
                $this->pengaduanModel->updateStatus($id, 'diproses');
                $this->statusLogModel->log($id, 'dikirim', 'diproses', 'Otomatis: Tanggapan diberikan oleh admin.', 'umum');
            }

            // Send email notification
            if ($this->emailService->isConfigured()) {
                $this->emailService->sendReplyUmum(
                    $pengaduan['email'],
                    $pengaduan['nama_pengirim'],
                    $id,
                    $isiTanggapan
                );
            }

            $this->logActivity('PENGADUAN_UMUM_RESPONSE', "Memberikan tanggapan untuk pengaduan umum #{$id}", ['id' => $id]);
            return redirect()->to("/admin/pengaduan-umum/{$id}")->with('success', 'Tanggapan berhasil ditambahkan dan email notifikasi dikirim.');
        }

        return redirect()->back()->with('error', 'Gagal menambahkan tanggapan.');
    }

    /**
     * Export single pengaduan umum as A4 PDF
     */
    public function exportPdf($id)
    {
        $pengaduan = $this->pengaduanModel->getPengaduanWithRelations((int) $id);
        if (!$pengaduan) {
            return redirect()->to('/admin/pengaduan-umum')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->getByPengaduan((int) $id, 'umum');
        $history = $this->statusLogModel->getHistory((int) $id, 'umum');

        $html = \App\Libraries\ReportService::singlePdfHtml($pengaduan, $tanggapans, $history, 'umum', 'Admin');
        \App\Libraries\ReportService::streamSinglePdf($html, 'pengaduan_umum_' . (int) $id . '.pdf');
        exit;
    }
}