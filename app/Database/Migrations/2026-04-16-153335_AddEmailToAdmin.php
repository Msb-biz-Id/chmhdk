<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmailToAdmin extends Migration
{
    public function up()
    {
        $fields = [
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'nama_lengkap',
            ],
        ];
        $this->forge->addColumn('admin', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('admin', 'email');
    }
}
