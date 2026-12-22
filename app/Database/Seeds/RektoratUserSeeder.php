<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RektoratUserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $existing = $db->table('rektorat')->where('username', 'rektorat')->get()->getRowArray();
        if ($existing) {
            $db->table('rektorat')->where('id', $existing['id'])->update([
                'email' => 'rektorat@itbtuban.ac.id',
            ]);
            echo "Rektorat user already exists!\n";
            return;
        }

        $data = [
            'username' => 'rektorat',
            'password' => password_hash('Rektorat2024!', PASSWORD_BCRYPT),
            'nama_lengkap' => 'Rektor ITB Tuban',
            'email' => 'rektorat@itbtuban.ac.id',
            'jabatan' => 'Rektor'
        ];

        $db->table('rektorat')->insert($data);
        echo "Rektorat user created!\n";
    }
}
