<?php

namespace App\Controllers;

use App\Models\BanMasukModel;
use App\Models\JenisBanModel;
use App\Models\MerkBanModel;
use App\Models\UkuranBanModel;

class BanMasuk extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT bm.*, jb.nama_jenis, mb.nama_merk, ub.nama_ukuran
            FROM ban_masuk bm
            JOIN jenis_ban jb ON jb.id_jenis = bm.id_jenis
            JOIN merk_ban mb ON mb.id_merk = bm.id_merk
            JOIN ukuran_ban ub ON ub.id_ukuran = bm.id_ukuran
            ORDER BY bm.id_masuk DESC
        ");

        $data['ban_masuk'] = $query->getResultArray();
        $data['title'] = 'Ban Masuk';

        return view('ban_masuk/index', $data);
    }

    public function tambah()
    {
        $jenisModel = new JenisBanModel();
        $merkModel = new MerkBanModel();
        $ukuranModel = new UkuranBanModel();

        $data['jenis'] = $jenisModel->findAll();
        $data['merk'] = $merkModel->findAll();
        $data['ukuran'] = $ukuranModel->findAll();
        $data['title'] = 'Tambah Ban Masuk';

        return view('ban_masuk/tambah', $data);
    }

    public function simpan()
    {
        $model = new BanMasukModel();

        $model->insert([
            'id_jenis'  => $this->request->getPost('id_jenis'),
            'id_merk'   => $this->request->getPost('id_merk'),
            'id_ukuran' => $this->request->getPost('id_ukuran'),
            'no_seri'   => $this->request->getPost('no_seri')
        ]);

        return redirect()->to('/banmasuk');
    }

    public function hapus($id)
    {
        $model = new BanMasukModel();
        $model->delete($id);

        return redirect()->to('/banmasuk');
    }
}