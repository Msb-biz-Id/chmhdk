<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmailToLembaga extends Migration
{
    public function up()
    {
        $this->forge->addColumn('lembaga', [
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('lembaga', 'email');
    }
}
