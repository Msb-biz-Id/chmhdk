<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'category' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'key' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'value' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'type' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'text',
            ],
            'label' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'description' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['category', 'key']);
        $this->forge->createTable('settings');

        // Insert default settings
        $this->seedDefaultSettings();
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }

    protected function seedDefaultSettings()
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $settings = [
            // Email settings
            ['category' => 'email', 'key' => 'smtp_host', 'value' => '', 'type' => 'text', 'label' => 'SMTP Host'],
            ['category' => 'email', 'key' => 'smtp_port', 'value' => '587', 'type' => 'number', 'label' => 'SMTP Port'],
            ['category' => 'email', 'key' => 'smtp_user', 'value' => '', 'type' => 'text', 'label' => 'SMTP Username'],
            ['category' => 'email', 'key' => 'smtp_pass', 'value' => '', 'type' => 'password', 'label' => 'SMTP Password'],
            ['category' => 'email', 'key' => 'smtp_crypto', 'value' => 'tls', 'type' => 'select', 'label' => 'SMTP Encryption'],
            ['category' => 'email', 'key' => 'from_email', 'value' => 'noreply@itbtuban.ac.id', 'type' => 'email', 'label' => 'From Email'],
            ['category' => 'email', 'key' => 'from_name', 'value' => 'Pengaduan ITB Tuban', 'type' => 'text', 'label' => 'From Name'],
            
            // Security settings
            ['category' => 'security', 'key' => 'max_login_attempts', 'value' => '5', 'type' => 'number', 'label' => 'Max Login Attempts'],
            ['category' => 'security', 'key' => 'lockout_duration', 'value' => '30', 'type' => 'number', 'label' => 'Lockout Duration (menit)'],
            ['category' => 'security', 'key' => 'session_timeout', 'value' => '120', 'type' => 'number', 'label' => 'Session Timeout (menit)'],
            ['category' => 'security', 'key' => 'min_password_length', 'value' => '6', 'type' => 'number', 'label' => 'Min Password Length'],
            ['category' => 'security', 'key' => 'max_upload_size', 'value' => '5', 'type' => 'number', 'label' => 'Max Upload Size (MB)'],
            ['category' => 'security', 'key' => 'enable_rate_limit', 'value' => '1', 'type' => 'boolean', 'label' => 'Enable Rate Limiting'],
            
            // UI settings
            ['category' => 'ui', 'key' => 'site_name', 'value' => 'Pengaduan ITB Tuban', 'type' => 'text', 'label' => 'Site Name'],
            ['category' => 'ui', 'key' => 'site_description', 'value' => 'Sistem Pengaduan Online', 'type' => 'textarea', 'label' => 'Site Description'],
            ['category' => 'ui', 'key' => 'primary_color', 'value' => '#3B82F6', 'type' => 'color', 'label' => 'Primary Color'],
            ['category' => 'ui', 'key' => 'logo_path', 'value' => 'img/logoitb.png', 'type' => 'file', 'label' => 'Logo'],
            ['category' => 'ui', 'key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'label' => 'Maintenance Mode'],
            
            // Performance settings
            ['category' => 'performance', 'key' => 'cache_enabled', 'value' => '1', 'type' => 'boolean', 'label' => 'Enable Cache'],
            ['category' => 'performance', 'key' => 'cache_duration', 'value' => '3600', 'type' => 'number', 'label' => 'Cache Duration (detik)'],
            ['category' => 'performance', 'key' => 'items_per_page', 'value' => '10', 'type' => 'number', 'label' => 'Items Per Page'],
            ['category' => 'performance', 'key' => 'lazy_load_images', 'value' => '1', 'type' => 'boolean', 'label' => 'Lazy Load Images'],
        ];

        foreach ($settings as $setting) {
            $setting['created_at'] = $now;
            $setting['updated_at'] = $now;
            $db->table('settings')->insert($setting);
        }
    }
}
