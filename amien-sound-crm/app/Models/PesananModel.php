<?php

namespace App\Models;

use App\Libraries\Keranjang;
use App\Libraries\CustomerCrmService;
use CodeIgniter\Model;

class PesananModel extends Model
{
    public const NILAI_POIN = 100;    // 1 poin = Rp 100
    public const PER_POIN   = 10000;  // dapat 1 poin tiap Rp 10.000

    public const ALUR = [
        'Menunggu Konfirmasi' => ['Diproses', 'Dibatalkan'],
        'Menunggu Pembayaran' => ['Diproses', 'Dibatalkan'],
        'Diproses'            => ['Siap Diambil', 'Dikirim', 'Selesai', 'Dibatalkan'],
        'Siap Diambil'        => ['Selesai', 'Dibatalkan'],
        'Dikirim'             => ['Selesai', 'Dibatalkan'],
        'Selesai'             => [],
        'Dibatalkan'          => [],
    ];

    protected $table         = 'pesanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode_invoice', 'member_id', 'nama_pelanggan', 'kupon_id', 'kode_kupon',
        'channel', 'metode_pemenuhan', 'kurir', 'ongkir', 'alamat', 'catatan',
        'pembayaran', 'bank_tujuan', 'bukti_bayar', 'status_bayar',
        'subtotal', 'diskon', 'poin_dipakai', 'total', 'poin_didapat',
        'status', 'catatan_tracking', 'paid_at', 'received_at',
    ];

    public function generateKodeInvoice(): string
    {
        $prefix = 'AMS-' . date('Ymd') . '-';
        $count  = $this->like('kode_invoice', $prefix, 'after')->countAllResults() + 1;
        $kode   = $prefix . sprintf('%03d', $count);

        while ($this->where('kode_invoice', $kode)->first() !== null) {
            $count++;
            $kode = $prefix . sprintf('%03d', $count);
        }

        return $kode;
    }

    public function items(int $pesananId): array
    {
        return $this->db->table('pesanan_item')
            ->where('pesanan_id', $pesananId)
            ->get()
            ->getResultArray();
    }

    public function getDetailLengkap(int $pesananId): ?array
    {
        $row = $this->db->table('pesanan p')
            ->select('p.*, m.nama AS member_nama, m.username AS member_username, m.email AS member_email, m.no_hp AS member_hp')
            ->join('members m', 'm.id = p.member_id', 'left')
            ->where('p.id', $pesananId)
            ->get()
            ->getRowArray();

        if (! $row) {
            return null;
        }
        $row['items'] = $this->items($pesananId);
        return $row;
    }

    public function getDaftarUntukMember(int $memberId): array
    {
        $rows = $this->where('member_id', $memberId)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        foreach ($rows as &$r) {
            $r['items'] = $this->items((int) $r['id']);
        }
        unset($r);

        return $rows;
    }

    public function getDaftarAdmin(array $filters = []): array
    {
        $builder = $this->db->table('pesanan p')
            ->select('p.*, m.nama AS member_nama, m.username AS member_username, m.no_hp AS member_hp')
            ->join('members m', 'm.id = p.member_id', 'left');

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $builder->where('p.status', $filters['status']);
        }
        if (! empty($filters['channel']) && $filters['channel'] !== 'all') {
            $builder->where('p.channel', $filters['channel']);
        }
        if (! empty($filters['payment']) && $filters['payment'] === 'proof_uploaded') {
            $builder->whereIn('p.pembayaran', ['transfer', 'qris'])
                ->where('p.status_bayar', 'unpaid')
                ->where('p.status !=', 'Dibatalkan')
                ->where('p.bukti_bayar IS NOT NULL', null, false)
                ->where('p.bukti_bayar !=', '');
        }
        if (! empty($filters['search'])) {
            $s = trim((string) $filters['search']);
            $builder->groupStart()
                ->like('p.kode_invoice', $s)
                ->orLike('p.nama_pelanggan', $s)
                ->orLike('m.nama', $s)
                ->groupEnd();
        }

        $rows = $builder->orderBy('p.created_at', 'DESC')->orderBy('p.id', 'DESC')->get()->getResultArray();
        foreach ($rows as &$r) {
            $r['items'] = $this->items((int) $r['id']);
        }
        unset($r);

        return $rows;
    }

    public function countPerluVerifikasiBukti(): int
    {
        return (int) $this->db->table('pesanan')
            ->whereIn('pembayaran', ['transfer', 'qris'])
            ->where('status_bayar', 'unpaid')
            ->where('status !=', 'Dibatalkan')
            ->where('bukti_bayar IS NOT NULL', null, false)
            ->where('bukti_bayar !=', '')
            ->countAllResults();
    }

    /**
     * Buat pesanan online secara atomik (validasi kupon, potong stok, tukar poin, simpan item, kirim notifikasi).
     *
     * @return array{ok: bool, id?: int, kode_invoice?: string, error?: string}
     */
    public function buatOnline(int $memberId, array $items, array $form, ?string $kodeKupon, bool $pakaiPoin): array
    {
        $this->db->transBegin();

        // Kunci baris member untuk mencegah race condition penggunaan poin
        $this->db->query('UPDATE ' . $this->db->prefixTable('members') . ' SET poin = poin WHERE id = ?', [$memberId]);
        $member = $this->db->table('members')->where('id', $memberId)->get()->getRowArray();
        if (! $member) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Akun member tidak ditemukan.'];
        }

        $subtotal = Keranjang::subtotal($items);
        [$diskon, $errKupon, $kuponRow] = (new Keranjang())->cekKupon($kodeKupon, $subtotal, $memberId);
        if ($errKupon !== null) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => $errKupon];
        }

        $produkTerpotong = [];
        foreach ($items as $item) {
            $this->db->table('produk')
                ->set('stok', 'stok - ' . (int) $item['qty'], false)
                ->where('id', (int) $item['id'])
                ->where('stok >=', (int) $item['qty'])
                ->update();

            if ($this->db->affectedRows() !== 1) {
                $this->db->transRollback();
                return ['ok' => false, 'error' => 'Stok ' . $item['nmproduk'] . ' tidak mencukupi.'];
            }
            $produkTerpotong[] = (int) $item['id'];
        }

        $ongkir      = max(0, (int) ($form['ongkir'] ?? 0));
        $setelahDisk = max(0, $subtotal - $diskon);
        $poinDipakai = $pakaiPoin ? min((int) $member['poin'], intdiv($setelahDisk, self::NILAI_POIN)) : 0;
        $total       = max(0, $setelahDisk - ($poinDipakai * self::NILAI_POIN)) + $ongkir;
        $poinDidapat = intdiv($total, self::PER_POIN);

        if ($poinDipakai > 0) {
            $this->db->table('members')
                ->set('poin', 'poin - ' . $poinDipakai, false)
                ->where('id', $memberId)
                ->update();
        }

        $kodeInvoice = $this->generateKodeInvoice();
        $pembayaran  = (string) ($form['pembayaran'] ?? 'cod');
        $buktiBayar  = $form['bukti_bayar'] ?? null;
        $bankInfo    = $pembayaran === 'transfer' ? bank_toko_info($form['bank_tujuan'] ?? null) : null;

        $trackingNote = match ($pembayaran) {
            'transfer' => $buktiBayar
                ? 'Bukti transfer ke ' . ($bankInfo['bank'] ?? 'Bank Tujuan') . ' sudah diunggah, menunggu verifikasi admin.'
                : 'Menunggu transfer ke rekening ' . ($bankInfo['bank'] ?? 'Bank Tujuan') . ' dan unggah bukti bayar.',
            'qris' => $buktiBayar
                ? 'Bukti pembayaran QRIS sudah diunggah, menunggu verifikasi admin.'
                : 'Menunggu pembayaran melalui QRIS toko dan unggah bukti bayar.',
            default => 'Pesanan online baru masuk, menunggu konfirmasi admin.',
        };

        $now = date('Y-m-d H:i:s');
        $this->insert([
            'kode_invoice'     => $kodeInvoice,
            'member_id'        => $memberId,
            'nama_pelanggan'   => $member['nama'],
            'kupon_id'         => $kuponRow ? (int) $kuponRow['id'] : null,
            'kode_kupon'       => ($diskon > 0 && $kuponRow) ? $kuponRow['kode'] : null,
            'channel'          => 'online',
            'metode_pemenuhan' => ($form['metode_pemenuhan'] ?? 'pickup') === 'antar' ? 'antar' : 'pickup',
            'kurir'            => $form['kurir'] ?? null,
            'ongkir'           => $ongkir,
            'alamat'           => $form['alamat'] ?? '',
            'catatan'          => $form['catatan'] ?? null,
            'pembayaran'       => $pembayaran,
            'bank_tujuan'      => $pembayaran === 'transfer' ? ($form['bank_tujuan'] ?? null) : null,
            'bukti_bayar'      => $buktiBayar,
            'status_bayar'     => 'unpaid',
            'subtotal'         => $subtotal,
            'diskon'           => $diskon,
            'poin_dipakai'     => $poinDipakai,
            'total'            => $total,
            'poin_didapat'     => $poinDidapat,
            'status'           => 'Menunggu Konfirmasi',
            'catatan_tracking' => $trackingNote,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);
        $pesananId = (int) $this->getInsertID();

        foreach ($items as $item) {
            $this->db->table('pesanan_item')->insert([
                'pesanan_id'    => $pesananId,
                'produk_id'     => (int) $item['id'],
                'nmproduk'      => $item['nmproduk'],
                'harga'         => (int) $item['harga'],
                'qty'           => (int) $item['qty'],
                'subtotal_item' => (int) $item['harga'] * (int) $item['qty'],
                'catatan_item'  => $item['rekomendasi_label'] ?? null,
            ]);
        }

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Gagal menyimpan pesanan.'];
        }
        $this->db->transCommit();

        // Bersihkan keranjang aktif member di DB
        (new KeranjangAktifModel())->kosongkanMember($memberId);

        // Kirim notifikasi pesanan baru & cek stok menipis
        $notif = new NotifikasiModel();
        $judul = $buktiBayar ? 'Pesanan + Bukti Bayar Baru' : 'Pesanan Online Baru ' . $kodeInvoice;
        $pesan = $member['nama'] . ' membuat pesanan ' . $kodeInvoice . ' (' . rupiah($total) . ' • ' . metode_bayar_label($pembayaran) . ').';
        $notif->pushUntukRole('admin', $judul, $pesan, 'admin/transaksi/' . $pesananId, $buktiBayar ? 'warning' : 'info');
        $notif->pushUntukRole('owner', $judul, $pesan, 'owner/transaksi/' . $pesananId, 'info');
        $notif->pushUntukMember($memberId, 'Pesanan ' . $kodeInvoice . ' Berhasil Dibuat', $trackingNote, 'pesanan/' . $pesananId, 'success');

        $produkModel = new ProdukModel();
        foreach ($produkTerpotong as $pid) {
            $pr = $produkModel->find($pid);
            if ($pr) {
                $notif->pushStokMenipis($pr);
            }
        }

        CustomerCrmService::syncAfterOrderEvent($memberId, false);

        return ['ok' => true, 'id' => $pesananId, 'kode_invoice' => $kodeInvoice];
    }

    /**
     * Ubah status pesanan dengan konsistensi stok, poin member, status bayar, dan notifikasi.
     */
    public function ubahStatus(array $pesanan, string $statusBaru, ?string $catatanTracking = null, bool $olehPelanggan = false): bool
    {
        if (! in_array($statusBaru, self::ALUR[$pesanan['status']] ?? [], true)) {
            return false;
        }

        $now = date('Y-m-d H:i:s');
        $defaultNote = match ($statusBaru) {
            'Diproses'     => 'Pembayaran terverifikasi, pesanan perlengkapan pancing sedang disiapkan.',
            'Siap Diambil' => 'Pesanan sudah rapi dan siap diambil di Toko Pancing Amien Sound.',
            'Dikirim'      => 'Pesanan sedang diantar oleh kurir ke alamat tujuan.',
            'Selesai'      => $olehPelanggan
                ? 'Pesanan telah dikonfirmasi diterima oleh pelanggan.'
                : (($pesanan['metode_pemenuhan'] ?? 'pickup') === 'pickup' ? 'Pesanan telah diambil pelanggan di toko.' : 'Pesanan selesai diterima pelanggan.'),
            'Dibatalkan'   => $olehPelanggan ? 'Pesanan dibatalkan oleh pelanggan.' : 'Pesanan dibatalkan oleh admin.',
            default        => $pesanan['catatan_tracking'] ?? '',
        };

        $update = [
            'status'           => $statusBaru,
            'catatan_tracking' => ($catatanTracking !== null && trim($catatanTracking) !== '') ? trim($catatanTracking) : $defaultNote,
            'updated_at'       => $now,
        ];

        $metode = (string) ($pesanan['pembayaran'] ?? 'cod');
        if (($pesanan['status_bayar'] ?? 'unpaid') !== 'paid' && ($statusBaru === 'Selesai' || (in_array($metode, ['transfer', 'qris'], true) && $statusBaru === 'Diproses'))) {
            $update['status_bayar'] = 'paid';
            $update['paid_at']      = $now;
        }
        if ($statusBaru === 'Selesai') {
            $update['received_at'] = $now;
        }

        $this->db->transBegin();
        $this->db->table('pesanan')
            ->where(['id' => (int) $pesanan['id'], 'status' => $pesanan['status']])
            ->update($update);

        if ($this->db->affectedRows() !== 1) {
            $this->db->transRollback();
            return false;
        }

        $deltaPoin = 0;
        if ($statusBaru === 'Selesai') {
            $deltaPoin = (int) ($pesanan['poin_didapat'] ?? 0);
        } elseif ($statusBaru === 'Dibatalkan') {
            $deltaPoin = (int) ($pesanan['poin_dipakai'] ?? 0);
            foreach ($this->items((int) $pesanan['id']) as $item) {
                $this->db->table('produk')
                    ->set('stok', 'stok + ' . (int) $item['qty'], false)
                    ->where('id', (int) $item['produk_id'])
                    ->update();
            }
        }

        if ($deltaPoin > 0 && ! empty($pesanan['member_id'])) {
            $this->db->table('members')
                ->set('poin', 'poin + ' . $deltaPoin, false)
                ->where('id', (int) $pesanan['member_id'])
                ->update();
        }

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return false;
        }
        $this->db->transCommit();

        $notif = new NotifikasiModel();
        $inv   = $pesanan['kode_invoice'] ?: ('#' . $pesanan['id']);
        if ($olehPelanggan) {
            $nama = $pesanan['nama_pelanggan'] ?: 'Pelanggan';
            if ($statusBaru === 'Selesai') {
                $notif->pushUntukRole('admin', 'Pesanan Selesai Diterima', $nama . ' mengonfirmasi pesanan ' . $inv . ' telah diterima.', 'admin/transaksi/' . $pesanan['id'], 'success');
                $notif->pushUntukRole('owner', 'Pesanan Selesai Diterima', $nama . ' mengonfirmasi pesanan ' . $inv . ' telah diterima.', 'owner/transaksi/' . $pesanan['id'], 'success');
            } elseif ($statusBaru === 'Dibatalkan') {
                $notif->pushUntukRole('admin', 'Pesanan Dibatalkan Pelanggan', $nama . ' membatalkan pesanan ' . $inv . '.', 'admin/transaksi/' . $pesanan['id'], 'warning');
            }
        } elseif (! empty($pesanan['member_id'])) {
            $notif->pushUntukMember(
                (int) $pesanan['member_id'],
                'Update Pesanan ' . $inv,
                'Status pesanan Anda: ' . $statusBaru . '. ' . $update['catatan_tracking'],
                'pesanan/' . $pesanan['id'],
                $statusBaru === 'Dibatalkan' ? 'warning' : 'success'
            );
        }

        if (! empty($pesanan['member_id'])) {
            CustomerCrmService::syncAfterOrderEvent((int) $pesanan['member_id'], $statusBaru === 'Selesai');
        }

        return true;
    }

    /**
     * Verifikasi pembayaran Transfer/QRIS menjadi Lunas oleh Admin.
     */
    public function verifikasiLunas(int $pesananId): bool
    {
        $pesanan = $this->find($pesananId);
        if (! $pesanan || $pesanan['status'] === 'Dibatalkan') {
            return false;
        }
        $now    = date('Y-m-d H:i:s');
        $update = [
            'status_bayar' => 'paid',
            'paid_at'      => $pesanan['paid_at'] ?: $now,
            'updated_at'   => $now,
        ];
        if (in_array($pesanan['status'], ['Menunggu Konfirmasi', 'Menunggu Pembayaran'], true)) {
            $update['status']           = 'Diproses';
            $update['catatan_tracking'] = 'Pembayaran telah diverifikasi lunas oleh admin. Pesanan sedang disiapkan.';
        }

        $this->update($pesananId, $update);

        if (! empty($pesanan['member_id'])) {
            $inv = $pesanan['kode_invoice'] ?: ('#' . $pesananId);
            (new NotifikasiModel())->pushUntukMember(
                (int) $pesanan['member_id'],
                'Pembayaran Lunas (' . $inv . ')',
                'Pembayaran Anda telah diverifikasi lunas dan pesanan sedang diproses.',
                'pesanan/' . $pesananId,
                'success'
            );
        }

        return true;
    }

    /**
     * Transaksi Kasir Langsung (POS / Walk-in) — mendukung Member maupun Non-Member.
     *
     * @param list<array{produk: array<string, mixed>, qty: int, catatan: string}> $selected
     * @return array{ok: bool, id?: int, kode_invoice?: string, error?: string}
     */
    public function buatKasirPos(array $selected, ?int $memberId, string $namaPembeli, ?string $kodeKupon, string $pembayaran): array
    {
        if (empty($selected)) {
            return ['ok' => false, 'error' => 'Pilih minimal 1 produk untuk diproses di kasir.'];
        }

        $subtotal = 0;
        foreach ($selected as $row) {
            $subtotal += (int) $row['produk']['harga'] * (int) $row['qty'];
        }

        $segment = 'non_member';
        $isBaru  = true;
        $member  = null;
        if ($memberId && $memberId > 0) {
            $member = (new MemberModel())->find($memberId);
            if ($member) {
                $namaPembeli = $member['nama'];
                $rfm         = (new RfmAnalyticsModel())->getRfmUntukMember($memberId);
                $segment     = $rfm['segment_key'];
                $isBaru      = ((int) $rfm['frequency'] === 0);
            } else {
                $memberId = null;
            }
        }

        $diskon   = 0;
        $kuponRow = null;
        if ($kodeKupon !== null && trim($kodeKupon) !== '') {
            $cek = (new KuponModel())->validasiKupon($kodeKupon, $subtotal, $segment, $isBaru, $memberId);
            if (! $cek['valid']) {
                return ['ok' => false, 'error' => $cek['message']];
            }
            $diskon   = (int) $cek['diskon'];
            $kuponRow = $cek['kupon'];
        }

        $total       = max(0, $subtotal - $diskon);
        $poinDidapat = $memberId ? intdiv($total, self::PER_POIN) : 0;
        $now         = date('Y-m-d H:i:s');
        $kodeInvoice = $this->generateKodeInvoice();

        $this->db->transBegin();

        $terpotong = [];
        foreach ($selected as $row) {
            $pid = (int) $row['produk']['id'];
            $qty = (int) $row['qty'];
            $this->db->table('produk')
                ->set('stok', 'stok - ' . $qty, false)
                ->where('id', $pid)
                ->where('stok >=', $qty)
                ->update();
            if ($this->db->affectedRows() !== 1) {
                $this->db->transRollback();
                return ['ok' => false, 'error' => 'Stok ' . $row['produk']['nmproduk'] . ' tidak mencukupi.'];
            }
            $terpotong[] = $pid;
        }

        $this->insert([
            'kode_invoice'     => $kodeInvoice,
            'member_id'        => $memberId,
            'nama_pelanggan'   => $namaPembeli !== '' ? $namaPembeli : 'Pembeli Langsung',
            'kupon_id'         => $kuponRow ? (int) $kuponRow['id'] : null,
            'kode_kupon'       => $kuponRow ? $kuponRow['kode'] : null,
            'channel'          => 'kasir',
            'metode_pemenuhan' => 'pickup',
            'kurir'            => null,
            'ongkir'           => 0,
            'alamat'           => 'Kasir ' . (toko_profil()['nama_toko'] ?? 'Toko Pancing Amien Sound'),
            'catatan'          => 'Transaksi Kasir POS',
            'pembayaran'       => in_array($pembayaran, ['cod', 'transfer', 'qris'], true) ? $pembayaran : 'cod',
            'bank_tujuan'      => null,
            'bukti_bayar'      => null,
            'status_bayar'     => 'paid',
            'subtotal'         => $subtotal,
            'diskon'           => $diskon,
            'poin_dipakai'     => 0,
            'total'            => $total,
            'poin_didapat'     => $poinDidapat,
            'status'           => 'Selesai',
            'catatan_tracking' => 'Transaksi kasir langsung selesai dan lunas.',
            'paid_at'          => $now,
            'received_at'      => $now,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);
        $pesananId = (int) $this->getInsertID();

        foreach ($selected as $row) {
            $p = $row['produk'];
            $this->db->table('pesanan_item')->insert([
                'pesanan_id'    => $pesananId,
                'produk_id'     => (int) $p['id'],
                'nmproduk'      => $p['nmproduk'],
                'harga'         => (int) $p['harga'],
                'qty'           => (int) $row['qty'],
                'subtotal_item' => (int) $p['harga'] * (int) $row['qty'],
                'catatan_item'  => $row['catatan'] !== '' ? $row['catatan'] : ($p['rekomendasi_label'] ?? 'Kasir POS'),
            ]);
        }

        if ($memberId && $poinDidapat > 0) {
            $this->db->table('members')
                ->set('poin', 'poin + ' . $poinDidapat, false)
                ->where('id', $memberId)
                ->update();
        }

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();
            return ['ok' => false, 'error' => 'Transaksi kasir gagal disimpan.'];
        }
        $this->db->transCommit();

        // Trigger alert stok menipis & notif member
        $notif       = new NotifikasiModel();
        $produkModel = new ProdukModel();
        foreach ($terpotong as $pid) {
            $pr = $produkModel->find($pid);
            if ($pr) {
                $notif->pushStokMenipis($pr);
            }
        }
        if ($memberId) {
            $notif->pushUntukMember(
                $memberId,
                'Transaksi Toko ' . $kodeInvoice,
                'Terima kasih berbelanja di toko! Anda mendapat +' . $poinDidapat . ' poin belanja.',
                'pesanan/' . $pesananId,
                'success'
            );
            CustomerCrmService::syncAfterOrderEvent($memberId, true);
        }

        return ['ok' => true, 'id' => $pesananId, 'kode_invoice' => $kodeInvoice];
    }
}
