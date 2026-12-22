<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Edit Profil', 'rolePrefix' => 'admin']) ?>





<?= $this->section('main') ?>
<div class="max-w-lg">
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Edit Profil Admin</h3>
        </div>
        <form method="POST" action="<?= base_url('admin/profile') ?>" class="p-6 space-y-5">
            <?= csrf_field() ?>
            <div class="space-y-2">
                <label class="text-sm font-medium">Nama Lengkap <span class="text-destructive">*</span></label>
                <input type="text" name="nama_lengkap" value="<?= old('nama_lengkap', $admin['nama_lengkap']) ?>" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Username <span class="text-destructive">*</span></label>
                <input type="text" name="username" value="<?= old('username', $admin['username']) ?>" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Email <span class="text-destructive">*</span></label>
                <input type="email" name="email" value="<?= old('email', $admin['email'] ?? '') ?>" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="admin@example.com">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Password Baru</label>
                <input type="password" name="password" minlength="8" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="Kosongkan jika tidak mengubah">
                <p class="text-[10px] text-muted-foreground">Min. 8 karakter: A-Z, a-z, 0-9, & simbol.</p>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirm" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="Ulangi password baru">
            </div>
            <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-4 text-sm font-medium shadow hover:bg-primary/90">
                <i class="fas fa-save mr-2"></i>Simpan Perubahan
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
