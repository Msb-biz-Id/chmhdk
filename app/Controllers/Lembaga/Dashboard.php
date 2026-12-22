<?php

namespace App\Controllers\Lembaga;

use App\Controllers\BaseController;
use App\Models\LembagaModel;
use App\Models\PengaduanMahasiswaModel;

class Dashboard extends BaseController
{
    protected $lembagaModel;
    protected $pengaduanModel;

    public function __construct()
    {
        $this->lembagaModel = new LembagaModel();
        $this->pengaduanModel = new PengaduanMahasiswaModel();
    }

    /**
     * Lembaga Dashboard
     */
    public function index()
    {
        $lembagaId = session()->get('lembaga_id');
        $pengaduans = $this->pengaduanModel->getByLembaga($lembagaId);

        $stats = [
            'total' => count($pengaduans),
            'dikirim' => count(array_filter($pengaduans, fn($p) => $p['status'] === 'dikirim')),
            'diproses' => count(array_filter($pengaduans, fn($p) => $p['status'] === 'diproses')),
            'selesai' => count(array_filter($pengaduans, fn($p) => $p['status'] === 'selesai')),
        ];

        return view('lembaga/dashboard', [
            'title' => 'Dashboard - Lembaga',
            'pengaduans' => array_slice($pengaduans, 0, 5),
            'stats' => $stats,
        ]);
    }

    /**
     * Apakah lembaga ini ditunjuk sebagai penerima pengaduan umum
     */
    protected function canReceiveUmum(int $lembagaId): bool
    {
        $ids = (new \App\Models\SettingsModel())->getUmumRecipientIds();
        return in_array($lembagaId, $ids, true);
    }
    /**
     * Lembaga Reports
     */
    public function reports()
    {
        $lembagaId = (int) session()->get('lembaga_id');
        [$filter, $startDate, $endDate] = \App\Libraries\ReportService::resolveFilters(
            $this->request->getGet('filter') ?? 'all',
            $this->request->getGet('start_date'),
            $this->request->getGet('end_date')
        );

        $umumScope = $this->canReceiveUmum($lembagaId) ? $lembagaId : -1;
        $db = \Config\Database::connect();
        $dataMhs = \App\Libraries\ReportService::fetchMahasiswa($db, $filter, $startDate, $endDate, $lembagaId);
        $dataUmu = \App\Libraries\ReportService::fetchUmum($db, $filter, $startDate, $endDate, $umumScope);

        $mhsSummary = \App\Libraries\ReportService::summarize($dataMhs);
        $umuSummary = \App\Libraries\ReportService::summarize($dataUmu);

        $stats = [
            'total' => $mhsSummary['total'] + $umuSummary['total'],
            'dikirim' => $mhsSummary['dikirim'] + $umuSummary['dikirim'],
            'diproses' => $mhsSummary['diproses'] + $umuSummary['diproses'],
            'selesai' => $mhsSummary['selesai'] + $umuSummary['selesai'],
            'mhs' => $mhsSummary,
            'umu' => $umuSummary,
        ];

        return view('lembaga/reports', [
            'title' => 'Laporan - Lembaga',
            'pengaduans' => $dataMhs,
            'pengaduan_umum' => $dataUmu,
            'stats' => $stats,
            'filter' => $filter,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
    }

    /**
     * Export to Excel
     */
    public function exportExcel()
    {
        $lembagaId = (int) session()->get('lembaga_id');
        [$filter, $startDate, $endDate] = \App\Libraries\ReportService::resolveFilters(
            $this->request->getGet('filter') ?? 'all',
            $this->request->getGet('start_date'),
            $this->request->getGet('end_date')
        );

        $umumScope = $this->canReceiveUmum($lembagaId) ? $lembagaId : -1;
        $db = \Config\Database::connect();
        $dataMhs = \App\Libraries\ReportService::fetchMahasiswa($db, $filter, $startDate, $endDate, $lembagaId);
        $dataUmu = \App\Libraries\ReportService::fetchUmum($db, $filter, $startDate, $endDate, $umumScope);

        $lembaga = $this->lembagaModel->find($lembagaId);
        $lembagaNama = $lembaga['nama_lembaga'] ?? 'Lembaga';
        $period = $filter === 'all'
            ? 'Semua Periode'
            : ($startDate === $endDate ? $startDate : $startDate . ' s/d ' . $endDate);

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="laporan_pengaduan_' . strtolower(preg_replace('/[^a-z0-9]+/i', '_', $lembagaNama)) . '_' . date('Ymd') . '.xls"');
        echo \App\Libraries\ReportService::excelHtml('Laporan Pengaduan - ' . $lembagaNama, $dataMhs, $dataUmu, $period);
        exit;
    }

    /**
     * Export to PDF
     */
    public function exportPdf()
    {
        $lembagaId = (int) session()->get('lembaga_id');
        [$filter, $startDate, $endDate] = \App\Libraries\ReportService::resolveFilters(
            $this->request->getGet('filter') ?? 'all',
            $this->request->getGet('start_date'),
            $this->request->getGet('end_date')
        );

        $umumScope = $this->canReceiveUmum($lembagaId) ? $lembagaId : -1;
        $db = \Config\Database::connect();
        $dataMhs = \App\Libraries\ReportService::fetchMahasiswa($db, $filter, $startDate, $endDate, $lembagaId);
        $dataUmu = \App\Libraries\ReportService::fetchUmum($db, $filter, $startDate, $endDate, $umumScope);

        $lembaga = $this->lembagaModel->find($lembagaId);
        $lembagaNama = $lembaga['nama_lembaga'] ?? 'Lembaga';

        $html = \App\Libraries\ReportService::pdfHtml(
            'Laporan Pengaduan - ' . $lembagaNama,
            $dataMhs,
            $dataUmu,
            \App\Libraries\ReportService::summarize($dataMhs),
            \App\Libraries\ReportService::summarize($dataUmu),
            $startDate,
            $endDate,
            $lembagaNama
        );

        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '_', $lembagaNama));
        \App\Libraries\ReportService::streamPdf($html, 'laporan_pengaduan_' . $slug . '_' . date('Ymd') . '.pdf');
        exit;
    }
    /**
     * Lembaga profile page
     */
    public function profile()
    {
        $lembagaId = session()->get('lembaga_id');
        $lembaga = $this->lembagaModel->find($lembagaId);

        return view('lembaga/profile', [
            'title' => 'Edit Profil - Lembaga',
            'lembaga' => $lembaga,
        ]);
    }

    /**
     * Update lembaga profile
     */
    public function updateProfile()
    {
        $lembagaId = session()->get('lembaga_id');

        $rules = [
            'nama_lembaga' => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|max_length[100]|is_unique[lembaga.email,id,{$lembagaId}]",
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]';
            $rules['password_confirm'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_lembaga' => $this->request->getPost('nama_lembaga'),
            'email' => trim((string) $this->request->getPost('email')),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = $this->request->getPost('password');
        }

        if ($this->lembagaModel->update($lembagaId, $data)) {
            session()->set('lembaga_nama', $data['nama_lembaga']);

            return redirect()->to('/lembaga/profile')->with('success', 'Profil berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui profil.');
    }
}
