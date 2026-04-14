<?php

namespace App\Models;

use CodeIgniter\Model;

class UkuranBanModel extends Model
{
    protected $table = 'ukuran_ban';
    protected $primaryKey = 'id_ukuran';
    protected $allowedFields = ['nama_ukuran'];
    public function search($keyword)
    {
        if (empty($keyword)) {
            return $this->findAll();
        }
        return $this->like('ukuran', $keyword)->findAll();
    }}