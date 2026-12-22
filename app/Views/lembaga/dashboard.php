<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Dashboard', 'rolePrefix' => 'lembaga']) ?>

<?= $this->section('main') ?>
<!-- Welcome -->
<div class="rounded-xl border bg-card p-6 mb-6 shadow-sm">
    <h2 class="text-xl font-semibold mb-2">Selamat Datang!</h2>
    <p class="text-muted-foreground"><?= esc(session()->get('lembaga_nama')) ?></p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="rounded-xl border bg-card p-5 shadow-sm">
        <div class="flex items-center">
            <div class="p-2.5 bg-blue-100 rounded-full">
                <i class="fas fa-inbox text-blue-600"></i>
            </div>
            <div class="ml-3">
                <p class="text-xs text-muted-foreground">Total Masuk</p>
                <p class="text-xl font-bold"><?= $stats['total'] ?></p>
            </div>
        </div>
    </div>
    <div class="rounded-xl border bg-card p-5 shadow-sm">
        <div class="flex items-center">
            <div class="p-2.5 bg-yellow-100 rounded-full">
                <i class="fas fa-clock text-yellow-600"></i>
            </div>
            <div class="ml-3">
                <p class="text-xs text-muted-foreground">Belum Ditanggapi</p>
                <p class="text-xl font-bold"><?= $stats['dikirim'] ?></p>
            </div>
        </div>
    </div>
    <div class="rounded-xl border bg-card p-5 shadow-sm">
        <div class="flex items-center">
            <div class="p-2.5 bg-blue-100 rounded-full">
                <i class="fas fa-sync text-blue-600"></i>
            </div>
            <div class="ml-3">
                <p class="text-xs text-muted-foreground">Sedang Diproses</p>
                <p class="text-xl font-bold"><?= $stats['diproses'] ?></p>
            </div>
        </div>
    </div>
    <div class="rounded-xl border bg-card p-5 shadow-sm">
        <div class="flex items-center">
            <div class="p-2.5 bg-green-100 rounded-full">
                <i class="fas fa-check-circle text-green-600"></i>
            </div>
            <div class="ml-3">
                <p class="text-xs text-muted-foreground">Selesai</p>
                <p class="text-xl font-bold"><?= $stats['selesai'] ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Chart & Notification -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Status Chart -->
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-4 border-b">
            <h3 class="font-semibold flex items-center">
                <i class="fas fa-chart-pie text-primary mr-2"></i>
                Distribusi Status Pengaduan
            </h3>
        </div>
        <div class="p-4">
            <div id="lembagaStatusChart"></div>
        </div>
    </div>
    
    <!-- Pending Alert -->
    <?php if ($stats['dikirim'] > 0): ?>
    <div class="rounded-xl border-2 border-yellow-300 bg-yellow-50 p-6 shadow-sm flex flex-col justify-center">
        <div class="text-center">
            <div class="w-16 h-16 bg-yellow-200 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-lg text-yellow-800 mb-2"><?= $stats['dikirim'] ?> Pengaduan Menunggu</h3>
            <p class="text-sm text-yellow-700 mb-6">Ada pengaduan baru yang perlu ditanggapi</p>
            <a href="<?= base_url('lembaga/pengaduan?status=dikirim') ?>" class="inline-flex items-center justify-center rounded-md bg-yellow-500 text-white h-10 px-6 text-sm font-medium shadow hover:bg-yellow-600 transition-colors">
                <i class="fas fa-reply mr-2"></i>Tanggapi Sekarang
            </a>
        </div>
    </div>
    <?php else: ?>
    <div class="rounded-xl border-2 border-green-300 bg-green-50 p-6 shadow-sm flex flex-col justify-center">
        <div class="text-center">
            <div class="w-16 h-16 bg-green-200 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
            <h3 class="font-semibold text-lg text-green-800 mb-2">Semua Tertangani!</h3>
            <p class="text-sm text-green-700">Tidak ada pengaduan yang menunggu tanggapan</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Recent Pengaduan -->
<div class="rounded-xl border bg-card shadow-sm">
    <div class="p-4 border-b flex items-center justify-between">
        <h3 class="font-semibold">Pengaduan Terbaru</h3>
        <a href="<?= base_url('lembaga/pengaduan') ?>" class="text-sm text-primary hover:underline">Lihat Semua</a>
    </div>
    <div class="p-4">
        <?php if (empty($pengaduans)): ?>
            <p class="text-muted-foreground text-center py-8">Belum ada pengaduan yang ditujukan ke lembaga Anda.</p>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($pengaduans as $p): ?>
                <a href="<?= base_url('lembaga/pengaduan/' . $p['id']) ?>" class="flex items-center justify-between p-4 rounded-lg border hover:bg-accent/50 transition-colors">
                    <div class="flex-1 min-w-0 mr-4">
                        <div class="flex items-center gap-2 mb-1">
                            <p class="font-medium text-sm"><?= esc($p['nama_lengkap']) ?></p>
                            <span class="text-xs text-muted-foreground">(<?= esc($p['nim']) ?>)</span>
                        </div>
                        <p class="text-sm text-muted-foreground truncate"><?= esc(substr(strip_tags($p['isi_pengaduan']), 0, 60)) ?>...</p>
                        <p class="text-xs text-muted-foreground mt-1"><?= date('d M Y H:i', strtotime($p['tanggal_pengaduan'])) ?></p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium flex-shrink-0 <?= $p['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($p['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
                        <?= ucfirst($p['status']) ?>
                    </span>
                </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var options = {
        series: [<?= $stats['dikirim'] ?>, <?= $stats['diproses'] ?>, <?= $stats['selesai'] ?>],
        chart: {
            type: 'donut',
            height: 250,
            fontFamily: 'Inter, sans-serif',
        },
        labels: ['Menunggu', 'Diproses', 'Selesai'],
        colors: ['#f59e0b', '#3b82f6', '#22c55e'],
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: { show: true, label: 'Total' }
                    }
                }
            }
        },
        legend: { position: 'bottom' }
    };
    
    if (<?= $stats['total'] ?> > 0) {
        new ApexCharts(document.querySelector("#lembagaStatusChart"), options).render();
    } else {
        document.querySelector("#lembagaStatusChart").innerHTML = '<p class="text-center text-muted-foreground py-8">Belum ada data</p>';
    }
});
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>
