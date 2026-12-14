<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// ===== Halaman Publik Pelanggan (tanpa login) =====
$routes->get('/', 'Beranda::index');
$routes->get('detail-produk/(:num)', 'Beranda::detail/$1');
$routes->get('dokumentasi', 'Beranda::dokumentasi');
$routes->get('promo', 'Beranda::promo');
$routes->get('ulasan', 'Beranda::ulasan');
$routes->get('kontak', 'OmnichannelController::kontak');
$routes->post('kontak/kirim', 'OmnichannelController::kirimKontak');
$routes->get('live-chat/poll', 'OmnichannelController::pollLiveChat');
$routes->post('live-chat/kirim', 'OmnichannelController::kirimLiveChat');
$routes->get('qris-kode', 'Beranda::qrisSvg');

$routes->get('member/login', 'MemberAuth::login');
$routes->post('member/login', 'MemberAuth::prosesLogin');
$routes->get('member/daftar', 'MemberAuth::daftar');
$routes->post('member/daftar', 'MemberAuth::prosesDaftar');
$routes->post('member/logout', 'MemberAuth::logout');

// ===== Keranjang & Checkout =====
$routes->get('checkout', 'Keranjang::checkout');
$routes->post('checkout/cek-promo', 'Keranjang::kupon');
$routes->post('keranjang/tambah/(:num)', 'Keranjang::tambah/$1');
$routes->post('keranjang/ubah/(:num)', 'Keranjang::ubah/$1');
$routes->post('keranjang/hapus/(:num)', 'Keranjang::hapus/$1');
$routes->post('keranjang/kosongkan', 'Keranjang::kosongkan');
$routes->post('keranjang/kupon', 'Keranjang::kupon');

// ===== Portal Member (wajib login member) =====
$routes->group('', ['filter' => 'member_auth'], static function ($routes) {
    $routes->get('member/profil', 'Beranda::profil');
    $routes->post('member/profil/simpan', 'Beranda::simpanProfil');

    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/data', 'Pesanan::pesananData');
    $routes->get('pesanan/status/(:num)', 'Pesanan::statusData/$1');
    $routes->get('pesanan/(:num)', 'Pesanan::detail/$1');
    $routes->get('pesanan/struk/(:num)', 'Pesanan::struk/$1');
    $routes->post('pesanan/buat', 'Pesanan::buat');
    $routes->post('pesanan/bukti/(:num)', 'Pesanan::uploadBukti/$1');
    $routes->post('pesanan/terima/(:num)', 'Pesanan::terima/$1');
    $routes->post('pesanan/rating/(:num)', 'Pesanan::rating/$1');
    $routes->post('pesanan/batal/(:num)', 'Pesanan::batal/$1');

    $routes->get('komplain', 'Beranda::komplain');
    $routes->post('komplain/kirim', 'Beranda::kirimKomplain');
    $routes->get('komplain/(:num)', 'Beranda::detailKomplain/$1');
    $routes->post('komplain/balas/(:num)', 'Beranda::balasKomplain/$1');
});

// ===== Autentikasi Staff (Owner & Admin) =====
$routes->get('login', 'Auth::login');
$routes->post('proses-login', 'Auth::prosesLogin');
$routes->get('logout', 'Auth::logout');

// ===== Notifikasi Real-Time (Owner, Admin & Member) =====
$routes->group('notif', ['filter' => 'any_auth'], static function ($routes) {
    $routes->get('poll', 'NotifikasiController::poll');
    $routes->post('baca/(:num)', 'NotifikasiController::baca/$1');
    $routes->post('baca-semua', 'NotifikasiController::bacaSemua');
});

// ===== Akun Login Staff (Owner & Admin) =====
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', static fn () => redirect()->to(staff_home_url((string) session('role'))));
    $routes->get('akun', 'Auth::akun');
    $routes->post('akun/simpan', 'Auth::simpanAkun');
});

// ===== Panel Owner (khusus role:owner) =====
$routes->group('owner', ['filter' => ['auth', 'role:owner']], static function ($routes) {
    $routes->get('dashboard', 'OwnerController::dashboard');
    $routes->get('rfm', 'OwnerController::rfm');

    $routes->get('pelanggan', 'OwnerController::pelanggan');
    $routes->get('pelanggan/(:num)', 'OwnerController::detailPelanggan/$1');
    $routes->post('pelanggan/tambah', 'OwnerController::tambahPelanggan');
    $routes->post('pelanggan/update/(:num)', 'OwnerController::updatePelanggan/$1');
    $routes->post('pelanggan/hapus/(:num)', 'OwnerController::hapusPelanggan/$1');

    $routes->get('interaksi', 'OwnerController::interaksi');
    $routes->post('interaksi/simpan', 'OwnerController::simpanInteraksi');
    $routes->post('interaksi/status/(:num)', 'OwnerController::updateInteraksi/$1');

    $routes->get('pipeline', 'OwnerController::pipeline');
    $routes->post('pipeline/update/(:num)', 'OwnerController::updatePipeline/$1');

    $routes->get('komplain', 'OwnerController::komplain');
    $routes->post('komplain/simpan', 'OwnerController::simpanKomplain');
    $routes->get('komplain/(:num)', 'OwnerController::detailKomplain/$1');
    $routes->post('komplain/balas/(:num)', 'OwnerController::balasKomplain/$1');
    $routes->post('komplain/merge/(:num)', 'OwnerController::mergeKomplain/$1');

    $routes->get('inbox', 'OwnerController::inbox');
    $routes->post('inbox/simpan', 'OwnerController::simpanInbox');
    $routes->post('inbox/balas/(:num)', 'OwnerController::balasInbox/$1');
    $routes->post('inbox/konversi/(:num)', 'OwnerController::jadikanTiketInbox/$1');

    $routes->get('otomatisasi', 'OwnerController::otomatisasi');
    $routes->post('otomatisasi/simpan', 'OwnerController::simpanOtomatisasi');
    $routes->post('otomatisasi/jalankan', 'OwnerController::jalankanOtomatisasi');
    $routes->post('otomatisasi/kirim-manual', 'OwnerController::kirimOtomatisasiManual');

    $routes->get('keranjang', 'OwnerController::keranjang');
    $routes->get('keranjang/data', 'OwnerController::keranjangData');

    $routes->get('transaksi', 'OwnerController::transaksi');
    $routes->get('transaksi/data', 'OwnerController::transaksiData');
    $routes->get('transaksi/(:num)', 'OwnerController::detailTransaksi/$1');
    $routes->get('transaksi/struk/(:num)', 'OwnerController::struk/$1');

    $routes->get('produk', 'OwnerController::produk');
    $routes->post('produk/simpan', 'OwnerController::simpanProduk');
    $routes->post('produk/update/(:num)', 'OwnerController::updateProduk/$1');
    $routes->post('produk/hapus/(:num)', 'OwnerController::hapusProduk/$1');

    $routes->get('promo', 'OwnerController::promo');
    $routes->post('promo/simpan', 'OwnerController::simpanPromo');
    $routes->post('promo/update/(:num)', 'OwnerController::updatePromo/$1');
    $routes->post('promo/toggle/(:num)', 'OwnerController::togglePromo/$1');
    $routes->post('promo/hapus/(:num)', 'OwnerController::hapusPromo/$1');

    $routes->get('ulasan', 'OwnerController::ulasan');
    $routes->post('ulasan/balas/(:num)', 'OwnerController::balasUlasan/$1');

    $routes->get('laporan', 'LaporanController::index');
    $routes->get('laporan/cetak', 'LaporanController::cetak');

    $routes->get('profil', 'OwnerController::profil');
    $routes->post('profil/simpan', 'OwnerController::simpanProfil');
    $routes->post('target/simpan', 'OwnerController::simpanTarget');
    $routes->post('rfm-config/simpan', 'OwnerController::simpanRfmConfig');
    $routes->get('backup-db', 'OwnerController::backupDb');

    // Kelola Staff & Audit Keamanan
    $routes->get('staff', 'OwnerController::staff');
    $routes->post('staff/simpan', 'OwnerController::simpanStaff');
    $routes->post('staff/update/(:num)', 'OwnerController::updateStaff/$1');
    $routes->post('staff/toggle/(:num)', 'OwnerController::toggleStaff/$1');
    $routes->get('log-aktivitas', 'OwnerController::logAktivitas');
});

// ===== Panel Admin (khusus role:admin) =====
$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('dashboard/data', 'AdminController::dashboardData');

    $routes->get('kasir', 'AdminController::kasir');
    $routes->post('kasir/proses', 'AdminController::prosesKasir');

    $routes->get('transaksi', 'AdminController::transaksi');
    $routes->get('transaksi/data', 'AdminController::transaksiData');
    $routes->get('transaksi/(:num)', 'AdminController::detailTransaksi/$1');
    $routes->post('transaksi/status/(:num)', 'AdminController::updateStatus/$1');
    $routes->post('transaksi/verifikasi/(:num)', 'AdminController::verifikasiBayar/$1');
    $routes->get('transaksi/struk/(:num)', 'AdminController::struk/$1');

    $routes->get('produk', 'AdminController::produk');
    $routes->post('produk/simpan', 'AdminController::simpanProduk');
    $routes->post('produk/update/(:num)', 'AdminController::updateProduk/$1');
    $routes->post('produk/hapus/(:num)', 'AdminController::hapusProduk/$1');

    $routes->get('pelanggan', 'AdminController::pelanggan');
    $routes->get('pelanggan/(:num)', 'AdminController::detailPelanggan/$1');
    $routes->post('pelanggan/tambah', 'AdminController::tambahPelanggan');
    $routes->post('pelanggan/update/(:num)', 'AdminController::updatePelanggan/$1');
    $routes->post('pelanggan/hapus/(:num)', 'AdminController::hapusPelanggan/$1');

    $routes->get('interaksi', 'AdminController::interaksi');
    $routes->post('interaksi/simpan', 'AdminController::simpanInteraksi');
    $routes->post('interaksi/status/(:num)', 'AdminController::updateInteraksi/$1');

    $routes->get('pipeline', 'AdminController::pipeline');
    $routes->post('pipeline/update/(:num)', 'AdminController::updatePipeline/$1');

    $routes->get('komplain', 'AdminController::komplain');
    $routes->post('komplain/simpan', 'AdminController::simpanKomplain');
    $routes->get('komplain/(:num)', 'AdminController::detailKomplain/$1');
    $routes->post('komplain/balas/(:num)', 'AdminController::balasKomplain/$1');
    $routes->post('komplain/merge/(:num)', 'AdminController::mergeKomplain/$1');

    $routes->get('inbox', 'AdminController::inbox');
    $routes->post('inbox/simpan', 'AdminController::simpanInbox');
    $routes->post('inbox/balas/(:num)', 'AdminController::balasInbox/$1');
    $routes->post('inbox/konversi/(:num)', 'AdminController::jadikanTiketInbox/$1');

    $routes->get('keranjang', 'AdminController::keranjang');
    $routes->get('keranjang/data', 'AdminController::keranjangData');

    $routes->get('promo', 'AdminController::promo');
    $routes->post('promo/simpan', 'AdminController::simpanPromo');
    $routes->post('promo/update/(:num)', 'AdminController::updatePromo/$1');
    $routes->post('promo/toggle/(:num)', 'AdminController::togglePromo/$1');
    $routes->post('promo/hapus/(:num)', 'AdminController::hapusPromo/$1');

    $routes->get('ulasan', 'AdminController::ulasan');
    $routes->post('ulasan/balas/(:num)', 'AdminController::balasUlasan/$1');

    $routes->get('log-aktivitas', 'AdminController::logAktivitas');
});

// ===== Panel Customer Service & Sales (khusus role:cs) =====
$routes->group('cs', ['filter' => ['auth', 'role:cs']], static function ($routes) {
    $routes->get('dashboard', 'CsController::dashboard');

    $routes->get('pelanggan', 'CsController::pelanggan');
    $routes->get('pelanggan/(:num)', 'CsController::detailPelanggan/$1');
    $routes->post('pelanggan/tambah', 'CsController::tambahPelanggan');
    $routes->post('pelanggan/update/(:num)', 'CsController::updatePelanggan/$1');
    $routes->post('pelanggan/hapus/(:num)', 'CsController::hapusPelanggan/$1');

    $routes->get('interaksi', 'CsController::interaksi');
    $routes->post('interaksi/simpan', 'CsController::simpanInteraksi');
    $routes->post('interaksi/status/(:num)', 'CsController::updateInteraksi/$1');

    $routes->get('pipeline', 'CsController::pipeline');
    $routes->post('pipeline/update/(:num)', 'CsController::updatePipeline/$1');

    $routes->get('komplain', 'CsController::komplain');
    $routes->post('komplain/simpan', 'CsController::simpanKomplain');
    $routes->get('komplain/(:num)', 'CsController::detailKomplain/$1');
    $routes->post('komplain/balas/(:num)', 'CsController::balasKomplain/$1');
    $routes->post('komplain/merge/(:num)', 'CsController::mergeKomplain/$1');

    $routes->get('inbox', 'CsController::inbox');
    $routes->post('inbox/simpan', 'CsController::simpanInbox');
    $routes->post('inbox/balas/(:num)', 'CsController::balasInbox/$1');
    $routes->post('inbox/konversi/(:num)', 'CsController::jadikanTiketInbox/$1');

    $routes->get('transaksi/(:num)', 'CsController::detailTransaksi/$1');
    $routes->get('log-aktivitas', 'CsController::logAktivitas');
});
