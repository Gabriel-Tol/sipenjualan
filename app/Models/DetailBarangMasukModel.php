<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailBarangMasukModel extends Model
{
    protected $table = 'detail_barang_masuk';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'barang_masuk_id', 'barang_id', 'jumlah', 'harga_beli', 'subtotal',
    ];
    protected $useTimestamps = false;

    public function getByBarangMasukId($barangMasukId)
    {
        return $this->select('detail_barang_masuk.*, barang.nama_barang, barang.kode_sku')
            ->join('barang', 'barang.id = detail_barang_masuk.barang_id', 'left')
            ->where('detail_barang_masuk.barang_masuk_id', $barangMasukId)
            ->findAll();
    }
}
