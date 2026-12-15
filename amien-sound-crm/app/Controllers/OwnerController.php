<?php

namespace App\Controllers;

use App\Controllers\Traits\EcrmStaffTrait;
use App\Libraries\ActivityLogger;
use App\Libraries\AutomationService;
use App\Libraries\KuponCrudService;
use App\Libraries\ProdukCrudService;
use App\Models\ActivityLogModel;
use App\Models\EmailLogModel;
use App\Models\KeranjangAktifModel;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\ProfilTokoModel;
use App\Models\RfmAnalyticsModel;
use App\Models\TargetPenjualanModel;
use App\Models\UlasanPesananModel;
use App\Models\UserModel;

class OwnerController extends BaseController
{
    use EcrmStaffTrait;

    protected function staffPrefix(): string
    {
        return 'owner';
    }

    public function dashboard(): string
    {
        (new AutomationService())->runDailyAutomation(false);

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
            'execIndicators' => $analytics->getExecutiveIndicators(),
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
            'title'     => 'Metode CRM, RFM & Loyalitas',
            'pageTitle' => 'Metode CRM, Segmentasi RFM & Poin',
            'segmen'    => $segmen,
            'segments'  => RfmAnalyticsModel::SEGMENTS,
            'customers' => $analytics->getDaftarMemberRfm($segmen === 'all' ? null : $segmen),
            'allCount'  => count($analytics->getDaftarMemberRfm()),
            'rfmConfig' => (new ProfilTokoModel())->getRfmConfig(),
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
            'nmid'          => trim((string) $this->request->getPost('nmid')) ?: 'xyz',
            'alamat'        => trim((string) $this->request->getPost('alamat')) ?: 'xyz',
            'maps_url'      => trim((string) $this->request->getPost('maps_url')) ?: 'xyz',
            'jam_buka'      => trim((string) $this->request->getPost('jam_buka')) ?: 'xyz',
            'no_wa'             => trim((string) $this->request->getPost('no_wa')) ?: 'xyz',
            'contact_email'     => trim((string) $this->request->getPost('contact_email')) ?: 'halo@amiensound.id',
            'contact_instagram' => trim((string) $this->request->getPost('contact_instagram')) ?: '@amiensound.pancing',
            'rekening_json'     => json_encode($rekening, JSON_UNESCAPED_UNICODE),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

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
            'customer_interactions', 'complaints', 'complaint_replies', 'omnichannel_messages',
            'email_logs', 'activity_logs',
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

    public function staff(): string
    {
        $staffList   = (new UserModel())->getStaffAccounts();
        $activeCount = count(array_filter($staffList, static fn ($s) => ($s['aktif'] ?? 'N') === 'Y'));
        $csCount     = count(array_filter($staffList, static fn ($s) => strtolower((string) ($s['role'] ?? '')) === 'cs'));

        return view('owner/staff', [
            'title'       => 'Kelola Akses Staff & Tim CS',
            'pageTitle'   => 'Kelola Akses Staff & Tim CS',
            'staffList'   => $staffList,
            'activeCount' => $activeCount,
            'csCount'     => $csCount,
        ]);
    }

    public function simpanStaff()
    {
        $nama     = trim((string) $this->request->getPost('nama'));
        $username = strtolower(trim((string) $this->request->getPost('username')));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $role     = strtolower(trim((string) $this->request->getPost('role')));
        $password = (string) $this->request->getPost('password');

        if ($nama === '' || $username === '' || $email === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Nama, username, email, dan password staff wajib diisi.');
        }
        if (! preg_match('/^[a-z0-9._-]{3,40}$/', $username) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Username minimal 3 karakter dan format email harus valid.');
        }
        if (! in_array($role, ['owner', 'admin', 'cs'], true) || mb_strlen($password) < 6) {
            return redirect()->back()->withInput()->with('error', 'Role tidak valid atau password kurang dari 6 karakter.');
        }

        $userModel = new UserModel();
        if ($userModel->where('username', $username)->first() || $userModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Username atau email sudah dipakai akun staff lain.');
        }

        $newId = (int) $userModel->insert([
            'nama'     => $nama,
            'username' => $username,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => $role,
            'aktif'    => 'Y',
        ], true);

        ActivityLogger::record(
            'create_staff',
            'staff',
            'Menambahkan staff baru: ' . $nama . ' (@' . $username . ', role ' . role_label($role) . ')',
            null,
            ['subject_type' => 'user', 'subject_id' => $newId, 'after' => ['username' => $username, 'role' => $role]]
        );

        return redirect()->to(site_url('owner/staff'))->with('pesan', 'Akun staff ' . $nama . ' berhasil ditambahkan.');
    }

    public function updateStaff(int $id)
    {
        $userModel = new UserModel();
        $target    = $userModel->find($id);
        if (! $target) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Akun staff tidak ditemukan.');
        }

        $nama     = trim((string) $this->request->getPost('nama'));
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $role     = strtolower(trim((string) $this->request->getPost('role')));
        $password = (string) $this->request->getPost('password');

        if ($nama === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! in_array($role, ['owner', 'admin', 'cs'], true)) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Nama, email valid, dan role wajib diisi.');
        }
        if ($userModel->where('email', $email)->where('id !=', $id)->first()) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Email tersebut sudah dipakai akun lain.');
        }
        if ($id === (int) session('id') && $role !== 'owner') {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Anda tidak dapat menurunkan role akun Anda sendiri.');
        }

        $update = ['nama' => $nama, 'email' => $email, 'role' => $role];
        if ($password !== '') {
            if (mb_strlen($password) < 6) {
                return redirect()->to(site_url('owner/staff'))->with('error', 'Password baru minimal 6 karakter.');
            }
            $update['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $update);
        ActivityLogger::record('update_staff', 'staff', 'Memperbarui staff @' . $target['username'] . ' (' . role_label($role) . ')', null, ['subject_type' => 'user', 'subject_id' => $id]);

        return redirect()->to(site_url('owner/staff'))->with('pesan', 'Data staff ' . $nama . ' berhasil diperbarui.');
    }

    public function toggleStaff(int $id)
    {
        $userModel = new UserModel();
        $target    = $userModel->find($id);
        if (! $target) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Akun staff tidak ditemukan.');
        }
        if ($id === (int) session('id')) {
            return redirect()->to(site_url('owner/staff'))->with('error', 'Akun Owner aktif tidak bisa dinonaktifkan.');
        }

        $newStatus = ($target['aktif'] ?? 'Y') === 'Y' ? 'N' : 'Y';
        $userModel->update($id, ['aktif' => $newStatus]);

        ActivityLogger::record(
            $newStatus === 'N' ? 'deactivate_staff' : 'activate_staff',
            'staff',
            ($newStatus === 'N' ? 'Menonaktifkan akses staff @' : 'Mengaktifkan kembali staff @') . $target['username'],
            null,
            ['subject_type' => 'user', 'subject_id' => $id, 'after' => ['aktif' => $newStatus]]
        );

        $msg = $newStatus === 'N'
            ? 'Akun @' . $target['username'] . ' dinonaktifkan. Sesi aktif staff tersebut akan otomatis diputus.'
            : 'Akun @' . $target['username'] . ' berhasil diaktifkan kembali.';

        return redirect()->to(site_url('owner/staff'))->with('pesan', $msg);
    }

    public function logAktivitas(): string
    {
        $filters = [
            'module'     => trim((string) $this->request->getGet('module')),
            'actor_type' => trim((string) $this->request->getGet('actor_type')),
            'q'          => trim((string) $this->request->getGet('q')),
        ];

        return view('shared/activity_logs', array_merge([
            'title'     => 'Log Aktivitas & Audit Keamanan',
            'pageTitle' => 'Log Aktivitas & Audit Keamanan',
            'baseRoute' => 'owner',
        ], (new ActivityLogModel())->buildFilterViewData($filters, 150)));
    }

    public function otomatisasi(): string
    {
        $profilModel = new ProfilTokoModel();
        $cfg         = $profilModel->getAutomationConfig();
        $logs        = (new EmailLogModel())->getRecent(60);

        return view('shared/otomatisasi', [
            'title'      => 'Otomatisasi & Email Campaign',
            'pageTitle'  => 'Otomatisasi Layanan & Outbox Email',
            'baseRoute'  => 'owner',
            'cfg'        => $cfg,
            'logs'       => $logs,
            'members'    => (new MemberModel())->orderBy('nama', 'ASC')->findAll(),
            'indicators' => (new RfmAnalyticsModel())->getExecutiveIndicators(),
        ]);
    }

    public function simpanOtomatisasi()
    {
        $profilModel = new ProfilTokoModel();
        $current     = $profilModel->first();
        $oldCfg      = $profilModel->getAutomationConfig();

        $newCfg = [
            'enabled'                  => (bool) $this->request->getPost('enabled'),
            'inactive_days'            => max(7, min(365, (int) ($this->request->getPost('inactive_days') ?? 30))),
            'birthday_enabled'         => (bool) $this->request->getPost('birthday_enabled'),
            'birthday_voucher_code'    => strtoupper(trim((string) ($this->request->getPost('birthday_voucher_code') ?: 'STRIKE10'))),
            'winback_enabled'          => (bool) $this->request->getPost('winback_enabled'),
            'winback_voucher_code'     => strtoupper(trim((string) ($this->request->getPost('winback_voucher_code') ?: 'WINBACK15K'))),
            'payment_reminder_enabled' => (bool) $this->request->getPost('payment_reminder_enabled'),
            'smtp_enabled'             => (bool) $this->request->getPost('smtp_enabled'),
            'smtp_host'                => trim((string) ($this->request->getPost('smtp_host') ?: 'smtp.gmail.com')),
            'smtp_port'                => (int) ($this->request->getPost('smtp_port') ?: 587),
            'smtp_crypto'              => trim((string) ($this->request->getPost('smtp_crypto') ?: 'tls')),
            'smtp_user'                => trim((string) $this->request->getPost('smtp_user')),
            'smtp_pass'                => trim((string) $this->request->getPost('smtp_pass')) !== '' ? (string) $this->request->getPost('smtp_pass') : (string) ($oldCfg['smtp_pass'] ?? ''),
            'from_name'                => trim((string) ($this->request->getPost('from_name') ?: 'Toko Pancing Amien Sound')),
            'from_email'               => trim((string) ($this->request->getPost('from_email') ?: 'halo@amiensound.id')),
            'last_daily_run'           => (string) ($oldCfg['last_daily_run'] ?? ''),
        ];

        if ($current) {
            $profilModel->update((int) $current['id'], [
                'automation_config_json' => json_encode($newCfg, JSON_UNESCAPED_UNICODE),
                'updated_at'             => date('Y-m-d H:i:s'),
            ]);
        }

        ActivityLogger::record('update', 'otomatisasi', 'Memperbarui konfigurasi otomatisasi & SMTP email', 'profil_toko', (int) ($current['id'] ?? 1));
        return redirect()->to(site_url('owner/otomatisasi'))->with('pesan', 'Konfigurasi otomatisasi dan SMTP berhasil disimpan.');
    }

    public function jalankanOtomatisasi()
    {
        $res = (new AutomationService())->runDailyAutomation(true, (int) session('id'));
        $msg = 'Otomatisasi selesai dijalankan. Ucapan Ultah: ' . ($res['birthday_sent'] ?? 0)
            . ', Promo Reaktivasi 30 Hari: ' . ($res['winback_sent'] ?? 0)
            . ', Pengingat Bayar: ' . ($res['payment_reminder'] ?? 0) . '.';

        return redirect()->to(site_url('owner/otomatisasi'))->with('pesan', $msg);
    }

    public function kirimOtomatisasiManual()
    {
        $memberId = (int) $this->request->getPost('member_id');
        $subject  = (string) $this->request->getPost('subject');
        $message  = (string) $this->request->getPost('message');

        $res = (new AutomationService())->sendManual($memberId, $subject, $message, (int) session('id'));
        return redirect()->to(site_url('owner/otomatisasi'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function kirimOtomatisasiKustom()
    {
        $toEmail = (string) $this->request->getPost('custom_email');
        $toName  = (string) $this->request->getPost('custom_name');
        $subject = (string) $this->request->getPost('subject');
        $message = (string) $this->request->getPost('message');

        $res = (new AutomationService())->sendCustomEmail($toEmail, $toName, $subject, $message, (int) session('id'));
        return redirect()->to(site_url('owner/otomatisasi'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }
}
