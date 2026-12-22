<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['category', 'key', 'value', 'type', 'label', 'description'];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Get all settings grouped by category
     */
    public function getAllGrouped(): array
    {
        $settings = $this->orderBy('category', 'ASC')->findAll();
        $grouped = [];
        
        foreach ($settings as $setting) {
            $grouped[$setting['category']][$setting['key']] = $setting;
        }
        
        return $grouped;
    }

    /**
     * Get settings by category
     */
    public function getByCategory(string $category): array
    {
        return $this->where('category', $category)->findAll();
    }

    /**
     * Get single setting value
     */
    public function getValue(string $category, string $key, $default = null)
    {
        $setting = $this->where('category', $category)
                        ->where('key', $key)
                        ->first();
        
        return $setting ? $setting['value'] : $default;
    }

    /**
     * Set setting value (insert or update)
     */
    public function setValue(string $category, string $key, $value, array $meta = []): bool
    {
        $existing = $this->where('category', $category)
                         ->where('key', $key)
                         ->first();
        
        $data = array_merge([
            'category' => $category,
            'key' => $key,
            'value' => $value,
        ], $meta);
        
        if ($existing) {
            return $this->update($existing['id'], $data);
        }
        
        return $this->insert($data) !== false;
    }

    /**
     * Update multiple settings at once
     */
    public function updateSettings(string $category, array $settings): bool
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        foreach ($settings as $key => $value) {
            $this->setValue($category, $key, $value);
        }
        
        $db->transComplete();
        
        return $db->transStatus();
    }

    /**
     * Get email settings
     */
    public function getEmailSettings(): array
    {
        $settings = $this->getByCategory('email');
        $config = [];
        
        foreach ($settings as $s) {
            $config[$s['key']] = $s['value'];
        }
        
        return array_merge([
            'smtp_host' => '',
            'smtp_port' => '587',
            'smtp_user' => '',
            'smtp_pass' => '',
            'smtp_crypto' => 'tls',
            'from_email' => 'noreply@itbtuban.ac.id',
            'from_name' => 'Pengaduan ITB Tuban',
        ], $config);
    }

    /**
     * Get security settings
     */
    public function getSecuritySettings(): array
    {
        $settings = $this->getByCategory('security');
        $config = [];
        
        foreach ($settings as $s) {
            $config[$s['key']] = $s['value'];
        }
        
        return array_merge([
            'max_login_attempts' => '5',
            'lockout_duration' => '30',
            'session_timeout' => '120',
            'require_password_change' => '90',
            'min_password_length' => '6',
            'enable_2fa' => '0',
        ], $config);
    }

    /**
     * Get UI settings
     */
    public function getUISettings(): array
    {
        $settings = $this->getByCategory('ui');
        $config = [];
        
        foreach ($settings as $s) {
            $config[$s['key']] = $s['value'];
        }
        
        return array_merge([
            'site_name' => 'Pengaduan ITB Tuban',
            'site_description' => 'Sistem Pengaduan Online Institut Teknologi dan Bisnis Tuban',
            'primary_color' => '#3B82F6',
            'logo_path' => 'img/logoitb.png',
            'favicon_path' => 'img/logoitb.png',
            'footer_text' => '© ' . date('Y') . ' Institut Teknologi dan Bisnis Tuban',
            'maintenance_mode' => '0',
        ], $config);
    }

    /**
     * Get performance settings
     */
    public function getPerformanceSettings(): array
    {
        $settings = $this->getByCategory('performance');
        $config = [];
        
        foreach ($settings as $s) {
            $config[$s['key']] = $s['value'];
        }
        
        return array_merge([
            'cache_enabled' => '1',
            'cache_duration' => '3600',
            'compress_output' => '1',
            'minify_html' => '0',
            'lazy_load_images' => '1',
            'items_per_page' => '10',
        ], $config);
    }

    /**
     * Get combined site settings for header/footer
     */
    public function getSiteSettings(): array
    {
        $ui = $this->getUISettings();
        $site = $this->getByCategory('site');
        $siteConfig = [];
        
        foreach ($site as $s) {
            $siteConfig[$s['key']] = $s['value'];
        }
        
        return array_merge([
            // Basic info
            'site_name' => $ui['site_name'] ?? 'Pengaduan ITB Tuban',
            'site_description' => $ui['site_description'] ?? 'Sistem Pengaduan Online',
            'site_tagline' => 'Layanan Pengaduan Online',
            'institution_name' => 'Institut Teknologi dan Bisnis Tuban',
            'institution_short' => 'ITB Tuban',
            
            // Branding
            'site_logo' => $ui['logo_path'] ?? 'img/logoitb.png',
            'site_favicon' => $ui['favicon_path'] ?? 'img/logoitb.png',
            'primary_color' => $ui['primary_color'] ?? '#3B82F6',
            
            // Footer
            'footer_text' => $ui['footer_text'] ?? '',
            'footer_about' => 'Sistem informasi pengaduan terpadu untuk civitas akademika dan masyarakat umum.',
            
            // Contact
            'contact_email' => 'info@itbtuban.ac.id',
            'contact_phone' => '',
            'contact_address' => 'Jl. Raya Perbon, Kec. Tuban, Kabupaten Tuban, Jawa Timur',
            
            // Social
            'social_website' => 'https://itbtuban.ac.id',
            'social_facebook' => '',
            'social_instagram' => '',
            'social_youtube' => '',
            'social_twitter' => '',

            // Success Message Settings
            'success_title' => 'Terima Kasih!',
            'success_message' => 'Pengaduan Anda telah berhasil dikirim. Kami akan memprosesnya secepatnya.',
            'success_promo' => '',
            'success_button1_text' => 'Kirim Pengaduan Lagi',
            'success_button1_url' => '/#pengaduan-form',
            'success_button2_text' => 'Lihat Statistik',
            'success_button2_url' => '/statistik',
        ], $siteConfig);
    }

    /**
     * Get quick access links for footer
     */
    public function getQuickAccessLinks(): array
    {
        $setting = $this->where('key', 'quick_access_links')
                        ->where('category', 'site')
                        ->first();
        
        if ($setting && !empty($setting['value'])) {
            $links = json_decode($setting['value'], true);
            if (is_array($links)) {
                // Filter visible links and sort by order
                $visible = array_filter($links, fn($l) => $l['visible'] ?? true);
                usort($visible, fn($a, $b) => ($a['order'] ?? 0) - ($b['order'] ?? 0));
                return $visible;
            }
        }
        
        // Default links - only show mahasiswa login
        return [
            ['id' => '1', 'icon' => 'fas fa-user-graduate', 'name' => 'Login Mahasiswa', 'url' => '/auth/mahasiswa', 'visible' => true, 'order' => 1],
            ['id' => '2', 'icon' => 'fas fa-chart-pie', 'name' => 'Statistik', 'url' => '/statistik', 'visible' => true, 'order' => 2],
        ];
    }

    /**
     * Get all quick access links including hidden (for admin)
     */
    public function getAllQuickAccessLinks(): array
    {
        $setting = $this->where('key', 'quick_access_links')
                        ->where('category', 'site')
                        ->first();
        
        if ($setting && !empty($setting['value'])) {
            $links = json_decode($setting['value'], true);
            if (is_array($links)) {
                usort($links, fn($a, $b) => ($a['order'] ?? 0) - ($b['order'] ?? 0));
                return $links;
            }
        }
        
        // Default links
        return [
            ['id' => '1', 'icon' => 'fas fa-user-graduate', 'name' => 'Login Mahasiswa', 'url' => '/auth/mahasiswa', 'visible' => true, 'order' => 1],
            ['id' => '2', 'icon' => 'fas fa-building', 'name' => 'Login Lembaga', 'url' => '/auth/lembaga', 'visible' => false, 'order' => 2],
            ['id' => '3', 'icon' => 'fas fa-shield-alt', 'name' => 'Login Admin', 'url' => '/auth/admin', 'visible' => false, 'order' => 3],
            ['id' => '4', 'icon' => 'fas fa-chart-pie', 'name' => 'Statistik', 'url' => '/statistik', 'visible' => true, 'order' => 4],
        ];
    }

    /**
     * Get lembaga IDs that receive pengaduan umum.
     * Empty array means all lembaga.
     */
    public function getUmumRecipientIds(): array
    {
        $setting = $this->where('category', 'site')
                         ->where('key', 'umum_recipient_ids')
                         ->first();

        if (!$setting || trim((string) $setting['value']) === '') {
            return [];
        }

        $ids = array_map('intval', explode(',', $setting['value']));
        return array_values(array_filter($ids, fn($id) => $id > 0));
    }

    /**
     * Save lembaga IDs that receive pengaduan umum.
     */
    public function saveUmumRecipientIds(array $ids): bool
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn($id) => $id > 0)));
        sort($ids);

        $value = implode(',', $ids);
        $existing = $this->where('category', 'site')
                         ->where('key', 'umum_recipient_ids')
                         ->first();

        if ($existing) {
            return $this->update($existing['id'], ['value' => $value]);
        }

        return $this->insert([
            'category' => 'site',
            'key' => 'umum_recipient_ids',
            'value' => $value,
            'type' => 'string',
            'label' => 'Lembaga Penerima Pengaduan Umum',
        ]) !== false;
    }

    /**
     * Save quick access links
     */
    public function saveQuickAccessLinks(array $links): bool
    {
        $existing = $this->where('key', 'quick_access_links')
                         ->where('category', 'site')
                         ->first();
        
        $json = json_encode($links);
        
        if ($existing) {
            return $this->update($existing['id'], ['value' => $json]);
        } else {
            return $this->insert([
                'category' => 'site',
                'key' => 'quick_access_links',
                'value' => $json,
                'type' => 'json'
            ]);
        }
    }

    /**
     * Get login settings
     */
    public function getLoginSettings(): array
    {
        $settings = $this->where('category', 'login')->findAll();
        $config = [];
        foreach ($settings as $s) {
            $config[$s['key']] = $s['value'];
        }
        
        return array_merge([
            'unified_login' => 'true',
            'login_url' => '/auth/login',
            'default_role' => 'mahasiswa',
        ], $config);
    }

    /**
     * Save login settings
     */
    public function saveLoginSettings(array $data): bool
    {
        foreach ($data as $key => $value) {
            $existing = $this->where('key', $key)
                             ->where('category', 'login')
                             ->first();
            
            if ($existing) {
                $this->update($existing['id'], ['value' => $value]);
            } else {
                $this->insert([
                    'category' => 'login',
                    'key' => $key,
                    'value' => $value,
                    'type' => 'string'
                ]);
            }
        }
        return true;
    }

    /**
     * Get appearance/color settings
     */
    public function getAppearanceSettings(): array
    {
        $settings = $this->where('category', 'appearance')->findAll();
        $config = [];
        foreach ($settings as $s) {
            $config[$s['key']] = $s['value'];
        }
        
        return array_merge([
            'primary_color' => '#0f172a',
            'secondary_color' => '#3b82f6',
            'accent_color' => '#10b981',
            'danger_color' => '#ef4444',
            'success_color' => '#22c55e',
            'warning_color' => '#f59e0b',
            'background_color' => '#f8fafc',
            'card_color' => '#ffffff',
            'text_primary' => '#1e293b',
            'text_secondary' => '#64748b',
            'border_color' => '#e2e8f0',
        ], $config);
    }

    /**
     * Save appearance settings
     */
    public function saveAppearanceSettings(array $data): bool
    {
        foreach ($data as $key => $value) {
            $existing = $this->where('key', $key)
                             ->where('category', 'appearance')
                             ->first();
            
            if ($existing) {
                $this->update($existing['id'], ['value' => $value]);
            } else {
                $this->insert([
                    'category' => 'appearance',
                    'key' => $key,
                    'value' => $value,
                    'type' => 'color'
                ]);
            }
        }
        return true;
    }
}


