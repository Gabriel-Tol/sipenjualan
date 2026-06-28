<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_sku', 'nama_barang', 'kategori_id', 'harga_beli', 'harga_jual',
        'stok', 'stok_minimum', 'satuan', 'foto_barang', 'is_active',
        'created_at', 'updated_at',
    ];
    protected $useTimestamps = false;

    protected function beforeInsert(array $data): array
    {
        if (empty($data['data']['kode_sku'])) {
            $data['data']['kode_sku'] = $this->generateKodeSKU();
        }
        return $data;
    }

    public function generateKodeSKU(): string
    {
        $today = date('Ymd');
        $prefix = "BRG-{$today}";

        $lastBarang = $this->select('kode_sku')
            ->like('kode_sku', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        if ($lastBarang) {
            $lastNumber = (int) substr($lastBarang['kode_sku'], -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getStokKritis()
    {
        return $this->where('stok <= stok_minimum')
            ->where('is_active', 1)
            ->findAll();
    }

    public function getStokKritisCount(): int
    {
        return $this->where('stok <= stok_minimum')
            ->where('is_active', 1)
            ->countAllResults();
    }

    public function search(string $keyword)
    {
        return $this->groupStart()
            ->like('nama_barang', $keyword)
            ->orLike('kode_sku', $keyword)
            ->groupEnd()
            ->where('is_active', 1)
            ->findAll();
    }

    public function getBarangCount(): int
    {
        return $this->countAllResults();
    }

    public function getRecentBarang(int $limit = 5): array
    {
        return $this->select('barang.*, kategori_barang.nama_kategori as kategori_nama')
            ->join('kategori_barang', 'kategori_barang.id = barang.kategori_id', 'left')
            ->where('barang.is_active', 1)
            ->orderBy('barang.id', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}
