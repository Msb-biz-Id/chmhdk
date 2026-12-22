<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengaduan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page { size: A4 portrait; margin: 14mm 13mm; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #18181b; line-height: 1.45; }

        .header { border-bottom: 2px solid #18181b; padding-bottom: 8px; margin-bottom: 12px; }
        .header .inst { font-size: 8px; letter-spacing: 1.2px; text-transform: uppercase; color: #71717a; }
        .header h1 { font-size: 15px; font-weight: 700; margin-top: 3px; }
        .header .meta { font-size: 8px; color: #52525b; margin-top: 3px; }

        .status-row { margin: 10px 0 12px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 3px; font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: .3px; }
        .badge-dikirim { background: #fef3c7; color: #92400e; }
        .badge-diproses { background: #dbeafe; color: #1e40af; }
        .badge-selesai { background: #dcfce7; color: #166534; }

        h2 { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; margin: 14px 0 5px; padding-bottom: 3px; border-bottom: 1px solid #d4d4d8; color: #3f3f46; }

        table.info { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        table.info td { padding: 4px 6px; border: 1px solid #e4e4e7; vertical-align: top; font-size: 9px; }
        table.info td.k { width: 130px; background: #fafafa; color: #52525b; font-weight: 600; }

        .content { border: 1px solid #e4e4e7; border-radius: 4px; padding: 10px; font-size: 9.5px; }
        .content p { margin-bottom: 4px; }

        table.conv { width: 100%; border-collapse: collapse; margin-top: 4px; }
        table.conv td { padding: 6px 8px; border: 1px solid #e4e4e7; vertical-align: top; font-size: 9px; }
        table.conv .who { display: block; font-weight: 700; font-size: 8px; color: #18181b; margin-bottom: 2px; }
        table.conv .when { display: block; font-size: 7.5px; color: #71717a; margin-bottom: 4px; }
        table.conv .body p { margin-bottom: 3px; }
        tr.lembaga td { background: #f8fafc; }

        .no-data { color: #a1a1aa; font-style: italic; font-size: 9px; padding: 6px 0; }

        .footer { margin-top: 16px; padding-top: 6px; border-top: 1px solid #e4e4e7; font-size: 7.5px; color: #71717a; }
        .footer .right { text-align: right; }
    </style>
</head>
<body>
<?php
$isUmum = $type === 'umum';
$nama = $isUmum
    ? ($pengaduan['nama_pengirim'] ?? '-')
    : ($pengaduan['nama_lengkap'] ?? '-');
$identitas = $isUmum
    ? ($pengaduan['email'] ?? '-')
    : ($pengaduan['nim'] ?? '-');
$status = $pengaduan['status'] ?? 'dikirim';
$badgeClass = $status === 'dikirim' ? 'badge-dikirim' : ($status === 'diproses' ? 'badge-diproses' : 'badge-selesai');
$lampiranFiles = \App\Libraries\UploadService::decode($pengaduan['lampiran'] ?? null);
?>
<div class="header">
    <div class="inst">Institut Teknologi dan Bisnis Tuban &middot; Sistem Pengaduan Online</div>
    <h1>Laporan Detail Pengaduan <?= $isUmum ? 'Umum' : 'Mahasiswa' ?></h1>
    <div class="meta">
        Dicetak: <?= date('d/m/Y H:i') ?> &middot; Oleh: <?= esc($roleLabel) ?>
    </div>
</div>

<div class="status-row">
    <span class="badge <?= $badgeClass ?>"><?= esc(strtoupper($status)) ?></span>
    <span style="font-size:8px;color:#71717a;margin-left:6px;">Tanggal Pengaduan: <?= esc($pengaduan['tanggal_pengaduan'] ?? '-') ?></span>
</div>

<h2>Identitas Pengadu</h2>
<table class="info">
    <tr>
        <td class="k">Nama</td>
        <td><?= esc($nama) ?></td>
        <td class="k"><?= $isUmum ? 'Email' : 'NIM' ?></td>
        <td><?= esc($identitas) ?></td>
    </tr>
    <?php if ($isUmum): ?>
    <tr>
        <td class="k">Nomor Telepon</td>
        <td><?= esc($pengaduan['no_telp'] ?? '-') ?></td>
        <td class="k">Lembaga Tujuan</td>
        <td><?= esc($pengaduan['target_lembaga_nama'] ?? '-') ?></td>
    </tr>
    <?php else: ?>
    <tr>
        <td class="k">Program Studi</td>
        <td><?= esc($pengaduan['prodi'] ?? '-') ?></td>
        <td class="k">Lembaga Tujuan</td>
        <td><?= esc($pengaduan['target_lembaga_nama'] ?? '-') ?></td>
    </tr>
    <?php endif; ?>
</table>

<h2>Isi Pengaduan</h2>
<div class="content">
    <?= $pengaduan['isi_pengaduan'] ?? '-' ?>
</div>
<?php if ($lampiranFiles): ?>
<p style="font-size:8px;color:#52525b;margin-top:4px;">Lampiran (<?= count($lampiranFiles) ?>): <?= esc(implode(', ', $lampiranFiles)) ?></p>
<?php endif; ?>

<h2>Percakapan &amp; Tanggapan (<?= count($tanggapans) ?>)</h2>
<?php if (!empty($tanggapans)): ?>
<table class="conv">
    <?php foreach ($tanggapans as $t): ?>
    <?php
    $role = $t['oleh_role'] ?? 'system';
    $label = match ($role) {
        'lembaga' => $t['nama_lembaga'] ?? 'Lembaga',
        'admin' => 'Admin',
        'rektorat' => 'Rektorat',
        'mahasiswa' => 'Mahasiswa',
        'umum' => $nama,
        default => 'Sistem',
    };
    ?>
    <tr class="<?= $role === 'lembaga' ? 'lembaga' : '' ?>">
        <td>
            <span class="who"><?= esc($label) ?> (<?= esc(ucfirst($role)) ?>)</span>
            <span class="when"><?= date('d M Y, H:i', strtotime($t['created_at'] ?? 'now')) ?></span>
            <div class="body"><?= $t['tanggapan'] ?? '-' ?></div>
            <?php $tFiles = \App\Libraries\UploadService::decode($t['lampiran'] ?? null); ?>
            <?php if ($tFiles): ?>
            <div style="font-size:7.5px;color:#52525b;margin-top:2px;">Lampiran: <?= esc(implode(', ', $tFiles)) ?></div>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
<div class="no-data">Belum ada tanggapan untuk pengaduan ini.</div>
<?php endif; ?>

<h2>Riwayat Status</h2>
<?php if (!empty($history)): ?>
<table class="conv">
    <?php foreach ($history as $h): ?>
    <tr>
        <td style="width:130px;">
            <span class="who"><?= esc(strtoupper($h['status_to'] ?? '-')) ?></span>
            <span class="when"><?= date('d.m.Y H:i', strtotime($h['created_at'] ?? 'now')) ?></span>
        </td>
        <td><?= esc($h['keterangan'] ?? '-') ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
<div class="no-data">Belum ada riwayat status.</div>
<?php endif; ?>

<div class="footer">
    <div class="right">
        Dokumen ini dihasilkan otomatis oleh Sistem Pengaduan Online ITB Tuban.<br>
        &copy; <?= date('Y') ?> Institut Teknologi dan Bisnis Tuban
    </div>
</div>
</body>
</html>
