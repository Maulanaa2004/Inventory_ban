<?php

namespace App\Controllers;

use App\Models\StokBanModel;
use App\Models\JenisBanModel;
use App\Models\MerkBanModel;
use App\Models\UkuranBanModel;

class StokBan extends BaseController
{
    public function index()
    {
        $model = new StokBanModel();
        $keyword = $this->request->getGet('search') ?? '';
        
        $data['stok'] = $model->searchStok($keyword);
        $data['search'] = $keyword;
        $data['title'] = 'Stok Ban';

        return view('stok_ban/index', $data);
    }

    public function tambah()
    {
        $jenisBan = new JenisBanModel();
        $merkBan = new MerkBanModel();
        $ukuranBan = new UkuranBanModel();

        $data['title'] = 'Tambah Stok Ban';
        $data['jenis'] = $jenisBan->findAll();
        $data['merk'] = $merkBan->findAll();
        $data['ukuran'] = $ukuranBan->findAll();

        return view('stok_ban/tambah', $data);
    }

    public function simpan()
    {
        $model = new StokBanModel();

        $data = [
            'nomor_seri' => $this->request->getPost('nomor_seri'),
            'id_jenis' => $this->request->getPost('id_jenis'),
            'id_merk' => $this->request->getPost('id_merk'),
            'id_ukuran' => $this->request->getPost('id_ukuran'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
        ];
        $model->insert($data);

        return redirect()->to('/stok-ban');
    }

    public function edit($id)
    {
        $model = new StokBanModel();
        $jenisBan = new JenisBanModel();
        $merkBan = new MerkBanModel();
        $ukuranBan = new UkuranBanModel();

        $data['title'] = 'Edit Stok Ban';
        $data['stok'] = $model->find($id);
        $data['jenis'] = $jenisBan->findAll();
        $data['merk'] = $merkBan->findAll();
        $data['ukuran'] = $ukuranBan->findAll();

        return view('stok_ban/edit', $data);
    }

    public function update($id)
    {
        $model = new StokBanModel();

        $model->update($id, [
            'nomor_seri' => $this->request->getPost('nomor_seri'),
            'id_jenis' => $this->request->getPost('id_jenis'),
            'id_merk' => $this->request->getPost('id_merk'),
            'id_ukuran' => $this->request->getPost('id_ukuran'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
        ]);

        return redirect()->to('/stok-ban');
    }

    public function hapus($id)
    {
        $model = new StokBanModel();
        $model->delete($id);

        return redirect()->to('/stok-ban');
    }
}
