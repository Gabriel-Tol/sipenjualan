<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'no_transaksi', 'user_id', 'tanggal_transaksi', 'total_harga',
        'diskon', 'total_bayar', 'uang_diterima', 'kembalian', 'catatan', 'created_at',
    ];
    protected $useTimestamps = false;

    public function generateNoTransaksi(): string
    {
        $today = date('Ymd');
        $prefix = "TRX-{$today}";

        $lastTrx = $this->select('no_transaksi')
            ->like('no_transaksi', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        if ($lastTrx) {
            $lastNumber = (int) substr($lastTrx['no_transaksi'], -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getTransaksiHariIni(): int
    {
        return $this->where('DATE(tanggal_transaksi)', date('Y-m-d'))
            ->countAllResults();
    }

    public function getPenjualanHariIni(): float
    {
        $result = $this->select('COALESCE(SUM(total_bayar), 0) as total')
            ->where('DATE(tanggal_transaksi)', date('Y-m-d'))
            ->first();
        return (float) ($result['total'] ?? 0);
    }
}
