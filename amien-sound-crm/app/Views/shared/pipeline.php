<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$base       = $baseRoute ?? 'admin';
$stagesData = $stages ?? ['prospek' => [], 'negosiasi' => [], 'deal' => [], 'loyal' => []];
$columns    = [
    'prospek'   => ['title' => 'Prospek', 'desc' => 'Pemancing baru daftar atau baru bertanya alat'],
    'negosiasi' => ['title' => 'Negosiasi', 'desc' => 'Sedang tanya spesifikasi joran, reel, atau paket'],
    'deal'      => ['title' => 'Deal', 'desc' => 'Sudah membuat pesanan & transaksi'],
    'loyal'     => ['title' => 'Loyal', 'desc' => 'Pelanggan repeat order & aktif belanja'],
];
?>
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-lg font-bold">Sales Pipeline Pelanggan Amien Sound</h2>
            <p class="text-xs text-plum-500 dark:text-plum-300">Pantau posisi setiap pelanggan dari prospek hingga pelanggan loyal. Tahap otomatis naik saat pesanan diproses &amp; selesai.</p>
        </div>
        <form method="get" class="flex gap-2 text-xs">
            <input type="text" name="q" value="<?= esc($q ?? '') ?>" placeholder="Cari nama pelanggan..."
                   class="rounded-2xl border border-momo-200 bg-white px-3.5 py-2 dark:border-plum-700 dark:bg-plum-900">
            <button type="submit" class="rounded-full bg-momo-600 px-4 py-2 font-bold text-white">Cari</button>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        <?php foreach ($columns as $stageKey => $meta): ?>
            <?php
            $items     = $stagesData[$stageKey] ?? [];
            $stageMeta = pipeline_stage_meta($stageKey);
            ?>
            <div class="flex flex-col rounded-3xl border border-momo-200 bg-white shadow-sm dark:border-plum-800 dark:bg-plum-900">
                <div class="flex items-center justify-between border-b border-momo-100 p-4 dark:border-plum-800">
                    <div>
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-extrabold <?= esc($stageMeta['bg']) ?>"><?= esc($meta['title']) ?></span>
                        <p class="mt-1 text-[11px] text-plum-400"><?= esc($meta['desc']) ?></p>
                    </div>
                    <span class="font-display text-lg font-bold text-plum-900 dark:text-white"><?= count($items) ?></span>
                </div>

                <div class="flex-1 space-y-3 p-3">
                    <?php if (empty($items)): ?>
                        <p class="py-6 text-center text-xs text-plum-400">Belum ada pelanggan di tahap ini.</p>
                    <?php endif; ?>
                    <?php foreach ($items as $c): ?>
                        <?php $katBadge = kategori_pelanggan_badge((string) ($c['kategori_pelanggan'] ?? 'Baru')); ?>
                        <div class="space-y-2 rounded-2xl border border-momo-100 bg-momo-50/40 p-3 text-xs dark:border-plum-800 dark:bg-plum-950/60">
                            <div class="flex items-start justify-between gap-2">
                                <a href="<?= site_url($base . '/pelanggan/' . (int) $c['id']) ?>" class="font-extrabold text-momo-600 hover:underline dark:text-momo-300">
                                    <?= esc($c['nama']) ?>
                                </a>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold <?= esc($katBadge['bg']) ?>"><?= esc($katBadge['label']) ?></span>
                            </div>
                            <p class="text-[11px] text-plum-500"><?= (int) $c['frequency'] ?>x transaksi &middot; <?= rupiah($c['monetary']) ?></p>
                            <?php if (! empty($c['pipeline_notes'])): ?>
                                <p class="text-[11px] italic text-plum-600 dark:text-plum-300">"<?= esc($c['pipeline_notes']) ?>"</p>
                            <?php endif; ?>
                            <form action="<?= site_url($base . '/pipeline/update/' . (int) $c['id']) ?>" method="post" class="flex items-center gap-1.5 pt-1">
                                <?= csrf_field() ?>
                                <select name="pipeline_stage" class="flex-1 rounded-xl border border-momo-200 bg-white px-2 py-1 text-[11px] dark:border-plum-700 dark:bg-plum-800">
                                    <option value="prospek" <?= $stageKey === 'prospek' ? 'selected' : '' ?>>Prospek</option>
                                    <option value="negosiasi" <?= $stageKey === 'negosiasi' ? 'selected' : '' ?>>Negosiasi</option>
                                    <option value="deal" <?= $stageKey === 'deal' ? 'selected' : '' ?>>Deal</option>
                                    <option value="loyal" <?= $stageKey === 'loyal' ? 'selected' : '' ?>>Loyal</option>
                                </select>
                                <button type="submit" class="rounded-full bg-momo-600 px-3 py-1 text-[11px] font-bold text-white">Pindah</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>
