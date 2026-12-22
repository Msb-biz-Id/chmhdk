<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Edit Lembaga', 'rolePrefix' => 'admin']) ?>





<?= $this->section('main') ?>
<a href="<?= base_url('admin/lembaga') ?>" class="inline-flex items-center text-sm text-muted-foreground hover:text-primary mb-4">
    <i class="fas fa-arrow-left mr-2"></i>Kembali
</a>

<div class="max-w-lg">
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Edit Lembaga</h3>
        </div>
        <form method="POST" action="<?= base_url('admin/lembaga/' . $lembaga['id']) ?>" class="p-6 space-y-5">
            <?= csrf_field() ?>
            <div class="space-y-2">
                <label class="text-sm font-medium">Nama Lembaga <span class="text-destructive">*</span></label>
                <input type="text" name="nama_lembaga" value="<?= old('nama_lembaga', $lembaga['nama_lembaga']) ?>" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Email <span class="text-destructive">*</span></label>
                <input type="email" name="email" value="<?= old('email', $lembaga['email'] ?? '') ?>" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="Email untuk notifikasi">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Username <span class="text-destructive">*</span></label>
                <input type="text" name="username" value="<?= old('username', $lembaga['username']) ?>" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Password Baru</label>
                <input type="password" name="password" minlength="6" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="Kosongkan jika tidak mengubah">
            </div>
            <div class="flex gap-3 pt-4">
                <a href="<?= base_url('admin/lembaga') ?>" class="inline-flex items-center justify-center rounded-md border border-input bg-background h-10 px-4 text-sm font-medium hover:bg-accent">Batal</a>
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-4 text-sm font-medium shadow hover:bg-primary/90">
                    <i class="fas fa-save mr-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
