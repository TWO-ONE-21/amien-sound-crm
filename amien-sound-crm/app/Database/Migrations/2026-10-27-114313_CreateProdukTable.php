<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProdukTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'kdproduk' => [
                'type'       => 'VARCHAR',
                'constraint' => '8',
            ],
            'nmproduk' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'ukuran' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'warna' => [
                'type'       => 'VARCHAR',
                'constraint' => '30',
            ],
            'harga' => [
                'type'       => 'INT',
                'constraint' => '11',
            ],
            'stok' => [
                'type'       => 'INT',
                'constraint' => '11',
            ],
            'deskripsi' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'gambar' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('produk');
    }

    public function down()
    {
        $this->forge->dropTable('produk');
    }
}