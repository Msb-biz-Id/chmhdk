<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Laporan Pengaduan', 'rolePrefix' => 'lembaga']) ?>

<?= $this->section('main') ?>
<?php
$pengaduanUmum = $pengaduan_umum ?? [];
$statusBadge = function (string $status): string {
    return match ($status) {
        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
        default => 'bg-amber-50 text-amber-700 border-amber-200',
    };
};
$badge = function (string $status): string {
    return match ($status) {
        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
        default => 'bg-amber-50 text-amber-700 border-amber-200',
    };
};
?>
<?= view('reports/partials/toolbar', [
    'action' => 'lembaga/reports',
    'exportBase' => 'lembaga/reports',
    'filter' => $filter,
    'start_date' => $start_date,
    'end_date' => $end_date,
]) ?>

<!-- Stats Cards -->
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 mb-6">
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-muted-foreground">Total Pengaduan</p>
            <i class="fas fa-inbox text-sm text-muted-foreground"></i>
        </div>
        <p class="mt-2 text-3xl font-semibold tracking-tight"><?= number_format($stats['total']) ?></p>
        <p class="mt-1 text-xs text-muted-foreground">Mahasiswa <?= $stats['mhs']['total'] ?? count($pengaduans) ?> &middot; Umum <?= count($pengaduanUmum) ?></p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-muted-foreground">Dikirim</p>
            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
        </div>
        <p class="mt-2 text-3xl font-semibold tracking-tight"><?= number_format($stats['dikirim']) ?></p>
        <p class="mt-1 text-xs text-muted-foreground">Menunggu tanggapan</p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-muted-foreground">Diproses</p>
            <span class="h-2 w-2 rounded-full bg-blue-500"></span>
        </div>
        <p class="mt-2 text-3xl font-semibold tracking-tight"><?= number_format($stats['diproses']) ?></p>
        <p class="mt-1 text-xs text-muted-foreground">Sedang ditangani</p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-muted-foreground">Selesai</p>
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
        </div>
        <p class="mt-2 text-3xl font-semibold tracking-tight"><?= number_format($stats['selesai']) ?></p>
        <p class="mt-1 text-xs text-muted-foreground">Sudah ditutup</p>
    </div>
</div>

<!-- List Mahasiswa -->
<div class="card mb-6 overflow-hidden">
    <div class="flex items-center justify-between border-b px-5 py-4">
        <div>
            <h3 class="text-sm font-semibold">Pengaduan Mahasiswa</h3>
            <p class="text-xs text-muted-foreground mt-0.5"><?= count($pengaduans) ?> data pada periode ini</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="tbl">
            <thead class="bg-muted/40">
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Isi Pengaduan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pengaduans)): ?>
                <tr><td colspan="5" class="py-10 text-center text-muted-foreground">Tidak ada data pengaduan</td></tr>
                <?php endif; ?>
                <?php foreach ($pengaduans as $p): ?>
                <tr>
                    <td class="font-mono text-xs"><?= esc($p['nim'] ?? '-') ?></td>
                    <td class="font-medium"><?= esc($p['nama_lengkap'] ?? '-') ?></td>
                    <td class="max-w-xs truncate text-muted-foreground"><?= esc(substr(strip_tags((string) $p['isi_pengaduan']), 0, 80)) ?></td>
                    <td><span class="badge <?= $statusBadge($p['status'] ?? '') ?>"><?= ucfirst($p['status'] ?? '-') ?></span></td>
                    <td class="whitespace-nowrap text-xs text-muted-foreground"><?= date('d M Y', strtotime($p['tanggal_pengaduan'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- List Umum -->
<?php if (!empty($pengaduanUmum)): ?>
<div class="card overflow-hidden">
    <div class="flex items-center justify-between border-b px-5 py-4">
        <div>
            <h3 class="text-sm font-semibold">Pengaduan Umum</h3>
            <p class="text-xs text-muted-foreground mt-0.5"><?= count($pengaduanUmum) ?> data pada periode ini</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="tbl">
            <thead class="bg-muted/40">
                <tr>
                    <th>Nama Pengirim</th>
                    <th class="hidden md:table-cell">Email</th>
                    <th>Isi Pengaduan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pengaduanUmum as $p): ?>
                <tr>
                    <td class="font-medium"><?= esc($p['nama_pengirim'] ?? '-') ?></td>
                    <td class="hidden text-muted-foreground md:table-cell"><?= esc($p['email'] ?? '-') ?></td>
                    <td class="max-w-xs truncate text-muted-foreground"><?= esc(substr(strip_tags((string) $p['isi_pengaduan']), 0, 80)) ?></td>
                    <td><span class="badge <?= $statusBadge($p['status'] ?? '') ?>"><?= ucfirst($p['status'] ?? '-') ?></span></td>
                    <td class="whitespace-nowrap text-xs text-muted-foreground"><?= date('d M Y', strtotime($p['tanggal_pengaduan'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
