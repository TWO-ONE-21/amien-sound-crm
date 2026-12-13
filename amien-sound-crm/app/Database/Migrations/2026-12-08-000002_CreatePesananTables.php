<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePesananTables extends Migration
{
    public function up()
    {
        $angka = ['type' => 'INT', 'constraint' => 11, 'default' => 0];
        $id    = ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true];

        $this->forge->addColumn('members', ['poin' => $angka]);

        $this->forge->addField([
            'id'          => $id,
            'kode'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'jenis'       => ['type' => 'VARCHAR', 'constraint' => 10], // persen / nominal
            'nilai'       => $angka,
            'min_belanja' => $angka,
            'aktif'       => ['type' => 'CHAR', 'constraint' => 1, 'default' => 'Y'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->createTable('kupon');

        $this->forge->addField([
            'id'           => $id,
            'member_id'    => ['type' => 'INT', 'unsigned' => true],
            'alamat'       => ['type' => 'TEXT'],
            'catatan'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'pembayaran'   => ['type' => 'VARCHAR', 'constraint' => 10], // cod / transfer
            'status'       => ['type' => 'VARCHAR', 'constraint' => 30],
            'kode_kupon'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'subtotal'     => $angka,
            'diskon'       => $angka,
            'poin_dipakai' => $angka,
            'total'        => $angka,
            'poin_didapat' => $angka,
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('member_id');
        $this->forge->createTable('pesanan');

        $this->forge->addField([
            'id'         => $id,
            'pesanan_id' => ['type' => 'INT', 'unsigned' => true],
            'produk_id'  => ['type' => 'INT', 'unsigned' => true],
            'nmproduk'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'harga'      => $angka,
            'qty'        => $angka,
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('pesanan_id');
        $this->forge->createTable('pesanan_item');

        // Contoh kupon, boleh diubah lewat phpMyAdmin
        $this->db->table('kupon')->insertBatch([
            ['kode' => 'HEMAT10', 'jenis' => 'persen', 'nilai' => 10, 'min_belanja' => 50000, 'aktif' => 'Y'],
            ['kode' => 'POTONG20', 'jenis' => 'nominal', 'nilai' => 20000, 'min_belanja' => 150000, 'aktif' => 'Y'],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('pesanan_item');
        $this->forge->dropTable('pesanan');
        $this->forge->dropTable('kupon');
        $this->forge->dropColumn('members', 'poin');
    }
}
