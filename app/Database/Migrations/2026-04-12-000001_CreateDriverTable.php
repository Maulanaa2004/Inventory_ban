<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDriverTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_driver' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
                'auto_increment' => true,
            ],
            'nama_driver' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_driver', true);
        $this->forge->createTable('driver');
    }

    public function down()
    {
        $this->forge->dropTable('driver');
    }
}
