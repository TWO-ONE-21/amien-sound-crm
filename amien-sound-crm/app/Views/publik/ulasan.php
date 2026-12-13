<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
    $avg   = (float) ($ratingToko['avg_rating'] ?? 0);
    $total = (int) ($ratingToko['total_ulasan'] ?? 0);
    $brk   = $ratingToko['breakdown'] ?? [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
?>
<section class="mx-auto max-w-5xl px-4 py-10">
    <div class="mb-8">
        <span class="text-xs font-extrabold uppercase tracking-widest text-momo-600 dark:text-momo-300">Kepuasan Pelanggan</span>
        <h1 class="mt-1 text-3xl font-bold text-plum-900 dark:text-white">Rating &amp; Ulasan <?= esc($namaToko) ?></h1>
    </div>

    <!-- Ringkasan Rating -->
    <div class="mb-8 grid gap-6 rounded-[2rem] border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900 md:grid-cols-12">
        <div class="flex flex-col items-center justify-center border-b border-momo-100 pb-4 text-center dark:border-plum-800 md:col-span-4 md:border-b-0 md:border-r md:pb-0">
            <p class="text-5xl font-extrabold text-momo-600 dark:text-momo-400"><?= number_format($avg, 1, ',', '.') ?></p>
            <p class="mt-1 text-lg text-amber-500"><?= str_repeat('★', (int) round($avg)) . str_repeat('☆', 5 - (int) round($avg)) ?></p>
            <p class="mt-1 text-xs font-semibold text-plum-500">Berdasarkan <?= $total ?> ulasan transaksi selesai</p>
        </div>
        <div class="space-y-2 md:col-span-8">
            <?php for ($s = 5; $s >= 1; $s--):
                $cnt = (int) ($brk[$s] ?? 0);
                $pct = $total > 0 ? round(($cnt / $total) * 100) : 0;
            ?>
                <a href="<?= site_url('ulasan?bintang=' . $s) ?>" class="flex items-center gap-3 text-xs font-semibold hover:text-momo-600">
                    <span class="w-12 text-amber-500"><?= $s ?> ★</span>
                    <div class="h-2.5 flex-1 overflow-hidden rounded-full bg-momo-100 dark:bg-plum-800">
                        <div class="h-full rounded-full bg-momo-500" style="width: <?= $pct ?>%"></div>
                    </div>
                    <span class="w-10 text-right text-plum-500"><?= $cnt ?></span>
                </a>
            <?php endfor ?>
        </div>
    </div>

    <!-- Filter Bintang -->
    <div class="mb-6 flex flex-wrap gap-2">
        <a href="<?= site_url('ulasan') ?>" class="rounded-full px-4 py-1.5 text-xs font-bold <?= $bintang === null ? 'bg-momo-600 text-white' : 'border border-momo-200 bg-white dark:border-plum-700 dark:bg-plum-900' ?>">Semua</a>
        <?php for ($s = 5; $s >= 1; $s--): ?>
            <a href="<?= site_url('ulasan?bintang=' . $s) ?>" class="rounded-full px-4 py-1.5 text-xs font-bold <?= $bintang === $s ? 'bg-momo-600 text-white' : 'border border-momo-200 bg-white dark:border-plum-700 dark:bg-plum-900' ?>"><?= $s ?> Bintang</a>
        <?php endfor ?>
    </div>

    <?php if (empty($ulasanList)): ?>
        <div class="rounded-3xl border border-momo-200 bg-white p-10 text-center text-sm text-plum-500 dark:border-plum-800 dark:bg-plum-900">
            Belum ada ulasan pada filter ini.
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($ulasanList as $u): ?>
                <article class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <p class="font-bold text-plum-900 dark:text-white"><?= esc($u['nama_member'] ?: 'Pelanggan') ?></p>
                            <p class="text-xs text-plum-500">
                                <?= esc($u['kode_invoice'] ?: ('Pesanan #' . $u['pesanan_id'])) ?>
                                <?php if (! empty($u['ringkas_item'])): ?> &middot; <?= esc($u['ringkas_item']) ?><?php endif ?>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-amber-500"><?= str_repeat('★', (int) $u['rating']) . str_repeat('☆', 5 - (int) $u['rating']) ?></p>
                            <p class="text-[11px] text-plum-400"><?= esc(indo_date($u['created_at'], true)) ?></p>
                        </div>
                    </div>
                    <?php if (! empty($u['ulasan'])): ?>
                        <p class="mt-3 text-sm leading-relaxed text-plum-700 dark:text-plum-200"><?= esc($u['ulasan']) ?></p>
                    <?php endif ?>
                    <?php if (! empty($u['balasan_admin'])): ?>
                        <div class="mt-4 rounded-2xl border-l-4 border-momo-500 bg-momo-50/70 p-3.5 text-xs dark:bg-plum-800/60">
                            <p class="font-bold text-momo-700 dark:text-momo-300">
                                <i class="bi bi-reply-fill me-1"></i>Balasan <?= esc(ucfirst((string) ($u['role_pembalas'] ?: 'Admin'))) ?>
                                <?php if (! empty($u['nama_pembalas'])): ?>(<?= esc($u['nama_pembalas']) ?>)<?php endif ?>
                            </p>
                            <p class="mt-1 text-plum-700 dark:text-plum-200"><?= esc($u['balasan_admin']) ?></p>
                        </div>
                    <?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
