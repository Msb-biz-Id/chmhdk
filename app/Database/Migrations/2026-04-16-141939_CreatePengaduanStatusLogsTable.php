<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengaduanStatusLogsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'pengaduan_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'pengaduan_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'mahasiswa', // mahasiswa or umum
            ],
            'status_from' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'status_to' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'keterangan' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'petugas_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'petugas_role' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['pengaduan_id', 'pengaduan_type']);
        $this->forge->createTable('pengaduan_status_logs');
    }

    public function down()
    {
        $this->forge->dropTable('pengaduan_status_logs');
    }
}
