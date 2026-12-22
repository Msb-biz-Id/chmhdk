<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Dashboard', 'rolePrefix' => 'mahasiswa']) ?>





<?= $this->section('main') ?>
<!-- Welcome -->
<div class="rounded-xl border bg-card p-6 mb-6 shadow-sm">
    <h2 class="text-xl font-semibold mb-2">Selamat Datang, <?= esc(session()->get('mahasiswa_nama')) ?>!</h2>
    <p class="text-muted-foreground">NIM: <?= esc(session()->get('mahasiswa_nim')) ?> | Prodi: <?= esc(session()->get('mahasiswa_prodi')) ?></p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="rounded-xl border bg-card p-5 shadow-sm">
        <div class="flex items-center">
            <div class="p-2.5 bg-blue-100 rounded-full">
                <i class="fas fa-clipboard-list text-blue-600"></i>
            </div>
            <div class="ml-3">
                <p class="text-xs text-muted-foreground">Total</p>
                <p class="text-xl font-bold"><?= $stats['total'] ?></p>
            </div>
        </div>
    </div>
    <div class="rounded-xl border bg-card p-5 shadow-sm">
        <div class="flex items-center">
            <div class="p-2.5 bg-yellow-100 rounded-full">
                <i class="fas fa-paper-plane text-yellow-600"></i>
            </div>
            <div class="ml-3">
                <p class="text-xs text-muted-foreground">Dikirim</p>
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
                <p class="text-xs text-muted-foreground">Diproses</p>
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

<!-- Chart & Quick Action -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Status Chart -->
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-4 border-b">
            <h3 class="font-semibold flex items-center">
                <i class="fas fa-chart-pie text-primary mr-2"></i>
                Status Pengaduan Anda
            </h3>
        </div>
        <div class="p-4">
            <div id="mahasiswaStatusChart"></div>
        </div>
    </div>
    
    <!-- Quick Action -->
    <div class="rounded-xl border bg-card p-6 shadow-sm flex flex-col justify-center">
        <div class="text-center">
            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-bullhorn text-primary text-2xl"></i>
            </div>
            <h3 class="font-semibold text-lg mb-2">Buat Pengaduan Baru</h3>
            <p class="text-sm text-muted-foreground mb-6">Sampaikan aspirasi, kritik, atau saran Anda kepada lembaga terkait</p>
            <a href="<?= base_url('mahasiswa/pengaduan/create') ?>" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90 transition-colors">
                <i class="fas fa-plus mr-2"></i>Buat Pengaduan
            </a>
        </div>
    </div>
</div>

<!-- Recent Pengaduan -->
<div class="rounded-xl border bg-card shadow-sm">
    <div class="p-4 border-b flex items-center justify-between">
        <h3 class="font-semibold">Pengaduan Terbaru</h3>
        <a href="<?= base_url('mahasiswa/pengaduan') ?>" class="text-sm text-primary hover:underline">Lihat Semua</a>
    </div>
    <div class="p-4">
        <?php if (empty($pengaduans)): ?>
            <p class="text-muted-foreground text-center py-8">Anda belum membuat pengaduan.</p>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($pengaduans as $p): ?>
                <a href="<?= base_url('mahasiswa/pengaduan/' . $p['id']) ?>" class="flex items-center justify-between p-4 rounded-lg border hover:bg-accent/50 transition-colors">
                    <div class="flex-1 min-w-0 mr-4">
                        <p class="font-medium text-sm truncate"><?= esc(substr(strip_tags($p['isi_pengaduan']), 0, 60)) ?>...</p>
                        <p class="text-xs text-muted-foreground mt-1">
                            <?= esc($p['target_lembaga_nama'] ?? 'Tidak ada target') ?> • <?= date('d M Y', strtotime($p['tanggal_pengaduan'])) ?>
                        </p>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    var options = {
        series: [<?= $stats['dikirim'] ?>, <?= $stats['diproses'] ?>, <?= $stats['selesai'] ?>],
        chart: {
            type: 'donut',
            height: 250,
            fontFamily: 'Inter, sans-serif',
        },
        labels: ['Dikirim', 'Diproses', 'Selesai'],
        colors: ['#f59e0b', '#3b82f6', '#22c55e'],
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '14px'
                        }
                    }
                }
            }
        },
        legend: { position: 'bottom' },
        responsive: [{
            breakpoint: 480,
            options: { chart: { height: 220 } }
        }]
    };
    
    if (<?= $stats['total'] ?> > 0) {
        new ApexCharts(document.querySelector("#mahasiswaStatusChart"), options).render();
    } else {
        document.querySelector("#mahasiswaStatusChart").innerHTML = '<p class="text-center text-muted-foreground py-8">Belum ada data untuk ditampilkan</p>';
    }
});
</script>
<?= $this->endSection() ?>
