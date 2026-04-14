<?php

namespace App\Models;

use CodeIgniter\Model;

class MerkBanModel extends Model
{
    protected $table = 'merk_ban';
    protected $primaryKey = 'id_merk';
    protected $allowedFields = ['nama_merk'];

    public function search($keyword)
    {
        if (empty($keyword)) {
            return $this->findAll();
        }
        return $this->like('nama_merk', $keyword)->findAll();
    }
}