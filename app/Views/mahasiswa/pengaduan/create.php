<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Buat Pengaduan', 'rolePrefix' => 'mahasiswa']) ?>

<?= $this->section('main') ?>
<div class="max-w-2xl mx-auto">
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h2 class="text-lg font-semibold">Formulir Pengaduan</h2>
            <p class="text-sm text-muted-foreground">Sampaikan pengaduan Anda kepada lembaga terkait</p>
        </div>
        <div class="p-6">
            <form method="POST" action="<?= base_url('mahasiswa/pengaduan') ?>" enctype="multipart/form-data" class="space-y-6">
                <?= csrf_field() ?>
                
                <div class="space-y-2">
                    <label for="target_lembaga_id" class="text-sm font-medium">Target Lembaga <span class="text-destructive">*</span></label>
                    <select id="target_lembaga_id" name="target_lembaga_id" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                        <option value="">Pilih Lembaga Tujuan</option>
                        <?php foreach ($lembagaList as $lembaga): ?>
                            <option value="<?= $lembaga['id'] ?>" <?= old('target_lembaga_id') == $lembaga['id'] ? 'selected' : '' ?>><?= esc($lembaga['nama_lembaga']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="space-y-2">
                    <label for="isi_pengaduan" class="text-sm font-medium">Isi Pengaduan <span class="text-destructive">*</span></label>
                    <textarea id="isi_pengaduan" name="isi_pengaduan" rows="6" minlength="10" placeholder="Jelaskan pengaduan, kritik, atau saran Anda dengan detail..." class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring resize-y ckeditor-active"><?= old('isi_pengaduan') ?></textarea>
                </div>
                
                <div class="space-y-2">
                    <label for="lampiran" class="text-sm font-medium">Bukti Pendukung (Opsional)</label>
                    <input type="file" id="lampiran" name="lampiran[]" multiple <?= attachments_input_attrs() ?> class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm file:border-0 file:bg-transparent file:text-sm file:font-medium">
                    <p class="text-xs text-muted-foreground"><?= esc(upload_limits_text()) ?></p>
                </div>
                
                <!-- Turnstile Widget -->
                <?php if (!empty($turnstileSiteKey) && $turnstileSiteKey !== 'YOUR_TURNSTILE_SITE_KEY' && !str_starts_with((string) $turnstileSiteKey, '1x000')): ?>
                <div class="flex justify-center py-2">
                    <div class="cf-turnstile" data-sitekey="<?= esc($turnstileSiteKey) ?>" data-theme="light"></div>
                </div>
                <?php endif; ?>

                <div class="flex gap-3 pt-4">
                    <a href="<?= base_url('mahasiswa/dashboard') ?>" class="inline-flex items-center justify-center rounded-md border border-input bg-background h-10 px-4 text-sm font-medium hover:bg-accent transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-4 text-sm font-medium shadow hover:bg-primary/90 transition-colors">
                        <i class="fas fa-paper-plane mr-2"></i>Kirim Pengaduan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
