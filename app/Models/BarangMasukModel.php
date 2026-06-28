<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangMasukModel extends Model
{
    protected $table = 'barang_masuk';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'no_penerimaan', 'supplier_id', 'user_id', 'tanggal_masuk',
        'total_nilai', 'keterangan', 'created_at',
    ];
    protected $useTimestamps = false;

    protected function beforeInsert(array $data): array
    {
        if (empty($data['data']['no_penerimaan'])) {
            $data['data']['no_penerimaan'] = $this->generateNoPenerimaan();
        }
        return $data;
    }

    public function generateNoPenerimaan(): string
    {
        $today = date('Ymd');
        $prefix = "BMK-{$today}";

        $lastRecord = $this->select('no_penerimaan')
            ->like('no_penerimaan', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        if ($lastRecord) {
            $lastNumber = (int) substr($lastRecord['no_penerimaan'], -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getWithSupplier()
    {
        return $this->select('barang_masuk.*, supplier.nama_supplier')
            ->join('supplier', 'supplier.id = barang_masuk.supplier_id', 'left')
            ->orderBy('barang_masuk.id', 'DESC')
            ->findAll();
    }

    public function getWithSupplierById($id)
    {
        return $this->select('barang_masuk.*, supplier.nama_supplier')
            ->join('supplier', 'supplier.id = barang_masuk.supplier_id', 'left')
            ->where('barang_masuk.id', $id)
            ->first();
    }
}
