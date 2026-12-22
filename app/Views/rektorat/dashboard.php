<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Dashboard Rektorat', 'rolePrefix' => 'rektorat']) ?>

<?= $this->section('main') ?>
<div class="mb-8">
    <h2 class="text-2xl font-bold tracking-tight">Selamat Datang</h2>
    <p class="text-muted-foreground"><?= esc(session()->get('rektorat_nama')) ?></p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="rounded-xl border bg-card p-6 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-muted-foreground">Total Pengaduan</span>
            <div class="w-8 h-8 rounded-md bg-primary/10 flex items-center justify-center text-primary">
                <i class="fas fa-inbox text-xs"></i>
            </div>
        </div>
        <div class="text-2xl font-bold"><?= number_format($stats['total_mahasiswa'] + $stats['total_umum']) ?></div>
        <p class="text-[10px] text-muted-foreground mt-1 uppercase tracking-wider font-semibold">Semua Kategori</p>
    </div>
    
    <div class="rounded-xl border bg-card p-6 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-muted-foreground">Status Baru</span>
            <div class="w-8 h-8 rounded-md bg-amber-100 flex items-center justify-center text-amber-600">
                <i class="fas fa-clock text-xs"></i>
            </div>
        </div>
        <div class="text-2xl font-bold"><?= number_format($stats['mahasiswa_baru'] + $stats['umum_baru']) ?></div>
        <p class="text-[10px] text-muted-foreground mt-1 uppercase tracking-wider font-semibold">Belum Direspon</p>
    </div>
    
    <div class="rounded-xl border bg-card p-6 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-muted-foreground">Diproses</span>
            <div class="w-8 h-8 rounded-md bg-blue-100 flex items-center justify-center text-blue-600">
                <i class="fas fa-sync text-xs"></i>
            </div>
        </div>
        <div class="text-2xl font-bold"><?= number_format($stats['mahasiswa_diproses'] + $stats['umum_diproses']) ?></div>
        <p class="text-[10px] text-muted-foreground mt-1 uppercase tracking-wider font-semibold">Sedang Ditangani</p>
    </div>
    
    <div class="rounded-xl border bg-card p-6 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-muted-foreground">Selesai</span>
            <div class="w-8 h-8 rounded-md bg-emerald-100 flex items-center justify-center text-emerald-600">
                <i class="fas fa-check-circle text-xs"></i>
            </div>
        </div>
        <div class="text-2xl font-bold"><?= number_format($stats['mahasiswa_selesai'] + $stats['umum_selesai']) ?></div>
        <p class="text-[10px] text-muted-foreground mt-1 uppercase tracking-wider font-semibold">Tuntas Dikerjakan</p>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
        <div class="p-4 border-b bg-muted/20">
            <h3 class="font-bold flex items-center text-sm uppercase tracking-wider">
                <i class="fas fa-chart-pie text-primary mr-2"></i>
                Distribusi Status
            </h3>
        </div>
        <div class="p-4">
            <div id="rektoratStatusChart"></div>
        </div>
    </div>
    
    <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
        <div class="p-4 border-b bg-muted/20">
            <h3 class="font-bold flex items-center text-sm uppercase tracking-wider">
                <i class="fas fa-chart-bar text-primary mr-2"></i>
                Ringkasan Kategori
            </h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between p-4 bg-muted/30 rounded-lg border">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-emerald-500/10 rounded-full flex items-center justify-center text-emerald-600">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm">Mahasiswa</p>
                        <p class="text-xs text-muted-foreground">Internal Kampus</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xl font-bold"><?= number_format($stats['total_mahasiswa']) ?></p>
                </div>
            </div>
            <div class="flex items-center justify-between p-4 bg-muted/30 rounded-lg border">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-purple-500/10 rounded-full flex items-center justify-center text-purple-600">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm">Umum</p>
                        <p class="text-xs text-muted-foreground">Masyarakat Luar</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xl font-bold"><?= number_format($stats['total_umum']) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Tables Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
        <div class="p-4 border-b bg-muted/20 flex items-center justify-between">
            <h3 class="font-bold text-sm uppercase tracking-wider">Mahasiswa Terkini</h3>
            <a href="<?= base_url('rektorat/pengaduan?type=mahasiswa') ?>" class="text-[10px] font-bold text-primary uppercase hover:underline">Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <tbody class="divide-y">
                    <?php if (empty($recent_pengaduan_mahasiswa)): ?>
                    <tr><td class="p-8 text-center text-muted-foreground">Tidak ada data</td></tr>
                    <?php else: ?>
                    <?php foreach ($recent_pengaduan_mahasiswa as $p): ?>
                    <tr class="hover:bg-muted/30">
                        <td class="p-3">
                            <div class="font-bold"><?= esc($p['nama_lengkap']) ?></div>
                            <div class="text-[10px] text-muted-foreground"><?= date('d M Y', strtotime($p['tanggal_pengaduan'])) ?></div>
                        </td>
                        <td class="p-3 text-right">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase 
                                <?= $p['status'] === 'dikirim' ? 'bg-amber-100 text-amber-700' : ($p['status'] === 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') ?>">
                                <?= $p['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-xl border bg-card shadow-sm overflow-hidden">
        <div class="p-4 border-b bg-muted/20 flex items-center justify-between">
            <h3 class="font-bold text-sm uppercase tracking-wider">Umum Terkini</h3>
            <a href="<?= base_url('rektorat/pengaduan?type=umum') ?>" class="text-[10px] font-bold text-primary uppercase hover:underline">Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <tbody class="divide-y">
                    <?php if (empty($recent_pengaduan_umum)): ?>
                    <tr><td class="p-8 text-center text-muted-foreground">Tidak ada data</td></tr>
                    <?php else: ?>
                    <?php foreach ($recent_pengaduan_umum as $p): ?>
                    <tr class="hover:bg-muted/30">
                        <td class="p-3">
                            <div class="font-bold"><?= esc($p['nama_pengirim']) ?></div>
                            <div class="text-[10px] text-muted-foreground"><?= date('d M Y', strtotime($p['tanggal_pengaduan'])) ?></div>
                        </td>
                        <td class="p-3 text-right">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase 
                                <?= $p['status'] === 'dikirim' ? 'bg-amber-100 text-amber-700' : ($p['status'] === 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') ?>">
                                <?= $p['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ApexCharts Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Chart
    const statusOptions = {
        series: [
            <?= $stats['mahasiswa_baru'] + $stats['umum_baru'] ?>, 
            <?= $stats['mahasiswa_diproses'] + $stats['umum_diproses'] ?>, 
            <?= $stats['mahasiswa_selesai'] + $stats['umum_selesai'] ?>
        ],
        chart: {
            type: 'donut',
            height: 280,
            fontFamily: 'inherit'
        },
        labels: ['Baru', 'Diproses', 'Selesai'],
        colors: ['#f59e0b', '#3b82f6', '#10b981'],
        legend: {
            position: 'bottom'
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                            }
                        }
                    }
                }
            }
        }
    };
    new ApexCharts(document.querySelector("#rektoratStatusChart"), statusOptions).render();
});
</script>
<?= $this->endSection() ?>