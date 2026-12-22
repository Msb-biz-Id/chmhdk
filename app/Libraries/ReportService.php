<?php

namespace App\Libraries;

class ReportService
{
    public static function resolveFilters(?string $filter, ?string $startDate, ?string $endDate): array
    {
        $filter = $filter ?: 'all';
        $today = date('Y-m-d');

        switch ($filter) {
            case 'daily':
                $startDate = $today;
                $endDate = $today;
                break;
            case 'weekly':
                $startDate = $startDate ?: date('Y-m-d', strtotime('-7 days'));
                $endDate = $endDate ?: $today;
                break;
            case 'monthly':
                $startDate = $startDate ?: date('Y-m-d', strtotime('-30 days'));
                $endDate = $endDate ?: $today;
                break;
            case 'range':
                $startDate = $startDate ?: date('Y-m-d', strtotime('-30 days'));
                $endDate = $endDate ?: $today;
                break;
            case 'all':
                $startDate = null;
                $endDate = null;
                break;
            default:
                $filter = 'all';
                $startDate = null;
                $endDate = null;
        }

        return [$filter, $startDate, $endDate];
    }

    public static function fetchMahasiswa($db, string $filter, ?string $startDate, ?string $endDate, ?int $lembagaId = null): array
    {
        $builder = $db->table('pengaduan_mahasiswa')
            ->select('pengaduan_mahasiswa.*, mahasiswa.nim, mahasiswa.nama_lengkap, mahasiswa.prodi, lembaga.nama_lembaga')
            ->join('mahasiswa', 'mahasiswa.id = pengaduan_mahasiswa.mahasiswa_id', 'left')
            ->join('lembaga', 'lembaga.id = pengaduan_mahasiswa.target_lembaga_id', 'left');

        self::applyDateFilter($builder, 'pengaduan_mahasiswa.tanggal_pengaduan', $filter, $startDate, $endDate);

        if ($lembagaId !== null) {
            $builder->where('pengaduan_mahasiswa.target_lembaga_id', $lembagaId);
        }

        return $builder->orderBy('pengaduan_mahasiswa.tanggal_pengaduan', 'DESC')->get()->getResultArray();
    }

    public static function fetchUmum($db, string $filter, ?string $startDate, ?string $endDate, ?int $lembagaId = null): array
    {
        // Sentinel -1: lembaga not allowed to see pengaduan umum
        if ($lembagaId === -1) {
            return [];
        }

        $builder = $db->table('umum_pengaduan')
            ->select('umum_pengaduan.*, lembaga.nama_lembaga AS target_lembaga_nama')
            ->join('lembaga', 'lembaga.id = umum_pengaduan.target_lembaga_id', 'left');

        self::applyDateFilter($builder, 'umum_pengaduan.tanggal_pengaduan', $filter, $startDate, $endDate);

        if ($lembagaId !== null) {
            $builder->groupStart()
                ->where('umum_pengaduan.target_lembaga_id', $lembagaId)
                ->orWhere('umum_pengaduan.target_lembaga_id', null)
                ->groupEnd();
        }

        return $builder->orderBy('umum_pengaduan.tanggal_pengaduan', 'DESC')->get()->getResultArray();
    }

    protected static function applyDateFilter($builder, string $column, string $filter, ?string $startDate, ?string $endDate): void
    {
        if ($filter === 'all') {
            return;
        }

        if ($filter === 'daily') {
            $builder->where('DATE(' . $column . ')', date('Y-m-d'));
            return;
        }

        if ($startDate && $endDate) {
            $builder->where($column . ' >=', $startDate . ' 00:00:00');
            $builder->where($column . ' <=', $endDate . ' 23:59:59');
        }
    }

    public static function summarize(array $rows): array
    {
        return [
            'total' => count($rows),
            'dikirim' => count(array_filter($rows, fn ($r) => ($r['status'] ?? '') === 'dikirim')),
            'diproses' => count(array_filter($rows, fn ($r) => ($r['status'] ?? '') === 'diproses')),
            'selesai' => count(array_filter($rows, fn ($r) => ($r['status'] ?? '') === 'selesai')),
        ];
    }

    public static function statsByLembaga($db, array $lembagas, string $filter, ?string $startDate, ?string $endDate): array
    {
        $result = [];

        foreach ($lembagas as $lembaga) {
            $base = $db->table('pengaduan_mahasiswa')->where('target_lembaga_id', $lembaga['id']);
            self::applyDateFilter($base, 'tanggal_pengaduan', $filter, $startDate, $endDate);

            $result[] = [
                'lembaga' => $lembaga,
                'total' => (clone $base)->countAllResults(),
                'dikirim' => (clone $base)->where('status', 'dikirim')->countAllResults(),
                'diproses' => (clone $base)->where('status', 'diproses')->countAllResults(),
                'selesai' => (clone $base)->where('status', 'selesai')->countAllResults(),
            ];
        }

        return $result;
    }

    public static function excelHtml(string $title, array $dataMhs, array $dataUmu, ?string $subtitle = null): string
    {
        $period = $subtitle ?: 'Semua Periode';
        $out = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
        $out .= '<h2 style="font-family:Arial">' . esc($title) . '</h2>';
        $out .= '<p style="font-family:Arial;font-size:12px">' . esc($period) . '</p>';

        if ($dataMhs !== null) {
            $out .= '<h3 style="font-family:Arial">Pengaduan Mahasiswa (' . count($dataMhs) . ')</h3>';
            $out .= '<table border="1" style="border-collapse:collapse;font-family:Arial;font-size:11px">';
            $out .= '<tr style="background:#f4f4f5;font-weight:bold"><th>No</th><th>NIM</th><th>Nama</th><th>Prodi</th><th>Lembaga Tujuan</th><th>Isi Pengaduan</th><th>Status</th><th>Lampiran</th><th>Tanggal</th></tr>';
            $no = 1;
            foreach ($dataMhs as $row) {
                $out .= '<tr>'
                    . '<td>' . $no++ . '</td>'
                    . '<td>' . esc($row['nim'] ?? '-') . '</td>'
                    . '<td>' . esc($row['nama_lengkap'] ?? '-') . '</td>'
                    . '<td>' . esc($row['prodi'] ?? '-') . '</td>'
                    . '<td>' . esc($row['nama_lembaga'] ?? '-') . '</td>'
                    . '<td>' . esc(strip_tags((string) ($row['isi_pengaduan'] ?? '-'))) . '</td>'
                    . '<td>' . esc($row['status'] ?? '-') . '</td>'
                    . '<td>' . self::excelLink($row) . '</td>'
                    . '<td>' . esc($row['tanggal_pengaduan'] ?? '-') . '</td>'
                    . '</tr>';
            }
            if (!$dataMhs) {
                $out .= '<tr><td colspan="9">Tidak ada data</td></tr>';
            }
            $out .= '</table>';
        }

        if ($dataUmu !== null) {
            $out .= '<br><h3 style="font-family:Arial">Pengaduan Umum (' . count($dataUmu) . ')</h3>';
            $out .= '<table border="1" style="border-collapse:collapse;font-family:Arial;font-size:11px">';
            $out .= '<tr style="background:#f4f4f5;font-weight:bold"><th>No</th><th>Nama Pengirim</th><th>Email</th><th>No. Telp</th><th>Lembaga Tujuan</th><th>Isi Pengaduan</th><th>Status</th><th>Lampiran</th><th>Tanggal</th></tr>';
            $no = 1;
            foreach ($dataUmu as $row) {
                $out .= '<tr>'
                    . '<td>' . $no++ . '</td>'
                    . '<td>' . esc($row['nama_pengirim'] ?? '-') . '</td>'
                    . '<td>' . esc($row['email'] ?? '-') . '</td>'
                    . '<td>' . esc($row['no_telp'] ?? '-') . '</td>'
                    . '<td>' . esc($row['target_lembaga_nama'] ?? '-') . '</td>'
                    . '<td>' . esc(strip_tags((string) ($row['isi_pengaduan'] ?? '-'))) . '</td>'
                    . '<td>' . esc($row['status'] ?? '-') . '</td>'
                    . '<td>' . self::excelLink($row) . '</td>'
                    . '<td>' . esc($row['tanggal_pengaduan'] ?? '-') . '</td>'
                    . '</tr>';
            }
            if (!$dataUmu) {
                $out .= '<tr><td colspan="9">Tidak ada data</td></tr>';
            }
            $out .= '</table>';
        }

        $out .= '</body></html>';

        return $out;
    }

    protected static function excelLink(array $row): string
    {
        $files = \App\Libraries\UploadService::decode($row['lampiran'] ?? null);
        if (!$files) {
            return '-';
        }
        $links = [];
        foreach ($files as $file) {
            $links[] = '=HYPERLINK("' . base_url('uploads/' . rawurlencode($file)) . '","Buka")';
        }
        return implode(' ', $links);
    }

    public static function pdfHtml(string $title, array $dataMhs, array $dataUmu, array $statsMhs, array $statsUmu, ?string $startDate, ?string $endDate, ?string $lembagaNama = null): string
    {
        return view('reports/pdf', [
            'title' => $title,
            'dataMhs' => $dataMhs,
            'dataUmu' => $dataUmu,
            'statsMhs' => $statsMhs,
            'statsUmu' => $statsUmu,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'lembagaNama' => $lembagaNama,
        ]);
    }

    public static function streamPdf(string $html, string $filename): void
    {
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream($filename, ['Attachment' => true]);
    }

    /**
     * PDF satu laporan (A4) berisi detail pengaduan, percakapan, dan riwayat status.
     */
    public static function singlePdfHtml(array $pengaduan, array $tanggapans, array $history, string $type, string $roleLabel = 'Sistem'): string
    {
        return view('reports/single_pdf', [
            'pengaduan' => $pengaduan,
            'tanggapans' => $tanggapans,
            'history' => $history,
            'type' => $type,
            'roleLabel' => $roleLabel,
        ]);
    }

    public static function streamSinglePdf(string $html, string $filename): void
    {
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($filename, ['Attachment' => true]);
    }
}