<?php

namespace App\Controllers;

use App\Models\JenisBanModel;

class JenisBan extends BaseController
{
    public function index()
    {
        $model = new JenisBanModel();
        $keyword = $this->request->getGet('search') ?? '';
        $data['jenis'] = $model->search($keyword);
        $data['search'] = $keyword;

        return view('jenis_ban/index', $data);
    }

    public function tambah()
    {
        return view('jenis_ban/tambah');
    }

    public function simpan()
    {
        $model = new JenisBanModel();

        $data = [
            'nama_jenis' => $this->request->getPost('nama_jenis')
        ];

        $model->insert($data);

        return redirect()->to(site_url('jenisban'));
    }

    // 🔥 TAMBAHAN EDIT
    public function edit($id)
    {
        $model = new JenisBanModel();
        $data['jenis'] = $model->find($id);

        return view('jenis_ban/edit', $data);
    }

    // 🔥 TAMBAHAN UPDATE
    public function update($id)
    {
        $model = new JenisBanModel();

        $model->update($id, [
            'nama_jenis' => $this->request->getPost('nama_jenis')
        ]);

        return redirect()->to(site_url('jenisban'));
    }

    public function hapus($id)
    {
        $model = new JenisBanModel();
        $model->delete($id);

        return redirect()->to(site_url('jenisban'));
    }
}