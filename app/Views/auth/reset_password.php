<?= $this->extend('layouts/auth') ?>

<?php $this->setData(['formTitle' => 'Reset Password', 'formSubtitle' => 'Buat password baru untuk akun Anda']) ?>

<?= $this->section('logo') ?>
<img src="<?= base_url('img/logoitb.png') ?>" alt="Logo" class="mx-auto h-12 w-12 object-contain mb-3">
<h2 class="text-lg font-semibold text-gray-900">Reset Password</h2>
<?= $this->endSection() ?>

<?= $this->section('form') ?>
<form method="POST" action="<?= base_url('auth/reset-password') ?>" class="space-y-5" autocomplete="on">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= esc($token) ?>">
    <input type="hidden" name="user_type" value="<?= esc($userType ?? 'mahasiswa') ?>">
    
    <div class="space-y-2">
        <label for="password" class="text-sm font-medium text-gray-700">Password Baru</label>
        <input 
            type="password" 
            id="password" 
            name="password" 
            required
            minlength="8"
            autocomplete="new-password"
            class="flex h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 placeholder:text-gray-400 focus:border-gray-500 focus:outline-none focus:ring-1 focus:ring-gray-500"
            placeholder="Min. 8 karakter (Kompetensi Kuat)">
        <p class="text-[10px] text-gray-500">Minimal 8 karakter: A-Z, a-z, 0-9, & simbol.</p>
    </div>
    
    <div class="space-y-2">
        <label for="password_confirm" class="text-sm font-medium text-gray-700">Konfirmasi Password</label>
        <input 
            type="password" 
            id="password_confirm" 
            name="password_confirm" 
            required
            autocomplete="new-password"
            class="flex h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-900 placeholder:text-gray-400 focus:border-gray-500 focus:outline-none focus:ring-1 focus:ring-gray-500"
            placeholder="Ulangi password baru"
        >
    </div>
    
    <!-- Turnstile Widget -->
    <?php if (!empty($turnstileSiteKey) && $turnstileSiteKey !== 'YOUR_TURNSTILE_SITE_KEY' && !str_starts_with((string) $turnstileSiteKey, '1x000')): ?>
    <div class="flex justify-center py-2">
        <div class="cf-turnstile" data-sitekey="<?= esc($turnstileSiteKey) ?>" data-theme="light"></div>
    </div>
    <?php endif; ?>

    <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-gray-900 text-white h-11 px-6 text-sm font-medium hover:bg-gray-800 transition-colors">
        <i class="fas fa-key mr-2"></i>
        Reset Password
    </button>
</form>
<?= $this->endSection() ?>

<?= $this->section('footer') ?>
<a href="<?= base_url('auth/login') ?>" class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
    <i class="fas fa-arrow-left mr-1"></i>
    Kembali ke Login
</a>
<?= $this->endSection() ?>