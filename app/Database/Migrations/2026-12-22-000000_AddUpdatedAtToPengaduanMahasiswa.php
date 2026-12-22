<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUpdatedAtToPengaduanMahasiswa extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('updated_at', 'pengaduan_mahasiswa')) {
            $this->forge->addColumn('pengaduan_mahasiswa', [
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('updated_at', 'pengaduan_mahasiswa')) {
            $this->forge->dropColumn('pengaduan_mahasiswa', 'updated_at');
        }
    }
}
