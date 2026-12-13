<?php

namespace App\Controllers;

use App\Libraries\Keranjang;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;
use App\Models\PesananModel;
use App\Models\RfmAnalyticsModel;
use App\Models\UlasanPesananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pesanan extends BaseController
{
    protected $helpers = ['form'];

    public function index(): string
    {
        $memberId = (int) session('member_id');
        $profil   = toko_profil();
        $model    = new PesananModel();
        $daftar   = $model->getDaftarUntukMember($memberId);
        $rfm      = (new RfmAnalyticsModel())->getRfmUntukMember($memberId);

        $ulasanMap = [];
        foreach ((new UlasanPesananModel())->where('member_id', $memberId)->findAll() as $u) {
            $ulasanMap[(int) $u['pesanan_id']] = $u;
        }

        return view('publik/pesanan', [
            'title'     => 'Pesanan Saya',
            'namaToko'  => $profil['nama_toko'],
            'profil'    => $profil,
            'daftar'    => $daftar,
            'member'    => (new MemberModel())->find($memberId),
            'rfm'       => $rfm,
            'ulasanMap' => $ulasanMap,
        ]);
    }

    public function detail(int $id)
    {
        $memberId = (int) session('member_id');
        $model    = new PesananModel();
        $pesanan  = $model->getDetailLengkap($id);

        if (! $pesanan || (int) $pesanan['member_id'] !== $memberId) {
            return redirect()->to(site_url('pesanan'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $profil = toko_profil();
        return view('publik/pesanan_detail', [
            'title'    => 'Detail Pesanan ' . ($pesanan['kode_invoice'] ?: ('#' . $pesanan['id'])),
            'namaToko' => $profil['nama_toko'],
            'profil'   => $profil,
            'pesanan'  => $pesanan,
            'ulasan'   => (new UlasanPesananModel())->findByPesananId($id),
        ]);
    }

    public function buat()
    {
        $memberId = (int) session('member_id');
        $cart     = new Keranjang();
        $items    = $cart->items();
        if (! $items) {
            return redirect()->to(site_url('checkout'))->with('error', 'Keranjang belanja masih kosong.');
        }

        $pemenuhan  = ((string) $this->request->getPost('metode_pemenuhan') === 'antar') ? 'antar' : 'pickup';
        $pembayaran = (string) $this->request->getPost('pembayaran');
        if (! in_array($pembayaran, ['cod', 'transfer', 'qris'], true)) {
            $pembayaran = 'cod';
        }

        $alamat = trim((string) $this->request->getPost('alamat'));
        if ($pemenuhan === 'antar' && mb_strlen($alamat) < 8) {
            return redirect()->to(site_url('checkout'))->withInput()->with('error', 'Lengkapi alamat pengiriman minimal 8 karakter untuk layanan antar.');
        }
        if ($pemenuhan === 'pickup') {
            $alamat = 'Ambil langsung di ' . (toko_profil()['nama_toko'] ?? 'Toko Pancing Amien Sound');
        }

        $kurirList = kurir_lokal_list();
        $kurirKey  = (string) ($this->request->getPost('kurir_key') ?? 'hemat');
        $kurirInfo = $kurirList[$kurirKey] ?? $kurirList['hemat'];
        $ongkir    = $pemenuhan === 'antar' ? (int) $kurirInfo['ongkir'] : 0;
        $kurirNama = $pemenuhan === 'antar' ? $kurirInfo['label'] : null;

        $bankTujuan = null;
        if ($pembayaran === 'transfer') {
            $banks      = bank_toko_list();
            $reqBank    = strtolower((string) ($this->request->getPost('bank_tujuan') ?? ''));
            $bankTujuan = isset($banks[$reqBank]) ? $reqBank : (array_key_first($banks) ?: 'bca');
        }

        $buktiPath = null;
        if (in_array($pembayaran, ['transfer', 'qris'], true)) {
            $upload = $this->simpanFileBukti(false);
            if (! $upload['ok']) {
                return redirect()->to(site_url('checkout'))->withInput()->with('error', $upload['error']);
            }
            $buktiPath = $upload['path'];
        }

        $kodeKupon = trim((string) ($this->request->getPost('kode_kupon') ?: (session('kupon') ?? '')));

        $res = (new PesananModel())->buatOnline(
            $memberId,
            $items,
            [
                'metode_pemenuhan' => $pemenuhan,
                'kurir'            => $kurirNama,
                'ongkir'           => $ongkir,
                'alamat'           => $alamat,
                'catatan'          => trim((string) $this->request->getPost('catatan')),
                'pembayaran'       => $pembayaran,
                'bank_tujuan'      => $bankTujuan,
                'bukti_bayar'      => $buktiPath,
            ],
            $kodeKupon !== '' ? $kodeKupon : null,
            (bool) $this->request->getPost('pakai_poin')
        );

        if (! $res['ok']) {
            return redirect()->to(site_url('checkout'))->withInput()->with('error', $res['error'] ?? 'Gagal membuat pesanan.');
        }

        session()->remove(['keranjang', 'kupon', 'tujuan']);

        $msg = match (true) {
            $pembayaran === 'transfer' && ! $buktiPath => 'Pesanan ' . $res['kode_invoice'] . ' berhasil dibuat! Silakan transfer sesuai nominal lalu unggah bukti bayar di bawah.',
            $pembayaran === 'qris' && ! $buktiPath     => 'Pesanan ' . $res['kode_invoice'] . ' berhasil dibuat! Pindai QRIS Statis di bawah lalu unggah bukti pembayarannya.',
            $buktiPath !== null                        => 'Pesanan ' . $res['kode_invoice'] . ' & bukti pembayaran berhasil dikirim! Menunggu verifikasi admin.',
            default                                    => 'Pesanan ' . $res['kode_invoice'] . ' berhasil dibuat! Pantau statusnya di halaman ini.',
        };

        return redirect()->to(site_url('pesanan/' . $res['id']))->with('success', $msg);
    }

    public function uploadBukti(int $id)
    {
        $memberId = (int) session('member_id');
        $model    = new PesananModel();
        $pesanan  = $model->find($id);

        if (! $pesanan || (int) $pesanan['member_id'] !== $memberId) {
            return redirect()->to(site_url('pesanan'))->with('error', 'Pesanan tidak ditemukan.');
        }
        if (! in_array($pesanan['pembayaran'], ['transfer', 'qris'], true) || $pesanan['status'] === 'Dibatalkan' || ($pesanan['status_bayar'] ?? 'unpaid') === 'paid') {
            return redirect()->back()->with('error', 'Pesanan ini tidak memerlukan unggah bukti pembayaran.');
        }

        $upload = $this->simpanFileBukti(true);
        if (! $upload['ok']) {
            return redirect()->back()->with('error', $upload['error']);
        }

        $labelMetode = $pesanan['pembayaran'] === 'qris'
            ? 'QRIS Statis'
            : (bank_toko_info($pesanan['bank_tujuan'] ?? null)['bank'] ?? 'Transfer Bank');

        $model->update($id, [
            'bukti_bayar'      => $upload['path'],
            'catatan_tracking' => 'Bukti pembayaran ' . $labelMetode . ' sudah diunggah pelanggan, menunggu verifikasi admin.',
        ]);

        $inv   = $pesanan['kode_invoice'] ?: ('#' . $id);
        $notif = new NotifikasiModel();
        $msg   = (session('member_nama') ?: 'Pelanggan') . ' mengunggah bukti pembayaran ' . $labelMetode . ' untuk ' . $inv . '.';
        $notif->pushUntukRole('admin', 'Bukti Bayar Masuk (' . $inv . ')', $msg, 'admin/transaksi/' . $id, 'warning');
        $notif->pushUntukRole('owner', 'Bukti Bayar Masuk (' . $inv . ')', $msg, 'owner/transaksi/' . $id, 'info');
        $notif->pushUntukMember($memberId, 'Bukti Pembayaran Terkirim', 'Bukti bayar untuk ' . $inv . ' sedang diverifikasi admin.', 'pesanan/' . $id, 'success');

        return redirect()->to(site_url('pesanan/' . $id))
            ->with('success', 'Bukti pembayaran berhasil diunggah! Admin akan segera memverifikasi.');
    }

    public function terima(int $id)
    {
        $memberId = (int) session('member_id');
        $model    = new PesananModel();
        $pesanan  = $model->find($id);

        if (! $pesanan || (int) $pesanan['member_id'] !== $memberId) {
            return redirect()->to(site_url('pesanan'))->with('error', 'Pesanan tidak ditemukan.');
        }
        if (! in_array($pesanan['status'], ['Siap Diambil', 'Dikirim'], true)) {
            return redirect()->back()->with('error', 'Pesanan belum berada pada tahap Siap Diambil atau Dikirim.');
        }

        $ok = $model->ubahStatus($pesanan, 'Selesai', null, true);

        return redirect()->to(site_url('pesanan/' . $id . '#ulasan'))
            ->with($ok ? 'success' : 'error', $ok
                ? 'Terima kasih! Pesanan selesai, poin belanja & loyalitas RFM Anda otomatis bertambah. Silakan beri ulasan di bawah.'
                : 'Gagal memperbarui status pesanan.');
    }

    public function rating(int $id)
    {
        $memberId = (int) session('member_id');
        $pesanan  = (new PesananModel())->find($id);

        if (! $pesanan || (int) $pesanan['member_id'] !== $memberId) {
            return redirect()->to(site_url('pesanan'))->with('error', 'Pesanan tidak ditemukan.');
        }
        if ($pesanan['status'] !== 'Selesai') {
            return redirect()->back()->with('error', 'Penilaian hanya bisa diberikan setelah pesanan selesai diterima.');
        }

        $ulasanModel = new UlasanPesananModel();
        if ($ulasanModel->findByPesananId($id) !== null) {
            return redirect()->back()->with('success', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        $bintang = (int) $this->request->getPost('rating');
        $teks    = trim((string) $this->request->getPost('ulasan'));
        if ($bintang < 1 || $bintang > 5) {
            return redirect()->back()->withInput()->with('error', 'Pilih rating antara 1 sampai 5 bintang.');
        }

        $ulasanModel->insert([
            'pesanan_id' => $id,
            'member_id'  => $memberId,
            'rating'     => $bintang,
            'ulasan'     => $teks !== '' ? $teks : null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $inv   = $pesanan['kode_invoice'] ?: ('#' . $id);
        $notif = new NotifikasiModel();
        $msg   = (session('member_nama') ?: 'Pelanggan') . ' memberi rating ' . $bintang . '/5 untuk pesanan ' . $inv . '.';
        $notif->pushUntukRole('admin', 'Rating Baru Diterima', $msg, 'admin/transaksi/' . $id, 'success');
        $notif->pushUntukRole('owner', 'Rating Baru Diterima', $msg, 'owner/transaksi/' . $id, 'success');

        return redirect()->to(site_url('pesanan/' . $id . '#ulasan'))
            ->with('success', 'Terima kasih! Ulasan bintang ' . $bintang . ' Anda berhasil disimpan.');
    }

    public function batal(int $id)
    {
        $memberId = (int) session('member_id');
        $model    = new PesananModel();
        $pesanan  = $model->where('member_id', $memberId)->find($id);
        if (! $pesanan) {
            throw PageNotFoundException::forPageNotFound();
        }

        $boleh = in_array($pesanan['status'], ['Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Diproses'], true)
            && $model->ubahStatus($pesanan, 'Dibatalkan', null, true);

        return redirect()->to(site_url('pesanan'))
            ->with($boleh ? 'success' : 'error', $boleh ? 'Pesanan dibatalkan, stok dan poin telah dikembalikan.' : 'Pesanan tidak dapat dibatalkan.');
    }

    public function struk(int $id)
    {
        $memberId = (int) session('member_id');
        $pesanan  = (new PesananModel())->getDetailLengkap($id);
        if (! $pesanan || (int) $pesanan['member_id'] !== $memberId) {
            return redirect()->to(site_url('pesanan'))->with('error', 'Faktur pesanan tidak ditemukan.');
        }

        return view('laporan/cetak_struk', [
            'title'   => 'Faktur ' . ($pesanan['kode_invoice'] ?: ('#' . $pesanan['id'])),
            'pesanan' => $pesanan,
            'profil'  => toko_profil(),
        ]);
    }

    public function pesananData()
    {
        $memberId = (int) session('member_id');
        $orders   = (new PesananModel())->getDaftarUntukMember($memberId);

        return $this->response->setJSON([
            'ok'     => true,
            'count'  => count($orders),
            'orders' => array_map(static fn ($o) => [
                'id'           => (int) $o['id'],
                'kode_invoice' => $o['kode_invoice'],
                'status'       => $o['status'],
                'status_bayar' => $o['status_bayar'],
                'total'        => (int) $o['total'],
            ], $orders),
        ]);
    }

    public function statusData(int $id)
    {
        $memberId = (int) session('member_id');
        $pesanan  = (new PesananModel())->getDetailLengkap($id);
        if (! $pesanan || (int) $pesanan['member_id'] !== $memberId) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false]);
        }

        $ulasan = (new UlasanPesananModel())->findByPesananId($id);
        $st     = status_pesanan_badge($pesanan['status']);
        $stByr  = status_bayar_badge($pesanan);

        return $this->response->setJSON([
            'ok'               => true,
            'status'           => $pesanan['status'],
            'status_label'     => $st['label'],
            'status_bayar'     => $pesanan['status_bayar'],
            'payment_label'    => $stByr['label'],
            'catatan_tracking' => $pesanan['catatan_tracking'] ?? '',
            'balasan_admin'    => $ulasan['balasan_admin'] ?? '',
        ]);
    }

    /**
     * @return array{ok: bool, path: ?string, error: ?string}
     */
    private function simpanFileBukti(bool $wajib): array
    {
        $file = $this->request->getFile('bukti_bayar');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $wajib
                ? ['ok' => false, 'path' => null, 'error' => 'Pilih file bukti pembayaran terlebih dahulu (JPG/PNG/WEBP/PDF).']
                : ['ok' => true, 'path' => null, 'error' => null];
        }

        if (! $file->isValid() || $file->hasMoved()) {
            return ['ok' => false, 'path' => null, 'error' => 'File bukti pembayaran gagal diproses.'];
        }

        $ext = strtolower($file->getExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
            return ['ok' => false, 'path' => null, 'error' => 'Format bukti bayar harus JPG, PNG, WEBP, atau PDF.'];
        }

        $dir = FCPATH . 'uploads/bukti';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $namaBaru = $file->getRandomName();
        $file->move($dir, $namaBaru);

        return ['ok' => true, 'path' => 'uploads/bukti/' . $namaBaru, 'error' => null];
    }
}
