<?php

namespace App\Models;

use CodeIgniter\Model;

class KuponModel extends Model
{
    protected $table         = 'kupon';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode', 'judul', 'deskripsi', 'jenis', 'nilai', 'maks_diskon',
        'min_belanja', 'kuota', 'target_segment', 'mulai_tanggal', 'sampai_tanggal', 'aktif',
    ];

    public const SEGMENT_LABELS = [
        'all'        => 'Semua Pelanggan',
        'non_member' => 'Non-Member / Pembeli Baru',
        'champions'  => 'Champions',
        'loyal'      => 'Loyal Customers',
        'potential'  => 'Potential Loyalist',
        'at_risk'    => 'At Risk',
        'lost'       => 'Lost / Hibernating',
    ];

    public function getAktif(?string $today = null): array
    {
        $today = $today ?? date('Y-m-d');
        return $this->where('aktif', 'Y')
            ->groupStart()
                ->where('mulai_tanggal IS NULL', null, false)
                ->orWhere('mulai_tanggal <=', $today)
            ->groupEnd()
            ->groupStart()
                ->where('sampai_tanggal IS NULL', null, false)
                ->orWhere('sampai_tanggal >=', $today)
            ->groupEnd()
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /**
     * @return array<string, int> [kode_kupon => total_terpakai]
     */
    public function getUsedCountMap(): array
    {
        $rows = $this->db->table('pesanan')
            ->select('kode_kupon, COUNT(id) AS jml')
            ->where('kode_kupon IS NOT NULL', null, false)
            ->where("kode_kupon != ''", null, false)
            ->where('status !=', 'Dibatalkan')
            ->groupBy('kode_kupon')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $r) {
            $map[(string) $r['kode_kupon']] = (int) $r['jml'];
        }
        return $map;
    }

    /**
     * @return array<int, list<string>> [member_id => list<kode_kupon>]
     */
    public function getUsedKuponMapPerMember(): array
    {
        $rows = $this->db->table('pesanan')
            ->select('member_id, kode_kupon')
            ->where('member_id IS NOT NULL', null, false)
            ->where('kode_kupon IS NOT NULL', null, false)
            ->where("kode_kupon != ''", null, false)
            ->where('status !=', 'Dibatalkan')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $r) {
            $mid  = (int) $r['member_id'];
            $kode = (string) $r['kode_kupon'];
            if ($mid > 0 && $kode !== '' && ! in_array($kode, $map[$mid] ?? [], true)) {
                $map[$mid][] = $kode;
            }
        }
        return $map;
    }

    public function getEligibleUntukSegmen(string $segment, bool $isPembeliBaru = false, ?string $today = null, ?int $memberId = null): array
    {
        $today = $today ?? date('Y-m-d');
        $rows  = $this->where('aktif', 'Y')
            ->groupStart()
                ->where('mulai_tanggal IS NULL', null, false)
                ->orWhere('mulai_tanggal <=', $today)
            ->groupEnd()
            ->groupStart()
                ->where('sampai_tanggal IS NULL', null, false)
                ->orWhere('sampai_tanggal >=', $today)
            ->groupEnd()
            ->groupStart()
                ->where('target_segment', 'all')
                ->orWhere('target_segment', $segment)
                ->when($isPembeliBaru || $segment === 'non_member', static function ($q) {
                    $q->orWhere('target_segment', 'non_member');
                })
            ->groupEnd()
            ->orderBy('nilai', 'DESC')
            ->findAll();

        $usedCounts = $this->getUsedCountMap();
        $usedByMember = ($memberId && $memberId > 0)
            ? ($this->getUsedKuponMapPerMember()[$memberId] ?? [])
            : [];

        return array_values(array_filter($rows, static function (array $row) use ($usedCounts, $usedByMember): bool {
            $kode  = (string) $row['kode'];
            $kuota = (int) ($row['kuota'] ?? 0);
            if ($kuota > 0 && ($usedCounts[$kode] ?? 0) >= $kuota) {
                return false;
            }
            if (in_array($kode, $usedByMember, true)) {
                return false;
            }
            return true;
        }));
    }

    public function validasiKupon(string $kode, int $subtotal, string $segment, bool $isPembeliBaru = false, ?int $memberId = null): array
    {
        $clean = strtoupper(trim($kode));
        if ($clean === '') {
            return ['valid' => false, 'message' => 'Masukkan kode voucher terlebih dahulu.', 'diskon' => 0, 'kupon' => null];
        }

        $kupon = $this->where('kode', $clean)->first();
        if (! $kupon || ($kupon['aktif'] ?? 'N') !== 'Y') {
            return ['valid' => false, 'message' => 'Kode voucher tidak ditemukan atau sedang nonaktif.', 'diskon' => 0, 'kupon' => null];
        }

        $today = date('Y-m-d');
        if (! empty($kupon['mulai_tanggal']) && $today < $kupon['mulai_tanggal']) {
            return ['valid' => false, 'message' => 'Voucher belum memasuki masa berlaku.', 'diskon' => 0, 'kupon' => null];
        }
        if (! empty($kupon['sampai_tanggal']) && $today > $kupon['sampai_tanggal']) {
            return ['valid' => false, 'message' => 'Masa berlaku voucher sudah berakhir.', 'diskon' => 0, 'kupon' => null];
        }

        $target = (string) ($kupon['target_segment'] ?? 'all');
        $lolos  = $target === 'all'
            || ($target === 'non_member' && ($isPembeliBaru || $segment === 'non_member'))
            || ($target === $segment);

        if (! $lolos) {
            $label = self::SEGMENT_LABELS[$target] ?? $target;
            return ['valid' => false, 'message' => "Voucher {$clean} khusus untuk segmen {$label}.", 'diskon' => 0, 'kupon' => null];
        }

        if ($subtotal < (int) $kupon['min_belanja']) {
            return [
                'valid'   => false,
                'message' => 'Minimal belanja untuk voucher ' . $clean . ' adalah ' . rupiah((int) $kupon['min_belanja']) . '.',
                'diskon'  => 0,
                'kupon'   => null,
            ];
        }

        if ((int) ($kupon['kuota'] ?? 0) > 0) {
            $dipakai = $this->db->table('pesanan')
                ->where('kode_kupon', $kupon['kode'])
                ->where('status !=', 'Dibatalkan')
                ->countAllResults();
            if ($dipakai >= (int) $kupon['kuota']) {
                return ['valid' => false, 'message' => "Kuota voucher {$clean} sudah habis.", 'diskon' => 0, 'kupon' => null];
            }
        }

        if ($memberId !== null && $memberId > 0) {
            $sudahPakai = $this->db->table('pesanan')
                ->where(['member_id' => $memberId, 'kode_kupon' => $kupon['kode']])
                ->where('status !=', 'Dibatalkan')
                ->countAllResults();
            if ($sudahPakai > 0) {
                return ['valid' => false, 'message' => "Voucher {$clean} sudah pernah Anda gunakan.", 'diskon' => 0, 'kupon' => null];
            }
        }

        $diskon = self::hitungDiskon($kupon, $subtotal);

        return [
            'valid'   => true,
            'message' => "Voucher {$clean} berhasil diterapkan!",
            'diskon'  => $diskon,
            'kupon'   => $kupon,
        ];
    }

    public static function hitungDiskon(array $kupon, int $subtotal): int
    {
        if (($kupon['jenis'] ?? 'nominal') === 'persen') {
            $raw = (int) round($subtotal * ((int) $kupon['nilai'] / 100));
            $max = (int) ($kupon['maks_diskon'] ?? 0);
            if ($max > 0) {
                $raw = min($raw, $max);
            }
        } else {
            $raw = (int) $kupon['nilai'];
        }
        return min($subtotal, max(0, $raw));
    }

    public function getStatistikPemakaian(): array
    {
        return $this->db->table('kupon k')
            ->select("k.*, COUNT(p.id) AS total_dipakai, COALESCE(SUM(p.diskon), 0) AS total_diskon, COALESCE(SUM(p.total), 0) AS total_omzet")
            ->join('pesanan p', "p.kode_kupon = k.kode AND p.status = 'Selesai'", 'left')
            ->groupBy('k.id')
            ->orderBy('k.id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
