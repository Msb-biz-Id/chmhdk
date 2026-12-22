<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Daftar Pengaduan', 'rolePrefix' => 'mahasiswa']) ?>

<?= $this->section('main') ?>
<div class="flex justify-between items-center mb-6">
    <div></div>
    <a href="<?= base_url('mahasiswa/pengaduan/create') ?>" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-4 text-sm font-medium shadow hover:bg-primary/90">
        <i class="fas fa-plus mr-2"></i>Buat Pengaduan
    </a>
</div>

<?php if (empty($pengaduans)): ?>
<div class="rounded-xl border bg-card shadow-sm p-12 text-center">
    <i class="fas fa-inbox text-5xl text-muted-foreground/50 mb-4"></i>
    <h3 class="text-lg font-medium mb-2">Belum Ada Pengaduan</h3>
    <p class="text-muted-foreground mb-6">Anda belum membuat pengaduan apapun.</p>
    <a href="<?= base_url('mahasiswa/pengaduan/create') ?>" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium">
        <i class="fas fa-plus mr-2"></i>Buat Pengaduan Pertama
    </a>
</div>
<?php else: ?>
<div class="space-y-4">
    <?php foreach ($pengaduans as $p): ?>
    <a href="<?= base_url('mahasiswa/pengaduan/' . $p['id']) ?>" class="block rounded-xl border bg-card shadow-sm p-5 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 mb-2">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $p['status'] === 'dikirim' ? 'bg-yellow-100 text-yellow-800' : ($p['status'] === 'diproses' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') ?>">
                        <?= ucfirst($p['status']) ?>
                    </span>
                    <span class="text-xs text-muted-foreground"><?= date('d M Y', strtotime($p['tanggal_pengaduan'])) ?></span>
                </div>
                <p class="font-medium mb-1"><?= esc($p['target_lembaga_nama'] ?? 'Tidak ada tujuan') ?></p>
                <p class="text-sm text-muted-foreground line-clamp-2"><?= esc(substr(strip_tags(html_entity_decode($p['isi_pengaduan'])), 0, 150)) ?>...</p>
            </div>
            <i class="fas fa-chevron-right text-muted-foreground"></i>
        </div>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
