<?php

use CodeIgniter\Database\Migration;

class CreateBarangTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'auto_increment' => true],
            'kode_sku'      => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'nama_barang'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'kategori_id'   => ['type' => 'INT', 'constraint' => 11],
            'harga_beli'    => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'harga_jual'    => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'stok'          => ['type' => 'INT', 'default' => 0],
            'stok_minimum'  => ['type' => 'INT', 'default' => 0],
            'satuan'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'foto_barang'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kategori_id', 'kategori_barang', 'id', 'RESTRICT');
        $this->forge->createTable('barang');
    }

    public function down()
    {
        $this->forge->dropTable('barang');
    }
}
