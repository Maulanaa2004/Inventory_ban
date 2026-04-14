<?php

namespace App\Models;

use CodeIgniter\Model;

class BanMasukModel extends Model
{
    protected $table = 'ban_masuk';
    protected $primaryKey = 'id_masuk';
    protected $allowedFields = ['id_jenis', 'id_merk', 'id_ukuran', 'no_seri'];
}