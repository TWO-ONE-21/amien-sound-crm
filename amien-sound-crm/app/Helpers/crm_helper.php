<?php

use App\Models\ProfilTokoModel;

if (! function_exists('rupiah')) {
    function rupiah(int|float|string|null $angka): string
    {
        return 'Rp ' . number_format((float) ($angka ?? 0), 0, ',', '.');
    }
}

if (! function_exists('indo_date')) {
    function indo_date(?string $datetime, bool $withTime = false): string
    {
        if (empty($datetime)) {
            return '-';
        }
        $ts = strtotime($datetime);
        if ($ts === false) {
            return '-';
        }
        $bulan = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];
        $tgl = date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
        return $withTime ? $tgl . ' ' . date('H:i', $ts) : $tgl;
    }
}

if (! function_exists('toko_profil')) {
    function toko_profil(): array
    {
        static $cached = null;
        if ($cached === null) {
            $cached = (new ProfilTokoModel())->getProfil();
        }
        return $cached;
    }
}

if (! function_exists('bank_toko_list')) {
    /**
     * @return array<string, array{kode: string, bank: string, nomor: string, atas_nama: string}>
     */
    function bank_toko_list(): array
    {
        $profil = toko_profil();
        $raw    = json_decode((string) ($profil['rekening_json'] ?? ''), true);
        if (! is_array($raw) || empty($raw)) {
            $raw = ProfilTokoModel::defaultRekening();
        }
        $map = [];
        foreach ($raw as $item) {
            $kode = strtolower(trim((string) ($item['kode'] ?? '')));
            if ($kode === '') {
                continue;
            }
            $map[$kode] = [
                'kode'      => $kode,
                'bank'      => (string) ($item['bank'] ?? strtoupper($kode)),
                'nomor'     => (string) ($item['nomor'] ?? 'xyz'),
                'atas_nama' => (string) ($item['atas_nama'] ?? 'xyz'),
            ];
        }
        return $map;
    }
}

if (! function_exists('bank_toko_info')) {
    function bank_toko_info(?string $kode): ?array
    {
        if (! $kode) {
            return null;
        }
        $list = bank_toko_list();
        return $list[strtolower($kode)] ?? null;
    }
}

if (! function_exists('kategori_pancing_list')) {
    /**
     * @return array<string, string>
     */
    function kategori_pancing_list(): array
    {
        return [
            'Joran'          => 'Joran',
            'Reel'           => 'Reel',
            'Kail'           => 'Kail',
            'Senar'          => 'Senar',
            'Umpan & Essen'  => 'Umpan & Essen',
            'Aksesoris'      => 'Aksesoris',
        ];
    }
}

if (! function_exists('label_rekomendasi_list')) {
    /**
     * @return list<string>
     */
    function label_rekomendasi_list(): array
    {
        return [
            'Galatama',
            'Harian',
            'Kolam',
            'Sungai & Waduk',
            'Laut',
            'Pemula',
            'Target Ikan Mas',
            'Target Lele & Patin',
        ];
    }
}

if (! function_exists('kurir_lokal_list')) {
    /**
     * @return array<string, array{label: string, ongkir: int}>
     */
    function kurir_lokal_list(): array
    {
        return [
            'hemat'   => ['label' => 'Kurir Hemat Lokal (Estimasi 30–45 mnt)', 'ongkir' => 5000],
            'express' => ['label' => 'Kurir Cepat Lokal (Estimasi 15–25 mnt)', 'ongkir' => 10000],
            'kargo'   => ['label' => 'Antar Paket Joran Panjang', 'ongkir' => 15000],
        ];
    }
}

if (! function_exists('status_pesanan_badge')) {
    /**
     * @return array{label: string, tone: string}
     */
    function status_pesanan_badge(string $status): array
    {
        return match ($status) {
            'Menunggu Konfirmasi', 'Menunggu Pembayaran' => ['label' => $status, 'tone' => 'warning'],
            'Diproses'     => ['label' => 'Diproses', 'tone' => 'info'],
            'Siap Diambil' => ['label' => 'Siap Diambil', 'tone' => 'primary'],
            'Dikirim'      => ['label' => 'Sedang Dikirim', 'tone' => 'primary'],
            'Selesai'      => ['label' => 'Selesai', 'tone' => 'success'],
            'Dibatalkan'   => ['label' => 'Dibatalkan', 'tone' => 'danger'],
            default        => ['label' => $status, 'tone' => 'secondary'],
        };
    }
}

if (! function_exists('status_bayar_badge')) {
    /**
     * @return array{label: string, tone: string}
     */
    function status_bayar_badge(array $pesanan): array
    {
        $metode   = (string) ($pesanan['pembayaran'] ?? 'cod');
        $stBayar  = (string) ($pesanan['status_bayar'] ?? 'unpaid');
        $adaBukti = ! empty($pesanan['bukti_bayar']);

        if ($stBayar === 'paid') {
            return ['label' => $metode === 'qris' ? 'QRIS Lunas' : 'Lunas', 'tone' => 'success'];
        }
        if ($metode === 'transfer') {
            return $adaBukti
                ? ['label' => 'Bukti Transfer Terunggah', 'tone' => 'info']
                : ['label' => 'Menunggu Transfer', 'tone' => 'warning'];
        }
        if ($metode === 'qris') {
            return $adaBukti
                ? ['label' => 'Bukti QRIS Terunggah', 'tone' => 'info']
                : ['label' => 'Menunggu Bayar QRIS', 'tone' => 'warning'];
        }
        return ['label' => 'Bayar di Tempat / COD', 'tone' => 'secondary'];
    }
}

if (! function_exists('metode_bayar_label')) {
    function metode_bayar_label(?string $metode): string
    {
        return match ($metode) {
            'transfer' => 'Transfer Bank',
            'qris'     => 'QRIS',
            default    => 'COD / Bayar di Toko',
        };
    }
}

if (! function_exists('tier_member_info')) {
    /**
     * Sistem Peringkat & Tier Member berdasarkan total belanja selesai.
     *
     * @return array{label: string, tone: string, min: int, next_label: ?string, next_min: ?int}
     */
    function tier_member_info(int $totalBelanja): array
    {
        if ($totalBelanja >= 2000000) {
            return ['label' => 'Platinum', 'tone' => 'primary', 'min' => 2000000, 'next_label' => null, 'next_min' => null];
        }
        if ($totalBelanja >= 1000000) {
            return ['label' => 'Gold', 'tone' => 'warning', 'min' => 1000000, 'next_label' => 'Platinum', 'next_min' => 2000000];
        }
        if ($totalBelanja >= 350000) {
            return ['label' => 'Silver', 'tone' => 'info', 'min' => 350000, 'next_label' => 'Gold', 'next_min' => 1000000];
        }
        return ['label' => 'Bronze', 'tone' => 'secondary', 'min' => 0, 'next_label' => 'Silver', 'next_min' => 350000];
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $noWa, string $text = ''): string
    {
        $digits = preg_replace('/\D+/', '', (string) $noWa);
        if ($digits === '' || $digits === null) {
            return '#';
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }
        $url = 'https://wa.me/' . $digits;
        if ($text !== '') {
            $url .= '?text=' . rawurlencode($text);
        }
        return $url;
    }
}

if (! function_exists('staff_home_url')) {
    function staff_home_url(?string $role): string
    {
        return match (strtolower((string) $role)) {
            'owner' => site_url('owner/dashboard'),
            'cs'    => site_url('cs/dashboard'),
            default => site_url('admin/dashboard'),
        };
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $role): string
    {
        return match (strtolower((string) $role)) {
            'owner'  => 'OWNER',
            'admin'  => 'ADMIN',
            'cs'     => 'CS / SALES',
            'member' => 'MEMBER',
            default  => 'TAMU',
        };
    }
}

if (! function_exists('kategori_pelanggan_badge')) {
    function kategori_pelanggan_badge(?string $kategori): array
    {
        return match ($kategori) {
            'VIP'   => ['label' => 'VIP', 'tone' => 'warning', 'bg' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300'],
            'Loyal' => ['label' => 'Loyal', 'tone' => 'primary', 'bg' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300'],
            default => ['label' => 'Baru', 'tone' => 'info', 'bg' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300'],
        };
    }
}

if (! function_exists('pipeline_stage_meta')) {
    function pipeline_stage_meta(?string $stage): array
    {
        return match ($stage) {
            'negosiasi' => ['key' => 'negosiasi', 'label' => 'Negosiasi', 'tone' => 'warning', 'bg' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300', 'desc' => 'Menanyakan stok joran, reel, atau paket umpan'],
            'deal'      => ['key' => 'deal', 'label' => 'Deal', 'tone' => 'info', 'bg' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300', 'desc' => 'Sudah menyetujui & membuat pesanan'],
            'loyal'     => ['key' => 'loyal', 'label' => 'Loyal', 'tone' => 'success', 'bg' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300', 'desc' => 'Pemancing langganan Toko Pancing Amien Sound'],
            default     => ['key' => 'prospek', 'label' => 'Prospek', 'tone' => 'secondary', 'bg' => 'bg-plum-100 text-plum-700 dark:bg-plum-800 dark:text-plum-200', 'desc' => 'Pelanggan baru mendaftar atau bertanya'],
        };
    }
}

if (! function_exists('produk_img_url')) {
    function produk_img_url(?string $gambar): string
    {
        $file = trim((string) $gambar);
        if ($file === '') {
            $file = 'noimage.jpg';
        }
        if (str_starts_with($file, 'uploads/')) {
            return base_url($file);
        }
        return base_url('uploads/produk/' . rawurlencode($file));
    }
}

if (! function_exists('qris_toko_url')) {
    function qris_toko_url(?array $profil = null): string
    {
        $profil ??= toko_profil();
        $img = trim((string) ($profil['qris_image'] ?? ''));
        if ($img === '' || $img === 'uploads/toko/qris.svg' || $img === 'uploads/toko/qris-statis.svg') {
            $ver = strtotime((string) ($profil['updated_at'] ?? '')) ?: 1;
            return site_url('qris-kode') . '?v=' . $ver;
        }
        return base_url($img);
    }
}
