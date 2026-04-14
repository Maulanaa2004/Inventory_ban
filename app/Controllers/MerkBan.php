<?php

namespace App\Controllers;

use App\Models\MerkBanModel;

class MerkBan extends BaseController
{
    public function index()
    {
        $model = new MerkBanModel();
        $keyword = $this->request->getGet('search') ?? '';
        $data['merk'] = $model->search($keyword);
        $data['search'] = $keyword;

        return view('merk_ban/index', $data);
    }

    public function tambah()
    {
        return view('merk_ban/tambah');
    }

    public function simpan()
    {
        $model = new MerkBanModel();

        $model->insert([
            'nama_merk' => $this->request->getPost('nama_merk')
        ]);

        return redirect()->to('/merkban');
    }

    public function edit($id)
    {
        $model = new MerkBanModel();
        $data['merk'] = $model->find($id);

        return view('merk_ban/edit', $data);
    }

    public function update($id)
    {
        $model = new MerkBanModel();

        $model->update($id, [
            'nama_merk' => $this->request->getPost('nama_merk')
        ]);

        return redirect()->to('/merkban');
    }

    public function hapus($id)
    {
        $model = new MerkBanModel();
        $model->delete($id);

        return redirect()->to('/merkban');
    }
}