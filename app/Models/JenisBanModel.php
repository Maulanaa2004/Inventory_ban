<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisBanModel extends Model
{
    protected $table = 'jenis_ban';
    protected $primaryKey = 'id_jenis';
    protected $allowedFields = ['nama_jenis'];

    public function search($keyword)
    {
        if (empty($keyword)) {
            return $this->findAll();
        }
        return $this->like('nama_jenis', $keyword)->findAll();
    }
}