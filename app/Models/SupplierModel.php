<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table = 'supplier';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_supplier', 'alamat', 'no_telepon', 'nama_kontak', 'email',
    ];
    protected $useTimestamps = false;

    public function getSupplierCount(): int
    {
        return $this->countAllResults();
    }

    public function isUsed($id): bool
    {
        return $this->db->table('barang_masuk')
            ->where('supplier_id', $id)
            ->countAllResults() > 0;
    }
}
