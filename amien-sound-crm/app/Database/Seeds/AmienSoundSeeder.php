<?php

namespace App\Database\Seeds;

use App\Models\ProfilTokoModel;
use CodeIgniter\Database\Seeder;

class AmienSoundSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;
        $db->disableForeignKeyChecks();

        foreach ([
            'activity_logs', 'email_logs', 'omnichannel_messages', 'complaint_replies',
            'complaints', 'customer_interactions', 'notifikasi', 'ulasan_pesanan',
            'keranjang_aktif', 'pesanan_item', 'pesanan', 'kupon', 'produk',
            'members', 'users', 'target_penjualan', 'profil_toko',
        ] as $tbl) {
            if ($db->tableExists($tbl)) {
                $db->table($tbl)->truncate();
            }
        }

        $db->enableForeignKeyChecks();

        $now = date('Y-m-d H:i:s');

        // 1. Profil Toko (alamat, maps, WA, jam buka terisi; pemilik & nmid 'xyz')
        $db->table('profil_toko')->insert([
            'nama_toko'       => 'Toko Pancing Amien Sound',
            'nama_pemilik'    => 'xyz',
            'nmid'            => 'xyz',
            'alamat'          => 'Jl. Lintas Sumatera, Bunut, Kec. Kota Kisaran Barat, Kabupaten Asahan, Sumatera Utara 21211',
            'maps_url'        => 'https://maps.app.goo.gl/ctZETzXSsHTGE6kBA?g_st=ac',
            'jam_buka'        => 'Setiap Hari, 07.00 - 22.00 WIB',
            'no_wa'                  => '+62 812-6435-474',
            'contact_email'          => 'halo@amiensound.id',
            'contact_instagram'      => '@amiensound.pancing',
            'rekening_json'          => json_encode(ProfilTokoModel::defaultRekening(), JSON_UNESCAPED_UNICODE),
            'qris_image'             => 'uploads/toko/qris.svg',
            'foto_outlet'            => 'uploads/toko/doc-outlet.svg',
            'foto_owner'             => 'uploads/toko/doc-owner.svg',
            'foto_suasana'           => 'uploads/toko/doc-suasana.svg',
            'rfm_config_json'        => json_encode(ProfilTokoModel::defaultRfmConfig()),
            'automation_config_json' => json_encode(ProfilTokoModel::defaultAutomationConfig(), JSON_UNESCAPED_UNICODE),
            'updated_at'             => $now,
        ]);

        // 2. Staff Users (Owner, Admin & CS / Sales)
        $db->table('users')->insertBatch([
            [
                'nama'       => 'Pemilik Amien Sound',
                'username'   => 'owner',
                'email'      => 'owner@amiensound.local',
                'no_hp'      => '081200000001',
                'role'       => 'owner',
                'aktif'      => 'Y',
                'password'   => password_hash('owner123', PASSWORD_DEFAULT),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Admin Kasir',
                'username'   => 'admin',
                'email'      => 'admin@amiensound.local',
                'no_hp'      => '081200000002',
                'role'       => 'admin',
                'aktif'      => 'Y',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Sari CS & Sales',
                'username'   => 'cs',
                'email'      => 'cs@amiensound.local',
                'no_hp'      => '081200000003',
                'role'       => 'cs',
                'aktif'      => 'Y',
                'password'   => password_hash('cs123', PASSWORD_DEFAULT),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Rina Follow-Up',
                'username'   => 'cs_rina',
                'email'      => 'rina.cs@amiensound.local',
                'no_hp'      => '081200000004',
                'role'       => 'cs',
                'aktif'      => 'Y',
                'password'   => password_hash('cs123', PASSWORD_DEFAULT),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 3. Members (5 segmen RFM + kategori Baru/Loyal/VIP + Pipeline + Tanggal Lahir)
        $memberPwd = password_hash('member123', PASSWORD_DEFAULT);
        $db->table('members')->insertBatch([
            [
                'nama'               => 'Salsa Nabila',
                'username'           => 'salsa',
                'email'              => 'salsa@member.local',
                'no_hp'              => '081367910001',
                'alamat'             => 'Jl. Pemancingan Raya No. 12',
                'tanggal_lahir'      => '1998-' . date('m-d'),
                'poin'               => 225,
                'kategori_pelanggan' => 'VIP',
                'pipeline_stage'     => 'loyal',
                'pipeline_notes'     => 'Pemancing galatama rutin, prioritas info restock essen.',
                'password'           => $memberPwd,
                'created_at'         => date('Y-m-d H:i:s', strtotime('-10 days')),
                'updated_at'         => $now,
            ],
            [
                'nama'               => 'Rizky Pratama',
                'username'           => 'rizky',
                'email'              => 'rizky@member.local',
                'no_hp'              => '081367910002',
                'alamat'             => 'Jl. Kolam Galatama Blok B4',
                'tanggal_lahir'      => '1995-05-14',
                'poin'               => 110,
                'kategori_pelanggan' => 'Loyal',
                'pipeline_stage'     => 'deal',
                'pipeline_notes'     => 'Tertarik upgrade reel baitcasting bulan ini.',
                'password'           => $memberPwd,
                'created_at'         => date('Y-m-d H:i:s', strtotime('-110 days')),
                'updated_at'         => $now,
            ],
            [
                'nama'               => 'Dika Mahendra',
                'username'           => 'dika',
                'email'              => 'dika@member.local',
                'no_hp'              => '081367910003',
                'alamat'             => 'Jl. Dermaga Baru No. 8',
                'tanggal_lahir'      => '1999-08-22',
                'poin'               => 45,
                'kategori_pelanggan' => 'Baru',
                'pipeline_stage'     => 'negosiasi',
                'pipeline_notes'     => 'Tanya paket joran spinning + tas pancing via WA.',
                'password'           => $memberPwd,
                'created_at'         => date('Y-m-d H:i:s', strtotime('-5 days')),
                'updated_at'         => $now,
            ],
            [
                'nama'               => 'Fajar Nugroho',
                'username'           => 'fajar',
                'email'              => 'fajar@member.local',
                'no_hp'              => '081367910004',
                'alamat'             => 'Jl. Sungai Indah No. 21',
                'tanggal_lahir'      => '1993-11-03',
                'poin'               => 20,
                'kategori_pelanggan' => 'Baru',
                'pipeline_stage'     => 'prospek',
                'pipeline_notes'     => 'Sudah >30 hari belum repeat order, target win-back.',
                'password'           => $memberPwd,
                'created_at'         => date('Y-m-d H:i:s', strtotime('-95 days')),
                'updated_at'         => $now,
            ],
            [
                'nama'               => 'Bagas Saputra',
                'username'           => 'bagas',
                'email'              => 'bagas@member.local',
                'no_hp'              => '081367910005',
                'alamat'             => 'Jl. Merdeka Selatan No. 5',
                'tanggal_lahir'      => '1991-02-19',
                'poin'               => 8,
                'kategori_pelanggan' => 'Baru',
                'pipeline_stage'     => 'prospek',
                'pipeline_notes'     => 'Pelanggan pasif, kirim promo WINBACK15K.',
                'password'           => $memberPwd,
                'created_at'         => date('Y-m-d H:i:s', strtotime('-150 days')),
                'updated_at'         => $now,
            ],
        ]);

        // 4. Produk Pancing (bisa diubah/ditambah sendiri oleh Salsa lewat web)
        $db->table('produk')->insertBatch([
            [
                'kdproduk'          => 'TP-001',
                'nmproduk'          => 'Joran Carbon Spinning 180cm',
                'kategori'          => 'Joran',
                'spesifikasi'       => '180cm | Action Medium | Carbon Hollow',
                'rekomendasi_label' => 'Galatama',
                'ukuran'            => '180cm',
                'warna'             => 'Hitam Merah',
                'harga'             => 265000,
                'stok'              => 14,
                'min_stok'          => 5,
                'deskripsi'         => 'Joran carbon ringan dan kuat, cocok untuk strike ikan mas dan patin di kolam galatama.',
                'gambar'            => 'joran-carbon.svg',
                'aktif'             => 'Y',
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'kdproduk'          => 'TP-002',
                'nmproduk'          => 'Reel Spinning Power Handle 3000',
                'kategori'          => 'Reel',
                'spesifikasi'       => 'Size 3000 | 8+1 Ball Bearing | Gear 5.2:1',
                'rekomendasi_label' => 'Galatama',
                'ukuran'            => '3000',
                'warna'             => 'Gunmetal',
                'harga'             => 290000,
                'stok'              => 10,
                'min_stok'          => 4,
                'deskripsi'         => 'Reel putaran halus dengan drag kuat dan spool aluminium anti karat.',
                'gambar'            => 'reel-spinning.svg',
                'aktif'             => 'Y',
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'kdproduk'          => 'TP-003',
                'nmproduk'          => 'Kail Carbon Chinu Ring No. 7 (Isi 12)',
                'kategori'          => 'Kail',
                'spesifikasi'       => 'No. 7 | Baja Carbon | Isi 12 pcs',
                'rekomendasi_label' => 'Target Ikan Mas',
                'ukuran'            => 'No. 7',
                'warna'             => 'Hitam',
                'harga'             => 18000,
                'stok'              => 4,
                'min_stok'          => 6,
                'deskripsi'         => 'Mata kail tajam dan lentur untuk ikan mas dan bawal harian maupun lomba.',
                'gambar'            => 'kail-carbon.svg',
                'aktif'             => 'Y',
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'kdproduk'          => 'TP-004',
                'nmproduk'          => 'Senar PE Braided X8 100m (18lb)',
                'kategori'          => 'Senar',
                'spesifikasi'       => '100m | 18lb | 0.18mm | X8 Braided',
                'rekomendasi_label' => 'Kolam',
                'ukuran'            => '100m',
                'warna'             => 'Hijau Lumut',
                'harga'             => 68000,
                'stok'              => 3,
                'min_stok'          => 5,
                'deskripsi'         => 'Senar PE halus, anti keriting, dan tahan gesekan untuk tarikan ikan besar.',
                'gambar'            => 'senar-pe.svg',
                'aktif'             => 'Y',
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'kdproduk'          => 'TP-005',
                'nmproduk'          => 'Essen Oplosan Amis Wangi 30ml',
                'kategori'          => 'Umpan & Essen',
                'spesifikasi'       => '30ml | Aroma Tuna Melon Sereh',
                'rekomendasi_label' => 'Galatama',
                'ukuran'            => '30ml',
                'warna'             => 'Amber',
                'harga'             => 55000,
                'stok'              => 18,
                'min_stok'          => 5,
                'deskripsi'         => 'Racikan essen andalan untuk mengumpulkan ikan lebih cepat di segala cuaca air kolam.',
                'gambar'            => 'essen-galatama.svg',
                'aktif'             => 'Y',
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'kdproduk'          => 'TP-006',
                'nmproduk'          => 'Umpan Pelet Jitu Serbaguna 250gr',
                'kategori'          => 'Umpan & Essen',
                'spesifikasi'       => '250gr | Siap Seduh Air Hangat',
                'rekomendasi_label' => 'Target Lele & Patin',
                'ukuran'            => '250gr',
                'warna'             => 'Cokelat',
                'harga'             => 25000,
                'stok'              => 26,
                'min_stok'          => 8,
                'deskripsi'         => 'Pelet beraroma amis gurih, praktis tinggal seduh untuk mancing harian dan lomba.',
                'gambar'            => 'umpan-pelet.svg',
                'aktif'             => 'Y',
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'kdproduk'          => 'TP-007',
                'nmproduk'          => 'Pelampung Anti Badai Sensitif',
                'kategori'          => 'Aksesoris',
                'spesifikasi'       => '18cm | Serat Fiber | Sensitif',
                'rekomendasi_label' => 'Harian',
                'ukuran'            => '18cm',
                'warna'             => 'Oranye Neon',
                'harga'             => 15000,
                'stok'              => 20,
                'min_stok'          => 5,
                'deskripsi'         => 'Pelampung stabil saat berangin dengan warna mencolok mudah dipantau dari jauh.',
                'gambar'            => 'pelampung-led.svg',
                'aktif'             => 'Y',
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'kdproduk'          => 'TP-008',
                'nmproduk'          => 'Kotak Pancing Tackle Box 2 Susun',
                'kategori'          => 'Aksesoris',
                'spesifikasi'       => '30x18x14cm | Plastik Tebal | Sekat Lepas',
                'rekomendasi_label' => 'Pemula',
                'ukuran'            => 'Medium',
                'warna'             => 'Abu-abu',
                'harga'             => 85000,
                'stok'              => 11,
                'min_stok'          => 4,
                'deskripsi'         => 'Wadah rapi untuk menyimpan kail, timah, senar, dan essen agar mudah dibawa.',
                'gambar'            => 'kotak-pancing.svg',
                'aktif'             => 'Y',
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
        ]);

        // 5. Kupon & Voucher Promo (termasuk Non-Member / Pembeli Baru & tiap segmen RFM)
        $start = date('Y-m-d', strtotime('-7 days'));
        $end   = date('Y-m-d', strtotime('+180 days'));
        $db->table('kupon')->insertBatch([
            [
                'kode'           => 'NONMEMBER2K',
                'judul'          => 'Voucher Hemat Pembeli Baru & Non-Member',
                'deskripsi'      => 'Potongan ringan Rp 2.000 untuk pembeli non-member kasir atau transaksi pertama.',
                'jenis'          => 'nominal',
                'nilai'          => 2000,
                'maks_diskon'    => 2000,
                'min_belanja'    => 20000,
                'kuota'          => 0,
                'target_segment' => 'non_member',
                'mulai_tanggal'  => $start,
                'sampai_tanggal' => $end,
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'STRIKE10',
                'judul'          => 'Promo Umum Strike Hemat 10%',
                'deskripsi'      => 'Diskon 10% (maks. Rp 25.000) untuk semua pelanggan dengan minimal belanja Rp 75.000.',
                'jenis'          => 'persen',
                'nilai'          => 10,
                'maks_diskon'    => 25000,
                'min_belanja'    => 75000,
                'kuota'          => 0,
                'target_segment' => 'all',
                'mulai_tanggal'  => $start,
                'sampai_tanggal' => $end,
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'CHAMP15',
                'judul'          => 'Voucher Eksklusif Champions 15%',
                'deskripsi'      => 'Apresiasi khusus member segmen Champions, diskon 15% hingga Rp 50.000.',
                'jenis'          => 'persen',
                'nilai'          => 15,
                'maks_diskon'    => 50000,
                'min_belanja'    => 100000,
                'kuota'          => 0,
                'target_segment' => 'champions',
                'mulai_tanggal'  => $start,
                'sampai_tanggal' => $end,
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'LOYAL12',
                'judul'          => 'Bonus Loyal Customers 12%',
                'deskripsi'      => 'Potongan 12% khusus member Loyal untuk pembelian alat pancing & essen.',
                'jenis'          => 'persen',
                'nilai'          => 12,
                'maks_diskon'    => 35000,
                'min_belanja'    => 80000,
                'kuota'          => 0,
                'target_segment' => 'loyal',
                'mulai_tanggal'  => $start,
                'sampai_tanggal' => $end,
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'POTEN10K',
                'judul'          => 'Voucher Potential Loyalist Rp 10.000',
                'deskripsi'      => 'Potongan langsung Rp 10.000 agar makin rutin berbelanja perlengkapan pancing.',
                'jenis'          => 'nominal',
                'nilai'          => 10000,
                'maks_diskon'    => 10000,
                'min_belanja'    => 60000,
                'kuota'          => 0,
                'target_segment' => 'potential',
                'mulai_tanggal'  => $start,
                'sampai_tanggal' => $end,
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'kode'           => 'WINBACK15K',
                'judul'          => 'Promo Kangen Mancing (At Risk)',
                'deskripsi'      => 'Potongan Rp 15.000 khusus pelanggan yang sudah lama belum kembali berbelanja.',
                'jenis'          => 'nominal',
                'nilai'          => 15000,
                'maks_diskon'    => 15000,
                'min_belanja'    => 50000,
                'kuota'          => 0,
                'target_segment' => 'at_risk',
                'mulai_tanggal'  => $start,
                'sampai_tanggal' => $end,
                'aktif'          => 'Y',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);

        // 6. Target Penjualan 6 bulan terakhir
        $targets = [];
        for ($i = 5; $i >= 0; $i--) {
            $ts        = strtotime("-{$i} months");
            $targets[] = [
                'tahun'          => (int) date('Y', $ts),
                'bulan'          => (int) date('n', $ts),
                'target_nominal' => 1500000 + ((5 - $i) * 150000),
                'updated_by'     => 1,
                'updated_at'     => $now,
            ];
        }
        $db->table('target_penjualan')->insertBatch($targets);

        // 7. Riwayat Pesanan Realistis (6 bulan terakhir, mencakup 5 segmen RFM + 1 pesanan aktif siap konfirmasi)
        $produkMap = [];
        foreach ($db->table('produk')->get()->getResultArray() as $pr) {
            $produkMap[(int) $pr['id']] = $pr;
        }
        $memberMap = [];
        foreach ($db->table('members')->get()->getResultArray() as $mb) {
            $memberMap[(int) $mb['id']] = $mb;
        }

        $riwayat = [
            // Salsa (ID 1) -> Champions (8x belanja selesai, terbaru 2 hari lalu, total > 2jt)
            [1, 130, 'online', 'antar', 'transfer', 'bca', 'Selesai', 'STRIKE10', 25000, [[1, 1], [2, 1]]],
            [1, 102, 'online', 'pickup', 'qris', null, 'Selesai', null, 0, [[5, 2], [6, 3]]],
            [1, 78,  'kasir',  'pickup', 'cod', null, 'Selesai', null, 0, [[1, 1], [4, 2]]],
            [1, 52,  'online', 'antar', 'transfer', 'bri', 'Selesai', null, 0, [[2, 1], [5, 1]]],
            [1, 34,  'online', 'pickup', 'qris', null, 'Selesai', null, 0, [[8, 2], [3, 3]]],
            [1, 18,  'kasir',  'pickup', 'cod', null, 'Selesai', null, 0, [[5, 3], [6, 2]]],
            [1, 8,   'online', 'antar', 'transfer', 'mandiri', 'Selesai', 'CHAMP15', 45000, [[1, 1], [5, 2]]],
            [1, 2,   'online', 'antar', 'qris', null, 'Selesai', null, 0, [[2, 1], [4, 1]]],
            // Pesanan aktif Salsa siap uji tombol "Pesanan Diterima"
            [1, 0,   'online', 'antar', 'transfer', 'bca', 'Dikirim', null, 0, [[5, 2], [7, 2]]],

            // Rizky (ID 2) -> Loyal (5x belanja selesai, terbaru 10 hari lalu)
            [2, 100, 'online', 'antar', 'transfer', 'bri', 'Selesai', null, 0, [[1, 1], [3, 2]]],
            [2, 68,  'kasir',  'pickup', 'cod', null, 'Selesai', null, 0, [[4, 2], [6, 2]]],
            [2, 42,  'online', 'pickup', 'qris', null, 'Selesai', 'LOYAL12', 20000, [[2, 1]]],
            [2, 24,  'online', 'antar', 'transfer', 'bca', 'Selesai', null, 0, [[5, 2], [7, 2]]],
            [2, 10,  'online', 'pickup', 'qris', null, 'Selesai', null, 0, [[8, 1], [5, 1]]],

            // Dika (ID 3) -> Potential Loyalist (3x belanja selesai, terbaru 15 hari lalu)
            [3, 35,  'online', 'pickup', 'cod', null, 'Selesai', 'NONMEMBER2K', 2000, [[6, 2], [3, 2]]],
            [3, 22,  'online', 'antar', 'transfer', 'mandiri', 'Selesai', null, 0, [[4, 1], [5, 1]]],
            [3, 15,  'kasir',  'pickup', 'cod', null, 'Selesai', 'POTEN10K', 10000, [[8, 1], [7, 2]]],

            // Fajar (ID 4) -> At Risk (2x belanja selesai, terakhir 48 hari lalu)
            [4, 85,  'online', 'pickup', 'cod', null, 'Selesai', null, 0, [[1, 1]]],
            [4, 48,  'kasir',  'pickup', 'cod', null, 'Selesai', null, 0, [[5, 1], [6, 2]]],

            // Bagas (ID 5) -> Lost / Hibernating (1x belanja selesai 115 hari lalu)
            [5, 115, 'kasir',  'pickup', 'cod', null, 'Selesai', null, 0, [[6, 2], [3, 1]]],

            // Transaksi Kasir Non-Member (Walk-in)
            [null, 3, 'kasir', 'pickup', 'cod', null, 'Selesai', 'NONMEMBER2K', 2000, [[6, 2], [7, 1]]],
        ];

        $seq = 1;
        $selesaiIds = [];
        foreach ($riwayat as [$memberId, $daysAgo, $channel, $pemenuhan, $bayar, $bank, $status, $kodeKupon, $diskon, $items]) {
            $ts       = strtotime("-{$daysAgo} days");
            $tglStr   = date('Y-m-d H:i:s', $ts);
            $invCode  = 'AMS-' . date('Ymd', $ts) . '-' . sprintf('%03d', $seq++);
            $subtotal = 0;
            foreach ($items as [$pid, $qty]) {
                $subtotal += (int) $produkMap[$pid]['harga'] * $qty;
            }
            $ongkir  = ($pemenuhan === 'antar') ? 5000 : 0;
            $total   = max(0, $subtotal - $diskon) + $ongkir;
            $poinDpt = intdiv($total, 10000);
            $isPaid  = ($status === 'Selesai' || $status === 'Dikirim');

            $member = $memberId ? ($memberMap[$memberId] ?? null) : null;
            $db->table('pesanan')->insert([
                'kode_invoice'     => $invCode,
                'member_id'        => $memberId,
                'nama_pelanggan'   => $member ? $member['nama'] : 'Pembeli Umum Kasir',
                'kupon_id'         => null,
                'kode_kupon'       => $kodeKupon,
                'channel'          => $channel,
                'metode_pemenuhan' => $pemenuhan,
                'kurir'            => $pemenuhan === 'antar' ? 'Kurir Hemat Lokal (Estimasi 30–45 mnt)' : null,
                'ongkir'           => $ongkir,
                'alamat'           => $pemenuhan === 'antar' ? ($member['alamat'] ?? 'xyz') : 'Ambil langsung di Toko Pancing Amien Sound',
                'catatan'          => $channel === 'kasir' ? 'Transaksi kasir langsung' : 'Pesanan online',
                'pembayaran'       => $bayar,
                'bank_tujuan'      => $bank,
                'bukti_bayar'      => null,
                'status_bayar'     => $isPaid ? 'paid' : 'unpaid',
                'subtotal'         => $subtotal,
                'diskon'           => $diskon,
                'poin_dipakai'     => 0,
                'total'            => $total,
                'poin_didapat'     => $poinDpt,
                'status'           => $status,
                'catatan_tracking' => $status === 'Dikirim'
                    ? 'Kurir sedang mengantar pesanan perlengkapan pancing ke alamat Anda.'
                    : 'Pesanan selesai diterima pelanggan.',
                'paid_at'          => $isPaid ? $tglStr : null,
                'received_at'      => $status === 'Selesai' ? $tglStr : null,
                'created_at'       => $tglStr,
                'updated_at'       => $tglStr,
            ]);
            $pesananId = (int) $db->insertID();

            foreach ($items as [$pid, $qty]) {
                $p = $produkMap[$pid];
                $db->table('pesanan_item')->insert([
                    'pesanan_id'    => $pesananId,
                    'produk_id'     => $pid,
                    'nmproduk'      => $p['nmproduk'],
                    'harga'         => (int) $p['harga'],
                    'qty'           => $qty,
                    'subtotal_item' => (int) $p['harga'] * $qty,
                    'catatan_item'  => $p['rekomendasi_label'],
                ]);
            }

            if ($status === 'Selesai' && $memberId !== null) {
                $selesaiIds[] = ['id' => $pesananId, 'member_id' => $memberId, 'tgl' => $tglStr];
            }
        }

        // 8. Contoh Ulasan & Rating + Balasan Admin
        if (count($selesaiIds) >= 3) {
            $u1 = $selesaiIds[count($selesaiIds) - 1];
            $u2 = $selesaiIds[count($selesaiIds) - 2];
            $u3 = $selesaiIds[count($selesaiIds) - 3];

            $db->table('ulasan_pesanan')->insertBatch([
                [
                    'pesanan_id'    => $u1['id'],
                    'member_id'     => $u1['member_id'],
                    'rating'        => 5,
                    'ulasan'        => 'Essen galatama dan joran mantap, pelayanan ramah dan pengiriman cepat!',
                    'balasan_admin' => 'Terima kasih banyak atas kepercayaannya, semoga makin sering strike!',
                    'dibalas_oleh'  => 2,
                    'role_pembalas' => 'admin',
                    'replied_at'    => $now,
                    'created_at'    => $u1['tgl'],
                ],
                [
                    'pesanan_id'    => $u2['id'],
                    'member_id'     => $u2['member_id'],
                    'rating'        => 5,
                    'ulasan'        => 'Reel putaran sangat halus, rekomendasi alat dari toko pas untuk kolam.',
                    'balasan_admin' => null,
                    'dibalas_oleh'  => null,
                    'role_pembalas' => null,
                    'replied_at'    => null,
                    'created_at'    => $u2['tgl'],
                ],
                [
                    'pesanan_id'    => $u3['id'],
                    'member_id'     => $u3['member_id'],
                    'rating'        => 4,
                    'ulasan'        => 'Barang sesuai deskripsi dan packing aman. Voucher member juga sangat membantu.',
                    'balasan_admin' => null,
                    'dibalas_oleh'  => null,
                    'role_pembalas' => null,
                    'replied_at'    => null,
                    'created_at'    => $u3['tgl'],
                ],
            ]);
        }

        // 9. Contoh 1 Keranjang Belum Checkout (untuk demo monitoring keranjang)
        $db->table('keranjang_aktif')->insert([
            'member_id'   => 3,
            'cart_json'   => json_encode([
                ['id' => 1, 'nmproduk' => 'Joran Carbon Spinning 180cm', 'harga' => 265000, 'qty' => 1, 'jumlah' => 265000, 'gambar' => 'joran-carbon.svg'],
                ['id' => 5, 'nmproduk' => 'Essen Oplosan Amis Wangi 30ml', 'harga' => 55000, 'qty' => 1, 'jumlah' => 55000, 'gambar' => 'essen-galatama.svg'],
            ], JSON_UNESCAPED_UNICODE),
            'jumlah_item' => 2,
            'subtotal'    => 320000,
            'updated_at'  => date('Y-m-d H:i:s', strtotime('-2 hours')),
        ]);

        // 10. Contoh Notifikasi Awal (termasuk alert stok menipis)
        $db->table('notifikasi')->insertBatch([
            [
                'recipient_role' => 'admin',
                'recipient_id'   => null,
                'judul'          => 'Stok Menipis: Kail Carbon Chinu Ring No. 7 (Isi 12)',
                'pesan'          => 'Tersisa 4 pcs (batas minimum 6 pcs). Segera lakukan restock.',
                'link_url'       => 'admin/produk',
                'tipe'           => 'warning',
                'is_read'        => 0,
                'created_at'     => $now,
            ],
            [
                'recipient_role' => 'owner',
                'recipient_id'   => null,
                'judul'          => 'Stok Menipis: Senar PE Braided X8 100m (18lb)',
                'pesan'          => 'Tersisa 3 pcs (batas minimum 5 pcs). Segera lakukan restock.',
                'link_url'       => 'owner/produk',
                'tipe'           => 'warning',
                'is_read'        => 0,
                'created_at'     => $now,
            ],
            [
                'recipient_role' => 'cs',
                'recipient_id'   => null,
                'judul'          => 'Tiket Komplain Baru #TKT-AS-0001',
                'pesan'          => 'Dika Mahendra melaporkan pertanyaan kelengkapan ring guide joran.',
                'link_url'       => 'cs/komplain',
                'tipe'           => 'warning',
                'is_read'        => 0,
                'created_at'     => $now,
            ],
            [
                'recipient_role' => 'member',
                'recipient_id'   => 1,
                'judul'          => 'Pesanan Sedang Dikirim',
                'pesan'          => 'Pesanan terbaru Anda sedang diantar kurir. Klik Pesanan Diterima jika sudah sampai.',
                'link_url'       => 'pesanan',
                'tipe'           => 'info',
                'is_read'        => 0,
                'created_at'     => $now,
            ],
        ]);

        // 11. Interaksi Pelanggan E-CRM
        $db->table('customer_interactions')->insertBatch([
            [
                'member_id'            => 1,
                'staff_id'             => 3,
                'channel'              => 'whatsapp',
                'interaction_type'     => 'penawaran',
                'ringkasan'            => 'Menginfokan restock Essen Oplosan Amis Wangi dan promo CHAMP15 khusus member VIP.',
                'hasil_komitmen'       => 'Pelanggan berminat checkout minggu ini',
                'follow_up_at'         => date('Y-m-d H:i:s', strtotime('+2 days')),
                'status_tindak_lanjut' => 'dalam_proses',
                'created_at'           => date('Y-m-d H:i:s', strtotime('-1 day')),
                'updated_at'           => $now,
            ],
            [
                'member_id'            => 3,
                'staff_id'             => 3,
                'channel'              => 'instagram',
                'interaction_type'     => 'janji',
                'ringkasan'            => 'Dika menanyakan paket Joran Carbon 180cm + Tas Pancing via DM IG.',
                'hasil_komitmen'       => 'Dijanjikan kirim foto detail & stok sore ini',
                'follow_up_at'         => date('Y-m-d H:i:s', strtotime('+1 day')),
                'status_tindak_lanjut' => 'perlu_tindak_lanjut',
                'created_at'           => date('Y-m-d H:i:s', strtotime('-6 hours')),
                'updated_at'           => $now,
            ],
        ]);

        // 12. Tiket Komplain & Balasan (contoh multi-saluran terhubung ke profil Member)
        $db->table('complaints')->insertBatch([
            [
                'nomor_tiket'      => 'TKT-AS-0001',
                'member_id'        => 3,
                'pesanan_id'       => null,
                'assigned_to'      => 3,
                'merged_into_id'   => null,
                'channel'          => 'portal',
                'pelapor_nama'     => 'Dika Mahendra',
                'pelapor_email'    => 'dika@member.local',
                'pelapor_hp'       => '081367910003',
                'pelapor_sosmed'   => null,
                'kategori_masalah' => 'Produk & Perlengkapan',
                'judul'            => 'Konfirmasi kelengkapan ujung joran spinning',
                'deskripsi'        => 'Halo admin, mohon cek apakah paket joran sudah termasuk sarung kain pelindungnya.',
                'prioritas'        => 'normal',
                'status'           => 'diproses',
                'resolved_at'      => null,
                'created_at'       => date('Y-m-d H:i:s', strtotime('-5 hours')),
                'updated_at'       => $now,
            ],
            [
                'nomor_tiket'      => 'TKT-AS-0002',
                'member_id'        => 2,
                'pesanan_id'       => null,
                'assigned_to'      => 3,
                'merged_into_id'   => null,
                'channel'          => 'whatsapp',
                'pelapor_nama'     => 'Rizky Pratama',
                'pelapor_email'    => 'rizky@member.local',
                'pelapor_hp'       => '081367910002',
                'pelapor_sosmed'   => '@rizky_angler',
                'kategori_masalah' => 'Pengiriman & Packing',
                'judul'            => 'Minta tambah pipa paralon packing joran',
                'deskripsi'        => 'Pesan lewat WA supaya pengiriman luar kota memakai selongsong pengaman.',
                'prioritas'        => 'tinggi',
                'status'           => 'selesai',
                'resolved_at'      => date('Y-m-d H:i:s', strtotime('-2 days')),
                'created_at'       => date('Y-m-d H:i:s', strtotime('-3 days')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-2 days')),
            ],
        ]);

        $db->table('complaint_replies')->insertBatch([
            [
                'complaint_id' => 1,
                'sender_type'  => 'member',
                'sender_id'    => 3,
                'sender_name'  => 'Dika Mahendra',
                'pesan'        => 'Halo admin, mohon cek apakah paket joran sudah termasuk sarung kain pelindungnya.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-5 hours')),
            ],
            [
                'complaint_id' => 1,
                'sender_type'  => 'staff',
                'sender_id'    => 3,
                'sender_name'  => 'Sari CS & Sales',
                'pesan'        => 'Sudah termasuk sarung joran original ya Kak Dika, tim gudang kami sedang menyiapkan.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-3 hours')),
            ],
            [
                'complaint_id' => 2,
                'sender_type'  => 'staff',
                'sender_id'    => 3,
                'sender_name'  => 'Sari CS & Sales',
                'pesan'        => 'Packing paralon sudah ditambahkan tanpa biaya tambahan dan paket telah dikirim.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-2 days')),
            ],
        ]);

        // 13. Pesan Omnichannel (Form Kontak, Live Chat, WA, IG)
        $db->table('omnichannel_messages')->insertBatch([
            [
                'member_id'              => 1,
                'session_key'            => null,
                'channel'                => 'whatsapp',
                'sender_name'            => 'Salsa Nabila',
                'sender_email'           => 'salsa@member.local',
                'sender_phone'           => '081367910001',
                'sender_handle'          => null,
                'subject'                => 'Stok Senar PE Braided X8',
                'message'                => 'Kak, untuk senar PE 18lb apakah ready 3 roll buat lomba minggu depan?',
                'status'                 => 'baru',
                'reply_text'             => null,
                'replied_by'             => null,
                'replied_at'             => null,
                'converted_complaint_id' => null,
                'created_at'             => date('Y-m-d H:i:s', strtotime('-1 hour')),
                'updated_at'             => $now,
            ],
            [
                'member_id'              => null,
                'session_key'            => null,
                'channel'                => 'instagram',
                'sender_name'            => 'Andi Pemancing',
                'sender_email'           => null,
                'sender_phone'           => null,
                'sender_handle'          => '@andi_mancing_asahan',
                'subject'                => 'Jam Buka Toko Akhir Pekan',
                'message'                => 'Min hari Minggu pagi toko buka jam berapa? Mau ambil umpan sebelum berangkat mancing.',
                'status'                 => 'dibalas',
                'reply_text'             => 'Halo Kak Andi, setiap hari termasuk Minggu kami buka mulai jam 07.00 WIB ya!',
                'replied_by'             => 3,
                'replied_at'             => date('Y-m-d H:i:s', strtotime('-4 hours')),
                'converted_complaint_id' => null,
                'created_at'             => date('Y-m-d H:i:s', strtotime('-6 hours')),
                'updated_at'             => $now,
            ],
        ]);

        // 14. Log Aktivitas Awal
        $db->table('activity_logs')->insert([
            'actor_type'  => 'system',
            'actor_id'    => null,
            'actor_name'  => 'Sistem',
            'actor_role'  => 'system',
            'action'      => 'seed_init',
            'module'      => 'sistem',
            'target_table'=> 'profil_toko',
            'target_id'   => 1,
            'description' => 'Inisialisasi data awal E-CRM Toko Pancing Amien Sound.',
            'changes_json'=> null,
            'ip_address'  => '127.0.0.1',
            'user_agent'  => 'CLI Seeder',
            'created_at'  => $now,
        ]);
    }
}
