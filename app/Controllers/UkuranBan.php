<?php

namespace App\Controllers;

use App\Models\UkuranBanModel;

class UkuranBan extends BaseController
{
    public function index()
    {
        $model = new UkuranBanModel();
        $keyword = $this->request->getGet('search') ?? '';
        $data['ukuran'] = $model->search($keyword);
        $data['search'] = $keyword;

        return view('ukuran_ban/index', $data);
    }

    public function tambah()
    {
        return view('ukuran_ban/tambah');
    }

    public function simpan()
    {
        $model = new UkuranBanModel();

        $model->insert([
            'nama_ukuran' => $this->request->getPost('nama_ukuran')
        ]);

        return redirect()->to('/ukuranban');
    }

    public function edit($id)
    {
        $model = new UkuranBanModel();
        $data['ukuran'] = $model->find($id);

        return view('ukuran_ban/edit', $data);
    }

    public function update($id)
    {
        $model = new UkuranBanModel();

        $model->update($id, [
            'nama_ukuran' => $this->request->getPost('nama_ukuran')
        ]);

        return redirect()->to('/ukuranban');
    }

    public function hapus($id)
    {
        $model = new UkuranBanModel();
        $model->delete($id);

        return redirect()->to('/ukuranban');
    }
}