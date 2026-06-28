<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBarangMasukTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'auto_increment' => true],
            'no_penerimaan'   => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'supplier_id'     => ['type' => 'INT', 'constraint' => 11],
            'user_id'         => ['type' => 'INT', 'constraint' => 11],
            'tanggal_masuk'   => ['type' => 'DATE'],
            'total_nilai'     => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'keterangan'      => ['type' => 'TEXT', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('barang_masuk');

        $this->forge->addField([
            'id'                => ['type' => 'INT', 'auto_increment' => true],
            'barang_masuk_id'   => ['type' => 'INT', 'constraint' => 11],
            'barang_id'         => ['type' => 'INT', 'constraint' => 11],
            'jumlah'            => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'harga_beli'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'subtotal'          => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('detail_barang_masuk');
    }

    public function down()
    {
        $this->forge->dropTable('detail_barang_masuk');
        $this->forge->dropTable('barang_masuk');
    }
}
