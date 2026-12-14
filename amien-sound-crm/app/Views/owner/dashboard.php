<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
    $kpis        = $dashboard['kpis'];
    $lineChart   = $dashboard['line_chart'];
    $donutChart  = $dashboard['donut_chart'];
    $catChart    = $dashboard['category_chart'];
    $leaderboard = $dashboard['leaderboard'];
    $recent      = $dashboard['recent_orders'];
    $loyalLbl    = $kpis['retention_rate'] >= 65 ? 'Retensi Tinggi' : ($kpis['retention_rate'] >= 40 ? 'Retensi Sedang' : 'Perlu Retensi');
?>
<!-- Filter Periode & Aksi Cepat -->
<div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <div class="flex items-center gap-2">
        <span class="rounded-full bg-momo-100 px-3.5 py-1 text-xs font-bold text-momo-700 dark:bg-plum-800 dark:text-momo-300">
            <i class="bi bi-graph-up-arrow me-1"></i>Analitik CRM Real-Time &amp; Segmentasi RFM
        </span>
    </div>
    <form method="get" action="<?= site_url('owner/dashboard') ?>" class="flex flex-wrap items-center gap-2">
        <label for="periode" class="text-xs font-bold text-plum-500">Periode:</label>
        <select name="periode" id="periode" onchange="this.form.submit()" class="rounded-full border border-momo-200 bg-white px-4 py-1.5 text-xs font-bold dark:border-plum-700 dark:bg-plum-800">
            <option value="all" <?= $periode === 'all' ? 'selected' : '' ?>>Semua Periode (6 Bulan)</option>
            <?php foreach ($dashboard['period_options'] as $ym => $lbl): ?>
                <option value="<?= esc($ym, 'attr') ?>" <?= $periode === $ym ? 'selected' : '' ?>><?= esc($lbl) ?></option>
            <?php endforeach ?>
        </select>
        <a href="<?= site_url('owner/laporan/cetak') ?>" target="_blank" class="rounded-full bg-momo-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-momo-700">
            <i class="bi bi-printer me-1"></i>Cetak Laporan
        </a>
    </form>
</div>

<!-- 10 Kartu KPI CRM -->
<section class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
    <article class="rounded-3xl bg-gradient-to-br from-momo-600 to-momo-700 p-4 text-white shadow-md">
        <p class="text-[11px] font-bold text-momo-100">1. Total Pendapatan</p>
        <p class="mt-1.5 text-xl font-extrabold"><?= rupiah($kpis['total_revenue']) ?></p>
        <p class="mt-0.5 text-[11px] text-momo-100">Pesanan berstatus Selesai</p>
    </article>

    <article class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <p class="text-[11px] font-bold text-plum-500">2. Member Aktif</p>
        <p class="mt-1.5 text-xl font-extrabold"><?= (int) $kpis['active_members'] ?> Member</p>
        <p class="mt-0.5 text-[11px] text-momo-600 dark:text-momo-300">Champions: <strong><?= (int) $kpis['champions_count'] ?> orang</strong></p>
    </article>

    <article class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <p class="text-[11px] font-bold text-plum-500">3. Indeks Loyalitas</p>
        <p class="mt-1.5 text-xl font-extrabold text-emerald-600 dark:text-emerald-400"><?= (int) $kpis['retention_rate'] ?>%</p>
        <p class="mt-0.5 text-[11px] text-plum-400"><?= esc($loyalLbl) ?> (order &ge; 2x)</p>
    </article>

    <article class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <p class="text-[11px] font-bold text-plum-500">4. Rata-rata CLV &amp; AOV</p>
        <p class="mt-1.5 text-xl font-extrabold"><?= rupiah($kpis['avg_clv']) ?></p>
        <p class="mt-0.5 text-[11px] text-plum-400">AOV: <?= rupiah($kpis['aov']) ?> / trx</p>
    </article>

    <article class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <p class="text-[11px] font-bold text-plum-500">5. Skor Rata-rata RFM</p>
        <p class="mt-1.5 text-xl font-extrabold text-momo-600 dark:text-momo-300"><?= number_format((float) $kpis['avg_rfm_score'], 1, ',', '.') ?> / 15</p>
        <p class="mt-0.5 text-[11px] text-plum-400">Gabungan skor R + F + M</p>
    </article>

    <article class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <p class="text-[11px] font-bold text-plum-500">6. Frekuensi Belanja</p>
        <p class="mt-1.5 text-xl font-extrabold"><?= (int) $kpis['completed_transactions'] ?> Transaksi</p>
        <p class="mt-0.5 text-[11px] text-plum-400">Akumulasi selesai</p>
    </article>

    <article class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <p class="text-[11px] font-bold text-plum-500">7. Total Faktur</p>
        <p class="mt-1.5 text-xl font-extrabold"><?= (int) $kpis['total_invoices'] ?> Pesanan</p>
        <p class="mt-0.5 text-[11px] text-plum-400">Online &amp; Kasir POS</p>
    </article>

    <article class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <p class="text-[11px] font-bold text-plum-500">8. Kampanye Aktif</p>
        <p class="mt-1.5 text-xl font-extrabold"><?= (int) $kpis['active_campaigns'] ?> Program</p>
        <p class="mt-0.5 text-[11px] text-plum-400"><a href="<?= site_url('owner/promo') ?>" class="text-momo-600 hover:underline">Kelola voucher</a></p>
    </article>

    <article class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <p class="text-[11px] font-bold text-plum-500">9. Keranjang Tertunda</p>
        <p class="mt-1.5 text-xl font-extrabold text-amber-600"><?= (int) $activeCarts ?> Pelanggan</p>
        <p class="mt-0.5 text-[11px] text-plum-400"><a href="<?= site_url('owner/keranjang') ?>" class="text-momo-600 hover:underline">Pantau keranjang</a></p>
    </article>

    <article class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <p class="text-[11px] font-bold text-plum-500">10. Rating Kepuasan</p>
        <p class="mt-1.5 text-xl font-extrabold text-amber-500"><?= number_format((float) ($ratingToko['avg_rating'] ?? 0), 1, ',', '.') ?> / 5,0</p>
        <p class="mt-0.5 text-[11px] text-plum-400"><?= (int) ($ratingToko['total_ulasan'] ?? 0) ?> ulasan pelanggan</p>
    </article>
</section>

<?= view('shared/executive_indicators_card', ['execIndicators' => $execIndicators ?? [], 'baseRoute' => 'owner']) ?>

<!-- 2 Grafik Utama: Tren Pendapatan vs Target + Distribusi RFM -->
<section class="mb-6 grid gap-6 lg:grid-cols-12">
    <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-7">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-base font-bold">Tren Pendapatan Aktual vs Target Bulanan</h2>
            <a href="<?= site_url('owner/profil') ?>#target" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">Atur Target</a>
        </div>
        <div class="h-64"><canvas id="chartRevenueTrend"></canvas></div>
    </div>

    <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-5">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-base font-bold">Distribusi Segmen Pelanggan (RFM)</h2>
            <a href="<?= site_url('owner/rfm') ?>" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">Detail RFM</a>
        </div>
        <div class="h-64"><canvas id="chartRfmDonut"></canvas></div>
    </div>
</section>

<!-- Grafik Kategori Alat Pancing + Leaderboard Member Setia -->
<section class="mb-6 grid gap-6 lg:grid-cols-12">
    <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-7">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-base font-bold"><i class="bi bi-bar-chart-fill me-1.5 text-momo-600"></i>Penjualan per Kategori Alat Pancing</h2>
            <a href="<?= site_url('owner/produk') ?>" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">Katalog</a>
        </div>
        <div class="h-64"><canvas id="chartKategori"></canvas></div>
    </div>

    <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-5">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-base font-bold"><i class="bi bi-trophy-fill me-1.5 text-amber-500"></i>Leaderboard Pemancing Setia</h2>
            <a href="<?= site_url('owner/pelanggan') ?>" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">Semua Member</a>
        </div>
        <div class="space-y-2.5">
            <?php foreach ($leaderboard as $idx => $lb): ?>
                <a href="<?= site_url('owner/pelanggan/' . $lb['id']) ?>" class="flex items-center justify-between gap-3 rounded-2xl bg-momo-50/70 p-3 text-xs transition hover:bg-momo-100/70 dark:bg-plum-800/50 dark:hover:bg-plum-800">
                    <div class="flex items-center gap-3">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full font-extrabold <?= $idx === 0 ? 'bg-amber-400 text-plum-950' : 'bg-momo-600 text-white' ?>">
                            #<?= $idx + 1 ?>
                        </span>
                        <div>
                            <p class="font-bold text-plum-900 dark:text-white"><?= esc($lb['nama']) ?></p>
                            <p class="text-[11px] text-plum-500"><?= esc($lb['tier']['label']) ?> &middot; <?= esc($lb['segment_label']) ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-extrabold text-momo-600 dark:text-momo-300"><?= (int) $lb['poin'] ?> Poin</p>
                        <p class="text-[11px] text-plum-500"><?= rupiah($lb['monetary']) ?></p>
                    </div>
                </a>
            <?php endforeach ?>
        </div>
    </div>
</section>

<!-- Transaksi Terbaru + Stok Menipis -->
<section class="grid gap-6 lg:grid-cols-12">
    <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-8">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-base font-bold">Aktivitas Transaksi Terbaru</h2>
            <a href="<?= site_url('owner/transaksi') ?>" class="text-xs font-bold text-momo-600 hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="border-b border-momo-100 text-[11px] uppercase text-plum-500 dark:border-plum-800">
                    <tr>
                        <th class="py-2 pr-3">Faktur</th>
                        <th class="py-2 pr-3">Pelanggan</th>
                        <th class="py-2 pr-3">Kanal</th>
                        <th class="py-2 pr-3">Total</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                    <?php foreach ($recent as $ord): $st = status_pesanan_badge($ord['status']); ?>
                        <tr>
                            <td class="py-2.5 pr-3 font-bold"><a href="<?= site_url('owner/transaksi/' . $ord['id']) ?>" class="text-momo-600 hover:underline"><?= esc($ord['kode_invoice'] ?: ('#' . $ord['id'])) ?></a></td>
                            <td class="py-2.5 pr-3"><?= esc($ord['nama_pelanggan'] ?: ($ord['member_nama'] ?? 'Umum')) ?></td>
                            <td class="py-2.5 pr-3 text-xs"><?= ($ord['channel'] ?? 'online') === 'kasir' ? 'Kasir' : 'Online' ?></td>
                            <td class="py-2.5 pr-3 font-bold"><?= rupiah($ord['total']) ?></td>
                            <td class="py-2.5"><span class="rounded-full bg-momo-100 px-2.5 py-0.5 text-[11px] font-bold text-momo-800 dark:bg-plum-800 dark:text-momo-300"><?= esc($st['label']) ?></span></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-4">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-base font-bold text-rose-600 dark:text-rose-400"><i class="bi bi-exclamation-triangle me-1.5"></i>Stok Menipis (<?= (int) $lowStockCount ?>)</h2>
            <a href="<?= site_url('owner/produk') ?>" class="text-xs font-bold text-momo-600 hover:underline">Kelola</a>
        </div>
        <?php if (empty($lowStocks)): ?>
            <p class="text-xs text-plum-500">Semua stok perlengkapan pancing aman.</p>
        <?php else: ?>
            <ul class="space-y-2 text-xs">
                <?php foreach ($lowStocks as $ls): ?>
                    <li class="flex items-center justify-between gap-2 rounded-2xl bg-rose-50/80 p-2.5 dark:bg-rose-950/30">
                        <span class="truncate font-bold"><?= esc($ls['nmproduk']) ?></span>
                        <span class="shrink-0 rounded-full bg-rose-600 px-2.5 py-0.5 font-extrabold text-white"><?= (int) $ls['stok'] ?> pcs</span>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const lineData  = <?= json_encode($lineChart) ?>;
    const donutData = <?= json_encode($donutChart) ?>;
    const catData   = <?= json_encode($catChart) ?>;
    let cTrend = null, cDonut = null, cCat = null;

    function palette() {
        const dark = document.documentElement.classList.contains('dark');
        return {
            text: dark ? '#f3e8f5' : '#2a1f2d',
            muted: dark ? '#a98aae' : '#6a5170',
            grid: dark ? '#3a2a40' : '#f3e8f5',
            surface: dark ? '#2a1f2d' : '#ffffff',
        };
    }

    function drawCharts() {
        if (typeof Chart === 'undefined') return;
        const p = palette();

        const tEl = document.getElementById('chartRevenueTrend');
        if (tEl) {
            if (cTrend) cTrend.destroy();
            cTrend = new Chart(tEl, {
                type: 'line',
                data: {
                    labels: lineData.labels,
                    datasets: [
                        { label: 'Pendapatan Aktual (Rp)', data: lineData.actual, borderColor: '#cc3a70', backgroundColor: 'rgba(204,58,112,0.16)', borderWidth: 3, tension: 0.35, fill: true, pointRadius: 4 },
                        { label: 'Target Bulanan (Rp)', data: lineData.target, borderColor: '#f59e0b', borderDash: [6, 5], borderWidth: 2, tension: 0.25, fill: false, pointRadius: 3 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: p.text } } },
                    scales: {
                        x: { ticks: { color: p.muted }, grid: { color: p.grid } },
                        y: { beginAtZero: true, ticks: { color: p.muted, callback: v => 'Rp ' + Number(v).toLocaleString('id-ID') }, grid: { color: p.grid } }
                    }
                }
            });
        }

        const dEl = document.getElementById('chartRfmDonut');
        if (dEl) {
            if (cDonut) cDonut.destroy();
            cDonut = new Chart(dEl, {
                type: 'doughnut',
                data: {
                    labels: donutData.labels,
                    datasets: [{ data: donutData.values, backgroundColor: donutData.colors, borderWidth: 2, borderColor: p.surface }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '62%',
                    plugins: { legend: { position: 'bottom', labels: { color: p.text, boxWidth: 12, padding: 10 } } }
                }
            });
        }

        const kEl = document.getElementById('chartKategori');
        if (kEl) {
            if (cCat) cCat.destroy();
            cCat = new Chart(kEl, {
                type: 'bar',
                data: {
                    labels: catData.labels,
                    datasets: [{ label: 'Omzet Kategori (Rp)', data: catData.values, backgroundColor: ['#cc3a70', '#ef5f92', '#fb86ad', '#b5325f', '#8c2749', '#6a5170'], borderRadius: 10 }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: p.muted }, grid: { display: false } },
                        y: { beginAtZero: true, ticks: { color: p.muted, callback: v => 'Rp ' + Number(v).toLocaleString('id-ID') }, grid: { color: p.grid } }
                    }
                }
            });
        }
    }

    drawCharts();
    window.addEventListener('themechange', drawCharts);
})();
</script>
<?= $this->endSection() ?>
