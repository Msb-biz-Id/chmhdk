<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLampiranToTanggapanTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tanggapan', [
            'lampiran' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'tanggapan',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tanggapan', 'lampiran');
    }
}
