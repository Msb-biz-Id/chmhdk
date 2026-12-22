<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Edit Mahasiswa', 'rolePrefix' => 'admin']) ?>





<?= $this->section('main') ?>
<div class="max-w-lg">
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Edit Data Mahasiswa</h3>
        </div>
        <form method="POST" action="<?= base_url('admin/mahasiswa/' . $mahasiswa['id']) ?>" class="p-6 space-y-5">
            <?= csrf_field() ?>
            
            <div class="space-y-2">
                <label class="text-sm font-medium">NIM <span class="text-destructive">*</span></label>
                <input type="text" name="nim" value="<?= old('nim', $mahasiswa['nim']) ?>" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            
            <div class="space-y-2">
                <label class="text-sm font-medium">Nama Lengkap <span class="text-destructive">*</span></label>
                <input type="text" name="nama_lengkap" value="<?= old('nama_lengkap', $mahasiswa['nama_lengkap']) ?>" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            
            <div class="space-y-2">
                <label class="text-sm font-medium">Program Studi <span class="text-destructive">*</span></label>
                <select name="prodi" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                    <?php foreach ($prodiList as $prodi): ?>
                        <option value="<?= esc($prodi) ?>" <?= $mahasiswa['prodi'] === $prodi ? 'selected' : '' ?>><?= esc($prodi) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="space-y-2">
                <label class="text-sm font-medium">Email</label>
                <input type="email" name="email" value="<?= old('email', $mahasiswa['email'] ?? '') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            
            <div class="space-y-2">
                <label class="text-sm font-medium">Password Baru</label>
                <input type="password" name="password" minlength="6" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="Kosongkan jika tidak mengubah">
            </div>
            
            <div class="flex gap-3 pt-4">
                <a href="<?= base_url('admin/mahasiswa') ?>" class="inline-flex items-center justify-center rounded-md border border-input bg-background h-10 px-4 text-sm font-medium hover:bg-accent">
                    Batal
                </a>
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-4 text-sm font-medium shadow hover:bg-primary/90">
                    <i class="fas fa-save mr-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
