<?php

namespace App\Controllers;

use App\Models\BanKeluarModel;
use App\Models\StokBanModel;
use App\Models\DriverModel;
use App\Models\ArmadaModel;

class BanKeluar extends BaseController
{
    public function index()
    {
        $model = new BanKeluarModel();
        $keyword = $this->request->getGet('search') ?? '';
        
        $data['keluar'] = $model->searchWithDetail($keyword);
        $data['search'] = $keyword;
        $data['title'] = 'Ban Keluar';

        return view('ban_keluar/index', $data);
    }

    public function tambah()
    {
        $stokBan = new StokBanModel();
        $driver = new DriverModel();
        $armada = new ArmadaModel();

        $data['title'] = 'Tambah Ban Keluar';
        $data['stok'] = $stokBan->findAll();
        $data['driver'] = $driver->findAll();
        $data['armada'] = $armada->findAll();

        return view('ban_keluar/tambah', $data);
    }

    public function simpan()
    {
        $model = new BanKeluarModel();
        
        $id_stok = $this->request->getPost('id_stok');
        $jumlah = (int) $this->request->getPost('jumlah_keluar');

        // Insert ban keluar
        $model->insert([
            'id_stok' => $id_stok,
            'id_driver' => $this->request->getPost('id_driver'),
            'id_armada' => $this->request->getPost('id_armada'),
            'jumlah_keluar' => $jumlah,
            'tanggal_keluar' => $this->request->getPost('tanggal_keluar'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        // Decrement stok ban
        $model->decrementStok($id_stok, $jumlah);

        return redirect()->to('/ban-keluar');
    }

    public function edit($id)
    {
        $model = new BanKeluarModel();
        $stokBan = new StokBanModel();
        $driver = new DriverModel();
        $armada = new ArmadaModel();

        $data['title'] = 'Edit Ban Keluar';
        $data['keluar'] = $model->find($id);
        $data['stok'] = $stokBan->findAll();
        $data['driver'] = $driver->findAll();
        $data['armada'] = $armada->findAll();

        return view('ban_keluar/edit', $data);
    }

    public function update($id)
    {
        $model = new BanKeluarModel();
        $oldData = $model->find($id);
        $jumlahBaru = (int) $this->request->getPost('jumlah_keluar');
        $jumlahLama = (int) $oldData['jumlah_keluar'];
        $selisih = $jumlahBaru - $jumlahLama;

        // Update ban keluar
        $model->update($id, [
            'id_stok' => $this->request->getPost('id_stok'),
            'id_driver' => $this->request->getPost('id_driver'),
            'id_armada' => $this->request->getPost('id_armada'),
            'jumlah_keluar' => $jumlahBaru,
            'tanggal_keluar' => $this->request->getPost('tanggal_keluar'),
            'keterangan' => $this->request->getPost('keterangan'),
        ]);

        // Adjust stok sesuai selisih
        if ($selisih > 0) {
            $model->decrementStok($oldData['id_stok'], $selisih);
        } elseif ($selisih < 0) {
            $model->incrementStok($oldData['id_stok'], abs($selisih));
        }

        return redirect()->to('/ban-keluar');
    }

    public function hapus($id)
    {
        $model = new BanKeluarModel();
        $data = $model->find($id);

        // Increment stok kembali sebelum delete
        if ($data) {
            $model->incrementStok($data['id_stok'], $data['jumlah_keluar']);
        }

        $model->delete($id);

        return redirect()->to('/ban-keluar');
    }
}
