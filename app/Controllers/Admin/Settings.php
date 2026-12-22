<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingsModel;
use App\Models\ActivityLogModel;
use App\Libraries\Security;

class Settings extends BaseController
{
    protected $settingsModel;
    protected $activityLogModel;
    protected $security;

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
        $this->activityLogModel = new ActivityLogModel();
        $this->security = new Security();
    }

    /**
     * Main settings page
     */
    public function index()
    {
        $settings = $this->settingsModel->getAllGrouped();

        return view('admin/settings/index', [
            'title' => 'Pengaturan - Admin',
            'settings' => $settings,
            'emailSettings' => $this->settingsModel->getEmailSettings(),
            'securitySettings' => $this->settingsModel->getSecuritySettings(),
            'uiSettings' => $this->settingsModel->getUISettings(),
            'performanceSettings' => $this->settingsModel->getPerformanceSettings(),
            'siteSettings' => $this->settingsModel->getSiteSettings(),
            'quickAccessLinks' => $this->settingsModel->getAllQuickAccessLinks(),
            'loginSettings' => $this->settingsModel->getLoginSettings(),
            'appearanceSettings' => $this->settingsModel->getAppearanceSettings(),
            'lembagas' => (new \App\Models\LembagaModel())->orderBy('nama_lembaga', 'ASC')->findAll(),
            'umumRecipientIds' => $this->settingsModel->getUmumRecipientIds(),
        ]);
    }

    /**
     * Save email settings
     */
    public function saveEmail()
    {
        $data = [
            'smtp_host' => $this->request->getPost('smtp_host'),
            'smtp_port' => $this->request->getPost('smtp_port'),
            'smtp_user' => $this->request->getPost('smtp_user'),
            'smtp_crypto' => $this->request->getPost('smtp_crypto'),
            'from_email' => $this->request->getPost('from_email'),
            'from_name' => $this->request->getPost('from_name'),
        ];

        // Only update password if provided
        $smtpPass = $this->request->getPost('smtp_pass');
        if (!empty($smtpPass)) {
            $data['smtp_pass'] = $smtpPass;
        }

        if ($this->settingsModel->updateSettings('email', $data)) {
            $this->logSettingsChange('email');
            return redirect()->to('/admin/settings?tab=email')->with('success', 'Pengaturan email berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save security settings
     */
    public function saveSecurity()
    {
        $data = [
            'max_login_attempts' => $this->request->getPost('max_login_attempts'),
            'lockout_duration' => $this->request->getPost('lockout_duration'),
            'session_timeout' => $this->request->getPost('session_timeout'),
            'min_password_length' => $this->request->getPost('min_password_length'),
            'max_upload_size' => $this->request->getPost('max_upload_size'),
            'enable_rate_limit' => $this->request->getPost('enable_rate_limit') ? '1' : '0',
        ];

        if ($this->settingsModel->updateSettings('security', $data)) {
            $this->logSettingsChange('security');
            return redirect()->to('/admin/settings?tab=security')->with('success', 'Pengaturan keamanan berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save UI settings
     */
    public function saveUI()
    {
        $data = [
            'site_name' => $this->request->getPost('site_name'),
            'site_description' => $this->request->getPost('site_description'),
            'primary_color' => $this->request->getPost('primary_color'),
            'maintenance_mode' => $this->request->getPost('maintenance_mode') ? '1' : '0',
        ];

        // Handle logo upload
        $logo = $this->request->getFile('logo');
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            $validation = $this->security->validateUploadedFile($logo, ['image']);
            
            if ($validation['valid']) {
                $newName = $this->security->generateSecureFilename($logo->getClientName(), 'logo');
                $logo->move(FCPATH . 'img', $newName);
                $data['logo_path'] = 'img/' . $newName;
            } else {
                return redirect()->back()->with('error', $validation['error']);
            }
        }

        if ($this->settingsModel->updateSettings('ui', $data)) {
            $this->logSettingsChange('ui');
            return redirect()->to('/admin/settings?tab=ui')->with('success', 'Pengaturan tampilan berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save performance settings
     */
    public function savePerformance()
    {
        $data = [
            'cache_enabled' => $this->request->getPost('cache_enabled') ? '1' : '0',
            'cache_duration' => $this->request->getPost('cache_duration'),
            'items_per_page' => $this->request->getPost('items_per_page'),
            'lazy_load_images' => $this->request->getPost('lazy_load_images') ? '1' : '0',
        ];

        if ($this->settingsModel->updateSettings('performance', $data)) {
            $this->logSettingsChange('performance');
            return redirect()->to('/admin/settings?tab=performance')->with('success', 'Pengaturan performa berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Test email configuration
     */
    public function testEmail()
    {
        $email = service('email');
        
        $config = [
            'protocol' => 'smtp',
            'SMTPHost' => $this->request->getPost('smtp_host'),
            'SMTPPort' => (int)$this->request->getPost('smtp_port'),
            'SMTPUser' => $this->request->getPost('smtp_user'),
            'SMTPPass' => $this->request->getPost('smtp_pass'),
            'SMTPCrypto' => $this->request->getPost('smtp_crypto'),
            'mailType' => 'html',
        ];

        $email->initialize($config);
        $email->setFrom($this->request->getPost('from_email'), $this->request->getPost('from_name'));
        $email->setTo($this->request->getPost('test_email'));
        $email->setSubject('Test Email - Pengaduan ITB Tuban');
        $email->setMessage('<h1>Test Email</h1><p>Konfigurasi email berhasil!</p>');

        if ($email->send()) {
            return $this->response->setJSON(['success' => true, 'message' => 'Email test berhasil dikirim!']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal mengirim email. Periksa konfigurasi.']);
    }

    /**
     * Activity logs page
     */
    public function activityLogs()
    {
        $userType = $this->request->getGet('user_type');
        $userType = in_array($userType, ['admin', 'lembaga', 'mahasiswa', 'rektorat', 'umum'], true) ? $userType : null;
        $logs = $this->activityLogModel->getActivities($userType);

        return view('admin/settings/activity_logs', [
            'title' => 'Log Aktivitas - Admin',
            'logs' => $logs,
            'currentUserType' => $userType,
        ]);
    }

    /**
     * Export activity logs to Excel
     */
    public function exportActivityLogs()
    {
        $userType = $this->request->getGet('user_type');
        $userType = in_array($userType, ['admin', 'lembaga', 'mahasiswa', 'rektorat', 'umum'], true) ? $userType : null;
        $logs = $this->activityLogModel->getActivities($userType);

        $filename = 'activity_logs_' . date('Y-m-d_His') . '.xlsx';
        
        // Create Excel file using PHPExcel-style output (simple HTML table for Excel)
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename=' . $filename);
        
        echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
        echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>';
        echo '<table border="1">';
        echo '<tr style="background-color: #4472C4; color: white; font-weight: bold;">';
        echo '<td>Waktu</td><td>User</td><td>Role</td><td>Aksi</td><td>Deskripsi</td><td>IP Address</td>';
        echo '</tr>';
        
        foreach ($logs as $log) {
            echo '<tr>';
            echo '<td>' . date('d M Y H:i', strtotime($log['created_at'])) . '</td>';
            echo '<td>' . esc($log['user_name'] ?? '-') . '</td>';
            echo '<td>' . esc(ucfirst($log['user_type'] ?? '-')) . '</td>';
            echo '<td>' . esc($log['action'] ?? '-') . '</td>';
            echo '<td>' . esc($log['description'] ?? '-') . '</td>';
            echo '<td>' . esc($log['ip_address'] ?? '-') . '</td>';
            echo '</tr>';
        }
        
        echo '</table></body></html>';
        
        // Log the export action
        $this->logActivity('LOG_EXPORT', 'Melakukan ekspor log aktivitas ke Excel');
        exit;
    }

    /**
     * Delete a single activity log
     */
    public function deleteActivityLog($id)
    {
        if ($this->activityLogModel->delete($id)) {
            return redirect()->back()->with('success', 'Log aktivitas berhasil dihapus.');
        }
        return redirect()->back()->with('error', 'Gagal menghapus log.');
    }

    /**
     * Clear old logs
     */
    public function clearOldLogs()
    {
        $days = (int)($this->request->getPost('days') ?? 90);
        $deleted = $this->activityLogModel->cleanOld($days);

        return redirect()->to('/admin/settings/activity-logs')
                        ->with('success', "Berhasil menghapus {$deleted} log lama.");
    }

    /**
     * Clear cache
     */
    public function clearCache()
    {
        $cache = \Config\Services::cache();
        $cache->clean();

        return redirect()->to('/admin/settings?tab=performance')
                        ->with('success', 'Cache berhasil dibersihkan.');
    }

    /**
     * Log settings change
     */
    protected function logSettingsChange(string $category): void
    {
        $this->logActivity('SETTINGS_UPDATE', "Memperbarui pengaturan {$category}", ['category' => $category]);
    }

    /**
     * Generic log activity helper
     */
    protected function logActivity(string $action, string $description, array $data = []): void
    {
        try {
            $adminId = session()->get('admin_id') ?? 0;
            $adminNama = session()->get('admin_nama') ?? 'Admin';
            
            $this->activityLogModel->logActivity(
                'admin',
                (int)$adminId,
                $adminNama,
                $action,
                $description,
                $data
            );
        } catch (\Exception $e) {
            log_message('error', 'Failed to log administrative action: ' . $e->getMessage());
        }
    }

    /**
     * Save site branding settings
     */
    public function saveSite()
    {
        $data = [
            'site_name' => $this->request->getPost('site_name'),
            'institution_name' => $this->request->getPost('institution_name'),
            'institution_short' => $this->request->getPost('institution_short'),
            'site_tagline' => $this->request->getPost('site_tagline'),
            'site_description' => $this->request->getPost('site_description'),
        ];

        // Handle logo upload
        $logo = $this->request->getFile('site_logo');
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            $validation = $this->security->validateUploadedFile($logo, ['image']);
            if ($validation['valid']) {
                $newName = $this->security->generateSecureFilename($logo->getClientName(), 'logo');
                $logo->move(FCPATH . 'img', $newName);
                $data['site_logo'] = 'img/' . $newName;
            }
        }

        // Handle favicon upload
        $favicon = $this->request->getFile('site_favicon');
        if ($favicon && $favicon->isValid() && !$favicon->hasMoved()) {
            $extension = strtolower($favicon->getExtension());
            $allowedFavicon = ['ico', 'png', 'jpg', 'jpeg', 'gif', 'webp'];
            $validation = $this->security->validateUploadedFile(
                $favicon,
                $extension === 'ico'
                    ? ['image', 'image/x-icon', 'image/vnd.microsoft.icon']
                    : ['image']
            );

            if (in_array($extension, $allowedFavicon, true) && $validation['valid']) {
                $safeName = $this->security->generateSecureFilename($favicon->getClientName(), 'favicon');
                if ($extension === 'ico') {
                    $safeName = 'favicon_' . bin2hex(random_bytes(8)) . '.ico';
                }
                $favicon->move(FCPATH . 'img', $safeName);
                $data['site_favicon'] = 'img/' . $safeName;
            } else {
                return redirect()->back()->with('error', 'Favicon tidak valid. Gunakan file ICO/PNG/JPG/GIF/WEBP.');
            }
        }

        if ($this->settingsModel->updateSettings('site', $data)) {
            $this->logSettingsChange('site branding');
            return redirect()->to('/admin/settings?tab=site')->with('success', 'Pengaturan branding berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save contact settings
     */
    public function saveContact()
    {
        $data = [
            'contact_email' => $this->request->getPost('contact_email'),
            'contact_phone' => $this->request->getPost('contact_phone'),
            'contact_address' => $this->request->getPost('contact_address'),
        ];

        if ($this->settingsModel->updateSettings('site', $data)) {
            $this->logSettingsChange('contact info');
            return redirect()->to('/admin/settings?tab=site')->with('success', 'Informasi kontak berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save social media settings
     */
    public function saveSocial()
    {
        $data = [
            'social_website' => $this->request->getPost('social_website'),
            'social_facebook' => $this->request->getPost('social_facebook'),
            'social_instagram' => $this->request->getPost('social_instagram'),
            'social_youtube' => $this->request->getPost('social_youtube'),
        ];

        if ($this->settingsModel->updateSettings('site', $data)) {
            $this->logSettingsChange('social media');
            return redirect()->to('/admin/settings?tab=site')->with('success', 'Media sosial berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save footer settings
     */
    public function saveFooter()
    {
        $data = [
            'footer_text' => $this->request->getPost('footer_text'),
        ];

        if ($this->settingsModel->updateSettings('site', $data)) {
            $this->logSettingsChange('footer');
            return redirect()->to('/admin/settings?tab=site')->with('success', 'Teks footer berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save quick access links
     */
    public function saveQuickAccess()
    {
        $links = [];
        $ids = $this->request->getPost('id') ?? [];
        $names = $this->request->getPost('name') ?? [];
        $urls = $this->request->getPost('url') ?? [];
        $icons = $this->request->getPost('icon') ?? [];
        $visibles = $this->request->getPost('visible') ?? [];
        $orders = $this->request->getPost('order') ?? [];

        // Build array from rows
        if (!empty($ids)) {
            foreach ($ids as $key => $id) {
                if (!empty($names[$key]) && !empty($urls[$key])) {
                    $links[] = [
                        'id' => $id,
                        'name' => $names[$key],
                        'url' => $urls[$key],
                        'icon' => $icons[$key] ?? 'fas fa-link',
                        'visible' => isset($visibles[$key]) ? true : false,
                        'order' => (int)($orders[$key] ?? $key + 1)
                    ];
                }
            }
        }

        if ($this->settingsModel->saveQuickAccessLinks($links)) {
            $this->logSettingsChange('quick access');
            return redirect()->to('/admin/settings?tab=site')->with('success', 'Menu akses cepat berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save lembaga recipients for pengaduan umum
     */
    public function saveUmumRecipients()
    {
        $ids = $this->request->getPost('umum_recipient_ids') ?? [];
        $ids = is_array($ids) ? $ids : [$ids];

        if ($this->settingsModel->saveUmumRecipientIds($ids)) {
            $this->logSettingsChange('penerima pengaduan umum');
            return redirect()->to('/admin/settings?tab=umum')->with('success', 'Lembaga penerima pengaduan umum berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save login settings
     */
    public function saveLogin()
    {
        $data = [
            'unified_login' => $this->request->getPost('unified_login') ? 'true' : 'false',
            'login_url' => $this->request->getPost('login_url'),
            'default_role' => $this->request->getPost('default_role'),
        ];

        if ($this->settingsModel->saveLoginSettings($data)) {
            $this->logSettingsChange('login settings');
            return redirect()->to('/admin/settings?tab=login')->with('success', 'Pengaturan login berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save appearance/color settings
     */
    public function saveAppearance()
    {
        $data = [
            'primary_color' => $this->request->getPost('primary_color'),
            'secondary_color' => $this->request->getPost('secondary_color'),
            'accent_color' => $this->request->getPost('accent_color'),
            'danger_color' => $this->request->getPost('danger_color'),
            'success_color' => $this->request->getPost('success_color'),
            'warning_color' => $this->request->getPost('warning_color'),
            'background_color' => $this->request->getPost('background_color'),
            'card_color' => $this->request->getPost('card_color'),
            'text_primary' => $this->request->getPost('text_primary'),
            'text_secondary' => $this->request->getPost('text_secondary'),
            'border_color' => $this->request->getPost('border_color'),
        ];

        if ($this->settingsModel->saveAppearanceSettings($data)) {
            $this->logSettingsChange('appearance');
            return redirect()->to('/admin/settings?tab=appearance')->with('success', 'Pengaturan warna berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }

    /**
     * Save success message settings
     */
    public function saveSuccessMessage()
    {
        $data = [
            'success_title' => $this->request->getPost('success_title'),
            'success_message' => $this->request->getPost('success_message'),
            'success_promo' => $this->request->getPost('success_promo'),
            'success_button1_text' => $this->request->getPost('success_button1_text'),
            'success_button1_url' => $this->request->getPost('success_button1_url'),
            'success_button2_text' => $this->request->getPost('success_button2_text'),
            'success_button2_url' => $this->request->getPost('success_button2_url'),
        ];

        if ($this->settingsModel->updateSettings('site', $data)) {
            $this->logSettingsChange('success message');
            return redirect()->to('/admin/settings?tab=success-message')->with('success', 'Pesan sukses berhasil disimpan.');
        }

        return redirect()->back()->with('error', 'Gagal menyimpan pengaturan.');
    }
}

