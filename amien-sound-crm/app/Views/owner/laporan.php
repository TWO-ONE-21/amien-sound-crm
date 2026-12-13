<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Filter Laporan -->
<section class="mb-6 rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <form method="get" action="<?= site_url('owner/laporan') ?>" class="flex flex-wrap items-end gap-3">
        <label class="text-xs font-bold">Dari Tanggal
            <input type="date" name="start_date" value="<?= esc($startDate, 'attr') ?>" class="mt-1 block rounded-2xl border border-momo-200 bg-white px-3.5 py-2 text-xs dark:border-plum-700 dark:bg-plum-800">
        </label>
        <label class="text-xs font-bold">Sampai Tanggal
            <input type="date" name="end_date" value="<?= esc($endDate, 'attr') ?>" class="mt-1 block rounded-2xl border border-momo-200 bg-white px-3.5 py-2 text-xs dark:border-plum-700 dark:bg-plum-800">
        </label>
        <label class="text-xs font-bold">Kanal Penjualan
            <select name="channel" class="mt-1 block rounded-2xl border border-momo-200 bg-white px-3.5 py-2 text-xs font-bold dark:border-plum-700 dark:bg-plum-800">
                <option value="all" <?= $channel === 'all' ? 'selected' : '' ?>>Semua Kanal</option>
                <option value="online" <?= $channel === 'online' ? 'selected' : '' ?>>Online</option>
                <option value="kasir" <?= $channel === 'kasir' ? 'selected' : '' ?>>Kasir POS</option>
            </select>
        </label>
        <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white hover:bg-momo-700">Tampilkan</button>
        <a href="<?= site_url('owner/laporan/cetak?' . http_build_query(['start_date' => $startDate, 'end_date' => $endDate, 'channel' => $channel])) ?>" target="_blank"
           class="rounded-full border border-momo-400 bg-momo-50 px-5 py-2 text-xs font-bold text-momo-700 hover:bg-momo-600 hover:text-white dark:bg-plum-800 dark:text-momo-300">
            <i class="bi bi-printer me-1"></i>Cetak Laporan / PDF
        </a>
    </form>
</section>

<!-- Ringkasan Keuangan Periode -->
<section class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-3xl bg-gradient-to-br from-momo-600 to-momo-700 p-5 text-white">
        <p class="text-xs text-momo-100">Total Omzet Selesai</p>
        <p class="mt-1 text-2xl font-extrabold"><?= rupiah($report['total_revenue']) ?></p>
        <p class="text-[11px] text-momo-100"><?= (int) $report['total_orders'] ?> transaksi selesai</p>
    </div>
    <div class="rounded-3xl border border-momo-200 bg-white p-5 dark:border-plum-800 dark:bg-plum-900">
        <p class="text-xs text-plum-500">Omzet Online vs Kasir</p>
        <p class="mt-1 text-sm font-extrabold text-momo-600 dark:text-momo-300">Online: <?= rupiah($report['online_revenue']) ?></p>
        <p class="text-sm font-extrabold">Kasir POS: <?= rupiah($report['kasir_revenue']) ?></p>
    </div>
    <div class="rounded-3xl border border-momo-200 bg-white p-5 dark:border-plum-800 dark:bg-plum-900">
        <p class="text-xs text-plum-500">Total Diskon Promo</p>
        <p class="mt-1 text-2xl font-extrabold text-emerald-600"><?= rupiah($report['total_discount']) ?></p>
        <p class="text-[11px] text-plum-400">Investasi retensi CRM</p>
    </div>
    <div class="rounded-3xl border border-momo-200 bg-white p-5 dark:border-plum-800 dark:bg-plum-900">
        <p class="text-xs text-plum-500">Target Bulan Akhir Periode</p>
        <p class="mt-1 text-2xl font-extrabold"><?= rupiah($monthTarget) ?></p>
        <p class="text-[11px] text-plum-400">Retensi Member: <?= (int) $kpis['retention_rate'] ?>%</p>
    </div>
</section>

<!-- Tabel Transaksi Periode -->
<section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <h2 class="mb-4 text-base font-bold">Rincian Transaksi Selesai (<?= esc(indo_date($startDate)) ?> – <?= esc(indo_date($endDate)) ?>)</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="border-b border-momo-100 text-[11px] uppercase text-plum-500 dark:border-plum-800">
                <tr>
                    <th class="py-2.5 pr-3">Faktur</th>
                    <th class="py-2.5 pr-3">Tanggal</th>
                    <th class="py-2.5 pr-3">Pelanggan</th>
                    <th class="py-2.5 pr-3">Kanal</th>
                    <th class="py-2.5 pr-3">Bayar</th>
                    <th class="py-2.5 pr-3 text-right">Diskon</th>
                    <th class="py-2.5 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                <?php if (empty($report['orders'])): ?>
                    <tr><td colspan="7" class="py-8 text-center text-plum-500">Belum ada transaksi selesai pada rentang tanggal ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($report['orders'] as $o): ?>
                        <tr>
                            <td class="py-2.5 pr-3 font-bold"><?= esc($o['kode_invoice'] ?: ('#' . $o['id'])) ?></td>
                            <td class="py-2.5 pr-3 text-xs text-plum-500"><?= esc(indo_date($o['created_at'], true)) ?></td>
                            <td class="py-2.5 pr-3"><?= esc($o['nama_pelanggan'] ?: ($o['member_nama'] ?? 'Umum')) ?></td>
                            <td class="py-2.5 pr-3 text-xs"><?= ($o['channel'] ?? 'online') === 'kasir' ? 'Kasir POS' : 'Online' ?></td>
                            <td class="py-2.5 pr-3 text-xs"><?= esc(metode_bayar_label($o['pembayaran'])) ?></td>
                            <td class="py-2.5 pr-3 text-right text-emerald-600"><?= rupiah($o['diskon']) ?></td>
                            <td class="py-2.5 text-right font-extrabold"><?= rupiah($o['total']) ?></td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
