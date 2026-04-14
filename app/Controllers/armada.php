<?php

namespace App\Controllers;

use App\Models\ArmadaModel;

class Armada extends BaseController
{
    public function index()
    {
        $model = new ArmadaModel();
        $data['armada'] = $model->findAll();
        $data['title'] = 'Data Armada';

        return view('armada/index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Armada';
        return view('armada/tambah', $data);
    }

    public function simpan()
    {
        $model = new ArmadaModel();

        $model->insert([
            'plat_nomor' => $this->request->getPost('plat_nomor')
        ]);

        return redirect()->to('/armada');
    }

    public function edit($id)
    {
        $model = new ArmadaModel();
        $data['armada'] = $model->find($id);
        $data['title'] = 'Edit Armada';

        return view('armada/edit', $data);
    }

    public function update($id)
    {
        $model = new ArmadaModel();

        $model->update($id, [
            'plat_nomor' => $this->request->getPost('plat_nomor')
        ]);

        return redirect()->to('/armada');
    }

    public function hapus($id)
    {
        $model = new ArmadaModel();
        $model->delete($id);

        return redirect()->to('/armada');
    }
}