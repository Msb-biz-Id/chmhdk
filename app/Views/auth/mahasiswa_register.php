<?= $this->extend('layouts/auth') ?>

<?php $this->setData(['formTitle' => 'Daftar Mahasiswa', 'formSubtitle' => 'Buat akun baru']) ?>

<?= $this->section('side') ?>
<h2 class="text-3xl xl:text-4xl font-bold tracking-tight">Buat Akun Mahasiswa</h2>
<p class="mt-4 text-sm leading-relaxed text-gray-400">
    Daftarkan diri Anda untuk menyampaikan pengaduan secara resmi kepada lembaga terkait di ITB Tuban.
</p>

<div class="mt-10 space-y-4">
    <div class="rounded-xl border border-gray-800 bg-gray-800/60 p-4">
        <p class="text-[11px] font-semibold uppercase tracking-widest text-gray-400">Ketentuan Akun</p>
        <ul class="mt-2 space-y-2 text-xs leading-relaxed text-gray-300">
            <li><i class="fas fa-check text-emerald-400 mr-2"></i>Gunakan NIM yang valid dan belum terdaftar.</li>
            <li><i class="fas fa-check text-emerald-400 mr-2"></i>Email aktif untuk notifikasi dan reset password.</li>
            <li><i class="fas fa-check text-emerald-400 mr-2"></i>Password minimal 8 karakter: huruf besar, huruf kecil, angka, dan simbol.</li>
        </ul>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('form') ?>
<div class="text-center mb-5 hidden lg:block">
    <h2 class="text-lg font-semibold text-gray-900">Daftar Mahasiswa</h2>
    <p class="text-gray-500 text-sm mt-1">Buat akun baru</p>
</div>
<form method="POST" action="<?= base_url('auth/register') ?>" class="space-y-5" autocomplete="on">
    <?= csrf_field() ?>
    
    <div class="space-y-2">
        <label for="nim" class="text-sm font-medium leading-none">NIM <span class="text-destructive">*</span></label>
        <input 
            type="text" 
            id="nim" 
            name="nim" 
            value="<?= old('nim') ?>"
            required
            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            placeholder="Masukkan NIM"
        >
    </div>
    
    <div class="space-y-2">
        <label for="nama_lengkap" class="text-sm font-medium leading-none">Nama Lengkap <span class="text-destructive">*</span></label>
        <input 
            type="text" 
            id="nama_lengkap" 
            name="nama_lengkap" 
            value="<?= old('nama_lengkap') ?>"
            required
            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            placeholder="Masukkan nama lengkap"
        >
    </div>
    
    <div class="space-y-2">
        <label for="prodi" class="text-sm font-medium leading-none">Program Studi <span class="text-destructive">*</span></label>
        <select 
            id="prodi" 
            name="prodi" 
            required
            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
        >
            <option value="">Pilih Program Studi</option>
            <?php foreach ($prodiList as $prodi): ?>
                <option value="<?= esc($prodi) ?>" <?= old('prodi') === $prodi ? 'selected' : '' ?>><?= esc($prodi) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="space-y-2">
        <label for="email" class="text-sm font-medium leading-none">Email <span class="text-destructive">*</span></label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="<?= old('email') ?>"
            required
            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            placeholder="Masukkan email untuk verifikasi"
        >
    </div>
    
    <div class="grid grid-cols-2 gap-4">
        <div class="space-y-2">
            <label for="password" class="text-sm font-medium leading-none">Password <span class="text-destructive">*</span></label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                required
                minlength="6"
                autocomplete="new-password"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                placeholder="Min. 8 karakter (Huruf Besar, Kecil, Angka, Simbol)"
            >
            <p class="text-[10px] text-muted-foreground">Minimal 8 karakter: A-Z, a-z, 0-9, & simbol.</p>
        </div>
        <div class="space-y-2">
            <label for="password_confirm" class="text-sm font-medium leading-none">Konfirmasi <span class="text-destructive">*</span></label>
            <input 
                type="password" 
                id="password_confirm" 
                name="password_confirm" 
                required
                autocomplete="new-password"
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                placeholder="Ulangi password"
            >
        </div>
    </div>
    
    <?php if (!empty($turnstileSiteKey) && $turnstileSiteKey !== 'YOUR_TURNSTILE_SITE_KEY' && !str_starts_with((string) $turnstileSiteKey, '1x000')): ?>
    <div class="flex justify-center">
        <div class="cf-turnstile" data-sitekey="<?= esc($turnstileSiteKey) ?>"></div>
    </div>
    <?php endif; ?>
    
    <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-4 py-2 text-sm font-medium shadow hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-colors">
        <i class="fas fa-user-plus mr-2"></i>
        Daftar
    </button>
</form>
<?= $this->endSection() ?>

<?= $this->section('footer') ?>
<p class="text-sm text-muted-foreground">
    Sudah punya akun? 
    <a href="<?= base_url('auth/login') ?>" class="text-primary hover:underline font-medium">
        Masuk Sekarang
    </a>
</p>
<?= $this->endSection() ?>
