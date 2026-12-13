<?php

namespace App\Controllers;

use App\Libraries\KuponCrudService;
use App\Libraries\ProdukCrudService;
use App\Models\KeranjangAktifModel;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\ProfilTokoModel;
use App\Models\RfmAnalyticsModel;
use App\Models\TargetPenjualanModel;
use App\Models\UlasanPesananModel;

class OwnerController extends BaseController
{
    public function dashboard(): string
    {
        $periode     = (string) ($this->request->getGet('periode') ?? 'all');
        $analytics   = new RfmAnalyticsModel();
        $dashboard   = $analytics->getOwnerDashboardData($periode === 'all' ? null : $periode);
        $produkModel = new ProdukModel();
        $ulasanModel = new UlasanPesananModel();

        return view('owner/dashboard', [
            'title'          => 'Dashboard Analitik Pemilik',
            'pageTitle'      => 'Dashboard Analitik Pemilik & CRM',
            'periode'        => $periode,
            'profil'         => toko_profil(),
            'dashboard'      => $dashboard,
            'activeCarts'    => (new KeranjangAktifModel())->countAktif(),
            'lowStocks'      => $produkModel->getStokMenipis(6),
            'lowStockCount'  => $produkModel->countStokMenipis(),
            'ratingToko'     => $ulasanModel->getRingkasanToko(),
            'recentReviews'  => $ulasanModel->getDaftarUlasan(null, false, 4),
        ]);
    }

    public function rfm(): string
    {
        $segmen    = (string) ($this->request->getGet('segmen') ?? 'all');
        $analytics = new RfmAnalyticsModel();

        return view('owner/rfm', [
            'title'     => 'Metode CRM, RFM & Gamifikasi PBL',
            'pageTitle' => 'Metode CRM, Segmentasi RFM & PBL',
            'segmen'    => $segmen,
            'segments'  => RfmAnalyticsModel::SEGMENTS,
            'customers' => $analytics->getDaftarMemberRfm($segmen === 'all' ? null : $segmen),
            'allCount'  => count($analytics->getDaftarMemberRfm()),
            'rfmConfig' => (new ProfilTokoModel())->getRfmConfig(),
        ]);
    }

    public function pelanggan(): string
    {
        return view('shared/pelanggan_index', [
            'title'     => 'Data Pelanggan - Owner',
            'pageTitle' => 'Data Pelanggan & Loyalitas Member',
            'baseRoute' => 'owner',
            'canEdit'   => false,
            'customers' => (new RfmAnalyticsModel())->getDaftarMemberRfm(),
        ]);
    }

    public function detailPelanggan(int $id)
    {
        $member = (new MemberModel())->find($id);
        if (! $member) {
            return redirect()->to(site_url('owner/pelanggan'))->with('error', 'Data member tidak ditemukan.');
        }

        return view('shared/pelanggan_detail', [
            'title'     => 'Detail Pelanggan - ' . $member['nama'],
            'pageTitle' => 'Detail Member, RFM & Bukti Pembayaran',
            'baseRoute' => 'owner',
            'member'    => $member,
            'rfm'       => (new RfmAnalyticsModel())->getRfmUntukMember($id),
            'orders'    => (new PesananModel())->getDaftarUntukMember($id),
        ]);
    }

    public function keranjang(): string
    {
        return view('shared/keranjang_aktif', [
            'title'     => 'Keranjang Belum Checkout - Owner',
            'pageTitle' => 'Monitoring Keranjang Belum Checkout',
            'baseRoute' => 'owner',
            'carts'     => (new KeranjangAktifModel())->getDaftarDenganMember(),
        ]);
    }

    public function keranjangData()
    {
        $carts = (new KeranjangAktifModel())->getDaftarDenganMember();
        return $this->response->setJSON(['ok' => true, 'count' => count($carts), 'carts' => $carts]);
    }

    public function transaksi(): string
    {
        $status  = (string) ($this->request->getGet('status') ?? 'all');
        $channel = (string) ($this->request->getGet('channel') ?? 'all');
        $payment = (string) ($this->request->getGet('payment') ?? 'all');
        $search  = trim((string) ($this->request->getGet('q') ?? ''));
        $model   = new PesananModel();

        return view('shared/transaksi_index', [
            'title'        => 'Daftar Transaksi - Owner',
            'pageTitle'    => 'Monitoring Transaksi & Bukti Pembayaran',
            'baseRoute'    => 'owner',
            'canManage'    => false,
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
        ]);
    }

    public function detailTransaksi(int $id)
    {
        $pesanan = (new PesananModel())->getDetailLengkap($id);
        if (! $pesanan) {
            return redirect()->to(site_url('owner/transaksi'))->with('error', 'Faktur transaksi tidak ditemukan.');
        }

        return view('shared/transaksi_detail', [
            'title'     => 'Detail Faktur ' . ($pesanan['kode_invoice'] ?: ('#' . $id)),
            'pageTitle' => 'Detail Transaksi ' . ($pesanan['kode_invoice'] ?: ('#' . $id)),
            'baseRoute' => 'owner',
            'canManage' => false,
            'pesanan'   => $pesanan,
            'ulasan'    => (new UlasanPesananModel())->findByPesananId($id),
        ]);
    }

    public function struk(int $id)
    {
        $pesanan = (new PesananModel())->getDetailLengkap($id);
        if (! $pesanan) {
            return redirect()->to(site_url('owner/transaksi'))->with('error', 'Faktur tidak ditemukan.');
        }

        return view('laporan/cetak_struk', [
            'title'   => 'Faktur ' . ($pesanan['kode_invoice'] ?: ('#' . $id)),
            'pesanan' => $pesanan,
            'profil'  => toko_profil(),
        ]);
    }

    public function produk(): string
    {
        $kategori = (string) ($this->request->getGet('kategori') ?? 'all');
        $keyword  = trim((string) ($this->request->getGet('q') ?? ''));

        return view('shared/produk_manage', [
            'title'           => 'Kelola Katalog Produk - Owner',
            'pageTitle'       => 'Kelola Katalog Produk & Stok',
            'baseRoute'       => 'owner',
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
        return redirect()->to(site_url('owner/produk'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function updateProduk(int $id)
    {
        $res = (new ProdukCrudService())->simpan($this->request, $id);
        return redirect()->to(site_url('owner/produk'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function hapusProduk(int $id)
    {
        $res = (new ProdukCrudService())->hapus($id);
        return redirect()->to(site_url('owner/produk'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function promo(): string
    {
        return view('shared/promo_manage', [
            'title'         => 'Kampanye & Voucher CRM - Owner',
            'pageTitle'     => 'Kampanye & Voucher Tersegmentasi RFM',
            'baseRoute'     => 'owner',
            'promotions'    => (new KuponModel())->getStatistikPemakaian(),
            'segmentLabels' => KuponModel::SEGMENT_LABELS,
        ]);
    }

    public function simpanPromo()
    {
        $res = (new KuponCrudService())->simpan($this->request);
        return redirect()->to(site_url('owner/promo'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function updatePromo(int $id)
    {
        $res = (new KuponCrudService())->simpan($this->request, $id);
        return redirect()->to(site_url('owner/promo'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function togglePromo(int $id)
    {
        $res = (new KuponCrudService())->toggle($id);
        return redirect()->to(site_url('owner/promo'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function hapusPromo(int $id)
    {
        $res = (new KuponCrudService())->hapus($id);
        return redirect()->to(site_url('owner/promo'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function ulasan(): string
    {
        $bintangRaw   = $this->request->getGet('bintang');
        $bintang      = ($bintangRaw !== null && $bintangRaw !== '') ? (int) $bintangRaw : null;
        $belumDibalas = $this->request->getGet('belum_dibalas') === '1';
        $model        = new UlasanPesananModel();

        return view('shared/ulasan_manage', [
            'title'        => 'Rating & Ulasan - Owner',
            'pageTitle'    => 'Rating & Ulasan Kepuasan Pelanggan',
            'baseRoute'    => 'owner',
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
            'owner',
            (string) $this->request->getPost('balasan_admin')
        );
        return redirect()->back()->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function profil(): string
    {
        $model = new ProfilTokoModel();
        return view('owner/profil', [
            'title'     => 'Profil Toko, Target & Backup DB',
            'pageTitle' => 'Profil Toko, Pengaturan RFM & Backup DB',
            'profil'    => $model->getProfil(),
            'banks'     => array_values(bank_toko_list()),
            'rfmConfig' => $model->getRfmConfig(),
            'targets'   => (new TargetPenjualanModel())->getAllOrdered(),
        ]);
    }

    public function simpanProfil()
    {
        $model   = new ProfilTokoModel();
        $current = $model->first();

        $namaToko    = trim((string) $this->request->getPost('nama_toko'));
        $namaPemilik = trim((string) $this->request->getPost('nama_pemilik'));
        if ($namaToko === '' || $namaPemilik === '') {
            return redirect()->to(site_url('owner/profil'))->with('error', 'Nama toko dan nama pemilik wajib diisi.');
        }

        // Susun rekening_json dari form dinamis
        $bankKode = (array) ($this->request->getPost('bank_kode') ?? []);
        $bankNama = (array) ($this->request->getPost('bank_nama') ?? []);
        $bankNo   = (array) ($this->request->getPost('bank_nomor') ?? []);
        $bankAn   = (array) ($this->request->getPost('bank_atas_nama') ?? []);
        $rekening = [];
        foreach ($bankNama as $idx => $bn) {
            $bn = trim((string) $bn);
            if ($bn === '') {
                continue;
            }
            $kd = strtolower(preg_replace('/[^a-z0-9]/i', '', (string) ($bankKode[$idx] ?? $bn)));
            if ($kd === '') {
                $kd = 'bank' . ($idx + 1);
            }
            $rekening[] = [
                'kode'      => $kd,
                'bank'      => $bn,
                'nomor'     => trim((string) ($bankNo[$idx] ?? 'xyz')) ?: 'xyz',
                'atas_nama' => trim((string) ($bankAn[$idx] ?? 'xyz')) ?: 'xyz',
            ];
        }
        if (empty($rekening)) {
            $rekening = ProfilTokoModel::defaultRekening();
        }

        $payload = [
            'nama_toko'     => $namaToko,
            'nama_pemilik'  => $namaPemilik,
            'alamat'        => trim((string) $this->request->getPost('alamat')) ?: 'xyz',
            'maps_url'      => trim((string) $this->request->getPost('maps_url')) ?: 'xyz',
            'jam_buka'      => trim((string) $this->request->getPost('jam_buka')) ?: 'xyz',
            'no_wa'         => trim((string) $this->request->getPost('no_wa')) ?: 'xyz',
            'no_wa_2'       => trim((string) $this->request->getPost('no_wa_2')) ?: 'xyz',
            'rekening_json' => json_encode($rekening, JSON_UNESCAPED_UNICODE),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        // Upload opsional gambar QRIS Statis & 3 foto dokumentasi UMKM
        foreach (['qris_image', 'foto_outlet', 'foto_owner', 'foto_suasana'] as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                if (! $file->isValid() || $file->hasMoved()) {
                    return redirect()->to(site_url('owner/profil'))->with('error', 'Gagal mengunggah file ' . $field . '.');
                }
                $ext = strtolower($file->getExtension() ?: $file->getClientExtension());
                if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'svg'], true)) {
                    return redirect()->to(site_url('owner/profil'))->with('error', 'Format file ' . $field . ' harus JPG/PNG/WEBP/SVG.');
                }
                $dir = FCPATH . 'uploads/toko';
                if (! is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                $newName = $field . '_' . $file->getRandomName();
                $file->move($dir, $newName);
                $payload[$field] = 'uploads/toko/' . $newName;
            }
        }

        if ($current) {
            $model->update((int) $current['id'], $payload);
        } else {
            $payload['rfm_config_json'] = json_encode(ProfilTokoModel::defaultRfmConfig());
            $model->insert($payload);
        }

        return redirect()->to(site_url('owner/profil'))->with('pesan', 'Profil toko, rekening & aset dokumentasi berhasil disimpan.');
    }

    public function simpanTarget()
    {
        $tahun   = (int) $this->request->getPost('tahun');
        $bulan   = (int) $this->request->getPost('bulan');
        $nominal = (int) $this->request->getPost('target_nominal');

        if ($tahun < 2020 || $tahun > 2100 || $bulan < 1 || $bulan > 12 || $nominal < 0) {
            return redirect()->to(site_url('owner/profil'))->with('error', 'Periode atau nominal target tidak valid.');
        }

        (new TargetPenjualanModel())->upsertTarget($tahun, $bulan, $nominal, (int) session('id'));
        return redirect()->to(site_url('owner/profil'))->with('pesan', 'Target penjualan bulanan berhasil disimpan.');
    }

    public function simpanRfmConfig()
    {
        $config = [
            'recency' => [
                's5' => max(1, (int) $this->request->getPost('r_s5')),
                's4' => max(2, (int) $this->request->getPost('r_s4')),
                's3' => max(3, (int) $this->request->getPost('r_s3')),
                's2' => max(4, (int) $this->request->getPost('r_s2')),
            ],
            'frequency' => [
                's5' => max(5, (int) $this->request->getPost('f_s5')),
                's4' => max(4, (int) $this->request->getPost('f_s4')),
                's3' => max(3, (int) $this->request->getPost('f_s3')),
                's2' => max(2, (int) $this->request->getPost('f_s2')),
            ],
            'monetary' => [
                's5' => max(10000, (int) $this->request->getPost('m_s5')),
                's4' => max(5000, (int) $this->request->getPost('m_s4')),
                's3' => max(3000, (int) $this->request->getPost('m_s3')),
                's2' => max(1000, (int) $this->request->getPost('m_s2')),
            ],
        ];

        $model   = new ProfilTokoModel();
        $current = $model->first();
        if ($current) {
            $model->update((int) $current['id'], [
                'rfm_config_json' => json_encode($config),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to(site_url('owner/profil'))->with('pesan', 'Konfigurasi ambang batas skor RFM berhasil diperbarui.');
    }

    public function backupDb()
    {
        $db     = db_connect();
        $tables = [
            'users', 'members', 'produk', 'kupon', 'pesanan', 'pesanan_item',
            'keranjang_aktif', 'ulasan_pesanan', 'notifikasi', 'target_penjualan', 'profil_toko',
        ];

        $sql  = "-- Backup Database Toko Pancing Amien Sound CRM\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            if (! $db->tableExists($table)) {
                continue;
            }
            $createRow = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
            $createSql = $createRow['Create Table'] ?? '';
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n{$createSql};\n\n";

            $rows = $db->table($table)->get()->getResultArray();
            if (! empty($rows)) {
                $colList = implode(', ', array_map(static fn ($c) => "`{$c}`", array_keys($rows[0])));
                foreach ($rows as $row) {
                    $vals = array_map(static fn ($v) => $v === null ? 'NULL' : $db->escape($v), $row);
                    $sql .= "INSERT INTO `{$table}` ({$colList}) VALUES (" . implode(', ', $vals) . ");\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        return $this->response
            ->setHeader('Content-Type', 'application/sql')
            ->setHeader('Content-Disposition', 'attachment; filename="backup_amien_sound_crm_' . date('Ymd_His') . '.sql"')
            ->setBody($sql);
    }
}
