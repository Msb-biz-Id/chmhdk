<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LembagaUserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $lembagaList = [
            ['username' => 'baak', 'nama_lembaga' => 'BAAK (Administrasi Akademik)', 'email' => 'baak@itbtuban.ac.id'],
            ['username' => 'kemahasiswaan', 'nama_lembaga' => 'Kemahasiswaan', 'email' => 'kemahasiswaan@itbtuban.ac.id'],
            ['username' => 'keuangan', 'nama_lembaga' => 'Keuangan', 'email' => 'keuangan@itbtuban.ac.id'],
            ['username' => 'perpustakaan', 'nama_lembaga' => 'Perpustakaan', 'email' => 'perpustakaan@itbtuban.ac.id'],
            ['username' => 'it', 'nama_lembaga' => 'IT Support', 'email' => 'it@itbtuban.ac.id'],
        ];

        foreach ($lembagaList as $lembaga) {
            $existing = $db->table('lembaga')->where('username', $lembaga['username'])->get()->getRowArray();
            if ($existing) {
                $db->table('lembaga')->where('id', $existing['id'])->update([
                    'email' => $lembaga['email'],
                ]);
                echo "Lembaga {$lembaga['username']} already exists!\n";
                continue;
            }

            $db->table('lembaga')->insert([
                'username' => $lembaga['username'],
                'password' => password_hash('Lembaga2024!', PASSWORD_BCRYPT),
                'nama_lembaga' => $lembaga['nama_lembaga'],
                'email' => $lembaga['email'],
            ]);

            echo "Lembaga {$lembaga['username']} created!\n";
        }
    }
}
