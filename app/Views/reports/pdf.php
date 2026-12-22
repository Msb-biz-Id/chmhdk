<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Laporan Pengaduan') ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page { size: A4 landscape; margin: 12mm; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 9px; color: #18181b; }

        .header { display: table; width: 100%; border-bottom: 2px solid #18181b; padding-bottom: 8px; margin-bottom: 12px; }
        .header-left { display: table-cell; vertical-align: middle; }
        .header-left h1 { font-size: 15px; font-weight: 700; letter-spacing: -0.2px; }
        .header-left p { font-size: 9px; color: #52525b; margin-top: 2px; }
        .header-right { display: table-cell; vertical-align: middle; text-align: right; font-size: 8px; color: #52525b; }

        .cards { display: table; width: 100%; border-collapse: separate; border-spacing: 6px; margin: 0 -6px 8px; }
        .card { display: table-cell; width: 25%; border: 1px solid #d4d4d8; border-radius: 4px; padding: 6px 8px; }
        .card-label { font-size: 7px; text-transform: uppercase; letter-spacing: 0.6px; color: #71717a; }
        .card-value { font-size: 16px; font-weight: 700; margin-top: 1px; }
        .card-sub { font-size: 7px; color: #71717a; margin-top: 2px; }

        h2 { font-size: 11px; font-weight: 700; margin: 14px 0 6px; padding-left: 6px; border-left: 3px solid #18181b; }

        table { width: 100%; border-collapse: collapse; font-size: 8px; }
        th, td { border: 1px solid #d4d4d8; padding: 4px 5px; text-align: left; vertical-align: top; }
        th { background: #18181b; color: #fff; font-weight: 600; font-size: 7.5px; text-transform: uppercase; letter-spacing: 0.3px; }
        tr:nth-child(even) td { background: #fafafa; }
        .num { text-align: center; width: 22px; }
        .badge { display: inline-block; padding: 1px 5px; border-radius: 3px; font-size: 7px; font-weight: 700; text-transform: uppercase; }
        .badge-dikirim { background: #fef3c7; color: #92400e; }
        .badge-diproses { background: #dbeafe; color: #1e40af; }
        .badge-selesai { background: #dcfce7; color: #166534; }
        .no-data { text-align: center; padding: 14px; color: #a1a1aa; font-style: italic; border: 1px dashed #d4d4d8; border-radius: 4px; }
        .footer { margin-top: 12px; padding-top: 6px; border-top: 1px solid #d4d4d8; font-size: 7px; color: #71717a; text-align: right; }
    </style>
</head>
<body>
<?php
$total = ($statsMhs['total'] ?? 0) + ($statsUmu['total'] ?? 0);
$dikirim = ($statsMhs['dikirim'] ?? 0) + ($statsUmu['dikirim'] ?? 0);
$diproses = ($statsMhs['diproses'] ?? 0) + ($statsUmu['diproses'] ?? 0);
$selesai = ($statsMhs['selesai'] ?? 0) + ($statsUmu['selesai'] ?? 0);
$period = ($startDate && $endDate)
    ? ($startDate === $endDate ? $startDate : $startDate . ' s/d ' . $endDate)
    : 'Semua Periode';
$badgeClass = fn ($s) => $s === 'dikirim' ? 'badge-dikirim' : ($s === 'diproses' ? 'badge-diproses' : 'badge-selesai');
?>
<div class="header">
    <div class="header-left">
        <h1><?= esc($title ?? 'Laporan Pengaduan ITB Tuban') ?></h1>
        <p>Periode: <?= esc($period) ?></p>
    </div>
    <div class="header-right">
        Dicetak <?= date('d/m/Y H:i') ?><br>
        Institut Teknologi dan Bisnis Tuban
    </div>
</div>

<div class="cards">
    <div class="card">
        <div class="card-label">Total Pengaduan</div>
        <div class="card-value"><?= $total ?></div>
        <div class="card-sub">Mahasiswa <?= $statsMhs['total'] ?? 0 ?> &middot; Umum <?= $statsUmu['total'] ?? 0 ?></div>
    </div>
    <div class="card">
        <div class="card-label">Dikirim</div>
        <div class="card-value"><?= $dikirim ?></div>
        <div class="card-sub">Menunggu tanggapan</div>
    </div>
    <div class="card">
        <div class="card-label">Diproses</div>
        <div class="card-value"><?= $diproses ?></div>
        <div class="card-sub">Sedang ditangani</div>
    </div>
    <div class="card">
        <div class="card-label">Selesai</div>
        <div class="card-value"><?= $selesai ?></div>
        <div class="card-sub">Sudah ditutup</div>
    </div>
</div>

<h2>Pengaduan Mahasiswa (<?= count($dataMhs) ?>)</h2>
<?php if (!empty($dataMhs)): ?>
<table>
    <thead>
        <tr>
            <th class="num">No</th>
            <th style="width:60px">NIM</th>
            <th style="width:100px">Nama</th>
            <th style="width:75px">Prodi</th>
            <th style="width:100px">Lembaga</th>
            <th>Isi Pengaduan</th>
            <th style="width:55px">Status</th>
            <th style="width:50px">Bukti</th>
            <th style="width:85px">Tanggal</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($dataMhs as $row): ?>
        <tr>
            <td class="num"><?= $no++ ?></td>
            <td><?= esc($row['nim'] ?? '-') ?></td>
            <td><?= esc($row['nama_lengkap'] ?? '-') ?></td>
            <td><?= esc($row['prodi'] ?? '-') ?></td>
            <td><?= esc($row['nama_lembaga'] ?? '-') ?></td>
            <td><?= esc(strip_tags((string) ($row['isi_pengaduan'] ?? '-'))) ?></td>
            <td><span class="badge <?= $badgeClass($row['status'] ?? '') ?>"><?= esc($row['status'] ?? '-') ?></span></td>
            <td><?= !empty($row['lampiran']) ? 'Ada' : '-' ?></td>
            <td><?= esc($row['tanggal_pengaduan'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<div class="no-data">Tidak ada pengaduan mahasiswa pada periode ini</div>
<?php endif; ?>

<h2>Pengaduan Umum (<?= count($dataUmu) ?>)</h2>
<?php if (!empty($dataUmu)): ?>
<table>
    <thead>
        <tr>
            <th class="num">No</th>
            <th style="width:100px">Nama Pengirim</th>
            <th style="width:110px">Email</th>
            <th style="width:80px">No. Telp</th>
            <th style="width:100px">Lembaga</th>
            <th>Isi Pengaduan</th>
            <th style="width:55px">Status</th>
            <th style="width:50px">Bukti</th>
            <th style="width:85px">Tanggal</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($dataUmu as $row): ?>
        <tr>
            <td class="num"><?= $no++ ?></td>
            <td><?= esc($row['nama_pengirim'] ?? '-') ?></td>
            <td><?= esc($row['email'] ?? '-') ?></td>
            <td><?= esc($row['no_telp'] ?? '-') ?></td>
            <td><?= esc($row['target_lembaga_nama'] ?? '-') ?></td>
            <td><?= esc(strip_tags((string) ($row['isi_pengaduan'] ?? '-'))) ?></td>
            <td><span class="badge <?= $badgeClass($row['status'] ?? '') ?>"><?= esc($row['status'] ?? '-') ?></span></td>
            <td><?= !empty($row['lampiran']) ? 'Ada' : '-' ?></td>
            <td><?= esc($row['tanggal_pengaduan'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<div class="no-data">Tidak ada pengaduan umum pada periode ini</div>
<?php endif; ?>

<div class="footer">Sistem Pengaduan Online ITB Tuban &middot; Laporan dibuat otomatis</div>
</body>
</html>
