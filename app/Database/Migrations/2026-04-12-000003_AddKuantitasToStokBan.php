<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKuantitasToStokBan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('stok_ban', [
            'kuantitas' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'tanggal_masuk',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('stok_ban', 'kuantitas');
    }
}
