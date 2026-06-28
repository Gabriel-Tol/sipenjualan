<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMutasiStokTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'auto_increment' => true],
            'barang_id'       => ['type' => 'INT', 'constraint' => 11],
            'jenis_mutasi'    => ['type' => "ENUM('masuk','keluar')"],
            'jumlah'          => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'stok_sebelum'    => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'stok_sesudah'    => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'referensi_tabel' => ['type' => 'VARCHAR', 'constraint' => 50],
            'referensi_id'    => ['type' => 'INT', 'constraint' => 11],
            'keterangan'      => ['type' => 'TEXT', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('mutasi_stok');
    }

    public function down()
    {
        $this->forge->dropTable('mutasi_stok');
    }
}
