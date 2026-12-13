<?php

namespace App\Libraries;

use App\Models\KeranjangAktifModel;
use App\Models\KuponModel;
use App\Models\ProdukModel;
use App\Models\RfmAnalyticsModel;

/**
 * Keranjang belanja berbasis session [id_produk => qty]
 * yang otomatis disinkronkan ke tabel keranjang_aktif untuk member yang login.
 */
class Keranjang
{
    public function items(): array
    {
        $isi = session('keranjang') ?? [];
        if (! is_array($isi) || empty($isi)) {
            return [];
        }

        $ids = array_values(array_filter(array_map('intval', array_keys($isi)), static fn ($v) => $v > 0));
        if (empty($ids)) {
            session()->remove('keranjang');
            return [];
        }

        $items = [];
        $baru  = [];
        foreach ((new ProdukModel())->where('aktif', 'Y')->find($ids) as $p) {
            $pid = (int) $p['id'];
            $qty = min((int) ($isi[$pid] ?? 0), (int) $p['stok']);
            if ($qty < 1) {
                continue;
            }
            $baru[$pid] = $qty;
            $items[]    = $p + [
                'qty'    => $qty,
                'jumlah' => $qty * (int) $p['harga'],
            ];
        }
        session()->set('keranjang', $baru);

        return $items;
    }

    public function atur(int $id, int $qty): void
    {
        $isi = session('keranjang') ?? [];
        if ($qty < 1) {
            unset($isi[$id]);
        } else {
            $isi[$id] = $qty;
        }
        session()->set('keranjang', $isi);
        $this->sinkronMemberAktif();
    }

    public function kosongkan(): void
    {
        session()->remove(['keranjang', 'kupon']);
        $memberId = session('member_id') ? (int) session('member_id') : 0;
        if ($memberId > 0) {
            (new KeranjangAktifModel())->kosongkanMember($memberId);
        }
    }

    public function sinkronMemberAktif(): void
    {
        $memberId = session('member_id') ? (int) session('member_id') : 0;
        if ($memberId <= 0) {
            return;
        }
        $items = $this->items();
        (new KeranjangAktifModel())->sinkronMember($memberId, $items);
    }

    public function qty(int $id): int
    {
        return (int) ((session('keranjang') ?? [])[$id] ?? 0);
    }

    public static function subtotal(array $items): int
    {
        return (int) array_sum(array_column($items, 'jumlah'));
    }

    public function ringkasan(): array
    {
        $items = $this->items();
        return [
            'items'    => $items,
            'count'    => (int) array_sum(array_column($items, 'qty')),
            'subtotal' => self::subtotal($items),
        ];
    }

    /**
     * Validasi kupon terhadap segmen RFM & status pembeli baru.
     *
     * @return array{0: int, 1: ?string, 2: ?array}
     */
    public function cekKupon(?string $kode, int $subtotal, ?int $memberId): array
    {
        $clean = strtoupper(trim((string) $kode));
        if ($clean === '') {
            return [0, null, null];
        }

        $segment  = 'non_member';
        $isBaru   = true;
        if ($memberId && $memberId > 0) {
            $rfm     = (new RfmAnalyticsModel())->getRfmUntukMember($memberId);
            $segment = $rfm['segment_key'];
            $isBaru  = ((int) $rfm['frequency'] === 0);
        }

        $res = (new KuponModel())->validasiKupon($clean, $subtotal, $segment, $isBaru, $memberId);
        if (! $res['valid']) {
            return [0, $res['message'], null];
        }

        return [(int) $res['diskon'], null, $res['kupon']];
    }

    public static function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}
