<?php
    $ind       = $execIndicators ?? [];
    $newMonth  = (int) ($ind['new_members_month'] ?? 0);
    $dormCnt   = (int) ($ind['dormant_count'] ?? 0);
    $topActive = $ind['top_active'] ?? [];
    $topProd   = $ind['top_products'] ?? [];
    $dormants  = $ind['dormant_customers'] ?? [];
    $base      = $baseRoute ?? 'owner';
?>
<section class="mb-6 rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-base font-bold text-plum-900 dark:text-white"><i class="bi bi-bar-chart-steps me-1.5 text-momo-600"></i>4 Indikator Utama Performa Pelanggan &amp; Produk</h2>
            <p class="text-[11px] text-plum-500">Ringkasan akuisisi member bulan ini, pelanggan teraktif, produk terlaris, dan pelanggan pasif &ge; 30 hari.</p>
        </div>
        <a href="<?= site_url($base . '/pelanggan') ?>" class="rounded-full bg-momo-50 px-3.5 py-1.5 text-xs font-bold text-momo-700 hover:bg-momo-100 dark:bg-plum-800 dark:text-momo-300">Kelola Pelanggan &rarr;</a>
    </div>

    <!-- Ringkasan Angka 4 Indikator -->
    <div class="mb-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/50 dark:bg-emerald-950/30">
            <p class="text-[11px] font-bold text-emerald-700 dark:text-emerald-300">1. Member Baru Bulan Ini</p>
            <p class="mt-1 text-2xl font-extrabold text-emerald-800 dark:text-emerald-200">+<?= $newMonth ?> Member</p>
            <p class="text-[11px] text-emerald-700/80 dark:text-emerald-300/80">Akuisisi sejak awal <?= date('M Y') ?></p>
        </div>
        <div class="rounded-2xl border border-momo-200 bg-momo-50/70 p-4 dark:border-plum-700 dark:bg-plum-800/50">
            <p class="text-[11px] font-bold text-momo-700 dark:text-momo-300">2. Pelanggan Paling Aktif</p>
            <p class="mt-1 truncate text-lg font-extrabold text-plum-900 dark:text-white"><?= esc($topActive[0]['nama'] ?? 'Belum ada') ?></p>
            <p class="text-[11px] text-plum-500"><?= ! empty($topActive[0]) ? ((int) $topActive[0]['jumlah_trx'] . 'x transaksi &middot; ' . rupiah((int) $topActive[0]['total_belanja'])) : 'Menunggu transaksi selesai' ?></p>
        </div>
        <div class="rounded-2xl border border-sky-200 bg-sky-50/70 p-4 dark:border-sky-900/50 dark:bg-sky-950/30">
            <p class="text-[11px] font-bold text-sky-700 dark:text-sky-300">3. Produk Paling Laku</p>
            <p class="mt-1 truncate text-lg font-extrabold text-plum-900 dark:text-white"><?= esc($topProd[0]['nama_produk'] ?? 'Belum ada') ?></p>
            <p class="text-[11px] text-plum-500"><?= ! empty($topProd[0]) ? ('Terjual ' . (int) $topProd[0]['total_qty'] . ' pcs &middot; ' . rupiah((int) $topProd[0]['total_omzet'])) : 'Belum ada item terjual' ?></p>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50/80 p-4 dark:border-amber-900/50 dark:bg-amber-950/30">
            <p class="text-[11px] font-bold text-amber-800 dark:text-amber-300">4. Tidak Belanja &ge; 30 Hari</p>
            <p class="mt-1 text-2xl font-extrabold text-amber-700 dark:text-amber-300"><?= $dormCnt ?> Pelanggan</p>
            <p class="text-[11px] text-amber-700/80 dark:text-amber-300/80">Target kampanye promo win-back</p>
        </div>
    </div>

    <!-- Detail 3 Tabel Ringkas -->
    <div class="grid gap-4 lg:grid-cols-3">
        <div class="rounded-2xl border border-momo-100 p-4 dark:border-plum-800">
            <h3 class="mb-2.5 text-xs font-extrabold uppercase tracking-wider text-momo-700 dark:text-momo-300"><i class="bi bi-trophy-fill me-1"></i>Top 5 Pelanggan Aktif</h3>
            <?php if (empty($topActive)): ?>
                <p class="text-xs text-plum-400">Belum ada data transaksi member.</p>
            <?php else: ?>
                <ul class="space-y-2 text-xs">
                    <?php foreach ($topActive as $i => $ta): ?>
                        <li class="flex items-center justify-between gap-2 rounded-xl bg-momo-50/60 px-3 py-2 dark:bg-plum-800/40">
                            <div class="min-w-0">
                                <a href="<?= site_url($base . '/pelanggan/' . $ta['id']) ?>" class="block truncate font-bold hover:text-momo-600"><?= ($i + 1) . '. ' . esc($ta['nama']) ?></a>
                                <span class="text-[10px] text-plum-500"><?= esc($ta['kategori_pelanggan'] ?? 'Baru') ?> &middot; <?= (int) $ta['jumlah_trx'] ?>x order</span>
                            </div>
                            <span class="shrink-0 font-extrabold text-momo-700 dark:text-momo-300"><?= rupiah((int) $ta['total_belanja']) ?></span>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
        </div>

        <div class="rounded-2xl border border-momo-100 p-4 dark:border-plum-800">
            <h3 class="mb-2.5 text-xs font-extrabold uppercase tracking-wider text-sky-700 dark:text-sky-300"><i class="bi bi-fire me-1"></i>Top 5 Produk Paling Laku</h3>
            <?php if (empty($topProd)): ?>
                <p class="text-xs text-plum-400">Belum ada produk terjual selesai.</p>
            <?php else: ?>
                <ul class="space-y-2 text-xs">
                    <?php foreach ($topProd as $i => $tp): ?>
                        <li class="flex items-center justify-between gap-2 rounded-xl bg-sky-50/60 px-3 py-2 dark:bg-plum-800/40">
                            <div class="min-w-0">
                                <p class="truncate font-bold"><?= ($i + 1) . '. ' . esc($tp['nama_produk']) ?></p>
                                <span class="text-[10px] text-plum-500"><?= esc($tp['kategori'] ?? 'Perlengkapan') ?></span>
                            </div>
                            <span class="shrink-0 rounded-full bg-sky-600 px-2.5 py-0.5 text-[11px] font-extrabold text-white"><?= (int) $tp['total_qty'] ?> pcs</span>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
        </div>

        <div class="rounded-2xl border border-momo-100 p-4 dark:border-plum-800">
            <h3 class="mb-2.5 text-xs font-extrabold uppercase tracking-wider text-amber-700 dark:text-amber-300"><i class="bi bi-clock-history me-1"></i>Perlu Follow-Up (&ge; 30 Hari Pasif)</h3>
            <?php if (empty($dormants)): ?>
                <p class="text-xs text-emerald-600">Semua pelanggan aktif berbelanja dalam 30 hari terakhir.</p>
            <?php else: ?>
                <ul class="space-y-2 text-xs">
                    <?php foreach ($dormants as $dm): ?>
                        <li class="flex items-center justify-between gap-2 rounded-xl bg-amber-50/70 px-3 py-2 dark:bg-amber-950/30">
                            <div class="min-w-0">
                                <a href="<?= site_url($base . '/pelanggan/' . $dm['id']) ?>" class="block truncate font-bold hover:text-momo-600"><?= esc($dm['nama']) ?></a>
                                <span class="text-[10px] text-plum-500"><?= esc($dm['no_hp'] ?: ($dm['email'] ?? '-')) ?></span>
                            </div>
                            <span class="shrink-0 rounded-full bg-amber-600 px-2.5 py-0.5 text-[11px] font-extrabold text-white"><?= (int) $dm['hari_pasif'] ?> hari</span>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
        </div>
    </div>
</section>
