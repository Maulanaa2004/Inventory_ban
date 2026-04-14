<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Test extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();
        $query = $db->query("SELECT * FROM jenis_ban");

        foreach ($query->getResult() as $row) {
            echo $row->nama_jenis . "<br>";
        }
    }
}