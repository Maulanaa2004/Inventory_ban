<?php

namespace App\Models;

use CodeIgniter\Model;

class ArmadaModel extends Model
{
    protected $table = 'armada';
    protected $primaryKey = 'id_armada';
    protected $allowedFields = ['plat_nomor'];
}