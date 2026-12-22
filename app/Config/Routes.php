<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================================================
// PUBLIC ROUTES
// ============================================================================
$routes->get('/', 'Home::index');
$routes->get('statistik', 'Home::statistik');
$routes->post('pengaduan-umum', 'Home::submitPengaduan');

// ============================================================================
// AUTH ROUTES (Unified Login)
// ============================================================================
$routes->group('auth', function ($routes) {
    // Unified Login (Auto detect role)
    $routes->get('login', 'Auth\UnifiedAuth::index');
    $routes->post('login', 'Auth\UnifiedAuth::authenticate');
    $routes->get('logout', 'Auth\UnifiedAuth::logout');
    
    // Forgot Password
    $routes->get('forgot-password', 'Auth\ForgotPassword::index');
    $routes->post('forgot-password', 'Auth\ForgotPassword::sendResetLink');
    $routes->get('reset-password/(:any)', 'Auth\ForgotPassword::resetForm/$1');
    $routes->post('reset-password', 'Auth\ForgotPassword::resetPassword');
    
    // Mahasiswa Register
    $routes->get('register', 'Auth\UnifiedAuth::register');
    $routes->post('register', 'Auth\UnifiedAuth::attemptRegister');
});

// ============================================================================
// ADMIN ROUTES (Protected by AdminFilter)
// ============================================================================
$routes->group('admin', function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('logout', 'Auth\UnifiedAuth::logout');
    
    // Pengaduan Mahasiswa Management
    $routes->get('pengaduan', 'Admin\Pengaduan::index');
    $routes->get('pengaduan/mahasiswa', 'Admin\Pengaduan::mahasiswa');
    $routes->get('pengaduan/umum', 'Admin\PengaduanUmum::index');
    $routes->get('pengaduan/(:num)', 'Admin\Pengaduan::show/$1');
    $routes->get('pengaduan/(:num)/export-pdf', 'Admin\Pengaduan::exportPdf/$1');
    $routes->get('pengaduan/(:num)/edit', 'Admin\Pengaduan::edit/$1');
    $routes->post('pengaduan/(:num)', 'Admin\Pengaduan::update/$1');
    $routes->post('pengaduan/(:num)/status', 'Admin\Pengaduan::update/$1');
    $routes->post('pengaduan/(:num)/delete', 'Admin\Pengaduan::delete/$1');
    $routes->post('pengaduan/(:num)/tanggapan', 'Admin\Pengaduan::createTanggapan/$1');
    
    // Pengaduan Umum Management
    $routes->get('pengaduan-umum', 'Admin\PengaduanUmum::index');
    $routes->get('pengaduan-umum/(:num)', 'Admin\PengaduanUmum::show/$1');
    $routes->get('pengaduan-umum/(:num)/export-pdf', 'Admin\PengaduanUmum::exportPdf/$1');
    $routes->post('pengaduan-umum/(:num)', 'Admin\PengaduanUmum::update/$1');
    $routes->post('pengaduan-umum/(:num)/update', 'Admin\PengaduanUmum::update/$1');
    $routes->post('pengaduan-umum/(:num)/delete', 'Admin\PengaduanUmum::delete/$1');
    $routes->post('pengaduan-umum/(:num)/tanggapan', 'Admin\PengaduanUmum::createTanggapan/$1');
    
    // Lembaga CRUD
    $routes->get('lembaga', 'Admin\Lembaga::index');
    $routes->get('lembaga/create', 'Admin\Lembaga::create');
    $routes->post('lembaga', 'Admin\Lembaga::store');
    $routes->get('lembaga/(:num)/edit', 'Admin\Lembaga::edit/$1');
    $routes->post('lembaga/(:num)', 'Admin\Lembaga::update/$1');
    $routes->post('lembaga/(:num)/delete', 'Admin\Lembaga::delete/$1');
    
    // Mahasiswa CRUD
    $routes->get('mahasiswa', 'Admin\Mahasiswa::index');
    $routes->post('mahasiswa', 'Admin\Mahasiswa::store');
    $routes->get('mahasiswa/(:num)/edit', 'Admin\Mahasiswa::edit/$1');
    $routes->post('mahasiswa/(:num)', 'Admin\Mahasiswa::update/$1');
    $routes->post('mahasiswa/(:num)/delete', 'Admin\Mahasiswa::delete/$1');
    
    // Rektorat CRUD
    $routes->get('rektorat', 'Admin\Rektorat::index');
    $routes->get('rektorat/create', 'Admin\Rektorat::create');
    $routes->post('rektorat/create', 'Admin\Rektorat::create');
    $routes->get('rektorat/(:num)/edit', 'Admin\Rektorat::edit/$1');
    $routes->post('rektorat/(:num)/edit', 'Admin\Rektorat::edit/$1');
    $routes->post('rektorat/(:num)/delete', 'Admin\Rektorat::delete/$1');
    
    // Admin Profile
    $routes->get('profile', 'Admin\Dashboard::profile');
    $routes->post('profile', 'Admin\Dashboard::updateProfile');
    
    // Settings
    $routes->get('settings', 'Admin\Settings::index');
    $routes->post('settings/email', 'Admin\Settings::saveEmail');
    $routes->post('settings/security', 'Admin\Settings::saveSecurity');
    $routes->post('settings/ui', 'Admin\Settings::saveUI');
    $routes->post('settings/performance', 'Admin\Settings::savePerformance');
    $routes->post('settings/site', 'Admin\Settings::saveSite');
    $routes->post('settings/contact', 'Admin\Settings::saveContact');
    $routes->post('settings/social', 'Admin\Settings::saveSocial');
    $routes->post('settings/footer', 'Admin\Settings::saveFooter');
    $routes->post('settings/appearance', 'Admin\Settings::saveAppearance');
    $routes->post('settings/login', 'Admin\Settings::saveLogin');
    $routes->post('settings/umum', 'Admin\Settings::saveUmumRecipients');
    $routes->post('settings/success-message', 'Admin\Settings::saveSuccessMessage');
    $routes->post('settings/test-email', 'Admin\Settings::testEmail');
    $routes->get('settings/activity-logs', 'Admin\Settings::activityLogs');
    $routes->get('settings/activity-logs/export', 'Admin\Settings::exportActivityLogs');
    $routes->post('settings/activity-logs/clear', 'Admin\Settings::clearOldLogs');
    $routes->post('settings/activity-logs/(:num)/delete', 'Admin\Settings::deleteActivityLog/$1');
    $routes->post('settings/clear-cache', 'Admin\Settings::clearCache');
    $routes->post('settings/quick-access', 'Admin\Settings::saveQuickAccess');
    
    // Reports
    $routes->get('reports', 'Admin\Dashboard::reports');
    $routes->get('reports/export-excel', 'Admin\Dashboard::exportExcel');
    $routes->get('reports/export-pdf', 'Admin\Dashboard::exportPdf');
});

// ============================================================================
// MAHASISWA ROUTES (Protected by MahasiswaFilter)
// ============================================================================
$routes->group('mahasiswa', function ($routes) {
    $routes->get('/', 'Mahasiswa\Dashboard::index');
    $routes->get('dashboard', 'Mahasiswa\Dashboard::index');
    $routes->get('logout', 'Auth\UnifiedAuth::logout');
    
    // Pengaduan
    $routes->get('pengaduan', 'Mahasiswa\Pengaduan::index');
    $routes->get('pengaduan/create', 'Mahasiswa\Pengaduan::create');
    $routes->post('pengaduan', 'Mahasiswa\Pengaduan::store');
    $routes->get('pengaduan/(:num)', 'Mahasiswa\Pengaduan::show/$1');
    $routes->get('pengaduan/(:num)/export-pdf', 'Mahasiswa\Pengaduan::exportPdf/$1');
    $routes->get('pengaduan/(:num)/edit', 'Mahasiswa\Pengaduan::edit/$1');
    $routes->post('pengaduan/(:num)', 'Mahasiswa\Pengaduan::update/$1');
    $routes->post('pengaduan/(:num)/tanggapan', 'Mahasiswa\Pengaduan::createTanggapan/$1');
    
    // Profile
    $routes->get('profile', 'Mahasiswa\Dashboard::profile');
    $routes->post('profile', 'Mahasiswa\Dashboard::updateProfile');
});

// ============================================================================
// LEMBAGA ROUTES (Protected by LembagaFilter)
// ============================================================================
$routes->group('lembaga', function ($routes) {
    $routes->get('/', 'Lembaga\Dashboard::index');
    $routes->get('dashboard', 'Lembaga\Dashboard::index');
    $routes->get('logout', 'Auth\UnifiedAuth::logout');
    
    // Pengaduan (view only + respond)
    $routes->get('pengaduan', 'Lembaga\Pengaduan::index');
    $routes->get('pengaduan/umum/(:num)', 'Lembaga\Pengaduan::showUmum/$1');
    $routes->post('pengaduan/umum/(:num)/tanggapan', 'Lembaga\Pengaduan::createTanggapanUmum/$1');
    $routes->post('pengaduan/umum/(:num)/status', 'Lembaga\Pengaduan::updateStatusUmum/$1');
    $routes->get('pengaduan/(:num)', 'Lembaga\Pengaduan::show/$1');
    $routes->get('pengaduan/(:num)/export-pdf', 'Lembaga\Pengaduan::exportPdf/$1');
    $routes->get('pengaduan/umum/(:num)/export-pdf', 'Lembaga\Pengaduan::exportPdfUmum/$1');
    $routes->post('pengaduan/(:num)/tanggapan', 'Lembaga\Pengaduan::createTanggapan/$1');
    $routes->post('pengaduan/(:num)/status', 'Lembaga\Pengaduan::updateStatus/$1');
    
    // Profile
    $routes->get('profile', 'Lembaga\Dashboard::profile');
    $routes->post('profile', 'Lembaga\Dashboard::updateProfile');
    
    // Reports for Lembaga
    $routes->get('reports', 'Lembaga\Dashboard::reports');
    $routes->get('reports/export-excel', 'Lembaga\Dashboard::exportExcel');
    $routes->get('reports/export-pdf', 'Lembaga\Dashboard::exportPdf');
});

// ============================================================================
// REKTORAT ROUTES (Protected by RektoratFilter)
// ============================================================================
$routes->group('rektorat', ['filter' => 'rektorat'], function ($routes) {
    $routes->get('/', 'Rektorat\Dashboard::index');
    $routes->get('dashboard', 'Rektorat\Dashboard::index');
    $routes->get('logout', 'Auth\UnifiedAuth::logout');
    
    // Reports
    $routes->get('reports', 'Rektorat\Dashboard::reports');
    $routes->get('reports/export-excel', 'Rektorat\Dashboard::exportExcel');
    $routes->get('reports/export-pdf', 'Rektorat\Dashboard::exportPdf');
    
    // Pengaduan
    $routes->get('pengaduan', 'Rektorat\Dashboard::pengaduan');
    $routes->get('pengaduan/(:num)/(:alpha)', 'Rektorat\Dashboard::showPengaduan/$1/$2');
    $routes->post('pengaduan/(:num)/(:alpha)/tanggapan', 'Rektorat\Dashboard::createTanggapan/$1/$2');
    $routes->post('pengaduan/(:num)/(:alpha)/delete', 'Rektorat\Dashboard::deletePengaduan/$1/$2');
    $routes->get('pengaduan/(:num)/(:alpha)/export-pdf', 'Rektorat\Dashboard::exportPengaduanPdf/$1/$2');
    
    // Profile
    $routes->get('profile', 'Rektorat\Dashboard::profile');
    $routes->post('profile', 'Rektorat\Dashboard::updateProfile');
});
