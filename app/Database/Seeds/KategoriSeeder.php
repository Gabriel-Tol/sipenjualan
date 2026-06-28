<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $kategori = [
            ['nama_kategori' => 'Beras',       'deskripsi' => 'Berbagai jenis beras',     'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Minyak',      'deskripsi' => 'Minyak goreng',            'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Gula',        'deskripsi' => 'Gula pasir dan gula merah', 'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Tepung',      'deskripsi' => 'Berbagai jenis tepung',    'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Minuman',     'deskripsi' => 'Minuman kemasan',           'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Snack',       'deskripsi' => 'Makanan ringan',            'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Bumbu Dapur', 'deskripsi' => 'Bumbu masak',              'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Kebersihan',  'deskripsi' => 'Produk kebersihan',         'created_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('kategori_barang')->insertBatch($kategori);
    }
}