<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <div>
        <p class="text-xs font-bold text-plum-500">Rata-rata Kepuasan Toko</p>
        <p class="text-3xl font-extrabold text-momo-600 dark:text-momo-400">
            <?= number_format((float) ($ratingToko['avg_rating'] ?? 0), 1, ',', '.') ?> / 5,0
            <span class="ms-2 text-sm font-normal text-plum-500">(<?= (int) ($ratingToko['total_ulasan'] ?? 0) ?> ulasan)</span>
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= site_url($baseRoute . '/ulasan') ?>" class="rounded-full px-3.5 py-1.5 text-xs font-bold <?= ($bintang === null && ! $belumDibalas) ? 'bg-momo-600 text-white' : 'border border-momo-200 dark:border-plum-700' ?>">Semua</a>
        <a href="<?= site_url($baseRoute . '/ulasan?belum_dibalas=1') ?>" class="rounded-full px-3.5 py-1.5 text-xs font-bold <?= $belumDibalas ? 'bg-amber-500 text-white' : 'border border-amber-300 text-amber-700' ?>">Belum Dibalas</a>
        <?php for ($s = 5; $s >= 1; $s--): ?>
            <a href="<?= site_url($baseRoute . '/ulasan?bintang=' . $s) ?>" class="rounded-full px-3 py-1.5 text-xs font-bold <?= $bintang === $s ? 'bg-momo-600 text-white' : 'border border-momo-200 dark:border-plum-700' ?>"><?= $s ?>★</a>
        <?php endfor ?>
    </div>
</section>

<div class="space-y-4">
    <?php if (empty($reviews)): ?>
        <div class="rounded-3xl border border-momo-200 bg-white p-10 text-center text-sm text-plum-500 dark:border-plum-800 dark:bg-plum-900">Belum ada ulasan sesuai filter.</div>
    <?php else: ?>
        <?php foreach ($reviews as $rv): ?>
            <article class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <a href="<?= site_url($baseRoute . '/pelanggan/' . $rv['member_id']) ?>" class="font-bold text-momo-700 hover:underline dark:text-momo-300"><?= esc($rv['nama_member'] ?: 'Pelanggan') ?></a>
                        <span class="ms-2 text-xs text-plum-400">
                            <a href="<?= site_url($baseRoute . '/transaksi/' . $rv['pesanan_id']) ?>" class="hover:underline"><?= esc($rv['kode_invoice'] ?: ('#' . $rv['pesanan_id'])) ?></a>
                            &middot; <?= esc($rv['ringkas_item'] ?? '') ?>
                        </span>
                    </div>
                    <div class="text-right">
                        <span class="text-sm text-amber-500"><?= str_repeat('★', (int) $rv['rating']) . str_repeat('☆', 5 - (int) $rv['rating']) ?></span>
                        <p class="text-[11px] text-plum-400"><?= esc(indo_date($rv['created_at'], true)) ?></p>
                    </div>
                </div>

                <p class="mt-2 text-sm"><?= esc($rv['ulasan'] ?: '-') ?></p>

                <?php if (! empty($rv['balasan_admin'])): ?>
                    <div class="mt-3 rounded-2xl border-l-4 border-momo-500 bg-momo-50/70 p-3 text-xs dark:bg-plum-800/60">
                        <p class="font-bold text-momo-700 dark:text-momo-300">Balasan <?= esc(ucfirst((string) $rv['role_pembalas'])) ?> (<?= esc($rv['nama_pembalas'] ?: 'Staff') ?>):</p>
                        <p class="mt-0.5"><?= esc($rv['balasan_admin']) ?></p>
                    </div>
                <?php endif ?>

                <form action="<?= site_url($baseRoute . '/ulasan/balas/' . $rv['id']) ?>" method="post" class="mt-3 flex flex-wrap gap-2">
                    <?= csrf_field() ?>
                    <input type="text" name="balasan_admin" required value="<?= esc($rv['balasan_admin'] ?? '', 'attr') ?>" placeholder="Tulis balasan untuk pelanggan..."
                           class="flex-1 rounded-full border border-momo-200 bg-momo-50/40 px-4 py-2 text-xs focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800">
                    <button type="submit" class="rounded-full bg-momo-600 px-4 py-2 text-xs font-bold text-white hover:bg-momo-700">
                        <?= ! empty($rv['balasan_admin']) ? 'Perbarui Balasan' : 'Kirim Balasan' ?>
                    </button>
                </form>
            </article>
        <?php endforeach ?>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
