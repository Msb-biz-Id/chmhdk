<?= $this->extend('layouts/auth') ?>

<?php $this->setData(['formTitle' => 'Lupa Password', 'formSubtitle' => 'Masukkan email untuk reset password']) ?>

<?= $this->section('form') ?>
<form method="POST" action="<?= base_url('auth/forgot-password') ?>" class="space-y-6" autocomplete="on">
    <?= csrf_field() ?>
    
    <div class="space-y-2">
        <label for="email" class="text-sm font-medium leading-none">Email</label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="<?= old('email') ?>"
            required
            autocomplete="email"
            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            placeholder="Email yang terdaftar"
        >
    </div>
    
    <?php if (!empty($turnstileSiteKey) && $turnstileSiteKey !== 'YOUR_TURNSTILE_SITE_KEY' && !str_starts_with((string) $turnstileSiteKey, '1x000')): ?>
    <div class="flex justify-center">
        <div class="cf-turnstile" data-sitekey="<?= esc($turnstileSiteKey) ?>"></div>
    </div>
    <?php endif; ?>
    
    <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-4 py-2 text-sm font-medium shadow hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 transition-colors">
        <i class="fas fa-paper-plane mr-2"></i>
        Kirim Link Reset
    </button>
</form>

<?= $this->endSection() ?>

<?= $this->section('footer') ?>
<a href="<?= base_url('auth/login') ?>" class="text-sm text-muted-foreground hover:text-primary transition-colors">
    <i class="fas fa-arrow-left mr-1"></i>
    Kembali ke Login
</a>
<?= $this->endSection() ?>