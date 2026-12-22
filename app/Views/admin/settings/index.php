<?= $this->extend('layouts/shadmin') ?>

<?php $this->setData(['pageTitle' => 'Pengaturan', 'rolePrefix' => 'admin']) ?>





<?= $this->section('main') ?>
<?php $currentTab = $_GET['tab'] ?? 'site'; ?>

<!-- Tab Navigation -->
<div class="flex flex-wrap gap-2 mb-6 border-b pb-3">
    <a href="?tab=site" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentTab === 'site' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
        <i class="fas fa-building mr-2"></i>Informasi Situs
    </a>
    <a href="?tab=success-message" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentTab === 'success-message' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
        <i class="fas fa-check-circle mr-2"></i>Pesan Sukses
    </a>
    <a href="?tab=appearance" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentTab === 'appearance' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
        <i class="fas fa-palette mr-2"></i>Warna Sistem
    </a>
    <a href="?tab=quick-access" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentTab === 'quick-access' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
        <i class="fas fa-list mr-2"></i>Menu Akses
    </a>
    <a href="?tab=login" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentTab === 'login' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
        <i class="fas fa-key mr-2"></i>Sistem Login
    </a>
    <a href="?tab=umum" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentTab === 'umum' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
        <i class="fas fa-users mr-2"></i>Penerima Pengaduan Umum
    </a>
    <a href="?tab=email" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentTab === 'email' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
        <i class="fas fa-envelope mr-2"></i>Email
    </a>
    <a href="?tab=security" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentTab === 'security' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
        <i class="fas fa-shield-alt mr-2"></i>Keamanan
    </a>
    <a href="?tab=performance" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors <?= $currentTab === 'performance' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">
        <i class="fas fa-tachometer-alt mr-2"></i>Performa
    </a>
    <a href="<?= base_url('admin/settings/activity-logs') ?>" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-700 hover:bg-gray-200">
        <i class="fas fa-history mr-2"></i>Log Aktivitas
    </a>
</div>

<!-- Site Info Settings -->
<?php if ($currentTab === 'site'): ?>
<div class="space-y-6">
    <!-- Branding -->
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-id-card text-primary mr-3"></i>Informasi Institusi</h3>
            <p class="text-sm text-muted-foreground mt-1">Logo, nama, dan identitas website</p>
        </div>
        <form method="POST" action="<?= base_url('admin/settings/site') ?>" enctype="multipart/form-data" class="p-6 space-y-5">
            <?= csrf_field() ?>
            
            <!-- Logo & Favicon Preview -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center gap-4 p-4 bg-muted rounded-lg">
                    <img src="<?= base_url(esc($siteSettings['site_logo'] ?? 'img/logoitb.png')) ?>" alt="Logo" class="w-16 h-16 object-contain rounded-lg bg-white border">
                    <div class="flex-1">
                        <label class="text-sm font-medium block mb-2">Logo Website</label>
                        <input type="file" name="site_logo" accept="image/*" class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm">
                        <p class="text-xs text-muted-foreground mt-1">PNG/JPG, max 2MB</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-4 bg-muted rounded-lg">
                    <img src="<?= base_url(esc($siteSettings['site_favicon'] ?? 'img/logoitb.png')) ?>" alt="Favicon" class="w-16 h-16 object-contain rounded-lg bg-white border">
                    <div class="flex-1">
                        <label class="text-sm font-medium block mb-2">Favicon</label>
                        <input type="file" name="site_favicon" accept="image/*,.ico" class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm">
                        <p class="text-xs text-muted-foreground mt-1">ICO/PNG, 32x32 atau 64x64</p>
                    </div>
                </div>
            </div>
            
            <!-- Site Names -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-2">
                    <label class="text-sm font-medium">Nama Website <span class="text-destructive">*</span></label>
                    <input type="text" name="site_name" value="<?= esc($siteSettings['site_name'] ?? 'Pengaduan ITB Tuban') ?>" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium">Nama Institusi <span class="text-destructive">*</span></label>
                    <input type="text" name="institution_name" value="<?= esc($siteSettings['institution_name'] ?? 'Institut Teknologi dan Bisnis Tuban') ?>" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium">Singkatan Institusi</label>
                    <input type="text" name="institution_short" value="<?= esc($siteSettings['institution_short'] ?? 'ITB Tuban') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium">Tagline</label>
                    <input type="text" name="site_tagline" value="<?= esc($siteSettings['site_tagline'] ?? 'Layanan Pengaduan Online') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                </div>
            </div>
            
            <div class="space-y-2">
                <label class="text-sm font-medium">Deskripsi Website</label>
                <textarea name="site_description" rows="2" class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm"><?= esc($siteSettings['site_description'] ?? '') ?></textarea>
            </div>
            
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
                <i class="fas fa-save mr-2"></i>Simpan Branding
            </button>
        </form>
    </div>
    
    <!-- Contact Info -->
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-address-book text-primary mr-3"></i>Informasi Kontak</h3>
            <p class="text-sm text-muted-foreground mt-1">Alamat, telepon, dan email kontak</p>
        </div>
        <form method="POST" action="<?= base_url('admin/settings/contact') ?>" class="p-6 space-y-5">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-2">
                    <label class="text-sm font-medium">Email Kontak</label>
                    <input type="email" name="contact_email" value="<?= esc($siteSettings['contact_email'] ?? '') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="info@itbtuban.ac.id">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium">Telepon</label>
                    <input type="text" name="contact_phone" value="<?= esc($siteSettings['contact_phone'] ?? '') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="(0356) 123456">
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Alamat</label>
                <textarea name="contact_address" rows="2" class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="Jl. Raya Perbon..."><?= esc($siteSettings['contact_address'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
                <i class="fas fa-save mr-2"></i>Simpan Kontak
            </button>
        </form>
    </div>
    
    <!-- Social Links -->
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-share-alt text-primary mr-3"></i>Media Sosial</h3>
            <p class="text-sm text-muted-foreground mt-1">Link ke website dan media sosial</p>
        </div>
        <form method="POST" action="<?= base_url('admin/settings/social') ?>" class="p-6 space-y-5">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="space-y-2">
                    <label class="text-sm font-medium"><i class="fas fa-globe text-blue-500 mr-2"></i>Website Resmi</label>
                    <input type="url" name="social_website" value="<?= esc($siteSettings['social_website'] ?? '') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="https://itbtuban.ac.id">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium"><i class="fab fa-facebook text-blue-600 mr-2"></i>Facebook</label>
                    <input type="url" name="social_facebook" value="<?= esc($siteSettings['social_facebook'] ?? '') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="https://facebook.com/...">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium"><i class="fab fa-instagram text-pink-500 mr-2"></i>Instagram</label>
                    <input type="url" name="social_instagram" value="<?= esc($siteSettings['social_instagram'] ?? '') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="https://instagram.com/...">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium"><i class="fab fa-youtube text-red-500 mr-2"></i>YouTube</label>
                    <input type="url" name="social_youtube" value="<?= esc($siteSettings['social_youtube'] ?? '') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="https://youtube.com/...">
                </div>
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
                <i class="fas fa-save mr-2"></i>Simpan Media Sosial
            </button>
        </form>
    </div>
    
    <!-- Footer -->
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-shoe-prints text-primary mr-3"></i>Teks Footer</h3>
        </div>
        <form method="POST" action="<?= base_url('admin/settings/footer') ?>" class="p-6 space-y-5">
            <?= csrf_field() ?>
            <div class="space-y-2">
                <label class="text-sm font-medium">Copyright / Footer Text</label>
                <input type="text" name="footer_text" value="<?= esc($siteSettings['footer_text'] ?? '') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="© 2026 Institut Teknologi dan Bisnis Tuban">
                <p class="text-xs text-muted-foreground">Kosongkan untuk menggunakan format default</p>
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
                <i class="fas fa-save mr-2"></i>Simpan Footer
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Success Message Settings -->
<?php if ($currentTab === 'success-message'): ?>
<div class="rounded-xl border bg-card shadow-sm">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-check-circle text-green-600 mr-3"></i>Pengaturan Pesan Sukses</h3>
        <p class="text-sm text-muted-foreground mt-1">Kustomisasi popup pesan setelah pengaduan berhasil dikirim</p>
    </div>
    <form method="POST" action="<?= base_url('admin/settings/success-message') ?>" enctype="multipart/form-data" class="p-6 space-y-5">
        <?= csrf_field() ?>
        
        <!-- Preview -->
        <div class="bg-muted/30 p-4 rounded-lg border">
            <p class="text-sm font-medium mb-3">Preview:</p>
            <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-t-xl p-6 text-center relative">
                <button type="button" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/20 text-white hover:bg-white/30 flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
                <div class="w-16 h-16 mx-auto bg-white/20 rounded-full flex items-center justify-center mb-3">
                    <i class="fas fa-check text-3xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-white"><?= esc($siteSettings['success_title'] ?? 'Terima Kasih!') ?></h4>
            </div>
            <div class="bg-white p-6 text-center rounded-b-xl">
                <p class="text-gray-600 text-sm mb-2"><?= esc($siteSettings['success_message'] ?? 'Pengaduan Anda telah berhasil dikirim.') ?></p>
                <?php if (!empty($siteSettings['success_promo'])): ?>
                <div class="my-4 text-left">
                    <!-- Data is pre-sanitized by Sanitizer library -->
                    <?= $siteSettings['success_promo'] ?>
                </div>
                <?php endif; ?>
                <div class="flex gap-2 justify-center mt-4">
                    <span class="px-4 py-2 bg-blue-500 text-white text-sm rounded-lg"><?= esc($siteSettings['success_button1_text'] ?? 'Kirim Lagi') ?></span>
                    <span class="px-4 py-2 border border-gray-300 text-gray-700 text-sm rounded-lg"><?= esc($siteSettings['success_button2_text'] ?? 'Lihat Statistik') ?></span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="space-y-2 md:col-span-2">
                <label class="text-sm font-medium">Judul Pesan</label>
                <input type="text" name="success_title" value="<?= esc($siteSettings['success_title'] ?? 'Terima Kasih!') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2 md:col-span-2">
                <label class="text-sm font-medium">Isi Pesan</label>
                <textarea name="success_message" rows="3" class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm"><?= esc($siteSettings['success_message'] ?? 'Pengaduan Anda telah berhasil dikirim. Kami akan memprosesnya secepatnya.') ?></textarea>
            </div>
            <div class="space-y-2 md:col-span-2">
                <label class="text-sm font-medium">Konten Promo/Informasi (HTML)</label>
                <textarea name="success_promo" rows="5" class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm font-mono" placeholder="<img src='...' /> atau <iframe src='...'></iframe>"><?= esc($siteSettings['success_promo'] ?? '') ?></textarea>
                <p class="text-xs text-muted-foreground">Bisa masukan tag HTML untuk gambar, video embed, atau informasi promo kampus</p>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Tombol 1 - Teks</label>
                <input type="text" name="success_button1_text" value="<?= esc($siteSettings['success_button1_text'] ?? 'Kirim Pengaduan Lagi') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Tombol 1 - URL</label>
                <input type="text" name="success_button1_url" value="<?= esc($siteSettings['success_button1_url'] ?? '/#pengaduan-form') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Tombol 2 - Teks</label>
                <input type="text" name="success_button2_text" value="<?= esc($siteSettings['success_button2_text'] ?? 'Lihat Statistik') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Tombol 2 - URL</label>
                <input type="text" name="success_button2_url" value="<?= esc($siteSettings['success_button2_url'] ?? '/statistik') ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
        </div>
        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
            <i class="fas fa-save mr-2"></i>Simpan
        </button>
    </form>
</div>
<?php endif; ?>

<!-- Email Settings -->
<?php if ($currentTab === 'email'): ?>
<div class="rounded-xl border bg-card shadow-sm">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-envelope text-primary mr-3"></i>Pengaturan Email SMTP</h3>
        <p class="text-sm text-muted-foreground mt-1">Konfigurasi untuk mengirim email notifikasi dan reset password</p>
    </div>
    <form method="POST" action="<?= base_url('admin/settings/email') ?>" class="p-6 space-y-5">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="space-y-2">
                <label class="text-sm font-medium">SMTP Host</label>
                <input type="text" name="smtp_host" value="<?= esc($emailSettings['smtp_host']) ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="smtp.gmail.com">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">SMTP Port</label>
                <input type="number" name="smtp_port" value="<?= esc($emailSettings['smtp_port']) ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="587">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">SMTP Username</label>
                <input type="text" name="smtp_user" value="<?= esc($emailSettings['smtp_user']) ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="email@example.com">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">SMTP Password</label>
                <input type="password" name="smtp_pass" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" placeholder="Kosongkan jika tidak mengubah">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Enkripsi</label>
                <select name="smtp_crypto" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                    <option value="tls" <?= $emailSettings['smtp_crypto'] === 'tls' ? 'selected' : '' ?>>TLS</option>
                    <option value="ssl" <?= $emailSettings['smtp_crypto'] === 'ssl' ? 'selected' : '' ?>>SSL</option>
                </select>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">From Email</label>
                <input type="email" name="from_email" value="<?= esc($emailSettings['from_email']) ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2 md:col-span-2">
                <label class="text-sm font-medium">From Name</label>
                <input type="text" name="from_name" value="<?= esc($emailSettings['from_name']) ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
        </div>
        <div class="flex gap-3 pt-4">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
                <i class="fas fa-save mr-2"></i>Simpan
            </button>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- Security Settings -->
<?php if ($currentTab === 'security'): ?>
<div class="rounded-xl border bg-card shadow-sm">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-shield-alt text-primary mr-3"></i>Pengaturan Keamanan</h3>
        <p class="text-sm text-muted-foreground mt-1">Konfigurasi keamanan sistem dan proteksi</p>
    </div>
    <form method="POST" action="<?= base_url('admin/settings/security') ?>" class="p-6 space-y-5">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="space-y-2">
                <label class="text-sm font-medium">Max Login Attempts</label>
                <input type="number" name="max_login_attempts" value="<?= esc($securitySettings['max_login_attempts']) ?>" min="3" max="10" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                <p class="text-xs text-muted-foreground">Jumlah percobaan login sebelum dikunci</p>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Lockout Duration (menit)</label>
                <input type="number" name="lockout_duration" value="<?= esc($securitySettings['lockout_duration']) ?>" min="5" max="120" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Session Timeout (menit)</label>
                <input type="number" name="session_timeout" value="<?= esc($securitySettings['session_timeout']) ?>" min="15" max="480" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Min Password Length</label>
                <input type="number" name="min_password_length" value="<?= esc($securitySettings['min_password_length']) ?>" min="6" max="20" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Max Upload Size (MB)</label>
                <input type="number" name="max_upload_size" value="<?= esc($securitySettings['max_upload_size'] ?? '5') ?>" min="1" max="50" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="flex items-center">
                    <input type="checkbox" name="enable_rate_limit" value="1" <?= ($securitySettings['enable_rate_limit'] ?? '1') === '1' ? 'checked' : '' ?> class="rounded border-gray-300 text-primary focus:ring-primary h-4 w-4 mr-2">
                    <span class="text-sm font-medium">Aktifkan Rate Limiting</span>
                </label>
                <p class="text-xs text-muted-foreground">Batasi jumlah request untuk mencegah abuse</p>
            </div>
        </div>
        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
            <i class="fas fa-save mr-2"></i>Simpan
        </button>
    </form>
</div>
<?php endif; ?>

<!-- UI Settings -->
<?php if ($currentTab === 'ui'): ?>
<div class="rounded-xl border bg-card shadow-sm">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-palette text-primary mr-3"></i>Pengaturan Tampilan</h3>
        <p class="text-sm text-muted-foreground mt-1">Kustomisasi tampilan website</p>
    </div>
    <form method="POST" action="<?= base_url('admin/settings/ui') ?>" enctype="multipart/form-data" class="p-6 space-y-5">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="space-y-2 md:col-span-2">
                <label class="text-sm font-medium">Nama Website</label>
                <input type="text" name="site_name" value="<?= esc($uiSettings['site_name']) ?>" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2 md:col-span-2">
                <label class="text-sm font-medium">Deskripsi Website</label>
                <textarea name="site_description" rows="2" class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm"><?= esc($uiSettings['site_description']) ?></textarea>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Warna Primer</label>
                <div class="flex gap-3">
                    <input type="color" name="primary_color" value="<?= esc($uiSettings['primary_color']) ?>" class="h-10 w-14 rounded-md border border-input cursor-pointer">
                    <input type="text" value="<?= esc($uiSettings['primary_color']) ?>" class="flex h-10 flex-1 rounded-md border border-input bg-background px-3 py-2 text-sm" disabled>
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Upload Logo Baru</label>
                <input type="file" name="logo" accept="image/*" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm file:border-0 file:bg-transparent file:text-sm">
            </div>
            <div class="space-y-2 md:col-span-2">
                <label class="flex items-center">
                    <input type="checkbox" name="maintenance_mode" value="1" <?= ($uiSettings['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' ?> class="rounded border-gray-300 text-primary focus:ring-primary h-4 w-4 mr-2">
                    <span class="text-sm font-medium">Mode Maintenance</span>
                </label>
                <p class="text-xs text-muted-foreground">Aktifkan untuk menonaktifkan akses publik sementara</p>
            </div>
        </div>
        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
            <i class="fas fa-save mr-2"></i>Simpan
        </button>
    </form>
</div>
<?php endif; ?>

<!-- Appearance/Color Settings -->
<?php if ($currentTab === 'appearance'): ?>
<div class="space-y-6">
    <div class="rounded-xl border bg-card shadow-sm">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-palette text-gray-700 mr-3"></i>Palet Warna Sistem</h3>
            <p class="text-sm text-gray-500 mt-1">Kustomisasi warna untuk frontend dan backend</p>
        </div>
        <form method="POST" action="<?= base_url('admin/settings/appearance') ?>" class="p-6 space-y-6">
            <?= csrf_field() ?>
            
            <!-- Primary Colors -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 mb-4">Warna Utama</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Primary</label>
                        <div class="flex gap-3">
                            <input type="color" name="primary_color" value="<?= esc($appearanceSettings['primary_color'] ?? '#0f172a') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="text" value="<?= esc($appearanceSettings['primary_color'] ?? '#0f172a') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Secondary</label>
                        <div class="flex gap-3">
                            <input type="color" name="secondary_color" value="<?= esc($appearanceSettings['secondary_color'] ?? '#3b82f6') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="text" value="<?= esc($appearanceSettings['secondary_color'] ?? '#3b82f6') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Accent</label>
                        <div class="flex gap-3">
                            <input type="color" name="accent_color" value="<?= esc($appearanceSettings['accent_color'] ?? '#10b981') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="text" value="<?= esc($appearanceSettings['accent_color'] ?? '#10b981') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Colors -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 mb-4">Warna Status</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Success</label>
                        <div class="flex gap-3">
                            <input type="color" name="success_color" value="<?= esc($appearanceSettings['success_color'] ?? '#22c55e') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="text" value="<?= esc($appearanceSettings['success_color'] ?? '#22c55e') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Warning</label>
                        <div class="flex gap-3">
                            <input type="color" name="warning_color" value="<?= esc($appearanceSettings['warning_color'] ?? '#f59e0b') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="text" value="<?= esc($appearanceSettings['warning_color'] ?? '#f59e0b') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Danger/Error</label>
                        <div class="flex gap-3">
                            <input type="color" name="danger_color" value="<?= esc($appearanceSettings['danger_color'] ?? '#ef4444') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="text" value="<?= esc($appearanceSettings['danger_color'] ?? '#ef4444') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Background Colors -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 mb-4">Warna Background & Kartu</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Background</label>
                        <div class="flex gap-3">
                            <input type="color" name="background_color" value="<?= esc($appearanceSettings['background_color'] ?? '#f8fafc') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="text" value="<?= esc($appearanceSettings['background_color'] ?? '#f8fafc') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Card</label>
                        <div class="flex gap-3">
                            <input type="color" name="card_color" value="<?= esc($appearanceSettings['card_color'] ?? '#ffffff') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="text" value="<?= esc($appearanceSettings['card_color'] ?? '#ffffff') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Text Colors -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 mb-4">Warna Teks</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Text Primary</label>
                        <div class="flex gap-3">
                            <input type="color" name="text_primary" value="<?= esc($appearanceSettings['text_primary'] ?? '#1e293b') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="text" value="<?= esc($appearanceSettings['text_primary'] ?? '#1e293b') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700">Text Secondary</label>
                        <div class="flex gap-3">
                            <input type="color" name="text_secondary" value="<?= esc($appearanceSettings['text_secondary'] ?? '#64748b') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                            <input type="text" value="<?= esc($appearanceSettings['text_secondary'] ?? '#64748b') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Border Color -->
            <div>
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700">Border</label>
                    <div class="flex gap-3 max-w-sm">
                        <input type="color" name="border_color" value="<?= esc($appearanceSettings['border_color'] ?? '#e2e8f0') ?>" class="h-10 w-14 rounded-lg border border-gray-300 cursor-pointer">
                        <input type="text" value="<?= esc($appearanceSettings['border_color'] ?? '#e2e8f0') ?>" class="flex h-10 flex-1 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-600" readonly>
                    </div>
                </div>
            </div>

            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-gray-900 text-white h-10 px-6 text-sm font-medium hover:bg-gray-800">
                <i class="fas fa-save mr-2"></i>Simpan Perubahan
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Performance Settings -->
<?php if ($currentTab === 'performance'): ?>
<div class="rounded-xl border bg-card shadow-sm">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-tachometer-alt text-primary mr-3"></i>Pengaturan Performa</h3>
        <p class="text-sm text-muted-foreground mt-1">Optimasi performa aplikasi</p>
    </div>
    <form method="POST" action="<?= base_url('admin/settings/performance') ?>" class="p-6 space-y-5">
        <?= csrf_field() ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="space-y-2">
                <label class="flex items-center">
                    <input type="checkbox" name="cache_enabled" value="1" <?= ($performanceSettings['cache_enabled'] ?? '1') === '1' ? 'checked' : '' ?> class="rounded border-gray-300 text-primary focus:ring-primary h-4 w-4 mr-2">
                    <span class="text-sm font-medium">Aktifkan Cache</span>
                </label>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Durasi Cache (detik)</label>
                <input type="number" name="cache_duration" value="<?= esc($performanceSettings['cache_duration']) ?>" min="60" max="86400" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-medium">Items per Page</label>
                <input type="number" name="items_per_page" value="<?= esc($performanceSettings['items_per_page']) ?>" min="5" max="50" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
            </div>
            <div class="space-y-2">
                <label class="flex items-center">
                    <input type="checkbox" name="lazy_load_images" value="1" <?= ($performanceSettings['lazy_load_images'] ?? '1') === '1' ? 'checked' : '' ?> class="rounded border-gray-300 text-primary focus:ring-primary h-4 w-4 mr-2">
                    <span class="text-sm font-medium">Lazy Load Images</span>
                </label>
            </div>
        </div>
        <div class="flex gap-3 pt-4">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
                <i class="fas fa-save mr-2"></i>Simpan
            </button>
            <form method="POST" action="<?= base_url('admin/settings/clear-cache') ?>" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="inline-flex items-center justify-center rounded-md border border-input bg-background h-10 px-4 text-sm font-medium hover:bg-accent">
                    <i class="fas fa-trash mr-2"></i>Clear Cache
                </button>
            </form>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- Quick Access Settings -->
<?php if ($currentTab === 'quick-access'): ?>
<div class="rounded-xl border bg-card shadow-sm">
    <div class="p-6 border-b flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-list text-primary mr-3"></i>Menu Akses Cepat</h3>
            <p class="text-sm text-muted-foreground mt-1">Kelola link yang muncul di footer dan menu akses cepat</p>
        </div>
        <button type="button" onclick="addQuickAccessRow()" class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg bg-primary/10 text-primary hover:bg-primary/20">
            <i class="fas fa-plus mr-2"></i>Tambah Link
        </button>
    </div>
    <form method="POST" action="<?= base_url('admin/settings/quick-access') ?>" class="p-6">
        <?= csrf_field() ?>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-muted-foreground uppercase bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 rounded-l-lg">Icon (FontAwesome)</th>
                        <th class="px-4 py-3">Nama Label</th>
                        <th class="px-4 py-3">URL Target</th>
                        <th class="px-4 py-3 text-center">Urutan</th>
                        <th class="px-4 py-3 text-center">Tampil</th>
                        <th class="px-4 py-3 rounded-r-lg text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="quickAccessTableBody" class="space-y-4">
                    <?php if (empty($quickAccessLinks)): ?>
                        <!-- Empty State handled by JS check or user adding manually -->
                    <?php else: ?>
                        <?php foreach ($quickAccessLinks as $key => $link): ?>
                        <tr class="border-b last:border-0 hover:bg-muted/50 transition-colors group">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded bg-muted flex items-center justify-center text-muted-foreground">
                                        <i class="<?= esc($link['icon']) ?>"></i>
                                    </div>
                                    <input type="text" name="icon[]" value="<?= esc($link['icon']) ?>" placeholder="fas fa-link" class="flex h-9 w-32 rounded-md border border-input bg-background px-3 py-1 text-xs">
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <input type="hidden" name="id[]" value="<?= esc($link['id']) ?>">
                                <input type="text" name="name[]" value="<?= esc($link['name']) ?>" placeholder="Nama Link" class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm font-medium">
                            </td>
                            <td class="px-4 py-3">
                                <input type="text" name="url[]" value="<?= esc($link['url']) ?>" placeholder="/path/to/page" class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm text-muted-foreground">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <input type="number" name="order[]" value="<?= esc($link['order']) ?>" class="flex h-9 w-16 mx-auto rounded-md border border-input bg-background px-2 py-1 text-center text-sm">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <input type="checkbox" name="visible[]" value="1" <?= ($link['visible'] ?? false) ? 'checked' : '' ?> class="rounded border-gray-300 text-primary focus:ring-primary h-4 w-4">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button type="button" onclick="this.closest('tr').remove()" class="text-destructive hover:bg-destructive/10 p-2 rounded-md transition-colors">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
                <i class="fas fa-save mr-2"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
function addQuickAccessRow() {
    const tbody = document.getElementById('quickAccessTableBody');
    const id = 'new_' + Date.now();
    const row = `
    <tr class="border-b last:border-0 hover:bg-muted/50 transition-colors animate-in fade-in slide-in-from-top-2">
        <td class="px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded bg-muted flex items-center justify-center text-muted-foreground">
                    <i class="fas fa-link"></i>
                </div>
                <input type="text" name="icon[]" value="fas fa-link" placeholder="fas fa-link" class="flex h-9 w-32 rounded-md border border-input bg-background px-3 py-1 text-xs">
            </div>
        </td>
        <td class="px-4 py-3">
            <input type="hidden" name="id[]" value="${id}">
            <input type="text" name="name[]" placeholder="Nama Link" class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm font-medium">
        </td>
        <td class="px-4 py-3">
            <input type="text" name="url[]" placeholder="/path/to/page" class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm text-muted-foreground">
        </td>
        <td class="px-4 py-3 text-center">
            <input type="number" name="order[]" value="99" class="flex h-9 w-16 mx-auto rounded-md border border-input bg-background px-2 py-1 text-center text-sm">
        </td>
        <td class="px-4 py-3 text-center">
            <input type="checkbox" name="visible[]" value="1" checked class="rounded border-gray-300 text-primary focus:ring-primary h-4 w-4">
        </td>
        <td class="px-4 py-3 text-center">
            <button type="button" onclick="this.closest('tr').remove()" class="text-destructive hover:bg-destructive/10 p-2 rounded-md transition-colors">
                <i class="fas fa-trash-alt"></i>
            </button>
        </td>
    </tr>
    `;
    tbody.insertAdjacentHTML('beforeend', row);
}
</script>
<?php endif; ?>

<!-- Pengaduan Umum Recipient Settings -->
<?php if ($currentTab === 'umum'): ?>
<div class="rounded-xl border bg-card shadow-sm">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-users text-primary mr-3"></i>Lembaga Penerima Pengaduan Umum</h3>
        <p class="text-sm text-muted-foreground mt-1">Pilih lembaga tertentu yang berhak melihat dan mengelola pengaduan dari masyarakat umum. Jika tidak ada yang dipilih, pengaduan umum hanya dapat dilihat oleh superadmin dan rektorat.</p>
    </div>
    <form method="POST" action="<?= base_url('admin/settings/umum') ?>" class="p-6 space-y-6">
        <?= csrf_field() ?>
        <?php $selectedIds = $umumRecipientIds ?? []; ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <?php foreach (($lembagas ?? []) as $lembaga): ?>
                <label class="flex items-start gap-3 rounded-lg border border-input bg-background p-4 cursor-pointer hover:bg-accent/50 transition-colors">
                    <input type="checkbox" name="umum_recipient_ids[]" value="<?= (int) $lembaga['id'] ?>"
                        <?= in_array((int) $lembaga['id'], $selectedIds, true) ? 'checked' : '' ?>
                        class="mt-0.5 rounded border-gray-300 text-primary focus:ring-primary h-4 w-4">
                    <span>
                        <span class="block text-sm font-medium text-foreground"><?= esc($lembaga['nama_lembaga']) ?></span>
                        <span class="block text-xs text-muted-foreground"><?= esc($lembaga['username']) ?> &bull; <?= esc($lembaga['email'] ?? '-') ?></span>
                    </span>
                </label>
            <?php endforeach; ?>
            <?php if (empty($lembagas)): ?>
                <p class="text-sm text-muted-foreground col-span-2">Belum ada data lembaga.</p>
            <?php endif; ?>
        </div>
        <div class="pt-4 border-t flex justify-end">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
                <i class="fas fa-save mr-2"></i>Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- Login Settings -->
<?php if ($currentTab === 'login'): ?>
<div class="rounded-xl border bg-card shadow-sm">
    <div class="p-6 border-b">
        <h3 class="text-lg font-semibold flex items-center"><i class="fas fa-key text-primary mr-3"></i>Pengaturan Login</h3>
        <p class="text-sm text-muted-foreground mt-1">Konfigurasi sistem autentikasi dan unified login</p>
    </div>
    <form method="POST" action="<?= base_url('admin/settings/login') ?>" class="p-6 space-y-6">
        <?= csrf_field() ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Unified Login Toggle -->
            <div class="space-y-4">
                <div class="flex items-start space-x-3 p-4 bg-muted/50 rounded-lg border">
                    <input type="checkbox" id="unified_login" name="unified_login" value="1" <?= ($loginSettings['unified_login'] ?? 'true') === 'true' ? 'checked' : '' ?> class="mt-1 rounded border-gray-300 text-primary focus:ring-primary h-5 w-5">
                    <div>
                        <label for="unified_login" class="font-medium text-gray-900">Aktifkan Unified Login</label>
                        <p class="text-sm text-muted-foreground mt-1">
                            Menggunakan satu halaman login untuk semua role (Admin, Lembaga, Mahasiswa). Sistem akan otomatis mendeteksi role berdasarkan username/NIM.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Login Configuration -->
            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="text-sm font-medium">Custom Login URL</label>
                    <div class="flex rounded-md shadow-sm">
                        <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-input bg-muted text-muted-foreground text-sm">
                            <?= base_url() ?>
                        </span>
                        <input type="text" name="login_url" value="<?= esc($loginSettings['login_url'] ?? 'auth/login') ?>" class="flex h-10 flex-1 rounded-none rounded-r-md border border-input bg-background px-3 py-2 text-sm">
                    </div>
                    <p class="text-xs text-muted-foreground">Default: auth/login</p>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium">Default Role (Fallback)</label>
                    <select name="default_role" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                        <option value="mahasiswa" <?= ($loginSettings['default_role'] ?? 'mahasiswa') === 'mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
                        <option value="lembaga" <?= ($loginSettings['default_role'] ?? 'lembaga') === 'lembaga' ? 'selected' : '' ?>>Lembaga</option>
                        <option value="admin" <?= ($loginSettings['default_role'] ?? 'admin') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t flex justify-end">
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-10 px-6 text-sm font-medium shadow hover:bg-primary/90">
                <i class="fas fa-save mr-2"></i>Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
