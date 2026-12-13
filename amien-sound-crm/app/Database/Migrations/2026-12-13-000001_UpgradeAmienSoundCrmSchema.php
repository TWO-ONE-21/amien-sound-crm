<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpgradeAmienSoundCrmSchema extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();

        // 1. Upgrade tabel users (tambah role owner/admin, email, no_hp, timestamps)
        if ($this->db->tableExists('users') && ! $this->db->fieldExists('role', 'users')) {
            $this->forge->addColumn('users', [
                'email' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                    'after'      => 'username',
                ],
                'no_hp' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 25,
                    'null'       => true,
                    'after'      => 'email',
                ],
                'role' => [
                    'type'       => 'ENUM',
                    'constraint' => ['owner', 'admin'],
                    'default'    => 'admin',
                    'after'      => 'no_hp',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }

        // 2. Upgrade tabel members (tambah username & alamat)
        if ($this->db->tableExists('members') && ! $this->db->fieldExists('username', 'members')) {
            $this->forge->addColumn('members', [
                'username' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 60,
                    'null'       => true,
                    'after'      => 'nama',
                ],
                'alamat' => [
                    'type'  => 'TEXT',
                    'null'  => true,
                    'after' => 'no_hp',
                ],
            ]);
            $this->db->query('ALTER TABLE `members` ADD UNIQUE KEY `uq_members_username` (`username`)');
        }

        // 3. Upgrade tabel produk (khusus Toko Pancing Amien Sound)
        if ($this->db->tableExists('produk') && ! $this->db->fieldExists('rekomendasi_label', 'produk')) {
            $this->forge->modifyColumn('produk', [
                'kdproduk' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                ],
                'ukuran' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => '-',
                ],
                'warna' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => '-',
                ],
                'gambar' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'default'    => 'noimage.jpg',
                ],
            ]);

            $this->forge->addColumn('produk', [
                'spesifikasi' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                    'after'      => 'kategori',
                ],
                'rekomendasi_label' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                    'default'    => 'Harian',
                    'after'      => 'spesifikasi',
                ],
                'min_stok' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 5,
                    'after'      => 'stok',
                ],
                'aktif' => [
                    'type'       => 'ENUM',
                    'constraint' => ['Y', 'N'],
                    'default'    => 'Y',
                    'after'      => 'gambar',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }

        // 4. Upgrade tabel kupon (promo tersegmentasi RFM & non-member)
        if ($this->db->tableExists('kupon') && ! $this->db->fieldExists('target_segment', 'kupon')) {
            $this->forge->modifyColumn('kupon', [
                'kode' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                ],
                'jenis' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 15,
                ],
            ]);

            $this->forge->addColumn('kupon', [
                'judul' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                    'default'    => '',
                    'after'      => 'kode',
                ],
                'deskripsi' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'judul',
                ],
                'maks_diskon' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                    'after'      => 'nilai',
                ],
                'kuota' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                    'after'      => 'min_belanja',
                ],
                'target_segment' => [
                    'type'       => 'ENUM',
                    'constraint' => ['all', 'non_member', 'champions', 'loyal', 'potential', 'at_risk', 'lost'],
                    'default'    => 'all',
                    'after'      => 'kuota',
                ],
                'mulai_tanggal' => [
                    'type'  => 'DATE',
                    'null'  => true,
                    'after' => 'target_segment',
                ],
                'sampai_tanggal' => [
                    'type'  => 'DATE',
                    'null'  => true,
                    'after' => 'mulai_tanggal',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }

        // 5. Upgrade tabel pesanan (online + kasir POS, transfer + QRIS statis + bukti bayar + tracking)
        if ($this->db->tableExists('pesanan') && ! $this->db->fieldExists('kode_invoice', 'pesanan')) {
            $this->forge->modifyColumn('pesanan', [
                'member_id' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                    'null'     => true,
                ],
                'alamat' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'pembayaran' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'cod',
                ],
                'kode_kupon' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'null'       => true,
                ],
            ]);

            $this->forge->addColumn('pesanan', [
                'kode_invoice' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'null'       => true,
                    'after'      => 'id',
                ],
                'nama_pelanggan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                    'null'       => true,
                    'after'      => 'member_id',
                ],
                'kupon_id' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                    'null'     => true,
                    'after'    => 'nama_pelanggan',
                ],
                'channel' => [
                    'type'       => 'ENUM',
                    'constraint' => ['online', 'kasir'],
                    'default'    => 'online',
                    'after'      => 'kupon_id',
                ],
                'metode_pemenuhan' => [
                    'type'       => 'ENUM',
                    'constraint' => ['pickup', 'antar'],
                    'default'    => 'pickup',
                    'after'      => 'channel',
                ],
                'kurir' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'after'      => 'metode_pemenuhan',
                ],
                'ongkir' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                    'after'      => 'kurir',
                ],
                'bank_tujuan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 40,
                    'null'       => true,
                    'after'      => 'pembayaran',
                ],
                'bukti_bayar' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'bank_tujuan',
                ],
                'status_bayar' => [
                    'type'       => 'ENUM',
                    'constraint' => ['unpaid', 'paid'],
                    'default'    => 'unpaid',
                    'after'      => 'bukti_bayar',
                ],
                'catatan_tracking' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'status',
                ],
                'paid_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'received_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->db->query('ALTER TABLE `pesanan` ADD UNIQUE KEY `uq_pesanan_invoice` (`kode_invoice`)');
        }

        // 6. Upgrade tabel pesanan_item
        if ($this->db->tableExists('pesanan_item') && ! $this->db->fieldExists('subtotal_item', 'pesanan_item')) {
            $this->forge->addColumn('pesanan_item', [
                'subtotal_item' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                    'after'      => 'qty',
                ],
                'catatan_item' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'subtotal_item',
                ],
            ]);
        }

        // 7. Tabel baru: keranjang_aktif (monitoring abandoned cart)
        if (! $this->db->tableExists('keranjang_aktif')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'member_id' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                ],
                'cart_json' => [
                    'type' => 'LONGTEXT',
                ],
                'jumlah_item' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                    'default'  => 0,
                ],
                'subtotal' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                    'default'  => 0,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('member_id');
            $this->forge->createTable('keranjang_aktif', true);
        }

        // 8. Tabel baru: ulasan_pesanan (rating + ulasan + balasan staff)
        if (! $this->db->tableExists('ulasan_pesanan')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'pesanan_id' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                ],
                'member_id' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                ],
                'rating' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'unsigned'   => true,
                ],
                'ulasan' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'balasan_admin' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'dibalas_oleh' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                    'null'     => true,
                ],
                'role_pembalas' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'replied_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('pesanan_id');
            $this->forge->addKey('member_id');
            $this->forge->createTable('ulasan_pesanan', true);
        }

        // 9. Tabel baru: notifikasi (real-time navbar owner, admin, member)
        if (! $this->db->tableExists('notifikasi')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'recipient_role' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'admin',
                ],
                'recipient_id' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                    'null'     => true,
                ],
                'judul' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 140,
                ],
                'pesan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'link_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'default'    => '',
                ],
                'tipe' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'info',
                ],
                'is_read' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['recipient_role', 'recipient_id', 'is_read']);
            $this->forge->createTable('notifikasi', true);
        }

        // 10. Tabel baru: target_penjualan (target bulanan owner)
        if (! $this->db->tableExists('target_penjualan')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'tahun' => [
                    'type'       => 'SMALLINT',
                    'constraint' => 4,
                    'unsigned'   => true,
                ],
                'bulan' => [
                    'type'       => 'TINYINT',
                    'constraint' => 2,
                    'unsigned'   => true,
                ],
                'target_nominal' => [
                    'type'     => 'BIGINT',
                    'unsigned' => true,
                    'default'  => 0,
                ],
                'updated_by' => [
                    'type'     => 'INT',
                    'unsigned' => true,
                    'null'     => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['tahun', 'bulan']);
            $this->forge->createTable('target_penjualan', true);
        }

        // 11. Tabel baru: profil_toko (identitas, rekening, QRIS statis, dokumentasi, config RFM)
        if (! $this->db->tableExists('profil_toko')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'nama_toko' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'default'    => 'Toko Pancing Amien Sound',
                ],
                'nama_pemilik' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                    'default'    => 'xyz',
                ],
                'alamat' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'maps_url' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'default'    => 'xyz',
                ],
                'jam_buka' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                    'default'    => 'xyz',
                ],
                'no_wa' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'default'    => 'xyz',
                ],
                'no_wa_2' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'default'    => 'xyz',
                ],
                'rekening_json' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'qris_image' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'foto_outlet' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'foto_owner' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'foto_suasana' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'rfm_config_json' => [
                    'type' => 'LONGTEXT',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('profil_toko', true);
        }
    }

    public function down()
    {
        $this->db->resetDataCache();

        $this->forge->dropTable('profil_toko', true);
        $this->forge->dropTable('target_penjualan', true);
        $this->forge->dropTable('notifikasi', true);
        $this->forge->dropTable('ulasan_pesanan', true);
        $this->forge->dropTable('keranjang_aktif', true);

        if ($this->db->fieldExists('subtotal_item', 'pesanan_item')) {
            $this->forge->dropColumn('pesanan_item', ['subtotal_item', 'catatan_item']);
        }
        if ($this->db->fieldExists('kode_invoice', 'pesanan')) {
            $this->forge->dropColumn('pesanan', [
                'kode_invoice', 'nama_pelanggan', 'kupon_id', 'channel',
                'metode_pemenuhan', 'kurir', 'ongkir', 'bank_tujuan',
                'bukti_bayar', 'status_bayar', 'catatan_tracking',
                'paid_at', 'received_at', 'updated_at',
            ]);
        }
        if ($this->db->fieldExists('target_segment', 'kupon')) {
            $this->forge->dropColumn('kupon', [
                'judul', 'deskripsi', 'maks_diskon', 'kuota',
                'target_segment', 'mulai_tanggal', 'sampai_tanggal',
                'created_at', 'updated_at',
            ]);
        }
        if ($this->db->fieldExists('rekomendasi_label', 'produk')) {
            $this->forge->dropColumn('produk', [
                'spesifikasi', 'rekomendasi_label', 'min_stok', 'aktif',
                'created_at', 'updated_at',
            ]);
        }
        if ($this->db->fieldExists('username', 'members')) {
            $this->forge->dropColumn('members', ['username', 'alamat']);
        }
        if ($this->db->fieldExists('role', 'users')) {
            $this->forge->dropColumn('users', ['email', 'no_hp', 'role', 'created_at', 'updated_at']);
        }
    }
}
