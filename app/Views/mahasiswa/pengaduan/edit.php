<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Edit Pengaduan', 'rolePrefix' => 'mahasiswa']) ?>

<?= $this->section('main') ?>
<div class="max-w-2xl mx-auto">
    <div class="mb-4">
        <a href="<?= base_url('mahasiswa/pengaduan/' . $pengaduan['id']) ?>" class="inline-flex items-center text-sm text-muted-foreground hover:text-primary transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Detail
        </a>
    </div>
    
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h2 class="text-lg font-semibold">Edit Pengaduan</h2>
            <p class="text-sm text-muted-foreground">Ubah isi pengaduan Anda sebelum diproses</p>
        </div>
        <div class="p-6">
            <form method="POST" action="<?= base_url('mahasiswa/pengaduan/' . $pengaduan['id']) ?>" class="space-y-6">
                <?= csrf_field() ?>
                
                <div class="space-y-2">
                    <label for="target_lembaga_id" class="text-sm font-medium">Target Lembaga <span class="text-destructive">*</span></label>
                    <select id="target_lembaga_id" name="target_lembaga_id" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                        <option value="">Pilih Lembaga Tujuan</option>
                        <?php foreach ($lembagaList as $lembaga): ?>
                            <option value="<?= $lembaga['id'] ?>" <?= $pengaduan['target_lembaga_id'] == $lembaga['id'] ? 'selected' : '' ?>><?= esc($lembaga['nama_lembaga']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="space-y-2">
                    <label for="isi_pengaduan" class="text-sm font-medium">Isi Pengaduan <span class="text-destructive">*</span></label>
                    <textarea id="isi_pengaduan" name="isi_pengaduan" rows="6" minlength="10" class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring resize-y ckeditor-active"><?= esc($pengaduan['isi_pengaduan']) ?></textarea>
                </div>
                
                <?php $files = attachments_list($pengaduan['lampiran'] ?? null); ?>
                <?php if ($files): ?>
                <div class="p-4 bg-muted rounded-lg border border-dashed">
                    <p class="text-xs font-bold text-muted-foreground mb-2 uppercase tracking-widest">Lampiran Terlampir (<?= count($files) ?>):</p>
                    <?= view('partials/attachments_list', ['files' => $files]) ?>
                </div>
                <?php endif; ?>
                
                <div class="flex gap-3 pt-4">
                    <a href="<?= base_url('mahasiswa/pengaduan/' . $pengaduan['id']) ?>" class="inline-flex items-center justify-center rounded-md border border-input bg-background h-10 px-4 text-sm font-medium hover:bg-accent transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-4 text-sm font-medium shadow hover:bg-primary/90 transition-colors">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
