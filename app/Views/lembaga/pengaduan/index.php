<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Pengaduan Masuk', 'rolePrefix' => 'lembaga']) ?>

<?= $this->section('main') ?>
<?php $currentStatus = $currentStatus ?? ''; ?>
<?php $type = $type ?? 'mahasiswa'; ?>
<?php $pengaduanUmum = $pengaduanUmum ?? []; ?>

<!-- Type Tabs -->
<div class="flex flex-wrap gap-2 mb-4">
    <a href="<?= base_url('lembaga/pengaduan?type=mahasiswa' . ($currentStatus ? '&status=' . esc($currentStatus, 'url') : '')) ?>"
       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $type === 'mahasiswa' ? 'bg-primary text-primary-foreground' : 'bg-card border hover:bg-accent' ?>">
        <i class="fas fa-user-graduate mr-2"></i>Pengaduan Mahasiswa
    </a>
    <?php if (!empty($canReceiveUmum)): ?>
    <a href="<?= base_url('lembaga/pengaduan?type=umum' . ($currentStatus ? '&status=' . esc($currentStatus, 'url') : '')) ?>"
       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $type === 'umum' ? 'bg-primary text-primary-foreground' : 'bg-card border hover:bg-accent' ?>">
        <i class="fas fa-users mr-2"></i>Pengaduan Umum
    </a>
    <?php endif; ?>
</div>

<!-- Filters -->
<div class="flex flex-wrap gap-2 mb-6">
    <a href="<?= base_url('lembaga/pengaduan?type=' . esc($type, 'url')) ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= empty($currentStatus) ? 'bg-primary text-primary-foreground' : 'bg-muted hover:bg-accent' ?>">Semua</a>
    <a href="?type=<?= esc($type, 'url') ?>&status=dikirim" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentStatus === 'dikirim' ? 'bg-yellow-500 text-white' : 'bg-yellow-100 text-yellow-800 hover:bg-yellow-200' ?>">Perlu Ditanggapi</a>
    <a href="?type=<?= esc($type, 'url') ?>&status=diproses" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentStatus === 'diproses' ? 'bg-blue-500 text-white' : 'bg-blue-100 text-blue-800 hover:bg-blue-200' ?>">Diproses</a>
    <a href="?type=<?= esc($type, 'url') ?>&status=selesai" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentStatus === 'selesai' ? 'bg-green-500 text-white' : 'bg-green-100 text-green-800 hover:bg-green-200' ?>">Selesai</a>
</div>

<?php if ($type === 'umum'): ?>
    <?php if (!empty($canReceiveUmum)): ?>
        <?php if (empty($pengaduanUmum)): ?>
        <div class="rounded-xl border bg-card shadow-sm p-12 text-center">
            <i class="fas fa-inbox text-5xl text-muted-foreground/50 mb-4"></i>
            <h3 class="text-lg font-medium mb-2">Tidak Ada Pengaduan Umum</h3>
            <p class="text-muted-foreground">Belum ada pengaduan umum yang ditujukan ke lembaga Anda.</p>
        </div>
        <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($pengaduanUmum as $p): ?>
            <a href="<?= base_url('lembaga/pengaduan/umum/' . $p['id']) ?>" class="block rounded-xl border bg-card shadow-sm p-5 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $p['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($p['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
                                <?= $p['status'] === 'dikirim' ? 'Perlu Tanggapan' : ucfirst($p['status']) ?>
                            </span>
                            <span class="text-xs text-muted-foreground"><?= date('d M Y H:i', strtotime($p['tanggal_pengaduan'])) ?></span>
                        </div>
                        <p class="font-medium mb-1"><?= esc($p['nama_pengirim']) ?> <span class="text-muted-foreground font-normal">(<?= esc($p['email']) ?>)</span></p>
                        <p class="text-sm text-muted-foreground line-clamp-2"><?= esc(substr(strip_tags(html_entity_decode($p['isi_pengaduan'])), 0, 150)) ?>...</p>
                    </div>
                    <i class="fas fa-chevron-right text-muted-foreground"></i>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
<?php else: ?>
    <?php if (empty($pengaduans)): ?>
    <div class="rounded-xl border bg-card shadow-sm p-12 text-center">
        <i class="fas fa-inbox text-5xl text-muted-foreground/50 mb-4"></i>
        <h3 class="text-lg font-medium mb-2">Tidak Ada Pengaduan</h3>
        <p class="text-muted-foreground">Belum ada pengaduan yang ditujukan ke lembaga Anda.</p>
    </div>
    <?php else: ?>
    <div class="space-y-4">
        <?php foreach ($pengaduans as $p): ?>
        <a href="<?= base_url('lembaga/pengaduan/' . $p['id']) ?>" class="block rounded-xl border bg-card shadow-sm p-5 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $p['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($p['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
                            <?= $p['status'] === 'dikirim' ? 'Perlu Tanggapan' : ucfirst($p['status']) ?>
                        </span>
                        <span class="text-xs text-muted-foreground"><?= date('d M Y H:i', strtotime($p['tanggal_pengaduan'])) ?></span>
                    </div>
                    <p class="font-medium mb-1"><?= esc($p['nama_lengkap']) ?> <span class="text-muted-foreground font-normal">(<?= esc($p['nim']) ?>)</span></p>
                    <p class="text-sm text-muted-foreground line-clamp-2"><?= esc(substr(strip_tags(html_entity_decode($p['isi_pengaduan'])), 0, 150)) ?>...</p>
                </div>
                <i class="fas fa-chevron-right text-muted-foreground"></i>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
<?php endif; ?>
<?= $this->endSection() ?>
