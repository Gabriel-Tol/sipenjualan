<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransaksiTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'auto_increment' => true],
            'no_transaksi'        => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'user_id'             => ['type' => 'INT', 'constraint' => 11],
            'tanggal_transaksi'   => ['type' => 'DATETIME'],
            'total_harga'         => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'diskon'              => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'total_bayar'         => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'uang_diterima'       => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'kembalian'           => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'catatan'             => ['type' => 'TEXT', 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('transaksi');

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'auto_increment' => true],
            'transaksi_id'    => ['type' => 'INT', 'constraint' => 11],
            'barang_id'       => ['type' => 'INT', 'constraint' => 11],
            'nama_barang'     => ['type' => 'VARCHAR', 'constraint' => 150],
            'harga_satuan'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'jumlah'          => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'subtotal'        => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('detail_transaksi');
    }

    public function down()
    {
        $this->forge->dropTable('detail_transaksi');
        $this->forge->dropTable('transaksi');
    }
}
