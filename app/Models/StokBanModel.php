<?php

namespace App\Models;

use CodeIgniter\Model;

class StokBanModel extends Model
{
    protected $table = 'stok_ban';
    protected $primaryKey = 'id_stok';
        protected $allowedFields = ['nomor_seri', 'id_jenis', 'id_merk', 'id_ukuran', 'tanggal_masuk'];
    }

    public function searchStok($keyword)
    {
        if (empty($keyword)) {
            return $this->getAllStok();
        }
        return $this->like('nomor_seri', $keyword)->findAll();
    }
}
