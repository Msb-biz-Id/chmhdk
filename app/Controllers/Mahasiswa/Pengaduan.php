<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\PengaduanMahasiswaModel;
use App\Models\LembagaModel;
use App\Models\TanggapanModel;
use App\Models\PengaduanStatusLogModel;
use App\Libraries\Security;
use App\Libraries\EmailService;
use App\Libraries\Turnstile;

class Pengaduan extends BaseController
{
    protected $pengaduanModel;
    protected $lembagaModel;
    protected $tanggapanModel;
    protected $statusLogModel;
    protected $security;
    protected $emailService;
    protected $turnstile;

    public function __construct()
    {
        $this->pengaduanModel = new PengaduanMahasiswaModel();
        $this->lembagaModel = new LembagaModel();
        $this->tanggapanModel = new TanggapanModel();
        $this->statusLogModel = new PengaduanStatusLogModel();
        $this->security = new Security();
        $this->emailService = new EmailService();
        $this->turnstile = new Turnstile();
    }

    /**
     * List all pengaduan by mahasiswa
     */
    public function index()
    {
        $mahasiswaId = session()->get('mahasiswa_id');
        $pengaduans = $this->pengaduanModel->getByMahasiswa($mahasiswaId);

        return view('mahasiswa/pengaduan/index', [
            'title' => 'Daftar Pengaduan - Mahasiswa',
            'pengaduans' => $pengaduans,
        ]);
    }

    /**
     * Show create form
     */
    public function create()
    {
        $lembagaList = $this->lembagaModel->getAllForDropdown();

        return view('mahasiswa/pengaduan/create', [
            'title' => 'Buat Pengaduan - Mahasiswa',
            'lembagaList' => $lembagaList,
            'turnstileSiteKey' => $this->turnstile->getSiteKey(),
        ]);
    }

    /**
     * Store new pengaduan
     */
    public function store()
    {
        $rules = [
            'target_lembaga_id' => 'required|is_natural_no_zero',
            'isi_pengaduan' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Verify Turnstile
        $turnstileToken = (string)$this->request->getPost('cf-turnstile-response');
        if ($this->turnstile->isConfigured() && !$this->turnstile->verify($turnstileToken)) {
            return redirect()->back()->withInput()->with('error', 'Verifikasi keamanan gagal. Silakan coba lagi.');
        }

        $upload = (new \App\Libraries\UploadService())->handle($this->request->getFiles()['lampiran'] ?? null, 'lampiran', $this->security);
        if (!$upload['valid']) {
            return redirect()->back()->withInput()->with('error', $upload['error']);
        }
        $lampiran = \App\Libraries\UploadService::encode($upload['files']);

        $data = [
            'mahasiswa_id' => session()->get('mahasiswa_id'),
            'target_lembaga_id' => (int) $this->request->getPost('target_lembaga_id'),
            'isi_pengaduan' => \App\Libraries\Sanitizer::clean($this->request->getPost('isi_pengaduan')),
            'lampiran' => $lampiran,
            'tanggal_pengaduan' => date('Y-m-d H:i:s'),
            'status' => 'dikirim',
        ];

        $pengaduanId = $this->pengaduanModel->insert($data);
        
        if ($pengaduanId) {
            // Log initial status
            $this->statusLogModel->log($pengaduanId, 'none', 'dikirim', 'Pengaduan baru dibuat oleh mahasiswa.', 'mahasiswa');

            // Send notification email to lembaga
            $lembaga = $this->lembagaModel->find($this->request->getPost('target_lembaga_id'));
            $mahasiswa = $this->pengaduanModel->select('mahasiswa.nama_lengkap, mahasiswa.nim, mahasiswa.prodi')
                ->join('mahasiswa', 'mahasiswa.id = pengaduan_mahasiswa.mahasiswa_id')
                ->where('pengaduan_mahasiswa.id', $pengaduanId)
                ->first();
            
            if ($lembaga && !empty($lembaga['email']) && $this->emailService->isConfigured() && $mahasiswa) {
                $this->emailService->sendNewComplaintToLembaga(
                    $lembaga['email'],
                    $lembaga['nama_lembaga'],
                    $mahasiswa['nama_lengkap'],
                    $mahasiswa['nim'],
                    $mahasiswa['prodi'],
                    $pengaduanId,
                    date('d M Y H:i', strtotime($data['tanggal_pengaduan']))
                );
            }
            
            $this->logActivity('PENGADUAN_CREATE', "Mengirim pengaduan baru #{$pengaduanId}", ['id' => $pengaduanId]);
            return redirect()->to('/mahasiswa/pengaduan')->with('success', 'Pengaduan berhasil dikirim!');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengirim pengaduan.');
    }

    /**
     * Show pengaduan detail
     */
    public function show($id)
    {
        $mahasiswaId = session()->get('mahasiswa_id');
        $pengaduan = $this->pengaduanModel->getPengaduanWithRelations($id);

        // Verify ownership
        if (!$pengaduan || $pengaduan['mahasiswa_id'] != $mahasiswaId) {
            return redirect()->to('/mahasiswa/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->getConversation($id, 'mahasiswa');
        $history = $this->statusLogModel->getHistory($id, 'mahasiswa');

        return view('mahasiswa/pengaduan/show', [
            'title' => 'Detail Pengaduan - Mahasiswa',
            'pengaduan' => $pengaduan,
            'tanggapans' => $tanggapans,
            'history' => $history,
        ]);
    }

    /**
     * Create tanggapan for pengaduan
     */
    public function createTanggapan($id)
    {
        $mahasiswaId = session()->get('mahasiswa_id');
        $pengaduan = $this->pengaduanModel->find($id);

        if (!$pengaduan || $pengaduan['mahasiswa_id'] != $mahasiswaId) {
            return redirect()->to('/mahasiswa/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $rules = [
            'tanggapan' => 'required|min_length[2]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $upload = (new \App\Libraries\UploadService())->handle($this->request->getFiles()['lampiran'] ?? null, 'tanggapan_mhs', $this->security);
        if (!$upload['valid']) {
            return redirect()->back()->with('error', $upload['error']);
        }
        $lampiran = \App\Libraries\UploadService::encode($upload['files']);

        $isiTanggapan = \App\Libraries\Sanitizer::clean((string) $this->request->getPost('tanggapan'));

        if ($this->tanggapanModel->createMahasiswaTanggapan($id, $mahasiswaId, $isiTanggapan, $lampiran)) {
            $this->logActivity('PENGADUAN_RESPONSE', "Memberikan tanggapan untuk pengaduan #{$id}", ['id' => $id]);
            return redirect()->to("/mahasiswa/pengaduan/{$id}")->with('success', 'Pesan berhasil dikirim.');
        }

        return redirect()->back()->with('error', 'Gagal mengirim pesan.');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $mahasiswaId = session()->get('mahasiswa_id');
        $pengaduan = $this->pengaduanModel->find($id);

        // Verify ownership and status
        if (!$pengaduan || $pengaduan['mahasiswa_id'] != $mahasiswaId) {
            return redirect()->to('/mahasiswa/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        if ($pengaduan['status'] !== 'dikirim') {
            return redirect()->to("/mahasiswa/pengaduan/{$id}")->with('error', 'Pengaduan yang sudah diproses tidak dapat diedit.');
        }

        $lembagaList = $this->lembagaModel->getAllForDropdown();

        return view('mahasiswa/pengaduan/edit', [
            'title' => 'Edit Pengaduan - Mahasiswa',
            'pengaduan' => $pengaduan,
            'lembagaList' => $lembagaList,
        ]);
    }

    /**
     * Update pengaduan
     */
    public function update($id)
    {
        $mahasiswaId = session()->get('mahasiswa_id');
        $pengaduan = $this->pengaduanModel->find($id);

        // Verify ownership and status
        if (!$pengaduan || $pengaduan['mahasiswa_id'] != $mahasiswaId) {
            return redirect()->to('/mahasiswa/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        if ($pengaduan['status'] !== 'dikirim') {
            return redirect()->to("/mahasiswa/pengaduan/{$id}")->with('error', 'Pengaduan yang sudah diproses tidak dapat diedit.');
        }

        $rules = [
            'target_lembaga_id' => 'required|is_natural_no_zero',
            'isi_pengaduan' => 'required|min_length[10]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'target_lembaga_id' => $this->request->getPost('target_lembaga_id'),
            'isi_pengaduan' => \App\Libraries\Sanitizer::clean($this->request->getPost('isi_pengaduan')),
        ];

        if ($this->pengaduanModel->update($id, $data)) {
            $this->logActivity('PENGADUAN_UPDATE', "Memperbarui data pengaduan #{$id}", ['id' => $id]);
            return redirect()->to("/mahasiswa/pengaduan/{$id}")->with('success', 'Pengaduan berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui pengaduan.');
    }

    /**
     * Export single pengaduan as A4 PDF
     */
    public function exportPdf($id)
    {
        $mahasiswaId = session()->get('mahasiswa_id');
        $pengaduan = $this->pengaduanModel->getPengaduanWithRelations((int) $id);

        if (!$pengaduan || $pengaduan['mahasiswa_id'] != $mahasiswaId) {
            return redirect()->to('/mahasiswa/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->getByPengaduan((int) $id, 'mahasiswa');
        $history = $this->statusLogModel->getHistory((int) $id, 'mahasiswa');

        $html = \App\Libraries\ReportService::singlePdfHtml($pengaduan, $tanggapans, $history, 'mahasiswa', 'Mahasiswa');
        \App\Libraries\ReportService::streamSinglePdf($html, 'pengaduan_mahasiswa_' . (int) $id . '.pdf');
        exit;
    }
}