<?php

namespace App\Models;

use CodeIgniter\Model;

class MutasiStokModel extends Model
{
    protected $table = 'mutasi_stok';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'barang_id', 'jenis_mutasi', 'jumlah', 'stok_sebelum', 'stok_sesudah',
        'referensi_tabel', 'referensi_id', 'keterangan', 'created_at',
    ];
    protected $useTimestamps = false;

    public function getWithBarang(): array
    {
        return $this->select('mutasi_stok.*, barang.nama_barang, barang.kode_sku')
            ->join('barang', 'barang.id = mutasi_stok.barang_id', 'left')
            ->orderBy('mutasi_stok.created_at', 'DESC')
            ->findAll();
    }

    public function recordMutasi(
        int $barangId,
        string $jenis,
        int $jumlah,
        int $stokSebelum,
        int $stokSesudah,
        string $refTable,
        int $refId,
        string $keterangan = ''
    ): void {
        $this->save([
            'barang_id'      => $barangId,
            'jenis_mutasi'   => $jenis,
            'jumlah'         => $jumlah,
            'stok_sebelum'   => $stokSebelum,
            'stok_sesudah'   => $stokSesudah,
            'referensi_tabel'=> $refTable,
            'referensi_id'   => $refId,
            'keterangan'     => $keterangan,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }
}
