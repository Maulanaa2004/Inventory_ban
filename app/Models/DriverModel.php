<?php

namespace App\Models;

use CodeIgniter\Model;

class DriverModel extends Model
{
    protected $table = 'driver';
    protected $primaryKey = 'id_driver';
    protected $allowedFields = ['nama_driver'];

    public function search($keyword)
    {
        if (empty($keyword)) {
            return $this->findAll();
        }
        return $this->like('nama_driver', $keyword)->findAll();
    }
}