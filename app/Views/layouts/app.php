<?php
$settingsModel = new \App\Models\SettingsModel();
$siteSettings = $settingsModel->getSiteSettings();
$uiSettings = $settingsModel->getUISettings();
$primary = $uiSettings['primary_color'] ?? '#3B82F6';
$assetVersion = '1.0.0';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= esc($siteSettings['site_description'] ?? 'Sistem Pengaduan Online ITB Tuban') ?>">
    <meta name="theme-color" content="<?= esc($primary) ?>">
    <link rel="icon" href="<?= base_url($siteSettings['site_favicon'] ?? 'img/logoitb.png') ?>" type="image/x-icon">
    <link rel="apple-touch-icon" href="<?= base_url('icon-192.png') ?>">
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="<?= esc($siteSettings['site_name'] ?? 'Pengaduan') ?>">
    <title><?= esc($pageTitle ?? 'Beranda') ?> - <?= esc($siteSettings['site_name'] ?? 'Pengaduan ITB Tuban') ?></title>

    <style>:root { <?= get_css_variables() ?> }</style>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= $assetVersion ?>">
    <?php if (!empty($turnstileSiteKey) && !str_starts_with((string) $turnstileSiteKey, '1x000')): ?>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <?php endif; ?>
</head>
<body class="min-h-screen bg-background font-sans text-foreground antialiased">
    <?= $this->renderSection('content') ?>

    <div id="loading-overlay" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="flex flex-col items-center gap-3 rounded-xl border bg-background p-6 shadow-lg">
            <div class="h-8 w-8 animate-spin rounded-full border-2 border-primary border-t-transparent"></div>
            <p class="text-sm font-medium">Memproses...</p>
        </div>
    </div>

    <script src="<?= base_url('assets/js/app.js') ?>?v=<?= $assetVersion ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
