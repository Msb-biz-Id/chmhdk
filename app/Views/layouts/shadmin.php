<?php
$settingsModel = new \App\Models\SettingsModel();
$siteSettings = $settingsModel->getSiteSettings();
$uiSettings = $settingsModel->getUISettings();
$primary = $uiSettings['primary_color'] ?? '#3B82F6';
$fontVersion = '1.0.0';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= esc($pageTitle ?? 'Dashboard') ?> - <?= esc($siteSettings['site_name'] ?? 'Pengaduan ITB Tuban') ?>">
    <meta name="theme-color" content="<?= esc($primary) ?>">
    <link rel="icon" href="<?= base_url($siteSettings['site_favicon'] ?? 'img/logoitb.png') ?>" type="image/x-icon">
    <link rel="apple-touch-icon" href="<?= base_url('icon-192.png') ?>">
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <title><?= esc($pageTitle ?? 'Dashboard') ?> - <?= esc($siteSettings['site_name'] ?? 'Pengaduan ITB Tuban') ?></title>

    <style>:root { <?= get_css_variables() ?> }</style>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= $fontVersion ?>">
</head>
<body>
<?php
$userRole = session()->get('user_role') ?? 'guest';
$userName = match ($userRole) {
    'admin' => session()->get('admin_nama') ?? 'Admin',
    'lembaga' => session()->get('lembaga_nama') ?? 'Lembaga',
    'mahasiswa' => session()->get('mahasiswa_nama') ?? 'Mahasiswa',
    'rektorat' => session()->get('rektorat_nama') ?? 'Rektorat',
    default => 'Guest'
};
$userInitial = strtoupper(substr($userName, 0, 1));
$roleLabel = match ($userRole) {
    'admin' => 'Superadmin',
    'lembaga' => 'Lembaga',
    'mahasiswa' => 'Mahasiswa',
    'rektorat' => 'Rektorat',
    default => 'User'
};
$baseUrl = match ($userRole) {
    'admin' => '/admin',
    'lembaga' => '/lembaga',
    'mahasiswa' => '/mahasiswa',
    'rektorat' => '/rektorat',
    default => '/'
};
$currentUri = current_url();
$isActive = function ($uri) use ($currentUri) { return strpos($currentUri, $uri) !== false; };
?>
<div class="min-h-screen bg-background">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-60 flex-col border-r bg-sidebar text-sidebar-foreground transform -translate-x-full transition-transform duration-200 lg:translate-x-0">
        <div class="flex h-14 items-center justify-between border-b px-4">
            <a href="<?= base_url($baseUrl . '/dashboard') ?>" class="flex items-center gap-2.5">
                <img src="<?= base_url($siteSettings['site_logo'] ?? 'img/logoitb.png') ?>" alt="Logo" class="h-7 w-7 rounded-md object-contain">
                <span class="text-sm font-semibold tracking-tight"><?= esc($siteSettings['site_name'] ?? 'Pengaduan') ?></span>
            </a>
            <button id="pwa-install-btn" style="display:none" class="btn btn-secondary btn-icon !h-7 !w-7" title="Install aplikasi">
                <i class="fas fa-download text-[10px]"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-2 py-2">
            <?php if ($userRole === 'admin'): ?>
                <p class="sidebar-section !pt-2">Utama</p>
                <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-link <?= $isActive('/admin/dashboard') ? 'active' : '' ?>"><i class="fas fa-gauge-high w-4 text-center"></i>Dashboard</a>
                <p class="sidebar-section">Pengaduan</p>
                <a href="<?= base_url('admin/pengaduan') ?>" class="sidebar-link <?= $isActive('/admin/pengaduan') && !$isActive('/admin/pengaduan-umum') ? 'active' : '' ?>"><i class="fas fa-user-graduate w-4 text-center"></i>Mahasiswa</a>
                <a href="<?= base_url('admin/pengaduan-umum') ?>" class="sidebar-link <?= $isActive('/admin/pengaduan-umum') ? 'active' : '' ?>"><i class="fas fa-users w-4 text-center"></i>Umum</a>
                <p class="sidebar-section">Kelola</p>
                <a href="<?= base_url('admin/lembaga') ?>" class="sidebar-link <?= $isActive('/admin/lembaga') ? 'active' : '' ?>"><i class="fas fa-building w-4 text-center"></i>Lembaga</a>
                <a href="<?= base_url('admin/mahasiswa') ?>" class="sidebar-link <?= $isActive('/admin/mahasiswa') ? 'active' : '' ?>"><i class="fas fa-users-gear w-4 text-center"></i>Mahasiswa</a>
                <a href="<?= base_url('admin/rektorat') ?>" class="sidebar-link <?= $isActive('/admin/rektorat') ? 'active' : '' ?>"><i class="fas fa-building-columns w-4 text-center"></i>Rektorat</a>
                <p class="sidebar-section">Laporan</p>
                <a href="<?= base_url('admin/reports') ?>" class="sidebar-link <?= $isActive('/admin/reports') ? 'active' : '' ?>"><i class="fas fa-file-lines w-4 text-center"></i>Laporan</a>
                <p class="sidebar-section">Pengaturan</p>
                <a href="<?= base_url('admin/profile') ?>" class="sidebar-link <?= $isActive('/admin/profile') ? 'active' : '' ?>"><i class="fas fa-user-cog w-4 text-center"></i>Profil</a>
                <a href="<?= base_url('admin/settings') ?>" class="sidebar-link <?= $isActive('/admin/settings') ? 'active' : '' ?>"><i class="fas fa-gear w-4 text-center"></i>Pengaturan</a>
            <?php elseif ($userRole === 'lembaga'): ?>
                <p class="sidebar-section !pt-2">Utama</p>
                <a href="<?= base_url('lembaga/dashboard') ?>" class="sidebar-link <?= $isActive('/lembaga/dashboard') ? 'active' : '' ?>"><i class="fas fa-gauge-high w-4 text-center"></i>Dashboard</a>
                <p class="sidebar-section">Pengaduan</p>
                <a href="<?= base_url('lembaga/pengaduan') ?>" class="sidebar-link <?= $isActive('/lembaga/pengaduan') && !$isActive('/lembaga/pengaduan/umum') ? 'active' : '' ?>"><i class="fas fa-inbox w-4 text-center"></i>Mahasiswa</a>
                <?php
                $umumRecipientIds = $settingsModel->getUmumRecipientIds();
                $canReceiveUmum = in_array((int) session()->get('lembaga_id'), $umumRecipientIds, true);
                if ($canReceiveUmum): ?>
                    <a href="<?= base_url('lembaga/pengaduan?type=umum') ?>" class="sidebar-link <?= $isActive('/lembaga/pengaduan/umum') ? 'active' : '' ?>"><i class="fas fa-users w-4 text-center"></i>Umum</a>
                <?php endif; ?>
                <p class="sidebar-section">Laporan</p>
                <a href="<?= base_url('lembaga/reports') ?>" class="sidebar-link <?= $isActive('/lembaga/reports') ? 'active' : '' ?>"><i class="fas fa-file-lines w-4 text-center"></i>Laporan</a>
                <p class="sidebar-section">Pengaturan</p>
                <a href="<?= base_url('lembaga/profile') ?>" class="sidebar-link <?= $isActive('/lembaga/profile') ? 'active' : '' ?>"><i class="fas fa-user-cog w-4 text-center"></i>Profil</a>
            <?php elseif ($userRole === 'mahasiswa'): ?>
                <p class="sidebar-section !pt-2">Utama</p>
                <a href="<?= base_url('mahasiswa/dashboard') ?>" class="sidebar-link <?= $isActive('/mahasiswa/dashboard') ? 'active' : '' ?>"><i class="fas fa-gauge-high w-4 text-center"></i>Dashboard</a>
                <p class="sidebar-section">Pengaduan</p>
                <a href="<?= base_url('mahasiswa/pengaduan') ?>" class="sidebar-link <?= $isActive('/mahasiswa/pengaduan') && !$isActive('/mahasiswa/pengaduan/create') ? 'active' : '' ?>"><i class="fas fa-list w-4 text-center"></i>Daftar</a>
                <a href="<?= base_url('mahasiswa/pengaduan/create') ?>" class="sidebar-link <?= $isActive('/mahasiswa/pengaduan/create') ? 'active' : '' ?>"><i class="fas fa-plus w-4 text-center"></i>Buat Pengaduan</a>
                <p class="sidebar-section">Pengaturan</p>
                <a href="<?= base_url('mahasiswa/profile') ?>" class="sidebar-link <?= $isActive('/mahasiswa/profile') ? 'active' : '' ?>"><i class="fas fa-user-cog w-4 text-center"></i>Profil</a>
            <?php elseif ($userRole === 'rektorat'): ?>
                <p class="sidebar-section !pt-2">Utama</p>
                <a href="<?= base_url('rektorat/dashboard') ?>" class="sidebar-link <?= $isActive('/rektorat/dashboard') ? 'active' : '' ?>"><i class="fas fa-gauge-high w-4 text-center"></i>Dashboard</a>
                <p class="sidebar-section">Pengaduan</p>
                <a href="<?= base_url('rektorat/pengaduan') ?>" class="sidebar-link <?= $isActive('/rektorat/pengaduan') ? 'active' : '' ?>"><i class="fas fa-inbox w-4 text-center"></i>Semua Pengaduan</a>
                <p class="sidebar-section">Laporan</p>
                <a href="<?= base_url('rektorat/reports') ?>" class="sidebar-link <?= $isActive('/rektorat/reports') ? 'active' : '' ?>"><i class="fas fa-file-lines w-4 text-center"></i>Laporan</a>
                <p class="sidebar-section">Pengaturan</p>
                <a href="<?= base_url('rektorat/profile') ?>" class="sidebar-link <?= $isActive('/rektorat/profile') ? 'active' : '' ?>"><i class="fas fa-user-cog w-4 text-center"></i>Profil</a>
            <?php endif; ?>
        </nav>

        <div class="border-t p-3">
            <div class="flex items-center gap-3 rounded-md px-2 py-1.5">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-semibold text-primary-foreground"><?= esc($userInitial) ?></div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium leading-tight"><?= esc($userName) ?></p>
                    <p class="text-xs text-muted-foreground"><?= esc($roleLabel) ?></p>
                </div>
            </div>
            <a href="<?= base_url('auth/logout') ?>" class="mt-1 flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50">
                <i class="fas fa-arrow-right-from-bracket w-4 text-center"></i>Keluar
            </a>
        </div>
    </aside>

    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden" onclick="toggleSidebar()"></div>

    <div class="lg:pl-60">
        <header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b bg-background/95 px-4 backdrop-blur lg:px-6">
            <div class="flex items-center gap-3">
                <button id="openSidebar" class="btn btn-ghost btn-icon lg:hidden" onclick="toggleSidebar()"><i class="fas fa-bars text-sm"></i></button>
                <div class="flex items-center gap-2 text-sm">
                    <span class="hidden text-muted-foreground sm:inline"><?= esc($roleLabel) ?></span>
                    <span class="hidden text-muted-foreground sm:inline">/</span>
                    <h1 class="font-semibold"><?= esc($pageTitle ?? 'Dashboard') ?></h1>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="<?= base_url('/') ?>" class="btn btn-ghost btn-icon" title="Beranda"><i class="fas fa-house text-sm"></i></a>
                <a href="<?= base_url($baseUrl . '/profile') ?>" class="btn btn-ghost btn-icon" title="Profil"><i class="fas fa-user text-sm"></i></a>
            </div>
        </header>

        <main class="mx-auto w-full max-w-7xl p-4 lg:p-6">
            <?php if ($success = session()->getFlashdata('success')): ?>
                <div class="mb-4 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" data-auto-dismiss>
                    <i class="fas fa-circle-check"></i><?= esc($success) ?>
                </div>
            <?php endif; ?>
            <?php if ($error = session()->getFlashdata('error')): ?>
                <div class="mb-4 flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" data-auto-dismiss>
                    <i class="fas fa-circle-exclamation"></i><?= esc($error) ?>
                </div>
            <?php endif; ?>
            <?php if ($info = session()->getFlashdata('info')): ?>
                <div class="mb-4 flex items-center gap-2 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800" data-auto-dismiss>
                    <i class="fas fa-circle-info"></i><?= esc($info) ?>
                </div>
            <?php endif; ?>
            <?php if ($errors = session()->getFlashdata('errors')): ?>
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('main') ?>
        </main>
    </div>
</div>

<div id="loading-overlay" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="flex flex-col items-center gap-3 rounded-xl border bg-background p-6 shadow-lg">
        <div class="h-8 w-8 animate-spin rounded-full border-2 border-primary border-t-transparent"></div>
        <p class="text-sm font-medium">Memproses...</p>
    </div>
</div>

<script src="<?= base_url('assets/js/app.js') ?>?v=<?= $fontVersion ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
