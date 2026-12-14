<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<section class="mx-auto max-w-6xl px-4 py-10">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-widest text-momo-600 dark:text-momo-300">Program Loyalitas &amp; Kampanye CRM</span>
            <h1 class="mt-1 text-3xl font-bold text-plum-900 dark:text-white">Voucher &amp; Promo Tersedia</h1>
            <p class="mt-1 text-sm text-plum-500 dark:text-plum-300">Gunakan kode voucher saat checkout untuk potongan harga spesial.</p>
        </div>
        <?php if (! empty($member)): ?>
            <?php $katPel = (string) ($member['kategori_pelanggan'] ?? 'Baru'); ?>
            <div class="rounded-2xl border border-momo-200 bg-white px-4 py-2.5 text-sm shadow-sm dark:border-plum-700 dark:bg-plum-900">
                <span class="text-xs text-plum-500">Status Anda:</span>
                <strong class="ms-1 text-momo-600 dark:text-momo-300"><?= esc($katPel) ?></strong>
                <?php if ($rfm): ?>
                    <span class="mx-1.5 text-plum-300">|</span>
                    <span class="text-xs font-bold"><?= esc($rfm['segment_label']) ?> &middot; Tier <?= esc($rfm['tier']['label']) ?></span>
                <?php endif ?>
            </div>
        <?php elseif ($rfm): ?>
            <div class="rounded-2xl border border-momo-200 bg-white px-4 py-2.5 text-sm shadow-sm dark:border-plum-700 dark:bg-plum-900">
                <span class="text-xs text-plum-500">Segmen RFM Anda:</span>
                <strong class="ms-1 text-momo-600 dark:text-momo-300"><?= esc($rfm['segment_label']) ?></strong>
                <span class="mx-1.5 text-plum-300">|</span>
                <span class="text-xs font-bold">Tier <?= esc($rfm['tier']['label']) ?></span>
            </div>
        <?php endif ?>
    </div>

    <!-- Promo Khusus Yang Bisa Diklaim Sekarang -->
    <div class="mb-10">
        <h2 class="mb-4 text-xl font-bold text-plum-900 dark:text-white">
            <i class="bi bi-gift-fill me-2 text-momo-600"></i><?= $rfm ? 'Voucher Khusus Untuk Anda' : 'Voucher Untuk Pembeli Baru &amp; Umum' ?>
        </h2>
        <?php if (empty($eligiblePromo)): ?>
            <p class="rounded-3xl border border-momo-200 bg-white p-6 text-sm text-plum-500 dark:border-plum-800 dark:bg-plum-900">Belum ada voucher aktif saat ini.</p>
        <?php else: ?>
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($eligiblePromo as $pr): ?>
                    <article class="flex flex-col justify-between rounded-3xl border-2 border-momo-300 bg-gradient-to-br from-white to-momo-50 p-5 shadow-md shadow-momo-100 dark:border-momo-700/60 dark:from-plum-900 dark:to-plum-800 dark:shadow-none">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-momo-600 px-3 py-1 text-xs font-extrabold tracking-wide text-white"><?= esc($pr['kode']) ?></span>
                                <span class="rounded-full bg-momo-100 px-2.5 py-0.5 text-[11px] font-bold text-momo-700 dark:bg-plum-700 dark:text-momo-200">
                                    <?= esc($segmentLabels[$pr['target_segment']] ?? $pr['target_segment']) ?>
                                </span>
                            </div>
                            <h3 class="mt-3 text-lg font-bold text-plum-900 dark:text-white"><?= esc($pr['judul'] ?: $pr['kode']) ?></h3>
                            <p class="mt-1 text-xs leading-relaxed text-plum-500 dark:text-plum-300"><?= esc($pr['deskripsi'] ?: 'Berlaku pada pemesanan online maupun kasir.') ?></p>
                        </div>
                        <div class="mt-4 border-t border-dashed border-momo-200 pt-3 dark:border-plum-700">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-momo-600 dark:text-momo-300">
                                    <?= $pr['jenis'] === 'persen' ? 'Diskon ' . (int) $pr['nilai'] . '%' . ((int) $pr['maks_diskon'] > 0 ? ' (maks ' . rupiah($pr['maks_diskon']) . ')' : '') : 'Potongan ' . rupiah($pr['nilai']) ?>
                                </span>
                                <span class="text-plum-500">Min. <?= rupiah($pr['min_belanja']) ?></span>
                            </div>
                            <button type="button" onclick="salinTeks('<?= esc($pr['kode'], 'js') ?>', 'Kode voucher disalin')"
                                    class="mt-3 w-full rounded-full bg-momo-600 py-2 text-xs font-bold text-white hover:bg-momo-700">
                                <i class="bi bi-clipboard-check me-1"></i>Salin Kode <?= esc($pr['kode']) ?>
                            </button>
                        </div>
                    </article>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>

    <!-- Semua Program Promo CRM -->
    <div class="rounded-[2rem] border border-momo-200 bg-white p-6 dark:border-plum-800 dark:bg-plum-900">
        <h2 class="mb-4 text-lg font-bold"><i class="bi bi-megaphone me-2 text-momo-600"></i>Seluruh Program Promo Aktif</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-momo-100 text-xs uppercase text-plum-500 dark:border-plum-800">
                    <tr>
                        <th class="py-3 pr-4">Kode</th>
                        <th class="py-3 pr-4">Program</th>
                        <th class="py-3 pr-4">Benefit</th>
                        <th class="py-3 pr-4">Min. Belanja</th>
                        <th class="py-3 pr-4">Target Segmen</th>
                        <th class="py-3">Masa Berlaku</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                    <?php foreach ($semuaPromo as $pr): ?>
                        <tr>
                            <td class="py-3 pr-4 font-extrabold text-momo-600 dark:text-momo-300"><?= esc($pr['kode']) ?></td>
                            <td class="py-3 pr-4 font-semibold"><?= esc($pr['judul'] ?: $pr['kode']) ?></td>
                            <td class="py-3 pr-4"><?= $pr['jenis'] === 'persen' ? (int) $pr['nilai'] . '%' : rupiah($pr['nilai']) ?></td>
                            <td class="py-3 pr-4"><?= rupiah($pr['min_belanja']) ?></td>
                            <td class="py-3 pr-4"><span class="rounded-full bg-momo-100 px-2.5 py-0.5 text-xs font-bold text-momo-700 dark:bg-plum-800 dark:text-momo-300"><?= esc($segmentLabels[$pr['target_segment']] ?? $pr['target_segment']) ?></span></td>
                            <td class="py-3 text-xs text-plum-500"><?= $pr['sampai_tanggal'] ? 's.d. ' . esc(indo_date($pr['sampai_tanggal'])) : 'Tanpa batas' ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
