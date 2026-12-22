<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTargetLembagaToUmumPengaduan extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('target_lembaga_id', 'umum_pengaduan')) {
            $this->forge->addColumn('umum_pengaduan', [
                'target_lembaga_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('target_lembaga_id', 'umum_pengaduan')) {
            $this->forge->dropColumn('umum_pengaduan', 'target_lembaga_id');
        }
    }
}
