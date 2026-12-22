<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengaduanMahasiswaModel;
use App\Models\TanggapanModel;
use App\Models\PengaduanStatusLogModel;
use App\Libraries\EmailService;
use App\Libraries\Security;

class Pengaduan extends BaseController
{
    protected $pengaduanModel;
    protected $tanggapanModel;
    protected $statusLogModel;
    protected $emailService;
    protected $security;

    public function __construct()
    {
        $this->pengaduanModel = new PengaduanMahasiswaModel();
        $this->tanggapanModel = new TanggapanModel();
        $this->statusLogModel = new PengaduanStatusLogModel();
        $this->emailService = new EmailService();
        $this->security = new Security();
    }

    /**
     * List all pengaduan mahasiswa
     */
    public function index()
    {
        return $this->mahasiswa();
    }

    /**
     * List pengaduan mahasiswa
     */
    public function mahasiswa()
    {
        $status = $this->request->getGet('status');
        $pengaduans = $this->pengaduanModel->getPengaduanList($status);

        return view('admin/pengaduan/mahasiswa', [
            'title' => 'Pengaduan Mahasiswa - Admin',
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
            return redirect()->to('/admin/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->getByPengaduan($id, 'mahasiswa');
        $history = $this->statusLogModel->getHistory($id, 'mahasiswa');

        return view('admin/pengaduan/show', [
            'title' => 'Detail Pengaduan - Admin',
            'pengaduan' => $pengaduan,
            'tanggapans' => $tanggapans,
            'history' => $history,
        ]);
    }

    /**
     * Edit pengaduan status
     */
    public function edit($id)
    {
        $pengaduan = $this->pengaduanModel->getPengaduanWithRelations($id);

        if (!$pengaduan) {
            return redirect()->to('/admin/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        return view('admin/pengaduan/edit', [
            'title' => 'Edit Pengaduan - Admin',
            'pengaduan' => $pengaduan,
        ]);
    }

    /**
     * Update pengaduan status
     */
    public function update($id)
    {
        $rules = [
            'status' => 'required|in_list[dikirim,diproses,selesai]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pengaduan = $this->pengaduanModel->find($id);
        if (!$pengaduan) {
            return redirect()->back()->with('error', 'Pengaduan tidak ditemukan.');
        }

        $oldStatus = $pengaduan['status'];
        $newStatus = $this->request->getPost('status');

        if ($oldStatus !== $newStatus) {
            if ($this->pengaduanModel->updateStatus($id, $newStatus)) {
                $this->statusLogModel->log($id, $oldStatus, $newStatus, 'Perubahan status manual oleh admin.', 'mahasiswa');
                
                // Send email notification to mahasiswa
                $mahasiswa = $this->pengaduanModel->getPengaduanWithRelations($id);
                if ($this->emailService->isConfigured() && !empty($mahasiswa['email'])) {
                    $this->emailService->sendStatusUpdate($mahasiswa['email'], $mahasiswa['nama_lengkap'], ['id' => $id], $newStatus);
                }
                
                $this->logActivity('PENGADUAN_STATUS_UPDATE', "Mengubah status pengaduan #{$id} dari {$oldStatus} ke {$newStatus}", ['id' => $id, 'old' => $oldStatus, 'new' => $newStatus]);
                return redirect()->to("/admin/pengaduan/{$id}")->with('success', 'Status pengaduan berhasil diperbarui.');
            }
        }

        return redirect()->to("/admin/pengaduan/{$id}")->with('info', 'Tidak ada perubahan status.');
    }

    /**
     * Delete pengaduan
     */
    public function delete($id)
    {
        $pengaduan = $this->pengaduanModel->find($id);

        if (!$pengaduan) {
            return redirect()->to('/admin/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        // Delete related logs first
        $this->statusLogModel->where('pengaduan_id', $id)->where('pengaduan_type', 'mahasiswa')->delete();
        
        // Delete related tanggapan 
        $this->deleteTanggapanFiles($id, 'mahasiswa');
        $this->tanggapanModel->where('pengaduan_id', $id)->where('pengaduan_type', 'mahasiswa')->delete();

        // Delete attachment file if exists
        \App\Libraries\UploadService::deleteAll($pengaduan['lampiran'] ?? null);

        if ($this->pengaduanModel->delete($id)) {
            $this->logActivity('PENGADUAN_DELETE', "Menghapus pengaduan mahasiswa #{$id}", ['id' => $id]);
            return redirect()->to('/admin/pengaduan')->with('success', 'Pengaduan berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Gagal menghapus pengaduan.');
    }

    /**
     * Create tanggapan for pengaduan
     */
    public function createTanggapan($id)
    {
        $rules = [
            'tanggapan' => 'required|min_length[5]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pengaduan = $this->pengaduanModel->getPengaduanWithRelations($id);
        
        if (!$pengaduan) {
            return redirect()->back()->with('error', 'Pengaduan tidak ditemukan.');
        }

        $isiTanggapan = \App\Libraries\Sanitizer::clean($this->request->getPost('tanggapan'));

        // Handle attachment
        $upload = (new \App\Libraries\UploadService())->handle($this->request->getFiles()['lampiran'] ?? null, 'tanggapan_admin', $this->security);
        if (!$upload['valid']) {
            return redirect()->back()->with('error', $upload['error']);
        }
        $lampiran = \App\Libraries\UploadService::encode($upload['files']);

        if ($this->tanggapanModel->createAdminTanggapan($id, 'mahasiswa', $isiTanggapan, $lampiran)) {
            // Update status to 'diproses' if still 'dikirim'
            if ($pengaduan['status'] === 'dikirim') {
                $this->pengaduanModel->updateStatus($id, 'diproses');
                $this->statusLogModel->log($id, 'dikirim', 'diproses', 'Otomatis: Tanggapan diberikan oleh admin.', 'mahasiswa');
            }

            // Send email notification
            if ($this->emailService->isConfigured() && !empty($pengaduan['email'])) {
                $this->emailService->sendReply(
                    $pengaduan['email'],
                    $pengaduan['nama_lengkap'],
                    ['id' => $id],
                    'Admin',
                    $isiTanggapan
                );
            }

            $this->logActivity('PENGADUAN_RESPONSE', "Memberikan tanggapan untuk pengaduan mahasiswa #{$id}", ['id' => $id]);
            return redirect()->to("/admin/pengaduan/{$id}")->with('success', 'Tanggapan berhasil ditambahkan dan email notifikasi dikirim.');
        }

        return redirect()->back()->with('error', 'Gagal menambahkan tanggapan.');
    }

    /**
     * Export single pengaduan (mahasiswa) as A4 PDF
     */
    public function exportPdf($id)
    {
        $pengaduan = $this->pengaduanModel->getPengaduanWithRelations((int) $id);
        if (!$pengaduan) {
            return redirect()->to('/admin/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->getByPengaduan((int) $id, 'mahasiswa');
        $history = $this->statusLogModel->getHistory((int) $id, 'mahasiswa');

        $html = \App\Libraries\ReportService::singlePdfHtml($pengaduan, $tanggapans, $history, 'mahasiswa', 'Admin');
        \App\Libraries\ReportService::streamSinglePdf($html, 'pengaduan_mahasiswa_' . (int) $id . '.pdf');
        exit;
    }
}