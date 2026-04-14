<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStokBanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_stok' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
                'auto_increment' => true,
            ],
            'nomor_seri' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'unique'     => true,
            ],
            'id_jenis' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'id_merk' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'id_ukuran' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'kondisi' => [
                'type'       => 'ENUM',
                'constraint' => ['Baru', 'Refurbish', 'Rusak'],
                'default'    => 'Baru',
            ],
            'tanggal_masuk' => [
                'type'       => 'DATE',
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
        $this->forge->addKey('id_stok', true);
        $this->forge->createTable('stok_ban');
    }

    public function down()
    {
        $this->forge->dropTable('stok_ban');
    }
}
