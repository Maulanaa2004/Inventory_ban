<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBanKeluarTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_keluar' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
                'auto_increment' => true,
            ],
            'id_stok' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'id_driver' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'id_armada' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'jumlah_keluar' => [
                'type'       => 'INT',
                'constraint' => 5,
            ],
            'tanggal_keluar' => [
                'type'       => 'DATE',
            ],
            'keterangan' => [
                'type'       => 'TEXT',
                'null'       => true,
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
        $this->forge->addKey('id_keluar', true);
        $this->forge->createTable('ban_keluar');
    }

    public function down()
    {
        $this->forge->dropTable('ban_keluar');
    }
}
