<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Edit Pengaduan Mahasiswa', 'rolePrefix' => 'admin']) ?>

<?= $this->section('main') ?>
<a href="<?= base_url('admin/pengaduan/' . $pengaduan['id']) ?>" class="inline-flex items-center text-sm text-muted-foreground hover:text-primary mb-4">
    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Detail
</a>

<div class="max-w-2xl">
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Edit Pengaduan</h3>
            <p class="text-xs text-muted-foreground mt-1"><?= esc($pengaduan['nama_lengkap']) ?> &bull; <?= esc($pengaduan['nim']) ?></p>
        </div>
        <form method="POST" action="<?= base_url('admin/pengaduan/' . $pengaduan['id']) ?>" class="p-6 space-y-5">
            <?= csrf_field() ?>
            <div class="space-y-2">
                <label class="text-sm font-medium">Status <span class="text-destructive">*</span></label>
                <select name="status" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                    <option value="dikirim" <?= old('status', $pengaduan['status']) === 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                    <option value="diproses" <?= old('status', $pengaduan['status']) === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                    <option value="selesai" <?= old('status', $pengaduan['status']) === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Isi Pengaduan</label>
                <div class="rounded-md border border-input bg-muted/30 p-3 text-sm leading-relaxed">
                    <?= $pengaduan['isi_pengaduan'] ?>
                </div>
            </div>
            <div class="flex gap-3 pt-4">
                <a href="<?= base_url('admin/pengaduan/' . $pengaduan['id']) ?>" class="inline-flex items-center justify-center rounded-md border border-input bg-background h-10 px-4 text-sm font-medium hover:bg-accent">Batal</a>
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-4 text-sm font-medium shadow hover:bg-primary/90">
                    <i class="fas fa-save mr-2"></i>Update Status
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
