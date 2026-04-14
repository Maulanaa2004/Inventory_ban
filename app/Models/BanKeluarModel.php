<?php

namespace App\Models;

use CodeIgniter\Model;

class BanKeluarModel extends Model
{
    protected $table = 'ban_keluar';
    protected $primaryKey = 'id_keluar';
    protected $allowedFields = ['id_stok', 'id_driver', 'id_armada', 'jumlah_keluar', 'tanggal_keluar', 'keterangan'];

    public function getAllWithDetail()
    {
        $db = \Config\Database::connect();
        return $db->table('ban_keluar')
                    ->select('ban_keluar.*, stok_ban.nomor_seri, driver.nama_driver, armada.plat_nomor')
                    ->join('stok_ban', 'stok_ban.id_stok = ban_keluar.id_stok')
                    ->join('driver', 'driver.id_driver = ban_keluar.id_driver')
                    ->join('armada', 'armada.id_armada = ban_keluar.id_armada')
                    ->get()
                    ->getResultArray();
    }

    public function searchWithDetail($keyword)
    {
        if (empty($keyword)) {
            return $this->getAllWithDetail();
        }
        
        $db = \Config\Database::connect();
        return $db->table('ban_keluar')
                    ->select('ban_keluar.*, stok_ban.nomor_seri, driver.nama_driver, armada.plat_nomor')
                    ->join('stok_ban', 'stok_ban.id_stok = ban_keluar.id_stok')
                    ->join('driver', 'driver.id_driver = ban_keluar.id_driver')
                    ->join('armada', 'armada.id_armada = ban_keluar.id_armada')
                    ->like('stok_ban.nomor_seri', $keyword)
                    ->orLike('driver.nama_driver', $keyword)
                    ->orLike('armada.plat_nomor', $keyword)
                    ->get()
                    ->getResultArray();
    }

    public function getDetailWithRelation($id)
    {
        $db = \Config\Database::connect();
        return $db->table('ban_keluar')
                    ->select('ban_keluar.*, stok_ban.nomor_seri, driver.nama_driver, armada.plat_nomor')
                    ->join('stok_ban', 'stok_ban.id_stok = ban_keluar.id_stok')
                    ->join('driver', 'driver.id_driver = ban_keluar.id_driver')
                    ->join('armada', 'armada.id_armada = ban_keluar.id_armada')
                    ->where('ban_keluar.id_keluar', $id)
                    ->get()
                    ->getRowArray();
    }

    // Decremet stok setelah ban keluar disimpan
    public function decrementStok($id_stok, $jumlah)
    {
        $stokModel = new StokBanModel();
        $current = $stokModel->find($id_stok);
        
        if ($current) {
            $newQuantity = $current['kuantitas'] - $jumlah;
            $stokModel->update($id_stok, ['kuantitas' => max(0, $newQuantity)]);
            return true;
        }
        return false;
    }

    // Increment stok jika ban keluar dihapus
    public function incrementStok($id_stok, $jumlah)
    {
        $stokModel = new StokBanModel();
        $current = $stokModel->find($id_stok);
        
        if ($current) {
            $newQuantity = $current['kuantitas'] + $jumlah;
            $stokModel->update($id_stok, ['kuantitas' => $newQuantity]);
            return true;
        }
        return false;
    }
}
