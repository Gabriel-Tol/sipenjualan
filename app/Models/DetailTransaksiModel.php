<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailTransaksiModel extends Model
{
    protected $table = 'detail_transaksi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'transaksi_id', 'barang_id', 'nama_barang', 'harga_satuan', 'jumlah', 'subtotal',
    ];
    protected $useTimestamps = false;

    public function getByTransaksiId($transaksiId): array
    {
        return $this->where('transaksi_id', $transaksiId)->findAll();
    }
}
