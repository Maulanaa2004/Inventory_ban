<?php

namespace App\Controllers;

use App\Models\DriverModel;

class Driver extends BaseController
{
    public function index()
    {
        $model = new DriverModel();
        $keyword = $this->request->getGet('search') ?? '';
        $data['driver'] = $model->search($keyword);
        $data['search'] = $keyword;
        $data['title'] = 'Data Driver';

        return view('driver/index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Driver';
        return view('driver/tambah', $data);
    }

    public function simpan()
    {
        $model = new DriverModel();

        $model->insert([
            'nama_driver' => $this->request->getPost('nama_driver')
        ]);

        return redirect()->to('/driver');
    }

    public function edit($id)
    {
        $model = new DriverModel();
        $data['driver'] = $model->find($id);
        $data['title'] = 'Edit Driver';

        return view('driver/edit', $data);
    }

    public function update($id)
    {
        $model = new DriverModel();

        $model->update($id, [
            'nama_driver' => $this->request->getPost('nama_driver')
        ]);

        return redirect()->to('/driver');
    }

    public function hapus($id)
    {
        $model = new DriverModel();
        $model->delete($id);

        return redirect()->to('/driver');
    }
}