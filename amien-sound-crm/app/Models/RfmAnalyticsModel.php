<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;

class RfmAnalyticsModel
{
    protected BaseConnection $db;

    public const SEGMENTS = [
        'champions' => [
            'key'    => 'champions',
            'label'  => 'Champions',
            'range'  => '13–15',
            'tone'   => 'success',
            'color'  => '#10b981',
            'desc'   => 'Baru berbelanja, sangat sering memesan alat pancing/umpan, dan nilai transaksi tinggi.',
            'action' => 'Berikan voucher eksklusif CHAMP15, prioritas stok joran/essen baru, dan bonus poin.',
        ],
        'loyal' => [
            'key'    => 'loyal',
            'label'  => 'Loyal Customers',
            'range'  => '10–12',
            'tone'   => 'primary',
            'color'  => '#cc3a70',
            'desc'   => 'Rutin berbelanja perlengkapan mancing dengan nilai belanja stabil.',
            'action' => 'Tawarkan paket hemat bundling joran + reel atau promo LOYAL12 untuk menjaga AOV.',
        ],
        'potential' => [
            'key'    => 'potential',
            'label'  => 'Potential Loyalist',
            'range'  => '7–9',
            'tone'   => 'info',
            'color'  => '#0ea5e9',
            'desc'   => 'Pelanggan baru atau menengah yang berpotensi menjadi pemancing tetap.',
            'action' => 'Kirim voucher POTEN10K serta rekomendasi racikan essen/umpan sesuai target ikan.',
        ],
        'at_risk' => [
            'key'    => 'at_risk',
            'label'  => 'At Risk',
            'range'  => '5–6',
            'tone'   => 'warning',
            'color'  => '#f59e0b',
            'desc'   => 'Pernah aktif berbelanja namun sudah cukup lama belum kembali memesan.',
            'action' => 'Kirim promo win-back WINBACK15K berbatas waktu melalui WhatsApp.',
        ],
        'lost' => [
            'key'    => 'lost',
            'label'  => 'Lost / Hibernating',
            'range'  => '3–4',
            'tone'   => 'danger',
            'color'  => '#ef4444',
            'desc'   => 'Jeda transaksi sangat lama dengan frekuensi dan total belanja rendah.',
            'action' => 'Sertakan pada kampanye promo umum musiman atau informasi restock umpan favorit.',
        ],
    ];

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    public static function scoreRecency(?int $days, array $config = []): int
    {
        if ($days === null) {
            return 1;
        }
        $r = $config['recency'] ?? ProfilTokoModel::defaultRfmConfig()['recency'];
        if ($days <= (int) ($r['s5'] ?? 7)) {
            return 5;
        }
        if ($days <= (int) ($r['s4'] ?? 14)) {
            return 4;
        }
        if ($days <= (int) ($r['s3'] ?? 30)) {
            return 3;
        }
        if ($days <= (int) ($r['s2'] ?? 60)) {
            return 2;
        }
        return 1;
    }

    public static function deriveCategory(int $freq, int $monetary): string
    {
        if ($monetary >= 1200000 || $freq >= 6) {
            return 'VIP';
        }
        if ($freq >= 2 || $monetary >= 350000) {
            return 'Loyal';
        }
        return 'Baru';
    }

    public static function derivePipelineStage(int $freq, int $monetary): string
    {
        if ($freq >= 2 || $monetary >= 350000) {
            return 'loyal';
        }
        if ($freq >= 1) {
            return 'deal';
        }
        return 'prospek';
    }

    public static function scoreFrequency(int $count, array $config = []): int
    {
        $f = $config['frequency'] ?? ProfilTokoModel::defaultRfmConfig()['frequency'];
        if ($count >= (int) ($f['s5'] ?? 8)) {
            return 5;
        }
        if ($count >= (int) ($f['s4'] ?? 5)) {
            return 4;
        }
        if ($count >= (int) ($f['s3'] ?? 3)) {
            return 3;
        }
        if ($count >= (int) ($f['s2'] ?? 2)) {
            return 2;
        }
        return 1;
    }

    public static function scoreMonetary(int $total, array $config = []): int
    {
        $m = $config['monetary'] ?? ProfilTokoModel::defaultRfmConfig()['monetary'];
        if ($total >= (int) ($m['s5'] ?? 1500000)) {
            return 5;
        }
        if ($total >= (int) ($m['s4'] ?? 750000)) {
            return 4;
        }
        if ($total >= (int) ($m['s3'] ?? 300000)) {
            return 3;
        }
        if ($total >= (int) ($m['s2'] ?? 100000)) {
            return 2;
        }
        return 1;
    }

    public static function mapSegment(int $totalScore, int $frequency): array
    {
        if ($frequency <= 0) {
            return self::SEGMENTS['potential'];
        }
        if ($totalScore >= 13) {
            return self::SEGMENTS['champions'];
        }
        if ($totalScore >= 10) {
            return self::SEGMENTS['loyal'];
        }
        if ($totalScore >= 7) {
            return self::SEGMENTS['potential'];
        }
        if ($totalScore >= 5) {
            return self::SEGMENTS['at_risk'];
        }
        return self::SEGMENTS['lost'];
    }

    public function getRfmUntukMember(int $memberId): array
    {
        $config = (new ProfilTokoModel())->getRfmConfig();
        $agg    = $this->db->table('pesanan')
            ->select("COUNT(id) AS freq, COALESCE(SUM(total), 0) AS monetary, MAX(COALESCE(received_at, created_at)) AS last_order_at")
            ->where('member_id', $memberId)
            ->where('status', 'Selesai')
            ->get()
            ->getRowArray();

        $freq     = (int) ($agg['freq'] ?? 0);
        $monetary = (int) ($agg['monetary'] ?? 0);
        $lastAt   = $agg['last_order_at'] ?? null;
        $days     = $lastAt ? max(0, (int) floor((time() - strtotime((string) $lastAt)) / 86400)) : null;

        $r   = self::scoreRecency($days, $config);
        $f   = self::scoreFrequency($freq, $config);
        $m   = self::scoreMonetary($monetary, $config);
        $tot = $r + $f + $m;
        $seg = self::mapSegment($tot, $freq);
        $tier = tier_member_info($monetary);

        return [
            'member_id'      => $memberId,
            'recency_days'   => $days,
            'last_order_at'  => $lastAt,
            'frequency'      => $freq,
            'monetary'       => $monetary,
            'r_score'        => $r,
            'f_score'        => $f,
            'm_score'        => $m,
            'total_score'    => $tot,
            'segment_key'    => $seg['key'],
            'segment_label'  => $seg['label'],
            'segment_tone'   => $seg['tone'],
            'segment_color'  => $seg['color'],
            'segment_desc'   => $seg['desc'],
            'segment_action' => $seg['action'],
            'tier'           => $tier,
        ];
    }

    /**
     * Daftar seluruh member beserta skor RFM, segmen, badge tier, poin, dan jumlah bukti bayar terunggah.
     */
    public function getDaftarMemberRfm(?string $filterSegmen = null): array
    {
        $config  = (new ProfilTokoModel())->getRfmConfig();
        $members = $this->db->table('members')->orderBy('id', 'ASC')->get()->getResultArray();

        $aggRows = $this->db->table('pesanan')
            ->select("member_id,
                SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS freq,
                COALESCE(SUM(CASE WHEN status = 'Selesai' THEN total ELSE 0 END), 0) AS monetary,
                MAX(CASE WHEN status = 'Selesai' THEN COALESCE(received_at, created_at) ELSE NULL END) AS last_order_at,
                SUM(CASE WHEN bukti_bayar IS NOT NULL AND bukti_bayar != '' THEN 1 ELSE 0 END) AS total_bukti")
            ->where('member_id IS NOT NULL', null, false)
            ->groupBy('member_id')
            ->get()
            ->getResultArray();

        $aggMap = [];
        foreach ($aggRows as $a) {
            $aggMap[(int) $a['member_id']] = $a;
        }

        $result = [];
        foreach ($members as $m) {
            $mid      = (int) $m['id'];
            $a        = $aggMap[$mid] ?? null;
            $freq     = (int) ($a['freq'] ?? 0);
            $monetary = (int) ($a['monetary'] ?? 0);
            $lastAt   = $a['last_order_at'] ?? null;
            $days     = $lastAt ? max(0, (int) floor((time() - strtotime((string) $lastAt)) / 86400)) : null;

            $r    = self::scoreRecency($days, $config);
            $f    = self::scoreFrequency($freq, $config);
            $mSc  = self::scoreMonetary($monetary, $config);
            $tot  = $r + $f + $mSc;
            $seg  = self::mapSegment($tot, $freq);
            $tier = tier_member_info($monetary);

            if ($filterSegmen && $filterSegmen !== 'all' && $seg['key'] !== $filterSegmen) {
                continue;
            }

            $result[] = [
                'id'             => $mid,
                'nama'           => $m['nama'],
                'username'       => $m['username'] ?? '',
                'email'              => $m['email'],
                'no_hp'              => $m['no_hp'],
                'alamat'             => $m['alamat'] ?? '',
                'tanggal_lahir'      => $m['tanggal_lahir'] ?? null,
                'poin'               => (int) ($m['poin'] ?? 0),
                'kategori_pelanggan' => ($m['kategori_pelanggan'] ?? '') !== '' ? $m['kategori_pelanggan'] : self::deriveCategory($freq, $monetary),
                'pipeline_stage'     => ($m['pipeline_stage'] ?? '') !== '' ? $m['pipeline_stage'] : self::derivePipelineStage($freq, $monetary),
                'pipeline_notes'     => $m['pipeline_notes'] ?? '',
                'created_at'         => $m['created_at'] ?? null,
                'recency_days'   => $days,
                'last_order_at'  => $lastAt,
                'frequency'      => $freq,
                'monetary'       => $monetary,
                'total_bukti'    => (int) ($a['total_bukti'] ?? 0),
                'r_score'        => $r,
                'f_score'        => $f,
                'm_score'        => $mSc,
                'total_score'    => $tot,
                'segment_key'    => $seg['key'],
                'segment_label'  => $seg['label'],
                'segment_tone'   => $seg['tone'],
                'segment_color'  => $seg['color'],
                'segment_action' => $seg['action'],
                'tier'           => $tier,
            ];
        }

        usort($result, static fn ($a, $b) => [$b['total_score'], $b['monetary']] <=> [$a['total_score'], $a['monetary']]);

        return $result;
    }

    /**
     * Data lengkap Dashboard Analitik Owner:
     * 10 KPI CRM, 3 Grafik Chart.js (Tren vs Target, Distribusi RFM, Kategori Alat Pancing),
     * Leaderboard Pemancing Setia, dan ringkasan transaksi.
     */
    public function getOwnerDashboardData(?string $periode = null): array
    {
        $members  = $this->getDaftarMemberRfm();
        $bulanMap = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];

        $periodOptions = [];
        for ($i = 5; $i >= 0; $i--) {
            $ts                  = strtotime("-{$i} months");
            $ym                  = date('Y-m', $ts);
            $periodOptions[$ym]  = $bulanMap[(int) date('n', $ts)] . ' ' . date('Y', $ts);
        }

        // Agregasi pesanan (terfilter periode bila dipilih)
        $revBuilder = $this->db->table('pesanan')->where('status', 'Selesai');
        $invBuilder = $this->db->table('pesanan');
        if ($periode && preg_match('/^\d{4}-\d{2}$/', $periode)) {
            $revBuilder->where("DATE_FORMAT(created_at, '%Y-%m')", $periode);
            $invBuilder->where("DATE_FORMAT(created_at, '%Y-%m')", $periode);
        }

        $revAgg = $revBuilder->select('COUNT(id) AS cnt, COALESCE(SUM(total), 0) AS rev')->get()->getRowArray();
        $totalRevenue          = (int) ($revAgg['rev'] ?? 0);
        $completedTransactions = (int) ($revAgg['cnt'] ?? 0);
        $totalInvoices         = (int) $invBuilder->countAllResults();

        $activeMembers  = count($members);
        $championsCount = 0;
        $repeatMembers  = 0;
        $sumMonetary    = 0;
        $sumRfmScore    = 0;
        $segmentCounts  = array_fill_keys(array_keys(self::SEGMENTS), 0);

        foreach ($members as $m) {
            $segKey = $m['segment_key'];
            if (isset($segmentCounts[$segKey])) {
                $segmentCounts[$segKey]++;
            }
            if ($segKey === 'champions') {
                $championsCount++;
            }
            if ((int) $m['frequency'] >= 2) {
                $repeatMembers++;
            }
            $sumMonetary += (int) $m['monetary'];
            $sumRfmScore += (int) $m['total_score'];
        }

        $retentionRate = $activeMembers > 0 ? (int) round(($repeatMembers / $activeMembers) * 100) : 0;
        $avgClv        = $activeMembers > 0 ? (int) round($sumMonetary / $activeMembers) : 0;
        $aov           = $completedTransactions > 0 ? (int) round($totalRevenue / $completedTransactions) : 0;
        $avgRfmScore   = $activeMembers > 0 ? round($sumRfmScore / $activeMembers, 1) : 0.0;
        $activePromos  = (int) count((new KuponModel())->getAktif());

        // Line Chart: Tren Pendapatan Aktual vs Target 6 Bulan
        $targetMap = (new TargetPenjualanModel())->getTargetMap();
        $monthlyRows = $this->db->table('pesanan')
            ->select("DATE_FORMAT(created_at, '%Y-%m') AS ym, COALESCE(SUM(total), 0) AS rev")
            ->where('status', 'Selesai')
            ->groupBy('ym')
            ->get()
            ->getResultArray();
        $actualMap = [];
        foreach ($monthlyRows as $mr) {
            $actualMap[$mr['ym']] = (int) $mr['rev'];
        }

        $lineLabels = [];
        $lineActual = [];
        $lineTarget = [];
        foreach ($periodOptions as $ym => $lbl) {
            $lineLabels[] = $lbl;
            $lineActual[] = $actualMap[$ym] ?? 0;
            $lineTarget[] = $targetMap[$ym] ?? 0;
        }

        // Donut Chart: Distribusi Segmen RFM
        $donutLabels = [];
        $donutValues = [];
        $donutColors = [];
        foreach (self::SEGMENTS as $k => $meta) {
            $donutLabels[] = $meta['label'];
            $donutValues[] = (int) ($segmentCounts[$k] ?? 0);
            $donutColors[] = $meta['color'];
        }

        // Bar Chart: Penjualan per Kategori Alat Pancing (khas Toko Pancing Amien Sound)
        $catBuilder = $this->db->table('pesanan_item pi')
            ->select("COALESCE(pr.kategori, 'Lainnya') AS kategori, COALESCE(SUM(pi.qty * pi.harga), 0) AS omzet, COALESCE(SUM(pi.qty), 0) AS qty")
            ->join('pesanan p', 'p.id = pi.pesanan_id', 'inner')
            ->join('produk pr', 'pr.id = pi.produk_id', 'left')
            ->where('p.status', 'Selesai');
        if ($periode && preg_match('/^\d{4}-\d{2}$/', $periode)) {
            $catBuilder->where("DATE_FORMAT(p.created_at, '%Y-%m')", $periode);
        }
        $catRows = $catBuilder->groupBy('pr.kategori')->orderBy('omzet', 'DESC')->get()->getResultArray();

        $catLabels = [];
        $catValues = [];
        foreach ($catRows as $cr) {
            $catLabels[] = (string) $cr['kategori'];
            $catValues[] = (int) $cr['omzet'];
        }

        // Leaderboard Pemancing Setia (Top 5 berdasarkan Poin & Total Belanja)
        $leaderboard = $members;
        usort($leaderboard, static fn ($a, $b) => [$b['poin'], $b['monetary']] <=> [$a['poin'], $a['monetary']]);
        $leaderboard = array_slice($leaderboard, 0, 5);

        $recentOrders = array_slice((new PesananModel())->getDaftarAdmin(), 0, 6);

        return [
            'period_options' => $periodOptions,
            'kpis'           => [
                'total_revenue'          => $totalRevenue,
                'active_members'         => $activeMembers,
                'champions_count'        => $championsCount,
                'retention_rate'         => $retentionRate,
                'avg_clv'                => $avgClv,
                'aov'                    => $aov,
                'avg_rfm_score'          => $avgRfmScore,
                'completed_transactions' => $completedTransactions,
                'total_invoices'         => $totalInvoices,
                'active_campaigns'       => $activePromos,
            ],
            'segment_counts' => $segmentCounts,
            'line_chart'     => [
                'labels' => $lineLabels,
                'actual' => $lineActual,
                'target' => $lineTarget,
            ],
            'donut_chart'    => [
                'labels' => $donutLabels,
                'values' => $donutValues,
                'colors' => $donutColors,
            ],
            'category_chart' => [
                'labels' => $catLabels,
                'values' => $catValues,
            ],
            'leaderboard'    => $leaderboard,
            'recent_orders'  => $recentOrders,
        ];
    }

    public function getLaporanPenjualan(string $startDate, string $endDate, string $channel = 'all'): array
    {
        $builder = $this->db->table('pesanan p')
            ->select('p.*, m.nama AS member_nama')
            ->join('members m', 'm.id = p.member_id', 'left')
            ->where('p.status', 'Selesai')
            ->where('DATE(p.created_at) >=', $startDate)
            ->where('DATE(p.created_at) <=', $endDate);

        if (in_array($channel, ['online', 'kasir'], true)) {
            $builder->where('p.channel', $channel);
        }

        $orders = $builder->orderBy('p.created_at', 'DESC')->get()->getResultArray();

        $totalRev   = 0;
        $totalDisc  = 0;
        $totalOngk  = 0;
        $onlineRev  = 0;
        $kasirRev   = 0;

        foreach ($orders as $o) {
            $tot        = (int) $o['total'];
            $totalRev  += $tot;
            $totalDisc += (int) ($o['diskon'] ?? 0);
            $totalOngk += (int) ($o['ongkir'] ?? 0);
            if (($o['channel'] ?? 'online') === 'kasir') {
                $kasirRev += $tot;
            } else {
                $onlineRev += $tot;
            }
        }

        return [
            'orders'         => $orders,
            'total_orders'   => count($orders),
            'total_revenue'  => $totalRev,
            'total_discount' => $totalDisc,
            'total_ongkir'   => $totalOngk,
            'online_revenue' => $onlineRev,
            'kasir_revenue'  => $kasirRev,
        ];
    }

    /**
     * 4 Indikator Utama Analisis Pelanggan & Penjualan E-CRM:
     * 1. Jumlah pelanggan baru bulan ini
     * 2. Pelanggan paling aktif
     * 3. Produk paling laku
     * 4. Pelanggan lama tidak belanja (>= 30 hari)
     */
    public function getExecutiveIndicators(): array
    {
        $monthStart = date('Y-m-01 00:00:00');
        $cutoff30   = date('Y-m-d H:i:s', strtotime('-30 days'));

        $newMembersMonth = (int) $this->db->table('members')
            ->where('created_at >=', $monthStart)
            ->countAllResults();

        $activeCustomers = $this->db->table('members m')
            ->select('m.id, m.nama, m.email, m.no_hp, m.kategori_pelanggan, COUNT(p.id) AS jumlah_trx, COALESCE(SUM(p.total), 0) AS total_belanja, MAX(p.created_at) AS last_order_at')
            ->join('pesanan p', "p.member_id = m.id AND p.status = 'Selesai'", 'inner')
            ->groupBy('m.id')
            ->orderBy('jumlah_trx', 'DESC')
            ->orderBy('total_belanja', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $topProducts = $this->db->table('pesanan_item pi')
            ->select('pi.produk_id, pi.nmproduk AS nama_produk, pr.kategori, SUM(pi.qty) AS total_qty, COALESCE(SUM(pi.qty * pi.harga), 0) AS total_omzet')
            ->join('pesanan p', "p.id = pi.pesanan_id AND p.status = 'Selesai'", 'inner')
            ->join('produk pr', 'pr.id = pi.produk_id', 'left')
            ->groupBy('pi.produk_id, pi.nmproduk, pr.kategori')
            ->orderBy('total_qty', 'DESC')
            ->orderBy('total_omzet', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $allMemberOrders = $this->db->table('members m')
            ->select('m.id, m.nama, m.email, m.no_hp, m.kategori_pelanggan, m.created_at, MAX(p.created_at) AS last_order_at, COUNT(p.id) AS total_orders')
            ->join('pesanan p', "p.member_id = m.id AND p.status != 'Dibatalkan'", 'left')
            ->groupBy('m.id')
            ->get()
            ->getResultArray();

        $dormantCustomers = [];
        $nowTs            = time();
        foreach ($allMemberOrders as $m) {
            $ref = $m['last_order_at'] ?: $m['created_at'];
            if (! $ref || $ref > $cutoff30) {
                continue;
            }
            $m['hari_pasif']    = (int) floor(($nowTs - strtotime((string) $ref)) / 86400);
            $dormantCustomers[] = $m;
        }
        usort($dormantCustomers, static fn ($a, $b) => $b['hari_pasif'] <=> $a['hari_pasif']);
        $dormantCount = count($dormantCustomers);
        $dormantTop   = array_slice($dormantCustomers, 0, 5);

        return [
            'new_members_month'  => $newMembersMonth,
            'top_active'         => $activeCustomers,
            'top_products'       => $topProducts,
            'dormant_count'      => $dormantCount,
            'dormant_customers'  => $dormantTop,
        ];
    }
}
