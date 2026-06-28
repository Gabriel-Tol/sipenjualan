<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriBarangModel extends Model
{
    protected $table = 'kategori_barang';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_kategori', 'deskripsi', 'created_at'];
    protected $useTimestamps = false;

    public function getKategoriCount(): int
    {
        return $this->countAllResults();
    }
}
