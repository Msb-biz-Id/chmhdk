<?php

namespace App\Controllers\Rektorat;

use App\Controllers\BaseController;
use App\Models\PengaduanMahasiswaModel;
use App\Models\PengaduanUmumModel;
use App\Models\LembagaModel;
use App\Models\MahasiswaModel;
use App\Models\RektoratModel;
use App\Models\TanggapanModel;
use App\Models\PengaduanStatusLogModel;
use App\Libraries\Security;
use App\Libraries\Sanitizer;

class Dashboard extends BaseController
{
    protected $pengaduanMahasiswaModel;
    protected $pengaduanUmumModel;
    protected $lembagaModel;
    protected $mahasiswaModel;
    protected $rektoratModel;
    protected $tanggapanModel;
    protected $statusLogModel;
    protected $security;

    public function __construct()
    {
        $this->pengaduanMahasiswaModel = new PengaduanMahasiswaModel();
        $this->pengaduanUmumModel = new PengaduanUmumModel();
        $this->lembagaModel = new LembagaModel();
        $this->mahasiswaModel = new MahasiswaModel();
        $this->rektoratModel = new RektoratModel();
        $this->tanggapanModel = new TanggapanModel();
        $this->statusLogModel = new PengaduanStatusLogModel();
        $this->security = new Security();
    }

    public function index()
    {
        $statsMahasiswa = $this->pengaduanMahasiswaModel->getStatistics();
        $statsUmum = $this->pengaduanUmumModel->getStatistics();

        $today = date('Y-m-d');
        $weekStart = date('Y-m-d', strtotime('-7 days'));
        $monthStart = date('Y-m-d', strtotime('-30 days'));

        $db = \Config\Database::connect();
        
        $dailyMahasiswa = $db->table('pengaduan_mahasiswa')
            ->where('DATE(tanggal_pengaduan)', $today)->countAllResults();
        $dailyUmum = $db->table('umum_pengaduan')
            ->where('DATE(tanggal_pengaduan)', $today)->countAllResults();
        
        $weeklyMahasiswa = $db->table('pengaduan_mahasiswa')
            ->where('tanggal_pengaduan >=', $weekStart)->countAllResults();
        $weeklyUmum = $db->table('umum_pengaduan')
            ->where('tanggal_pengaduan >=', $weekStart)->countAllResults();
        
        $monthlyMahasiswa = $db->table('pengaduan_mahasiswa')
            ->where('tanggal_pengaduan >=', $monthStart)->countAllResults();
        $monthlyUmum = $db->table('umum_pengaduan')
            ->where('tanggal_pengaduan >=', $monthStart)->countAllResults();

        $data = [
            'title' => 'Dashboard Rektorat - Pengaduan ITB Tuban',
            'stats' => [
                'total_mahasiswa' => $statsMahasiswa['total'],
                'total_umum' => $statsUmum['total'],
                'mahasiswa_baru' => $statsMahasiswa['dikirim'],
                'umum_baru' => $statsUmum['dikirim'],
                'mahasiswa_diproses' => $statsMahasiswa['diproses'],
                'umum_diproses' => $statsUmum['diproses'],
                'mahasiswa_selesai' => $statsMahasiswa['selesai'],
                'umum_selesai' => $statsUmum['selesai'],
                'total_lembaga' => $this->lembagaModel->countAllResults(),
                'total_mahasiswa_user' => $this->mahasiswaModel->countAllResults(),
                'daily_total' => $dailyMahasiswa + $dailyUmum,
                'weekly_total' => $weeklyMahasiswa + $weeklyUmum,
                'monthly_total' => $monthlyMahasiswa + $monthlyUmum,
            ],
            'recent_pengaduan_mahasiswa' => $this->pengaduanMahasiswaModel
                ->select('pengaduan_mahasiswa.*, mahasiswa.nama_lengkap, mahasiswa.nim')
                ->join('mahasiswa', 'mahasiswa.id = pengaduan_mahasiswa.mahasiswa_id')
                ->orderBy('tanggal_pengaduan', 'DESC')
                ->limit(5)
                ->findAll(),
            'recent_pengaduan_umum' => $this->pengaduanUmumModel
                ->orderBy('tanggal_pengaduan', 'DESC')
                ->limit(5)
                ->findAll(),
        ];

        return view('rektorat/dashboard', $data);
    }

    public function reports()
    {
        [$filter, $startDate, $endDate] = \App\Libraries\ReportService::resolveFilters(
            $this->request->getGet('filter'),
            $this->request->getGet('start_date'),
            $this->request->getGet('end_date')
        );

        $lembagaId = $this->request->getGet('lembaga_id');
        $lembagaId = ($lembagaId !== null && $lembagaId !== '') ? (int) $lembagaId : null;

        $db = \Config\Database::connect();
        $dataMhs = \App\Libraries\ReportService::fetchMahasiswa($db, $filter, $startDate, $endDate, $lembagaId);
        $dataUmu = \App\Libraries\ReportService::fetchUmum($db, $filter, $startDate, $endDate, $lembagaId);

        $lembagas = $this->lembagaModel->orderBy('nama_lembaga', 'ASC')->findAll();
        $statsByLembaga = \App\Libraries\ReportService::statsByLembaga($db, $lembagas, $filter, $startDate, $endDate);

        $mhsSummary = \App\Libraries\ReportService::summarize($dataMhs);
        $umuSummary = \App\Libraries\ReportService::summarize($dataUmu);

        $stats = [
            'total' => $mhsSummary['total'] + $umuSummary['total'],
            'dikirim' => $mhsSummary['dikirim'] + $umuSummary['dikirim'],
            'diproses' => $mhsSummary['diproses'] + $umuSummary['diproses'],
            'selesai' => $mhsSummary['selesai'] + $umuSummary['selesai'],
            'dataMhs' => $dataMhs,
            'dataUmu' => $dataUmu,
        ];

        return view('rektorat/reports', [
            'title' => 'Laporan Pengaduan - Rektorat',
            'filter' => $filter,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'stats' => $stats,
            'stats_by_lembaga' => $statsByLembaga,
            'lembagas' => $lembagas,
            'current_lembaga' => $lembagaId,
        ]);
    }

    public function exportExcel()
    {
        [$filter, $startDate, $endDate] = \App\Libraries\ReportService::resolveFilters(
            $this->request->getGet('filter'),
            $this->request->getGet('start_date'),
            $this->request->getGet('end_date')
        );

        $lembagaId = $this->request->getGet('lembaga_id');
        $lembagaId = ($lembagaId !== null && $lembagaId !== '') ? (int) $lembagaId : null;

        $db = \Config\Database::connect();
        $dataMhs = \App\Libraries\ReportService::fetchMahasiswa($db, $filter, $startDate, $endDate, $lembagaId);
        $dataUmu = \App\Libraries\ReportService::fetchUmum($db, $filter, $startDate, $endDate, $lembagaId);

        $period = $filter === 'all'
            ? 'Semua Periode'
            : ($startDate === $endDate ? $startDate : $startDate . ' s/d ' . $endDate);

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="laporan_pengaduan_rektorat_' . date('Ymd') . '.xls"');
        echo \App\Libraries\ReportService::excelHtml('Laporan Pengaduan Rektorat ITB Tuban', $dataMhs, $dataUmu, $period);
        exit;
    }

    public function exportPdf()
    {
        [$filter, $startDate, $endDate] = \App\Libraries\ReportService::resolveFilters(
            $this->request->getGet('filter'),
            $this->request->getGet('start_date'),
            $this->request->getGet('end_date')
        );

        $lembagaId = $this->request->getGet('lembaga_id');
        $lembagaId = ($lembagaId !== null && $lembagaId !== '') ? (int) $lembagaId : null;

        $db = \Config\Database::connect();
        $dataMhs = \App\Libraries\ReportService::fetchMahasiswa($db, $filter, $startDate, $endDate, $lembagaId);
        $dataUmu = \App\Libraries\ReportService::fetchUmum($db, $filter, $startDate, $endDate, $lembagaId);

        $html = \App\Libraries\ReportService::pdfHtml(
            'Laporan Pengaduan Rektorat ITB Tuban',
            $dataMhs,
            $dataUmu,
            \App\Libraries\ReportService::summarize($dataMhs),
            \App\Libraries\ReportService::summarize($dataUmu),
            $startDate,
            $endDate
        );

        \App\Libraries\ReportService::streamPdf($html, 'laporan_pengaduan_rektorat_' . date('Ymd') . '.pdf');
        exit;
    }
    public function pengaduan()
    {
        $type = $this->request->getGet('type') ?? 'mahasiswa';
        $type = $type === 'umum' ? 'umum' : 'mahasiswa';
        $status = $this->request->getGet('status');
        $status = in_array($status, ['dikirim', 'diproses', 'selesai'], true) ? $status : null;
        
        if ($type === 'umum') {
            $pengaduans = $this->pengaduanUmumModel->getPengaduanList($status);
            return view('rektorat/pengaduan_mahasiswa', [
                'title' => 'Pengaduan Umum - Rektorat',
                'pengaduans' => $pengaduans,
                'currentStatus' => $status,
                'type' => 'umum',
            ]);
        }
        
        $pengaduans = $this->pengaduanMahasiswaModel->getPengaduanList($status);
        return view('rektorat/pengaduan_mahasiswa', [
            'title' => 'Pengaduan Mahasiswa - Rektorat',
            'pengaduans' => $pengaduans,
            'currentStatus' => $status,
            'type' => 'mahasiswa',
        ]);
    }

    public function showPengaduan($id, $type = 'mahasiswa')
    {
        if ($type === 'umum') {
            $pengaduan = $this->pengaduanUmumModel->getPengaduanWithRelations($id);
            if (!$pengaduan) {
                return redirect()->to('/rektorat/pengaduan?type=umum')->with('error', 'Pengaduan tidak ditemukan.');
            }
            $tanggapans = $this->tanggapanModel->getByPengaduan($id, 'umum');
            $history = $this->statusLogModel->getHistory($id, 'umum');
            
            return view('rektorat/pengaduan_show', [
                'title' => 'Detail Pengaduan Umum - Rektorat',
                'pengaduan' => $pengaduan,
                'tanggapans' => $tanggapans,
                'history' => $history,
                'type' => 'umum',
            ]);
        }
        
        $pengaduan = $this->pengaduanMahasiswaModel->getPengaduanWithRelations($id);
        if (!$pengaduan) {
            return redirect()->to('/rektorat/pengaduan')->with('error', 'Pengaduan tidak ditemukan.');
        }
        $tanggapans = $this->tanggapanModel->getByPengaduan($id, 'mahasiswa');
        $history = $this->statusLogModel->getHistory($id, 'mahasiswa');
        
        return view('rektorat/pengaduan_show', [
            'title' => 'Detail Pengaduan - Rektorat',
            'pengaduan' => $pengaduan,
            'tanggapans' => $tanggapans,
            'history' => $history,
            'type' => 'mahasiswa',
        ]);
    }

    public function createTanggapan($id, $type = 'mahasiswa')
    {
        $type = $type === 'umum' ? 'umum' : 'mahasiswa';
        $rules = [
            'tanggapan' => 'required|min_length[5]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = $type === 'umum' ? $this->pengaduanUmumModel : $this->pengaduanMahasiswaModel;
        $pengaduan = $model->getPengaduanWithRelations($id);
        
        if (!$pengaduan) {
            return redirect()->back()->with('error', 'Pengaduan tidak ditemukan.');
        }

        $isiTanggapan = Sanitizer::clean((string) $this->request->getPost('tanggapan'));

        $upload = (new \App\Libraries\UploadService())->handle($this->request->getFiles()['lampiran'] ?? null, 'tanggapan_rektorat', $this->security);
        if (!$upload['valid']) {
            return redirect()->back()->with('error', $upload['error']);
        }
        $lampiran = \App\Libraries\UploadService::encode($upload['files']);

        if ($this->tanggapanModel->createRektoratTanggapan($id, $type, $isiTanggapan, $lampiran)) {
            if ($pengaduan['status'] === 'dikirim') {
                $model->updateStatus($id, 'diproses');
                $this->statusLogModel->log($id, 'dikirim', 'diproses', 'Otomatis: Tanggapan diberikan oleh rektorat.', $type);
            }
            
            $this->logActivity('PENGADUAN_RESPONSE', "Memberikan tanggapan untuk pengaduan {$type} #{$id}", ['id' => $id, 'type' => $type]);
            return redirect()->to("/rektorat/pengaduan/{$id}/{$type}")->with('success', 'Tanggapan berhasil ditambahkan.');
        }

        return redirect()->back()->with('error', 'Gagal menambahkan tanggapan.');
    }

    public function deletePengaduan($id, $type = 'mahasiswa')
    {
        $type = $type === 'umum' ? 'umum' : 'mahasiswa';
        $model = $type === 'umum' ? $this->pengaduanUmumModel : $this->pengaduanMahasiswaModel;
        $pengaduan = $model->find($id);

        if (!$pengaduan) {
            return redirect()->to("/rektorat/pengaduan?type={$type}")->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->where('pengaduan_id', $id)->where('pengaduan_type', $type)->findAll();
        foreach ($tanggapans as $t) {
            \App\Libraries\UploadService::deleteAll($t['lampiran'] ?? null);
        }

        $this->statusLogModel->where('pengaduan_id', $id)->where('pengaduan_type', $type)->delete();
        $this->tanggapanModel->where('pengaduan_id', $id)->where('pengaduan_type', $type)->delete();

        \App\Libraries\UploadService::deleteAll($pengaduan['lampiran'] ?? null);

        if ($model->delete($id)) {
            $this->logActivity('PENGADUAN_DELETE', "Menghapus pengaduan {$type} #{$id}", ['id' => $id, 'type' => $type]);
            return redirect()->to("/rektorat/pengaduan?type={$type}")->with('success', 'Pengaduan berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Gagal menghapus pengaduan.');
    }

    public function profile()
    {
        $rektorat = $this->rektoratModel->find(session()->get('rektorat_id'));

        return view('rektorat/profile', [
            'title' => 'Profil Rektorat',
            'rektorat' => $rektorat,
        ]);
    }

    public function updateProfile()
    {
        $rektoratId = session()->get('rektorat_id');

        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|max_length[100]|is_unique[rektorat.email,id,{$rektoratId}]",
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_lengkap' => trim($this->request->getPost('nama_lengkap')),
            'email' => trim((string) $this->request->getPost('email')),
            'jabatan' => trim((string) $this->request->getPost('jabatan')),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = $password;
        }

        if ($this->rektoratModel->update($rektoratId, $data)) {
            session()->set([
                'rektorat_nama' => $data['nama_lengkap'],
                'rektorat_email' => $data['email'],
                'rektorat_jabatan' => $data['jabatan'],
            ]);

            return redirect()->to('/rektorat/profile')->with('success', 'Profil berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui profil.');
    }

    protected function logActivity($action, $description, $data = [])
    {
        try {
            $activityLog = new \App\Models\ActivityLogModel();
            $activityLog->logActivity(
                'rektorat',
                session()->get('rektorat_id'),
                session()->get('rektorat_username'),
                $action,
                $description,
                ['data' => $data]
            );
        } catch (\Exception $e) {
            log_message('error', 'Activity log error: ' . $e->getMessage());
        }
    }

    /**
     * Export single pengaduan as A4 PDF
     */
    public function exportPengaduanPdf($id, $type = 'mahasiswa')
    {
        $type = $type === 'umum' ? 'umum' : 'mahasiswa';
        $model = $type === 'umum' ? $this->pengaduanUmumModel : $this->pengaduanMahasiswaModel;
        $pengaduan = $model->getPengaduanWithRelations((int) $id);

        if (!$pengaduan) {
            return redirect()->to('/rektorat/pengaduan?type=' . $type)->with('error', 'Pengaduan tidak ditemukan.');
        }

        $tanggapans = $this->tanggapanModel->getByPengaduan((int) $id, $type);
        $history = $this->statusLogModel->getHistory((int) $id, $type);

        $html = \App\Libraries\ReportService::singlePdfHtml($pengaduan, $tanggapans, $history, $type, 'Rektorat');
        \App\Libraries\ReportService::streamSinglePdf($html, 'pengaduan_' . $type . '_' . (int) $id . '.pdf');
        exit;
    }
}