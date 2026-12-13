<?php

namespace App\Controllers;

use App\Libraries\AkunService;
use App\Libraries\KuponCrudService;
use App\Libraries\ProdukCrudService;
use App\Models\KeranjangAktifModel;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\RfmAnalyticsModel;
use App\Models\UlasanPesananModel;

class AdminController extends BaseController
{
    public function dashboard(): string
    {
        $db           = db_connect();
        $today        = date('Y-m-d');
        $tujuhHari    = date('Y-m-d H:i:s', strtotime('-7 days'));
        $pesananModel = new PesananModel();
        $produkModel  = new ProdukModel();
        $ulasanModel  = new UlasanPesananModel();

        $pendingCount = (int) $db->table('pesanan')->whereIn('status', ['Menunggu Konfirmasi', 'Menunggu Pembayaran'])->countAllResults();
        $activeCount  = (int) $db->table('pesanan')->whereIn('status', ['Diproses', 'Siap Diambil', 'Dikirim'])->countAllResults();
        $todayAgg     = $db->table('pesanan')
            ->select('COUNT(id) AS cnt, COALESCE(SUM(total), 0) AS rev')
            ->where('status', 'Selesai')
            ->where('DATE(created_at)', $today)
            ->get()
            ->getRowArray();
        $memberBaru7h = (int) $db->table('members')->where('created_at >=', $tujuhHari)->countAllResults();

        return view('admin/dashboard', [
            'title'          => 'Dashboard Operasional Admin',
            'pageTitle'      => 'Dashboard Operasional & Kasir',
            'pendingCount'   => $pendingCount,
            'activeCount'    => $activeCount,
            'proofPending'   => $pesananModel->countPerluVerifikasiBukti(),
            'todayOrders'    => (int) ($todayAgg['cnt'] ?? 0),
            'todayRevenue'   => (int) ($todayAgg['rev'] ?? 0),
            'lowStockCount'  => $produkModel->countStokMenipis(),
            'lowStocks'      => $produkModel->getStokMenipis(6),
            'activeCarts'    => (new KeranjangAktifModel())->countAktif(),
            'memberBaru7h'   => $memberBaru7h,
            'ratingToko'     => $ulasanModel->getRingkasanToko(),
            'recentOrders'   => array_slice($pesananModel->getDaftarAdmin(), 0, 8),
            'recentReviews'  => $ulasanModel->getDaftarUlasan(null, false, 4),
        ]);
    }

    public function dashboardData()
    {
        $db           = db_connect();
        $today        = date('Y-m-d');
        $pesananModel = new PesananModel();
        $todayAgg     = $db->table('pesanan')
            ->select('COUNT(id) AS cnt, COALESCE(SUM(total), 0) AS rev')
            ->where('status', 'Selesai')
            ->where('DATE(created_at)', $today)
            ->get()
            ->getRowArray();

        return $this->response->setJSON([
            'ok'              => true,
            'pendingCount'    => (int) $db->table('pesanan')->whereIn('status', ['Menunggu Konfirmasi', 'Menunggu Pembayaran'])->countAllResults(),
            'activeCount'     => (int) $db->table('pesanan')->whereIn('status', ['Diproses', 'Siap Diambil', 'Dikirim'])->countAllResults(),
            'proofPending'    => $pesananModel->countPerluVerifikasiBukti(),
            'todayOrders'     => (int) ($todayAgg['cnt'] ?? 0),
            'todayRevenueFmt' => rupiah((int) ($todayAgg['rev'] ?? 0)),
            'lowStockCount'   => (new ProdukModel())->countStokMenipis(),
            'activeCarts'     => (new KeranjangAktifModel())->countAktif(),
        ]);
    }

    public function transaksiData()
    {
        $model  = new PesananModel();
        $orders = $model->getDaftarAdmin([
            'status'  => (string) ($this->request->getGet('status') ?? 'all'),
            'channel' => (string) ($this->request->getGet('channel') ?? 'all'),
            'payment' => (string) ($this->request->getGet('payment') ?? 'all'),
            'search'  => trim((string) ($this->request->getGet('q') ?? '')),
        ]);

        return $this->response->setJSON([
            'ok'           => true,
            'proofPending' => $model->countPerluVerifikasiBukti(),
            'count'        => count($orders),
            'orders'       => array_map(static fn ($o) => [
                'id'           => (int) $o['id'],
                'kode_invoice' => $o['kode_invoice'],
                'status'       => $o['status'],
                'status_bayar' => $o['status_bayar'],
                'total'        => (int) $o['total'],
            ], $orders),
        ]);
    }

    public function keranjangData()
    {
        $carts = (new KeranjangAktifModel())->getDaftarDenganMember();
        return $this->response->setJSON([
            'ok'    => true,
            'count' => count($carts),
            'carts' => $carts,
        ]);
    }

    public function transaksi(): string
    {
        $status  = (string) ($this->request->getGet('status') ?? 'all');
        $channel = (string) ($this->request->getGet('channel') ?? 'all');
        $payment = (string) ($this->request->getGet('payment') ?? 'all');
        $search  = trim((string) ($this->request->getGet('q') ?? ''));
        $model   = new PesananModel();

        return view('shared/transaksi_index', [
            'title'        => 'Transaksi & Verifikasi Bukti Bayar',
            'pageTitle'    => 'Transaksi & Verifikasi Bukti Pembayaran',
            'baseRoute'    => 'admin',
            'canManage'    => true,
            'orders'       => $model->getDaftarAdmin([
                'status'  => $status,
                'channel' => $channel,
                'payment' => $payment,
                'search'  => $search,
            ]),
            'proofPending' => $model->countPerluVerifikasiBukti(),
            'status'       => $status,
            'channel'      => $channel,
            'payment'      => $payment,
            'search'       => $search,
        ]);
    }

    public function detailTransaksi(int $id)
    {
        $pesanan = (new PesananModel())->getDetailLengkap($id);
        if (! $pesanan) {
            return redirect()->to(site_url('admin/transaksi'))->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('shared/transaksi_detail', [
            'title'     => 'Detail Transaksi ' . ($pesanan['kode_invoice'] ?: ('#' . $id)),
            'pageTitle' => 'Kelola Pesanan ' . ($pesanan['kode_invoice'] ?: ('#' . $id)),
            'baseRoute' => 'admin',
            'canManage' => true,
            'pesanan'   => $pesanan,
            'ulasan'    => (new UlasanPesananModel())->findByPesananId($id),
        ]);
    }

    public function updateStatus(int $id)
    {
        $model   = new PesananModel();
        $pesanan = $model->find($id);
        if (! $pesanan) {
            return redirect()->to(site_url('admin/transaksi'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $nextStatus = (string) $this->request->getPost('status');
        $catatan    = (string) $this->request->getPost('catatan_tracking');
        $ok         = $model->ubahStatus($pesanan, $nextStatus, $catatan, false);

        return redirect()->to(site_url('admin/transaksi/' . $id))
            ->with($ok ? 'pesan' : 'error', $ok ? 'Status pesanan diperbarui menjadi ' . $nextStatus . '.' : 'Transisi status tidak diizinkan.');
    }

    public function verifikasiBayar(int $id)
    {
        $ok = (new PesananModel())->verifikasiLunas($id);
        return redirect()->to(site_url('admin/transaksi/' . $id))
            ->with($ok ? 'pesan' : 'error', $ok ? 'Pembayaran berhasil diverifikasi LUNAS.' : 'Gagal memverifikasi pembayaran.');
    }

    public function struk(int $id)
    {
        $pesanan = (new PesananModel())->getDetailLengkap($id);
        if (! $pesanan) {
            return redirect()->to(site_url('admin/transaksi'))->with('error', 'Faktur tidak ditemukan.');
        }

        return view('laporan/cetak_struk', [
            'title'   => 'Struk ' . ($pesanan['kode_invoice'] ?: ('#' . $id)),
            'pesanan' => $pesanan,
            'profil'  => toko_profil(),
        ]);
    }

    public function kasir(): string
    {
        $kuponModel   = new KuponModel();
        $usedCounts   = $kuponModel->getUsedCountMap();
        $usedByMember = $kuponModel->getUsedKuponMapPerMember();

        $members = array_map(static function (array $m) use ($usedByMember): array {
            $mid = (int) $m['id'];
            return [
                'id'            => $mid,
                'nama'          => $m['nama'],
                'username'      => $m['username'] ?: $m['email'],
                'segment_key'   => $m['segment_key'],
                'segment_label' => $m['segment_label'],
                'is_baru'       => ((int) ($m['frequency'] ?? 0) === 0),
                'used_kupons'   => $usedByMember[$mid] ?? [],
            ];
        }, (new RfmAnalyticsModel())->getDaftarMemberRfm());

        usort($members, static fn ($a, $b) => strcmp($a['nama'], $b['nama']));

        $promos = array_map(static function (array $pr) use ($usedCounts): array {
            $kode  = (string) $pr['kode'];
            $kuota = (int) ($pr['kuota'] ?? 0);
            $used  = (int) ($usedCounts[$kode] ?? 0);
            return [
                'kode'           => $kode,
                'judul'          => $pr['judul'] ?: $kode,
                'jenis'          => $pr['jenis'],
                'nilai'          => (int) $pr['nilai'],
                'maks_diskon'    => (int) ($pr['maks_diskon'] ?? 0),
                'min_belanja'    => (int) ($pr['min_belanja'] ?? 0),
                'kuota'          => $kuota,
                'used_count'     => $used,
                'kuota_habis'    => ($kuota > 0 && $used >= $kuota),
                'target_segment' => $pr['target_segment'],
                'segment_label'  => KuponModel::SEGMENT_LABELS[$pr['target_segment']] ?? $pr['target_segment'],
            ];
        }, $kuponModel->getAktif());

        return view('admin/pos', [
            'title'     => 'Kasir Langsung (POS)',
            'pageTitle' => 'Kasir Penjualan Langsung (POS)',
            'produk'    => (new ProdukModel())->where('aktif', 'Y')->where('stok >', 0)->orderBy('nmproduk', 'ASC')->findAll(),
            'members'   => $members,
            'promos'    => $promos,
        ]);
    }

    public function prosesKasir()
    {
        $produkIds   = (array) ($this->request->getPost('produk_id') ?? []);
        $quantities  = (array) ($this->request->getPost('qty') ?? []);
        $catatanList = (array) ($this->request->getPost('catatan_item') ?? []);

        $produkModel = new ProdukModel();
        $selected    = [];
        foreach ($produkIds as $idx => $pid) {
            $pid = (int) $pid;
            $qty = (int) ($quantities[$idx] ?? 0);
            if ($pid <= 0 || $qty <= 0) {
                continue;
            }
            $pr = $produkModel->find($pid);
            if (! $pr || (int) $pr['stok'] < $qty) {
                return redirect()->to(site_url('admin/kasir'))->withInput()->with('error', 'Stok ' . ($pr['nmproduk'] ?? 'produk') . ' tidak mencukupi.');
            }
            $selected[] = [
                'produk'  => $pr,
                'qty'     => $qty,
                'catatan' => trim((string) ($catatanList[$idx] ?? '')),
            ];
        }

        $memberId    = (int) $this->request->getPost('member_id');
        $namaPembeli = trim((string) $this->request->getPost('nama_pelanggan'));
        $kodeKupon   = trim((string) $this->request->getPost('kode_kupon'));
        $pembayaran  = (string) ($this->request->getPost('pembayaran') ?: 'cod');

        $res = (new PesananModel())->buatKasirPos(
            $selected,
            $memberId > 0 ? $memberId : null,
            $namaPembeli,
            $kodeKupon !== '' ? $kodeKupon : null,
            $pembayaran
        );

        if (! $res['ok']) {
            return redirect()->to(site_url('admin/kasir'))->withInput()->with('error', $res['error'] ?? 'Transaksi kasir gagal.');
        }

        return redirect()->to(site_url('admin/transaksi/' . $res['id']))
            ->with('pesan', 'Transaksi kasir ' . $res['kode_invoice'] . ' berhasil diproses dan lunas!');
    }

    public function produk(): string
    {
        $kategori = (string) ($this->request->getGet('kategori') ?? 'all');
        $keyword  = trim((string) ($this->request->getGet('q') ?? ''));

        return view('shared/produk_manage', [
            'title'           => 'Kelola Katalog Produk',
            'pageTitle'       => 'Kelola Katalog Produk & Stok',
            'baseRoute'       => 'admin',
            'produk'          => (new ProdukModel())->getKatalog($kategori, 'all', $keyword, false),
            'kategoriList'    => kategori_pancing_list(),
            'rekomendasiList' => label_rekomendasi_list(),
            'kategoriAktif'   => $kategori,
            'keyword'         => $keyword,
        ]);
    }

    public function simpanProduk()
    {
        $res = (new ProdukCrudService())->simpan($this->request);
        return redirect()->to(site_url('admin/produk'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function updateProduk(int $id)
    {
        $res = (new ProdukCrudService())->simpan($this->request, $id);
        return redirect()->to(site_url('admin/produk'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function hapusProduk(int $id)
    {
        $res = (new ProdukCrudService())->hapus($id);
        return redirect()->to(site_url('admin/produk'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function pelanggan(): string
    {
        return view('shared/pelanggan_index', [
            'title'     => 'Data Pelanggan Member',
            'pageTitle' => 'Data Pelanggan & Loyalitas Member',
            'baseRoute' => 'admin',
            'canEdit'   => true,
            'customers' => (new RfmAnalyticsModel())->getDaftarMemberRfm(),
        ]);
    }

    public function detailPelanggan(int $id)
    {
        $member = (new MemberModel())->find($id);
        if (! $member) {
            return redirect()->to(site_url('admin/pelanggan'))->with('error', 'Data member tidak ditemukan.');
        }

        return view('shared/pelanggan_detail', [
            'title'     => 'Detail Pelanggan - ' . $member['nama'],
            'pageTitle' => 'Detail Pelanggan & Bukti Pembayaran',
            'baseRoute' => 'admin',
            'member'    => $member,
            'rfm'       => (new RfmAnalyticsModel())->getRfmUntukMember($id),
            'orders'    => (new PesananModel())->getDaftarUntukMember($id),
        ]);
    }

    public function tambahPelanggan()
    {
        $res = (new AkunService())->simpanMember($this->request, null, false, false, 'member123');
        return redirect()->to(site_url('admin/pelanggan'))
            ->with($res['ok'] ? 'pesan' : 'error', $res['ok'] ? 'Member baru berhasil didaftarkan (password awal: member123).' : implode(' ', $res['errors']));
    }

    public function updatePelanggan(int $id)
    {
        $res = (new AkunService())->simpanMember($this->request, $id, false, false);
        return redirect()->to(site_url('admin/pelanggan'))
            ->with($res['ok'] ? 'pesan' : 'error', $res['ok'] ? 'Data member berhasil diperbarui.' : implode(' ', $res['errors']));
    }

    public function keranjang(): string
    {
        return view('shared/keranjang_aktif', [
            'title'     => 'Keranjang Belum Checkout',
            'pageTitle' => 'Monitoring Keranjang Belum Checkout',
            'baseRoute' => 'admin',
            'carts'     => (new KeranjangAktifModel())->getDaftarDenganMember(),
        ]);
    }

    public function promo(): string
    {
        return view('shared/promo_manage', [
            'title'         => 'Manajemen Voucher & Promo',
            'pageTitle'     => 'Manajemen Voucher & Promo CRM',
            'baseRoute'     => 'admin',
            'promotions'    => (new KuponModel())->getStatistikPemakaian(),
            'segmentLabels' => KuponModel::SEGMENT_LABELS,
        ]);
    }

    public function simpanPromo()
    {
        $res = (new KuponCrudService())->simpan($this->request);
        return redirect()->to(site_url('admin/promo'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function updatePromo(int $id)
    {
        $res = (new KuponCrudService())->simpan($this->request, $id);
        return redirect()->to(site_url('admin/promo'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function togglePromo(int $id)
    {
        $res = (new KuponCrudService())->toggle($id);
        return redirect()->to(site_url('admin/promo'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function hapusPromo(int $id)
    {
        $res = (new KuponCrudService())->hapus($id);
        return redirect()->to(site_url('admin/promo'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function ulasan(): string
    {
        $bintangRaw   = $this->request->getGet('bintang');
        $bintang      = ($bintangRaw !== null && $bintangRaw !== '') ? (int) $bintangRaw : null;
        $belumDibalas = $this->request->getGet('belum_dibalas') === '1';
        $model        = new UlasanPesananModel();

        return view('shared/ulasan_manage', [
            'title'        => 'Rating & Ulasan Pelanggan',
            'pageTitle'    => 'Rating & Ulasan Pelanggan',
            'baseRoute'    => 'admin',
            'bintang'      => $bintang,
            'belumDibalas' => $belumDibalas,
            'ratingToko'   => $model->getRingkasanToko(),
            'reviews'      => $model->getDaftarUlasan($bintang, $belumDibalas, 100),
        ]);
    }

    public function balasUlasan(int $id)
    {
        $res = (new UlasanPesananModel())->simpanBalasanDanNotif(
            $id,
            (int) session('id'),
            'admin',
            (string) $this->request->getPost('balasan_admin')
        );
        return redirect()->back()->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }
}
