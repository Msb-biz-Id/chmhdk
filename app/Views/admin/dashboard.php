<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Dashboard', 'rolePrefix' => 'admin']) ?>



<?= $this->section('main') ?>
<!-- Stats Grid - Shadcn Style -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Pengaduan -->
    <div class="rounded-xl border bg-card text-card-foreground shadow-sm">
        <div class="flex flex-col space-y-1.5 p-6">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-muted-foreground">Total Pengaduan</span>
                <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-inbox text-blue-600 text-sm"></i>
                </div>
            </div>
        </div>
        <div class="p-6 pt-0">
            <div class="text-3xl font-bold"><?= number_format($stats['total_mahasiswa'] + $stats['total_umum']) ?></div>
            <p class="text-xs text-muted-foreground mt-1">Semua pengaduan</p>
        </div>
    </div>
    
    <!-- Hari Ini -->
    <div class="rounded-xl border bg-card text-card-foreground shadow-sm">
        <div class="flex flex-col space-y-1.5 p-6">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-muted-foreground">Hari Ini</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <i class="fas fa-calendar-day text-emerald-600 text-sm"></i>
                </div>
            </div>
        </div>
        <div class="p-6 pt-0">
            <div class="text-3xl font-bold"><?= number_format($stats['daily_total']) ?></div>
            <p class="text-xs text-muted-foreground mt-1">Pengaduan masuk</p>
        </div>
    </div>
    
    <!-- Minggu Ini -->
    <div class="rounded-xl border bg-card text-card-foreground shadow-sm">
        <div class="flex flex-col space-y-1.5 p-6">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-muted-foreground">Minggu Ini</span>
                <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                    <i class="fas fa-calendar-week text-purple-600 text-sm"></i>
                </div>
            </div>
        </div>
        <div class="p-6 pt-0">
            <div class="text-3xl font-bold"><?= number_format($stats['weekly_total']) ?></div>
            <p class="text-xs text-muted-foreground mt-1">Pengaduan masuk</p>
        </div>
    </div>
    
    <!-- Bulan Ini -->
    <div class="rounded-xl border bg-card text-card-foreground shadow-sm">
        <div class="flex flex-col space-y-1.5 p-6">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-muted-foreground">Bulan Ini</span>
                <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-orange-600 text-sm"></i>
                </div>
            </div>
        </div>
        <div class="p-6 pt-0">
            <div class="text-3xl font-bold"><?= number_format($stats['monthly_total']) ?></div>
            <p class="text-xs text-muted-foreground mt-1">Pengaduan masuk</p>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Status Distribution Chart -->
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="flex items-center gap-2 p-4 border-b">
            <i class="fas fa-chart-pie text-primary text-lg"></i>
            <h3 class="font-semibold">Distribusi Status</h3>
        </div>
        <div class="p-4">
            <div id="statusChart"></div>
        </div>
    </div>
    
    <!-- Comparison Chart -->
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="flex items-center gap-2 p-4 border-b">
            <i class="fas fa-chart-bar text-primary text-lg"></i>
            <h3 class="font-semibold">Perbandingan</h3>
        </div>
        <div class="p-4">
            <div id="comparisonChart"></div>
        </div>
    </div>
</div>

<!-- Recent Pengaduan -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Pengaduan Mahasiswa -->
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="flex items-center justify-between p-4 border-b">
            <div class="flex items-center gap-2">
                <i class="fas fa-user-graduate text-emerald-600 text-lg"></i>
                <h3 class="font-semibold">Pengaduan Mahasiswa</h3>
            </div>
            <a href="<?= base_url('admin/pengaduan') ?>" class="text-sm text-primary hover:underline">Lihat Semua</a>
        </div>
        <div class="p-4">
            <?php if (empty($recent_pengaduan_mahasiswa)): ?>
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <div class="w-12 h-12 rounded-full bg-muted flex items-center justify-center mb-3">
                        <i class="fas fa-inbox text-muted-foreground text-xl"></i>
                    </div>
                    <p class="text-sm text-muted-foreground">Belum ada pengaduan mahasiswa</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach (array_slice($recent_pengaduan_mahasiswa, 0, 5) as $p): ?>
                    <a href="<?= base_url('admin/pengaduan/' . $p['id']) ?>" class="flex items-start gap-3 p-3 rounded-lg hover:bg-secondary/50 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-primary text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <p class="font-medium text-sm truncate"><?= esc($p['nama_lengkap']) ?></p>
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium 
                                    <?= $p['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : 
                                        ($p['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
                                    <?= ucfirst($p['status']) ?>
                                </span>
                            </div>
                            <p class="text-xs text-muted-foreground"><?= esc($p['nim']) ?></p>
                            <p class="text-xs text-muted-foreground truncate mt-1"><?= esc(substr(strip_tags($p['isi_pengaduan']), 0, 40)) ?>...</p>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Recent Pengaduan Umum -->
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="flex items-center justify-between p-4 border-b">
            <div class="flex items-center gap-2">
                <i class="fas fa-users text-purple-600 text-lg"></i>
                <h3 class="font-semibold">Pengaduan Umum</h3>
            </div>
            <a href="<?= base_url('admin/pengaduan-umum') ?>" class="text-sm text-primary hover:underline">Lihat Semua</a>
        </div>
        <div class="p-4">
            <?php if (empty($recent_pengaduan_umum)): ?>
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <div class="w-12 h-12 rounded-full bg-muted flex items-center justify-center mb-3">
                        <i class="fas fa-inbox text-muted-foreground text-xl"></i>
                    </div>
                    <p class="text-sm text-muted-foreground">Belum ada pengaduan umum</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach (array_slice($recent_pengaduan_umum, 0, 5) as $p): ?>
                    <a href="<?= base_url('admin/pengaduan-umum/' . $p['id']) ?>" class="flex items-start gap-3 p-3 rounded-lg hover:bg-secondary/50 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user text-purple-600 text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <p class="font-medium text-sm truncate"><?= esc($p['nama_lengkap'] ?? $p['nama_pengirim']) ?></p>
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium 
                                    <?= $p['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : 
                                        ($p['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
                                    <?= esc(ucfirst($p['status'])) ?>
                                </span>
                            </div>
                            <p class="text-xs text-muted-foreground"><?= esc($p['email']) ?></p>
                            <p class="text-xs text-muted-foreground truncate mt-1"><?= esc(substr(strip_tags($p['isi_pengaduan']), 0, 40)) ?>...</p>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<!-- ApexCharts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Distribution Donut Chart
    var total = <?= $stats['total_mahasiswa'] + $stats['total_umum'] ?>;
    var baru = <?= $stats['mahasiswa_baru'] + $stats['umum_baru'] ?>;
    var diproses = <?= ($stats['mahasiswa_diproses'] ?? 0) + ($stats['umum_diproses'] ?? 0) ?>;
    var selesai = <?= ($stats['mahasiswa_selesai'] ?? 0) + ($stats['umum_selesai'] ?? 0) ?>;
    
    var statusOptions = {
        series: [baru, diproses, selesai],
        chart: {
            type: 'donut',
            height: 280,
            fontFamily: 'Inter, sans-serif',
        },
        labels: ['Dikirim', 'Diproses', 'Selesai'],
        colors: ['#f59e0b', '#3b82f6', '#22c55e'],
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '14px',
                            fontWeight: 600,
                            formatter: function(w) {
                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                            }
                        }
                    }
                }
            }
        },
        legend: {
            position: 'bottom'
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: { height: 250 },
                legend: { position: 'bottom' }
            }
        }]
    };
    new ApexCharts(document.querySelector("#statusChart"), statusOptions).render();

    // Comparison Bar Chart
    var comparisonOptions = {
        series: [{
            name: 'Pengaduan',
            data: [<?= $stats['total_mahasiswa'] ?>, <?= $stats['total_umum'] ?>]
        }],
        chart: {
            type: 'bar',
            height: 280,
            fontFamily: 'Inter, sans-serif',
            toolbar: { show: false }
        },
        plotOptions: {
            bar: {
                borderRadius: 6,
                horizontal: false,
                columnWidth: '50%',
                distributed: true
            }
        },
        dataLabels: {
            enabled: true,
            style: { fontSize: '14px', fontWeight: 600 }
        },
        xaxis: {
            categories: ['Mahasiswa', 'Umum'],
        },
        colors: ['#10b981', '#8b5cf6'],
        legend: { show: false }
    };
    new ApexCharts(document.querySelector("#comparisonChart"), comparisonOptions).render();
});
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>