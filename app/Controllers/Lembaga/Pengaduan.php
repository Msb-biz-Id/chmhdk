<?php

namespace App\Controllers\Lembaga;

use App\Controllers\BaseController;
use App\Models\PengaduanMahasiswaModel;
use App\Models\PengaduanUmumModel;
use App\Models\TanggapanModel;
use App\Models\LembagaModel;
use App\Models\PengaduanStatusLogModel;
use App\Models\SettingsModel;
use App\Libraries\EmailService;
use App\Libraries\Security;

class Pengaduan extends BaseController
{
    protected $pengaduanModel;
    protected $pengaduanUmumModel;
    protected $tanggapanModel;
    protected $lembagaModel;
    protected $statusLogModel;
    protected $emailService;
    protected $security;

    public function __construct()
    {
        $this->pengaduanModel = new PengaduanMahasiswaModel();
        $this->pengaduanUmumModel = new PengaduanUmumModel();
        $this->tanggapanModel = new TanggapanModel();
        $this->lembagaModel = new LembagaModel();
        $this->statusLogModel = new PengaduanStatusLogModel();
        $this->emailService = new EmailService();
        $this->security = new Security();
    }

    /**
     * Check whether this lembaga may receive pengaduan umum
     */
    protected function canReceiveUmum(int $lembagaId): bool
    {
        $recipientIds = (new SettingsModel())->getUmumRecipientIds();
        return in_array($lembagaId, $recipientIds, true);
    }

    /**
     * List all pengaduan for this lembaga
     */
    public function index()
    {
        $lembagaId = session()->get('lembaga_id');
        $status = $this->request->getGet('status');
        $status = in_array($status, ['dikirim', 'diproses', 'selesai'], true) ? $status : null;
        
        $db = \Config\Database::connect();
        $builder = $db->table('pengaduan_mahasiswa')
            ->select('pengaduan_mahasiswa.*, mahasiswa.nim, mahasiswa.nama_lengkap')
            ->join('mahasiswa', 'mahasiswa.id = pengaduan_mahasiswa.mahasiswa_id')
            ->where('pengaduan_mahasiswa.target_lembaga_id', $lembagaId);
        
        if ($status) {
            $builder->where('pengaduan_mahasiswa.status', $status);
        }
        
        $pengaduans = $builder->orderBy('pengaduan_mahasiswa.tanggal_pengaduan', 'DESC')->get()->getResultArray();

        $pengaduanUmum = [];
        $type = $this->request->getGet('type');
        $type = in_array($type, ['mahasiswa', 'umum'], true) ? $type : 'mahasiswa';
        if ($this->canReceiveUmum((int) $lembagaId) && ($type === 'umum' || $type === null)) {
            $pengaduanUmum = $this->pengaduanUmumModel->getByLembaga((int) $lembagaId, $status);
        }

        return view('lembaga/pengaduan/index', [
            'title' => 'Daftar Pengaduan - Lembaga',
            'pengaduans' => $pengaduans,
            'pengaduanUmum' => $pengaduanUmum,
            'canReceiveUmum' => $this->canReceiveUmum((int) $lembagaId),
            'currentStatus' => $status,
            'type' => $type ?? 'mahasiswa',
        ]);
    }

    /**
     * Show pengaduan umum detail for this lembaga
     */
    public function showUmum($id)
    {
        $lembagaId = (int) session()->get('lembaga_id');

        if (!$this->canReceiveUmum($lembagaId)) {
            return redirect()->to('/lembaga/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $pengaduan = $this->pengaduanUmumModel->findForLembaga((int) $id, $lembagaId);

        if (!$pengaduan) {
            return redirect()->to('/lembaga/pengaduan?type=umum')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->getByPengaduan((int) $id, 'umum');
        $history = $this->statusLogModel->getHistory((int) $id, 'umum');

        return view('lembaga/pengaduan/show_umum', [
            'title' => 'Detail Pengaduan Umum - Lembaga',
            'pengaduan' => $pengaduan,
            'tanggapans' => $tanggapans,
            'history' => $history,
        ]);
    }

    /**
     * Update status for pengaduan umum by lembaga
     */
    public function updateStatusUmum($id)
    {
        $lembagaId = (int) session()->get('lembaga_id');

        if (!$this->canReceiveUmum($lembagaId)) {
            return redirect()->to('/lembaga/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $pengaduan = $this->pengaduanUmumModel->findForLembaga((int) $id, $lembagaId);

        if (!$pengaduan) {
            return redirect()->to('/lembaga/pengaduan?type=umum')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $oldStatus = $pengaduan['status'];
        $newStatus = $this->request->getPost('status');

        if (!in_array($newStatus, ['dikirim', 'diproses', 'selesai'], true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        if ($oldStatus !== $newStatus) {
            if ($this->pengaduanUmumModel->updateStatus((int) $id, $newStatus)) {
                $this->statusLogModel->log((int) $id, $oldStatus, $newStatus, 'Perubahan status manual oleh lembaga.', 'umum');

                if ($this->emailService->isConfigured() && !empty($pengaduan['email'])) {
                    $this->emailService->sendStatusUpdate($pengaduan['email'], $pengaduan['nama_pengirim'], ['id' => (int) $id], $newStatus);
                }

                $this->logActivity('PENGADUAN_UMUM_STATUS_UPDATE', "Mengubah status pengaduan umum #{$id} dari {$oldStatus} ke {$newStatus}", ['id' => (int) $id]);
            }
        }

        return redirect()->to('/lembaga/pengaduan/umum/' . (int) $id)->with('success', 'Status berhasil diperbarui.');
    }

    /**
     * Create tanggapan for pengaduan umum by lembaga
     */
    public function createTanggapanUmum($id)
    {
        $lembagaId = (int) session()->get('lembaga_id');

        if (!$this->canReceiveUmum($lembagaId)) {
            return redirect()->to('/lembaga/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $pengaduan = $this->pengaduanUmumModel->findForLembaga((int) $id, $lembagaId);

        if (!$pengaduan) {
            return redirect()->to('/lembaga/pengaduan?type=umum')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $isiTanggapan = \App\Libraries\Sanitizer::clean((string) $this->request->getPost('tanggapan'));
        if (empty($isiTanggapan)) {
            return redirect()->back()->with('error', 'Pesan tidak boleh kosong.');
        }

        $upload = (new \App\Libraries\UploadService())->handle($this->request->getFiles()['lampiran'] ?? null, 'tanggapan_umum', $this->security);
        if (!$upload['valid']) {
            return redirect()->back()->with('error', $upload['error']);
        }
        $lampiran = \App\Libraries\UploadService::encode($upload['files']);

        $inserted = $this->tanggapanModel->insert([
            'pengaduan_id' => (int) $id,
            'pengaduan_type' => 'umum',
            'tanggapan' => $isiTanggapan,
            'lampiran' => $lampiran,
            'oleh_id' => $lembagaId,
            'oleh_role' => 'lembaga',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if ($inserted) {
            if ($pengaduan['status'] === 'dikirim') {
                $this->pengaduanUmumModel->updateStatus((int) $id, 'diproses');
                $this->statusLogModel->log((int) $id, 'dikirim', 'diproses', 'Otomatis: Tanggapan diberikan oleh lembaga.', 'umum');
            }

            $lembaga = $this->lembagaModel->find($lembagaId);
            $lembagaNama = $lembaga['nama_lembaga'] ?? 'Lembaga';

            if ($this->emailService->isConfigured() && !empty($pengaduan['email'])) {
                $this->emailService->sendReplyUmum(
                    $pengaduan['email'],
                    $pengaduan['nama_pengirim'],
                    (int) $id,
                    $isiTanggapan
                );
            }

            $this->logActivity('PENGADUAN_UMUM_RESPONSE', "Memberikan tanggapan untuk pengaduan umum #{$id}", ['id' => (int) $id]);
            return redirect()->to('/lembaga/pengaduan/umum/' . (int) $id)->with('success', 'Tanggapan berhasil dikirim.');
        }

        return redirect()->back()->with('error', 'Gagal mengirim pesan.');
    }

    /**
     * Show pengaduan detail
     */
    public function show($id)
    {
        $lembagaId = session()->get('lembaga_id');
        $pengaduan = $this->pengaduanModel->getById($id);

        if (!$pengaduan || $pengaduan['target_lembaga_id'] != $lembagaId) {
            return redirect()->to('/lembaga/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $conversation = $this->tanggapanModel->getConversation($id, 'mahasiswa');
        $history = $this->statusLogModel->getHistory($id, 'mahasiswa');

        return view('lembaga/pengaduan/show', [
            'title' => 'Detail Pengaduan - Lembaga',
            'pengaduan' => $pengaduan,
            'tanggapans' => $conversation,
            'history' => $history,
        ]);
    }

    /**
     * Update status
     */
    public function updateStatus($id)
    {
        $lembagaId = session()->get('lembaga_id');
        $pengaduan = $this->pengaduanModel->find($id);

        if (!$pengaduan || $pengaduan['target_lembaga_id'] != $lembagaId) {
            return redirect()->to('/lembaga/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $oldStatus = $pengaduan['status'];
        $newStatus = $this->request->getPost('status');
        
        if (!in_array($newStatus, ['dikirim', 'diproses', 'selesai'])) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        if ($oldStatus !== $newStatus) {
            if ($this->pengaduanModel->updateStatus($id, $newStatus)) {
                $this->statusLogModel->log($id, $oldStatus, $newStatus, 'Perubahan status manual oleh lembaga.', 'mahasiswa');
                
                // Send email notification to mahasiswa
                $mahasiswa = $this->pengaduanModel->getPengaduanWithRelations($id);
                if ($this->emailService->isConfigured() && !empty($mahasiswa['email'])) {
                    $this->emailService->sendStatusUpdate($mahasiswa['email'], $mahasiswa['nama_lengkap'], ['id' => $id], $newStatus);
                }
                
                $this->logActivity('PENGADUAN_STATUS_UPDATE', "Mengubah status pengaduan #{$id} dari {$oldStatus} ke {$newStatus}", ['id' => $id, 'old' => $oldStatus, 'new' => $newStatus]);
            }
        }
        
        return redirect()->to('/lembaga/pengaduan/' . $id)->with('success', 'Status updated.');
    }

    /**
     * Create tanggapan (chat message)
     */
    public function createTanggapan($id)
    {
        $lembagaId = session()->get('lembaga_id');
        $pengaduan = $this->pengaduanModel->getPengaduanWithRelations($id);

        if (!$pengaduan || $pengaduan['target_lembaga_id'] != $lembagaId) {
            return redirect()->to('/lembaga/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $isiTanggapan = \App\Libraries\Sanitizer::clean((string) $this->request->getPost('tanggapan'));
        if (empty($isiTanggapan)) {
            return redirect()->back()->with('error', 'Pesan tidak boleh kosong.');
        }

        $upload = (new \App\Libraries\UploadService())->handle($this->request->getFiles()['lampiran'] ?? null, 'tanggapan', $this->security);
        if (!$upload['valid']) {
            return redirect()->back()->with('error', $upload['error']);
        }
        $lampiran = \App\Libraries\UploadService::encode($upload['files']);

        if ($this->tanggapanModel->createLembagaTanggapan($id, $lembagaId, $isiTanggapan, $lampiran)) {
            if ($pengaduan['status'] === 'dikirim') {
                $this->pengaduanModel->updateStatus($id, 'diproses');
                $this->statusLogModel->log($id, 'dikirim', 'diproses', 'Otomatis: Tanggapan diberikan oleh lembaga.', 'mahasiswa');
            }

            // Send email notification to mahasiswa
            $lembaga = $this->lembagaModel->find($lembagaId);
            $lembagaNama = $lembaga['nama_lembaga'] ?? 'Lembaga';
            
            if ($this->emailService->isConfigured() && !empty($pengaduan['email'])) {
                $this->emailService->sendReply(
                    $pengaduan['email'],
                    $pengaduan['nama_lengkap'],
                    ['id' => $id],
                    $lembagaNama,
                    $isiTanggapan
                );
            }

            $this->logActivity('PENGADUAN_RESPONSE', "Memberikan tanggapan untuk pengaduan #{$id}", ['id' => $id]);
            return redirect()->to("/lembaga/pengaduan/{$id}")->with('success', 'Pesan dikirim dan notifikasi email dikirim.');
        }

        return redirect()->back()->with('error', 'Gagal mengirim pesan.');
    }

    /**
     * Export single pengaduan mahasiswa as A4 PDF
     */
    public function exportPdf($id)
    {
        $lembagaId = (int) session()->get('lembaga_id');
        $pengaduan = $this->pengaduanModel->getById((int) $id);

        if (!$pengaduan || (int) $pengaduan['target_lembaga_id'] !== $lembagaId) {
            return redirect()->to('/lembaga/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->getByPengaduan((int) $id, 'mahasiswa');
        $history = $this->statusLogModel->getHistory((int) $id, 'mahasiswa');
        $lembaga = $this->lembagaModel->find($lembagaId);

        $html = \App\Libraries\ReportService::singlePdfHtml($pengaduan, $tanggapans, $history, 'mahasiswa', $lembaga['nama_lembaga'] ?? 'Lembaga');
        \App\Libraries\ReportService::streamSinglePdf($html, 'pengaduan_mahasiswa_' . (int) $id . '.pdf');
        exit;
    }

    /**
     * Export single pengaduan umum as A4 PDF
     */
    public function exportPdfUmum($id)
    {
        $lembagaId = (int) session()->get('lembaga_id');

        if (!$this->canReceiveUmum($lembagaId)) {
            return redirect()->to('/lembaga/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $pengaduan = $this->pengaduanUmumModel->findForLembaga((int) $id, $lembagaId);

        if (!$pengaduan) {
            return redirect()->to('/lembaga/pengaduan?type=umum')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->getByPengaduan((int) $id, 'umum');
        $history = $this->statusLogModel->getHistory((int) $id, 'umum');
        $lembaga = $this->lembagaModel->find($lembagaId);

        $html = \App\Libraries\ReportService::singlePdfHtml($pengaduan, $tanggapans, $history, 'umum', $lembaga['nama_lembaga'] ?? 'Lembaga');
        \App\Libraries\ReportService::streamSinglePdf($html, 'pengaduan_umum_' . (int) $id . '.pdf');
        exit;
    }
}