<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
    $stok    = (int) $produk['stok'];
    $minStok = (int) ($produk['min_stok'] ?? 5);
    $imgUrl  = produk_img_url($produk['gambar'] ?? null);
?>
<section class="mx-auto max-w-6xl px-4 py-10">
    <a href="<?= site_url('/') ?>#katalog" class="inline-flex items-center gap-1.5 text-sm font-bold text-momo-600 hover:underline dark:text-momo-300">
        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
    </a>

    <div class="mt-5 grid gap-8 rounded-[2rem] border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900 md:grid-cols-12 md:p-8">
        <div class="md:col-span-5">
            <button type="button" @click="$store.lightbox.show('<?= esc($imgUrl, 'js') ?>', '<?= esc($produk['nmproduk'], 'js') ?>')"
                    class="group relative block w-full overflow-hidden rounded-3xl border border-momo-200 bg-momo-50 dark:border-plum-700 dark:bg-plum-800">
                <img src="<?= esc($imgUrl, 'attr') ?>" alt="<?= esc($produk['nmproduk'], 'attr') ?>" class="h-80 w-full object-cover transition duration-300 group-hover:scale-105">
                <span class="absolute bottom-3 right-3 rounded-full bg-plum-900/75 px-3 py-1 text-xs font-semibold text-white">
                    <i class="bi bi-zoom-in me-1"></i>Perbesar
                </span>
            </button>
        </div>

        <div class="flex flex-col md:col-span-7">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-momo-100 px-3 py-1 text-xs font-bold text-momo-700 dark:bg-plum-800 dark:text-momo-300"><?= esc($produk['kategori']) ?></span>
                <span class="rounded-full bg-momo-600 px-3 py-1 text-xs font-bold text-white"><i class="bi bi-tag-fill me-1"></i>Rekomendasi: <?= esc($produk['rekomendasi_label'] ?: 'Harian') ?></span>
                <span class="text-xs font-semibold text-plum-400">Kode: <?= esc($produk['kdproduk']) ?></span>
            </div>

            <h1 class="mt-3 text-3xl font-bold text-plum-900 dark:text-white"><?= esc($produk['nmproduk']) ?></h1>

            <div class="mt-2 flex flex-wrap items-center gap-4 text-sm">
                <?php if ($ratingStat): ?>
                    <span class="font-bold text-amber-500">
                        <i class="bi bi-star-fill me-1"></i><?= number_format((float) $ratingStat['avg_rating'], 1, ',', '.') ?> / 5,0
                        <span class="font-normal text-plum-500">(<?= (int) $ratingStat['review_count'] ?> ulasan)</span>
                    </span>
                <?php else: ?>
                    <span class="text-xs text-plum-500">Belum ada ulasan untuk produk ini</span>
                <?php endif ?>
                <span class="rounded-full px-3 py-0.5 text-xs font-bold <?= $stok <= 0 ? 'bg-rose-100 text-rose-700' : ($stok <= $minStok ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700') ?>">
                    <?= $stok <= 0 ? 'Stok Habis' : ($stok <= $minStok ? 'Stok Terbatas (' . $stok . ' pcs)' : 'Stok Tersedia: ' . $stok . ' pcs') ?>
                </span>
            </div>

            <p class="mt-4 text-3xl font-extrabold text-momo-600 dark:text-momo-400"><?= rupiah($produk['harga']) ?></p>

            <dl class="mt-5 grid grid-cols-3 gap-y-2 rounded-2xl bg-momo-50/80 p-4 text-sm dark:bg-plum-800/60">
                <dt class="font-semibold text-plum-500 dark:text-plum-400">Spesifikasi</dt>
                <dd class="col-span-2 font-semibold"><?= esc($produk['spesifikasi'] ?: ($produk['ukuran'] . ' / ' . $produk['warna'])) ?></dd>
                <dt class="font-semibold text-plum-500 dark:text-plum-400">Rekomendasi</dt>
                <dd class="col-span-2 font-semibold"><?= esc($produk['rekomendasi_label'] ?: 'Harian') ?></dd>
                <dt class="font-semibold text-plum-500 dark:text-plum-400">Estimasi Poin</dt>
                <dd class="col-span-2 font-semibold text-momo-600 dark:text-momo-300">+<?= intdiv((int) $produk['harga'], 10000) ?> poin / pcs saat pesanan selesai</dd>
            </dl>

            <p class="mt-4 text-sm leading-relaxed text-plum-600 dark:text-plum-300"><?= nl2br(esc($produk['deskripsi'] ?? '')) ?></p>

            <?php if ($stok > 0): ?>
                <form action="<?= site_url('keranjang/tambah/' . $produk['id']) ?>" method="post" class="mt-6 flex flex-wrap items-center gap-3" data-ajax-cart>
                    <?= csrf_field() ?>
                    <div class="flex items-center overflow-hidden rounded-full border border-momo-300 bg-white dark:border-plum-700 dark:bg-plum-800">
                        <button type="button" onclick="const el=this.nextElementSibling; el.value=Math.max(1, (+el.value||1)-1)" class="px-3.5 py-2.5 text-sm font-bold hover:bg-momo-100 dark:hover:bg-plum-700">-</button>
                        <input type="number" name="qty" value="1" min="1" max="<?= $stok ?>" aria-label="Jumlah" class="w-14 bg-transparent text-center text-sm font-bold focus:outline-none">
                        <button type="button" onclick="const el=this.previousElementSibling; el.value=Math.min(<?= $stok ?>, (+el.value||1)+1)" class="px-3.5 py-2.5 text-sm font-bold hover:bg-momo-100 dark:hover:bg-plum-700">+</button>
                    </div>
                    <button type="submit" class="flex-1 rounded-full bg-momo-600 px-6 py-3 text-sm font-bold text-white shadow-md shadow-momo-200 hover:bg-momo-700 dark:shadow-none">
                        <i class="bi bi-bag-plus-fill me-1.5"></i>Masukkan ke Keranjang
                    </button>
                </form>
            <?php else: ?>
                <p class="mt-6 rounded-2xl bg-rose-50 px-4 py-3 text-sm font-bold text-rose-700 dark:bg-rose-950/50 dark:text-rose-300">
                    Stok produk ini sedang habis.
                </p>
            <?php endif ?>
        </div>
    </div>

    <!-- Ulasan Pembeli untuk Produk Ini -->
    <div class="mt-10 rounded-[2rem] border border-momo-200 bg-white p-6 dark:border-plum-800 dark:bg-plum-900">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold"><i class="bi bi-chat-square-quote me-2 text-momo-600"></i>Ulasan Pembeli</h2>
            <a href="<?= site_url('ulasan') ?>" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">Semua Ulasan Toko</a>
        </div>
        <?php if (empty($ulasanList)): ?>
            <p class="text-sm text-plum-500">Belum ada ulasan pembeli untuk produk ini.</p>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($ulasanList as $u): ?>
                    <div class="rounded-2xl border border-momo-100 bg-momo-50/50 p-4 dark:border-plum-800 dark:bg-plum-800/40">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-bold"><?= esc($u['nama_member'] ?: 'Pelanggan') ?></span>
                                <span class="ms-2 text-xs text-amber-500"><?= str_repeat('★', (int) $u['rating']) . str_repeat('☆', 5 - (int) $u['rating']) ?></span>
                            </div>
                            <span class="text-xs text-plum-400"><?= esc(indo_date($u['created_at'], true)) ?></span>
                        </div>
                        <?php if (! empty($u['ulasan'])): ?>
                            <p class="mt-2 text-sm text-plum-700 dark:text-plum-200"><?= esc($u['ulasan']) ?></p>
                        <?php endif ?>
                        <?php if (! empty($u['balasan_admin'])): ?>
                            <div class="mt-3 rounded-xl border-l-4 border-momo-500 bg-white px-3 py-2 text-xs dark:bg-plum-900">
                                <p class="font-bold text-momo-600 dark:text-momo-300">Balasan <?= esc(ucfirst((string) ($u['role_pembalas'] ?: 'Toko'))) ?>:</p>
                                <p class="mt-0.5 text-plum-600 dark:text-plum-300"><?= esc($u['balasan_admin']) ?></p>
                            </div>
                        <?php endif ?>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>

    <!-- Produk Serupa -->
    <?php if (! empty($terkait)): ?>
        <div class="mt-10">
            <h2 class="mb-4 text-xl font-bold">Produk Sejenis</h2>
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <?php foreach ($terkait as $t): ?>
                    <a href="<?= site_url('detail-produk/' . $t['id']) ?>" class="group overflow-hidden rounded-3xl border border-momo-200 bg-white transition hover:-translate-y-1 dark:border-plum-800 dark:bg-plum-900">
                        <img src="<?= esc(produk_img_url($t['gambar'] ?? null), 'attr') ?>" alt="<?= esc($t['nmproduk'], 'attr') ?>" class="h-36 w-full object-cover">
                        <div class="p-3.5">
                            <p class="truncate text-sm font-bold group-hover:text-momo-600"><?= esc($t['nmproduk']) ?></p>
                            <p class="mt-1 text-sm font-extrabold text-momo-600 dark:text-momo-400"><?= rupiah($t['harga']) ?></p>
                        </div>
                    </a>
                <?php endforeach ?>
            </div>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
