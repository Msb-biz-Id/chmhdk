<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\PengaduanMahasiswaModel;
use App\Models\PengaduanUmumModel;
use App\Models\LembagaModel;
use App\Models\MahasiswaModel;
use App\Models\TanggapanModel;

class Dashboard extends BaseController
{
    protected $adminModel;
    protected $pengaduanMahasiswaModel;
    protected $pengaduanUmumModel;
    protected $lembagaModel;
    protected $mahasiswaModel;
    protected $tanggapanModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
        $this->pengaduanMahasiswaModel = new PengaduanMahasiswaModel();
        $this->pengaduanUmumModel = new PengaduanUmumModel();
        $this->lembagaModel = new LembagaModel();
        $this->mahasiswaModel = new MahasiswaModel();
        $this->tanggapanModel = new TanggapanModel();
    }

    /**
     * Admin Dashboard
     */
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
            'title' => 'Dashboard Admin - Pengaduan ITB Tuban',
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

        return view('admin/dashboard', $data);
    }

    /**
     * Reports page with filters
     */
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

        return view('admin/reports', [
            'title' => 'Laporan - Pengaduan ITB Tuban',
            'pengaduan_mahasiswa' => $dataMhs,
            'pengaduan_umum' => $dataUmu,
            'lembagas' => $lembagas,
            'stats_by_lembaga' => $statsByLembaga,
            'stats_mhs' => \App\Libraries\ReportService::summarize($dataMhs),
            'stats_umu' => \App\Libraries\ReportService::summarize($dataUmu),
            'filter' => $filter,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'current_lembaga' => $lembagaId,
        ]);
    }

    /**
     * Export reports to Excel
     */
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
        header('Content-Disposition: attachment; filename="laporan_pengaduan_' . date('Ymd') . '.xls"');
        echo \App\Libraries\ReportService::excelHtml('Laporan Pengaduan ITB Tuban', $dataMhs, $dataUmu, $period);
        exit;
    }

    /**
     * Export reports to PDF
     */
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

        $statsMhs = \App\Libraries\ReportService::summarize($dataMhs);
        $statsUmu = \App\Libraries\ReportService::summarize($dataUmu);

        $html = \App\Libraries\ReportService::pdfHtml(
            'Laporan Pengaduan ITB Tuban',
            $dataMhs,
            $dataUmu,
            $statsMhs,
            $statsUmu,
            $startDate,
            $endDate
        );

        \App\Libraries\ReportService::streamPdf($html, 'laporan_pengaduan_' . date('Ymd') . '.pdf');
        exit;
    }
    /**
     * Admin profile page
     */
    public function profile()
    {
        $adminId = session()->get('admin_id');
        $admin = $this->adminModel->find($adminId);

        return view('admin/profile', [
            'title' => 'Edit Profil - Admin',
            'admin' => $admin,
        ]);
    }

    /**
     * Update admin profile
     */
    public function updateProfile()
    {
        $adminId = session()->get('admin_id');

        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username' => "required|min_length[3]|max_length[50]|is_unique[admin.username,id,{$adminId}]",
            'email' => "required|valid_email|max_length[100]|is_unique[admin.email,id,{$adminId}]",
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]';
            $rules['password_confirm'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username' => $this->request->getPost('username'),
            'email' => trim((string) $this->request->getPost('email')),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        if ($this->adminModel->update($adminId, $data)) {
            session()->set('admin_nama', $data['nama_lengkap']);
            session()->set('admin_username', $data['username']);

            return redirect()->to('/admin/profile')->with('success', 'Profil berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui profil.');
    }
}
