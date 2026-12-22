<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MahasiswaUserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $existing = $db->table('mahasiswa')->where('nim', '20240001')->get()->getRowArray();
        if ($existing) {
            $db->table('mahasiswa')->where('id', $existing['id'])->update([
                'email' => 'mahasiswa@itbtuban.ac.id',
            ]);
            echo "Mahasiswa user already exists!\n";
            return;
        }

        $db->table('mahasiswa')->insert([
            'nim' => '20240001',
            'password' => password_hash('Mahasiswa2024!', PASSWORD_BCRYPT),
            'nama_lengkap' => 'Mahasiswa ITB Tuban',
            'prodi' => 'Sistem Informasi',
            'email' => 'mahasiswa@itbtuban.ac.id',
        ]);

        echo "Mahasiswa user created!\n";
    }
}
