<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Ringkasan Metode RFM + Filter 5 Segmen -->
<section class="mb-6 rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-lg font-bold">Segmentasi RFM Dinamis &amp; Gamifikasi PBL</h2>
            <p class="text-xs text-plum-500">Skor Recency (R), Frequency (F), dan Monetary (M) dihitung otomatis dari pesanan berstatus Selesai, dipadukan dengan Poin &amp; Tier Member.</p>
        </div>
        <a href="<?= site_url('owner/profil') ?>#rfm-config" class="rounded-full border border-momo-300 px-4 py-1.5 text-xs font-bold text-momo-700 hover:bg-momo-50 dark:border-plum-700 dark:text-momo-300">
            <i class="bi bi-sliders me-1"></i>Ubah Ambang Batas RFM
        </a>
    </div>

    <div class="flex flex-wrap gap-2">
        <a href="<?= site_url('owner/rfm') ?>" class="rounded-full px-4 py-1.5 text-xs font-bold <?= $segmen === 'all' ? 'bg-momo-600 text-white' : 'border border-momo-200 dark:border-plum-700' ?>">
            Semua Member (<?= (int) $allCount ?>)
        </a>
        <?php foreach ($segments as $k => $meta): ?>
            <a href="<?= site_url('owner/rfm?segmen=' . $k) ?>"
               class="rounded-full px-4 py-1.5 text-xs font-bold <?= $segmen === $k ? 'bg-momo-600 text-white' : 'border border-momo-200 dark:border-plum-700' ?>">
                <?= esc($meta['label']) ?> (<?= esc($meta['range']) ?>)
            </a>
        <?php endforeach ?>
    </div>
</section>

<!-- Tabel Hasil Skoring RFM -->
<section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="border-b border-momo-100 text-[11px] uppercase text-plum-500 dark:border-plum-800">
                <tr>
                    <th class="py-3 pr-3">Member</th>
                    <th class="py-3 pr-3">R (Hari)</th>
                    <th class="py-3 pr-3">F (Order)</th>
                    <th class="py-3 pr-3">M (Belanja)</th>
                    <th class="py-3 pr-3">Skor Total</th>
                    <th class="py-3 pr-3">Segmen &amp; Tier</th>
                    <th class="py-3">Rekomendasi Aksi CRM</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                <?php if (empty($customers)): ?>
                    <tr><td colspan="7" class="py-8 text-center text-plum-500">Tidak ada member pada segmen ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($customers as $c): ?>
                        <tr>
                            <td class="py-3 pr-3">
                                <a href="<?= site_url('owner/pelanggan/' . $c['id']) ?>" class="font-extrabold text-momo-600 hover:underline dark:text-momo-300"><?= esc($c['nama']) ?></a>
                                <p class="text-[11px] text-plum-400"><?= (int) $c['poin'] ?> poin</p>
                            </td>
                            <td class="py-3 pr-3"><strong><?= (int) $c['r_score'] ?></strong> <span class="text-[11px] text-plum-400">(<?= $c['recency_days'] !== null ? $c['recency_days'] . 'h' : '-' ?>)</span></td>
                            <td class="py-3 pr-3"><strong><?= (int) $c['f_score'] ?></strong> <span class="text-[11px] text-plum-400">(<?= (int) $c['frequency'] ?>x)</span></td>
                            <td class="py-3 pr-3"><strong><?= (int) $c['m_score'] ?></strong> <span class="text-[11px] text-plum-400">(<?= rupiah($c['monetary']) ?>)</span></td>
                            <td class="py-3 pr-3 font-extrabold text-momo-600 dark:text-momo-300"><?= (int) $c['total_score'] ?> / 15</td>
                            <td class="py-3 pr-3 text-xs">
                                <span class="rounded-full bg-momo-100 px-2.5 py-0.5 font-bold text-momo-800 dark:bg-plum-800 dark:text-momo-300"><?= esc($c['segment_label']) ?></span>
                                <span class="ms-1 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800"><?= esc($c['tier']['label']) ?></span>
                            </td>
                            <td class="py-3 text-xs text-plum-600 dark:text-plum-300"><?= esc($c['segment_action']) ?></td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
