<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Laporan Pengaduan', 'rolePrefix' => 'admin']) ?>

<?= $this->section('main') ?>
<?php
$statsMhs = $stats_mhs ?? ['total' => 0, 'dikirim' => 0, 'diproses' => 0, 'selesai' => 0];
$statsUmu = $stats_umu ?? ['total' => 0, 'dikirim' => 0, 'diproses' => 0, 'selesai' => 0];
$statusBadge = function (string $status): string {
    return match ($status) {
        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
        default => 'bg-amber-50 text-amber-700 border-amber-200',
    };
};
?>
<?= view('reports/partials/toolbar', [
    'action' => 'admin/reports',
    'exportBase' => 'admin/reports',
    'filter' => $filter,
    'start_date' => $start_date,
    'end_date' => $end_date,
    'lembagas' => $lembagas,
    'current_lembaga' => $current_lembaga ?? null,
]) ?>

<!-- Stats Cards -->
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 mb-6">
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-muted-foreground">Total Pengaduan</p>
            <i class="fas fa-inbox text-sm text-muted-foreground"></i>
        </div>
        <p class="mt-2 text-3xl font-semibold tracking-tight"><?= number_format($statsMhs['total'] + $statsUmu['total']) ?></p>
        <p class="mt-1 text-xs text-muted-foreground">Mahasiswa <?= $statsMhs['total'] ?> &middot; Umum <?= $statsUmu['total'] ?></p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-muted-foreground">Dikirim</p>
            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
        </div>
        <p class="mt-2 text-3xl font-semibold tracking-tight"><?= number_format($statsMhs['dikirim'] + $statsUmu['dikirim']) ?></p>
        <p class="mt-1 text-xs text-muted-foreground">Menunggu tanggapan</p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-muted-foreground">Diproses</p>
            <span class="h-2 w-2 rounded-full bg-blue-500"></span>
        </div>
        <p class="mt-2 text-3xl font-semibold tracking-tight"><?= number_format($statsMhs['diproses'] + $statsUmu['diproses']) ?></p>
        <p class="mt-1 text-xs text-muted-foreground">Sedang ditangani</p>
    </div>
    <div class="card p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-muted-foreground">Selesai</p>
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
        </div>
        <p class="mt-2 text-3xl font-semibold tracking-tight"><?= number_format($statsMhs['selesai'] + $statsUmu['selesai']) ?></p>
        <p class="mt-1 text-xs text-muted-foreground">Sudah ditutup</p>
    </div>
</div>

<!-- Stats per Lembaga -->
<div class="card mb-6">
    <div class="flex items-center justify-between border-b px-5 py-4">
        <div>
            <h3 class="text-sm font-semibold">Statistik per Lembaga</h3>
            <p class="text-xs text-muted-foreground mt-0.5">Berdasarkan pengaduan mahasiswa</p>
        </div>
        <span class="badge bg-muted text-muted-foreground"><?= count($stats_by_lembaga) ?> lembaga</span>
    </div>
    <div class="table-wrap">
        <table class="tbl">
            <thead class="bg-muted/40">
                <tr>
                    <th>Lembaga</th>
                    <th class="text-center">Total</th>
                    <th class="text-center">Dikirim</th>
                    <th class="text-center">Diproses</th>
                    <th class="text-center">Selesai</th>
                    <th class="w-16"></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($stats_by_lembaga)): ?>
                <tr><td colspan="6" class="py-10 text-center text-muted-foreground">Tidak ada data lembaga.</td></tr>
                <?php endif; ?>
                <?php foreach ($stats_by_lembaga as $sl): ?>
                <?php
                $detailQuery = http_build_query(array_filter([
                    'filter' => $filter,
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                    'lembaga_id' => $sl['lembaga']['id'],
                ], fn ($v) => $v !== null && $v !== '' && $filter !== 'all'));
                $href = $detailQuery !== '' ? base_url('admin/reports') . '?' . $detailQuery : base_url('admin/reports') . '?filter=all&lembaga_id=' . (int) $sl['lembaga']['id'];
                ?>
                <tr>
                    <td class="font-medium"><?= esc($sl['lembaga']['nama_lembaga']) ?></td>
                    <td class="text-center font-semibold"><?= (int) $sl['total'] ?></td>
                    <td class="text-center text-amber-600"><?= (int) ($sl['dikirim'] ?? 0) ?></td>
                    <td class="text-center text-blue-600"><?= (int) $sl['diproses'] ?></td>
                    <td class="text-center text-emerald-600"><?= (int) $sl['selesai'] ?></td>
                    <td class="text-right">
                        <a href="<?= esc($href, 'attr') ?>" class="btn btn-ghost btn-icon" title="Lihat detail laporan <?= esc($sl['lembaga']['nama_lembaga'], 'attr') ?>">
                            <i class="fas fa-arrow-up-right-from-square text-xs"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Lists -->
<div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b px-5 py-4">
            <div>
                <h3 class="text-sm font-semibold">Pengaduan Mahasiswa</h3>
                <p class="text-xs text-muted-foreground mt-0.5"><?= count($pengaduan_mahasiswa) ?> data pada periode ini</p>
            </div>
        </div>
        <div class="max-h-[420px] overflow-auto">
            <table class="tbl">
                <thead class="sticky top-0 z-10 bg-background">
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th class="hidden md:table-cell">Lembaga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pengaduan_mahasiswa)): ?>
                    <tr><td colspan="4" class="py-10 text-center text-muted-foreground">Tidak ada data</td></tr>
                    <?php endif; ?>
                    <?php foreach ($pengaduan_mahasiswa as $p): ?>
                    <tr>
                        <td class="font-mono text-xs"><?= esc($p['nim'] ?? '-') ?></td>
                        <td class="font-medium"><?= esc($p['nama_lengkap'] ?? '-') ?></td>
                        <td class="hidden text-muted-foreground md:table-cell"><?= esc($p['nama_lembaga'] ?? '-') ?></td>
                        <td><span class="badge <?= $statusBadge($p['status'] ?? '') ?>"><?= ucfirst($p['status'] ?? '-') ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b px-5 py-4">
            <div>
                <h3 class="text-sm font-semibold">Pengaduan Umum</h3>
                <p class="text-xs text-muted-foreground mt-0.5"><?= count($pengaduan_umum) ?> data pada periode ini</p>
            </div>
        </div>
        <div class="max-h-[420px] overflow-auto">
            <table class="tbl">
                <thead class="sticky top-0 z-10 bg-background">
                    <tr>
                        <th>Nama</th>
                        <th class="hidden md:table-cell">Lembaga</th>
                        <th class="hidden lg:table-cell">Email</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pengaduan_umum)): ?>
                    <tr><td colspan="4" class="py-10 text-center text-muted-foreground">Tidak ada data</td></tr>
                    <?php endif; ?>
                    <?php foreach ($pengaduan_umum as $p): ?>
                    <tr>
                        <td class="font-medium"><?= esc($p['nama_pengirim'] ?? '-') ?></td>
                        <td class="hidden text-muted-foreground md:table-cell"><?= esc($p['target_lembaga_nama'] ?? '-') ?></td>
                        <td class="hidden text-muted-foreground lg:table-cell"><?= esc($p['email'] ?? '-') ?></td>
                        <td><span class="badge <?= $statusBadge($p['status'] ?? '') ?>"><?= ucfirst($p['status'] ?? '-') ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
