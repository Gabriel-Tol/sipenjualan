<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixEmptySkuData extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        $emptyRows = $db->table('barang')
            ->where('kode_sku', '')
            ->orWhere('kode_sku', null)
            ->get()
            ->getResultArray();
        
        foreach ($emptyRows as $row) {
            $today = date('Ymd');
            $prefix = "BRG-{$today}";
            
            $lastBarang = $db->table('barang')
                ->select('kode_sku')
                ->like('kode_sku', $prefix, 'after')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();
            
            if ($lastBarang) {
                $lastNumber = (int) substr($lastBarang['kode_sku'], -4);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }
            
            $newSku = $prefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
            
            $db->table('barang')
                ->where('id', $row['id'])
                ->update(['kode_sku' => $newSku]);
        }
    }
    
    public function down()
    {
        $db = \Config\Database::connect();
        
        $db->table('barang')
            ->where('kode_sku !=', '')
            ->update(['kode_sku' => '']);
    }
}
