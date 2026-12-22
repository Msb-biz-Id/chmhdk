<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $existing = $db->table('admin')->where('username', 'superadmin')->get()->getRowArray();
        if ($existing) {
            echo "Superadmin user already exists!\n";
            return;
        }

        $db->table('admin')->insert([
            'username' => 'superadmin',
            'password' => password_hash('Superadmin2024!', PASSWORD_BCRYPT),
            'nama_lengkap' => 'Super Administrator ITB Tuban',
            'email' => 'superadmin@itbtuban.ac.id',
        ]);

        echo "Superadmin user created!\n";
    }
}
