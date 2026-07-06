<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixEmptyNoPenerimaan extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        $emptyRows = $db->table('barang_masuk')
            ->where('no_penerimaan', '')
            ->orWhere('no_penerimaan', null)
            ->get()
            ->getResultArray();
        
        foreach ($emptyRows as $row) {
            $today = date('Ymd');
            $prefix = "BMK-{$today}";
            
            $lastRecord = $db->table('barang_masuk')
                ->select('no_penerimaan')
                ->like('no_penerimaan', $prefix, 'after')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();
            
            if ($lastRecord) {
                $lastNumber = (int) substr($lastRecord['no_penerimaan'], -4);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }
            
            $newNo = $prefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            
            $db->table('barang_masuk')
                ->where('id', $row['id'])
                ->update(['no_penerimaan' => $newNo]);
        }
    }
    
    public function down()
    {
        $db = \Config\Database::connect();
        
        $db->table('barang_masuk')
            ->where('no_penerimaan !=', '')
            ->update(['no_penerimaan' => '']);
    }
}
