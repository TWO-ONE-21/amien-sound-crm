<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php if (! empty($member)): ?>
    <?php
    $katPel  = (string) ($member['kategori_pelanggan'] ?? 'Baru');
    $katMeta = match ($katPel) {
        'VIP'   => ['badge' => 'Pelanggan VIP Amien Sound', 'cls' => 'bg-amber-400 text-plum-950', 'desc' => 'Nikmati prioritas stok joran & racikan essen galatama terbaru, voucher eksklusif Champions, serta dukungan CS prioritas.'],
        'Loyal' => ['badge' => 'Pelanggan Loyal Amien Sound', 'cls' => 'bg-momo-600 text-white', 'desc' => 'Terima kasih rutin berbelanja! Cek promo khusus pelanggan loyal & kumpulkan poin untuk tukar potongan harga.'],
        default => ['badge' => 'Pelanggan Baru Amien Sound', 'cls' => 'bg-sky-500 text-white', 'desc' => 'Selamat datang pemancing baru! Manfaatkan voucher perdana untuk melengkapi perlengkapan mancing Anda.'],
    };
    ?>
    <section class="border-b border-momo-200 bg-white/95 dark:border-plum-800 dark:bg-plum-900/90">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3.5">
            <div class="space-y-0.5 text-xs">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full px-3 py-0.5 font-extrabold <?= esc($katMeta['cls']) ?>"><?= esc($katMeta['badge']) ?></span>
                    <span class="font-bold text-plum-500 dark:text-plum-300">Poin Anda: <?= (int) ($member['poin'] ?? 0) ?> pts</span>
                </div>
                <p class="pt-0.5 font-bold text-plum-900 dark:text-white">Halo, <?= esc($member['nama']) ?>! <span class="font-normal text-plum-600 dark:text-plum-300"><?= esc($katMeta['desc']) ?></span></p>
            </div>
            <div class="flex gap-2 text-xs">
                <a href="<?= site_url('promo') ?>" class="rounded-full bg-momo-600 px-4 py-1.5 font-bold text-white">Promo Saya</a>
                <a href="<?= site_url('komplain') ?>" class="rounded-full border border-momo-300 px-4 py-1.5 font-bold text-momo-700 dark:border-plum-700 dark:text-momo-300">Komplain &amp; Bantuan</a>
            </div>
        </div>
    </section>
<?php endif ?>

<!-- Hero -->
<section class="relative overflow-hidden bg-gradient-to-br from-momo-100 via-momo-50 to-plum-100 dark:from-plum-900 dark:via-plum-950 dark:to-momo-900/30">
    <div class="mx-auto max-w-7xl px-4 py-14 md:py-20">
        <div class="grid items-center gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="inline-flex flex-wrap items-center gap-2 rounded-full border border-momo-200 bg-white/85 px-4 py-1.5 text-xs font-bold text-momo-700 shadow-sm dark:border-plum-700 dark:bg-plum-900/90 dark:text-momo-300">
                    <span><i class="bi bi-stars me-1"></i>Member Dapat Poin, Tier &amp; Voucher RFM</span>
                    <?php if (($ratingToko['total_ulasan'] ?? 0) > 0): ?>
                        <span class="text-plum-300">&bull;</span>
                        <span class="text-amber-600 dark:text-amber-300"><i class="bi bi-star-fill me-0.5"></i><?= number_format((float) $ratingToko['avg_rating'], 1, ',', '.') ?> (<?= (int) $ratingToko['total_ulasan'] ?> ulasan)</span>
                    <?php endif ?>
                </div>

                <h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight text-plum-900 dark:text-white md:text-5xl">
                    Perlengkapan Pancing &amp; Umpan Andalan di <span class="text-momo-600 dark:text-momo-400"><?= esc($namaToko) ?></span>
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-plum-600 dark:text-plum-300 md:text-lg">
                    Temukan joran, reel, kail, senar, dan racikan essen galatama hingga umpan harian dengan stok real-time. Pesan langsung secara online, kumpulkan poin belanja, dan nikmati promo sesuai loyalitas Anda.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="#katalog" class="inline-flex items-center gap-2 rounded-full bg-momo-600 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-momo-300/60 transition hover:-translate-y-0.5 hover:bg-momo-700 dark:shadow-none">
                        <i class="bi bi-bag-heart"></i> Jelajahi Katalog
                    </a>
                    <?php if (! session('member_id')): ?>
                        <a href="<?= site_url('member/daftar') ?>" class="inline-flex items-center gap-2 rounded-full border-2 border-momo-600 bg-white/80 px-6 py-2.5 text-sm font-bold text-momo-600 transition hover:bg-momo-50 dark:bg-transparent dark:text-momo-300 dark:hover:bg-plum-800">
                            <i class="bi bi-person-plus"></i> Daftar Member
                        </a>
                    <?php else: ?>
                        <a href="<?= site_url('member/profil') ?>" class="inline-flex items-center gap-2 rounded-full border-2 border-momo-500 bg-white/80 px-6 py-2.5 text-sm font-bold text-momo-700 dark:bg-plum-900 dark:text-momo-300">
                            <i class="bi bi-award"></i> <?= esc($rfm['segment_label'] ?? 'Member') ?> &middot; <?= esc($rfm['tier']['label'] ?? 'Bronze') ?>
                        </a>
                    <?php endif ?>
                    <a href="<?= site_url('dokumentasi') ?>" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-bold text-plum-700 hover:text-momo-600 dark:text-plum-200">
                        <i class="bi bi-images"></i> Dokumentasi UMKM &rarr;
                    </a>
                </div>
            </div>

            <!-- Kartu Promo & Highlight CRM -->
            <div class="lg:col-span-5">
                <div class="rounded-[2rem] border border-momo-200 bg-white/90 p-5 shadow-xl shadow-momo-200/40 backdrop-blur dark:border-plum-700 dark:bg-plum-900/90 dark:shadow-none">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="text-base font-bold text-plum-900 dark:text-white"><i class="bi bi-ticket-perforated-fill me-1.5 text-momo-600"></i>Promo Aktif Untuk Anda</h2>
                        <a href="<?= site_url('promo') ?>" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">Lihat Semua</a>
                    </div>
                    <div class="space-y-2.5">
                        <?php foreach ($promoHighlight as $pr): ?>
                            <div class="flex items-center justify-between gap-3 rounded-2xl border border-momo-100 bg-momo-50/70 p-3 dark:border-plum-800 dark:bg-plum-800/60">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-plum-900 dark:text-white"><?= esc($pr['judul'] ?: $pr['kode']) ?></p>
                                    <p class="text-xs text-plum-500 dark:text-plum-300">
                                        <?= $pr['jenis'] === 'persen' ? 'Diskon ' . (int) $pr['nilai'] . '%' : 'Potongan ' . rupiah($pr['nilai']) ?>
                                        &middot; Min. <?= rupiah($pr['min_belanja']) ?>
                                    </p>
                                </div>
                                <button type="button" onclick="salinTeks('<?= esc($pr['kode'], 'js') ?>', 'Kode promo disalin')"
                                        class="shrink-0 rounded-full bg-momo-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-momo-700">
                                    <?= esc($pr['kode']) ?>
                                </button>
                            </div>
                        <?php endforeach ?>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-2 border-t border-momo-100 pt-3 text-center text-xs dark:border-plum-800">
                        <div>
                            <p class="font-bold text-momo-600 dark:text-momo-300">Cek Stok</p>
                            <p class="text-plum-500">Real-Time</p>
                        </div>
                        <div>
                            <p class="font-bold text-momo-600 dark:text-momo-300">Rekomendasi</p>
                            <p class="text-plum-500">Galatama &amp; Harian</p>
                        </div>
                        <div>
                            <p class="font-bold text-momo-600 dark:text-momo-300">Poin + RFM</p>
                            <p class="text-plum-500">Naik Otomatis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Katalog Produk & Filter Khusus Toko Pancing -->
<section id="katalog" class="mx-auto max-w-7xl scroll-mt-20 px-4 py-12">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-widest text-momo-600 dark:text-momo-300">Katalog Perlengkapan &amp; Umpan</span>
            <h2 class="mt-1 text-3xl font-bold text-plum-900 dark:text-white">Produk <?= esc($namaToko) ?></h2>
        </div>

        <!-- Form Pencarian & Filter Rekomendasi -->
        <form method="get" action="<?= site_url('/') ?>#katalog" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="kategori" value="<?= esc($kategoriAktif, 'attr') ?>">
            <div class="relative flex-1 sm:w-56 sm:flex-none">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-plum-400"></i>
                <input type="text" name="q" value="<?= esc($keyword, 'attr') ?>" placeholder="Cari joran, reel, essen..."
                       class="w-full rounded-full border border-momo-200 bg-white py-2 pl-9 pr-4 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-900">
            </div>
            <select name="rekomendasi" onchange="this.form.submit()" aria-label="Filter Label Rekomendasi"
                    class="rounded-full border border-momo-200 bg-white px-4 py-2 text-sm font-semibold focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-900">
                <option value="all" <?= $rekomAktif === 'all' ? 'selected' : '' ?>>Semua Rekomendasi</option>
                <?php foreach ($rekomendasiList as $rek): ?>
                    <option value="<?= esc($rek, 'attr') ?>" <?= $rekomAktif === $rek ? 'selected' : '' ?>>Rekomendasi: <?= esc($rek) ?></option>
                <?php endforeach ?>
            </select>
            <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 text-sm font-bold text-white hover:bg-momo-700">Cari</button>
            <?php if ($kategoriAktif !== 'all' || $rekomAktif !== 'all' || $keyword !== ''): ?>
                <a href="<?= site_url('/') ?>#katalog" class="rounded-full border border-momo-200 px-4 py-2 text-xs font-bold text-plum-600 hover:bg-momo-100 dark:border-plum-700 dark:text-plum-300">Reset</a>
            <?php endif ?>
        </form>
    </div>

    <!-- Filter Kategori Pill -->
    <div class="mb-8 flex flex-wrap gap-2">
        <?php
            $buatUrlKat = static function (string $kat) use ($rekomAktif, $keyword): string {
                $qs = http_build_query(['kategori' => $kat, 'rekomendasi' => $rekomAktif, 'q' => $keyword]);
                return site_url('/') . '?' . $qs . '#katalog';
            };
        ?>
        <a href="<?= esc($buatUrlKat('all'), 'attr') ?>"
           class="rounded-full px-4 py-1.5 text-xs font-bold transition <?= $kategoriAktif === 'all' ? 'bg-momo-600 text-white shadow-sm' : 'border border-momo-200 bg-white text-plum-700 hover:border-momo-400 dark:border-plum-700 dark:bg-plum-900 dark:text-plum-200' ?>">
            Semua Kategori
        </a>
        <?php foreach ($kategoriList as $kVal => $kLabel): ?>
            <a href="<?= esc($buatUrlKat($kVal), 'attr') ?>"
               class="rounded-full px-4 py-1.5 text-xs font-bold transition <?= $kategoriAktif === $kVal ? 'bg-momo-600 text-white shadow-sm' : 'border border-momo-200 bg-white text-plum-700 hover:border-momo-400 dark:border-plum-700 dark:bg-plum-900 dark:text-plum-200' ?>">
                <?= esc($kLabel) ?>
            </a>
        <?php endforeach ?>
    </div>

    <?php if (empty($produk)): ?>
        <div class="rounded-3xl border border-momo-200 bg-white p-12 text-center dark:border-plum-800 dark:bg-plum-900">
            <i class="bi bi-search text-4xl text-momo-400"></i>
            <p class="mt-3 text-base font-bold">Produk tidak ditemukan.</p>
            <p class="mt-1 text-sm text-plum-500">Coba ubah kategori, label rekomendasi, atau kata kunci pencarian Anda.</p>
            <a href="<?= site_url('/') ?>#katalog" class="mt-4 inline-block rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white">Tampilkan Semua Produk</a>
        </div>
    <?php else: ?>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <?php foreach ($produk as $p):
                $stok    = (int) $p['stok'];
                $minStok = (int) ($p['min_stok'] ?? 5);
                $rStat   = $ratingProduk[(int) $p['id']] ?? null;
                $imgUrl  = produk_img_url($p['gambar'] ?? null);
            ?>
                <article class="group flex flex-col overflow-hidden rounded-3xl border border-momo-200 bg-white shadow-md shadow-momo-100/80 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-momo-200/70 dark:border-plum-800 dark:bg-plum-900 dark:shadow-none">
                    <div class="relative overflow-hidden bg-momo-50 dark:bg-plum-800">
                        <a href="<?= site_url('detail-produk/' . $p['id']) ?>">
                            <img src="<?= esc($imgUrl, 'attr') ?>" alt="<?= esc($p['nmproduk'], 'attr') ?>" class="h-48 w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy">
                        </a>
                        <div class="absolute left-3 top-3 flex flex-wrap gap-1.5">
                            <span class="rounded-full bg-momo-600/95 px-2.5 py-0.5 text-[11px] font-bold text-white shadow-sm">
                                <i class="bi bi-tag-fill me-0.5"></i><?= esc($p['rekomendasi_label'] ?: 'Harian') ?>
                            </span>
                        </div>
                        <span class="absolute right-3 top-3 rounded-full px-2.5 py-0.5 text-[11px] font-bold <?= $stok <= 0 ? 'bg-rose-600 text-white' : ($stok <= $minStok ? 'bg-amber-500 text-white' : 'bg-emerald-600/90 text-white') ?>">
                            <?= $stok <= 0 ? 'Habis' : ($stok <= $minStok ? 'Sisa ' . $stok : 'Stok ' . $stok) ?>
                        </span>
                    </div>

                    <div class="flex flex-1 flex-col p-4">
                        <div class="flex items-center justify-between gap-2 text-xs text-plum-500 dark:text-plum-400">
                            <span class="font-bold text-momo-600 dark:text-momo-300"><?= esc($p['kategori']) ?></span>
                            <?php if ($rStat): ?>
                                <span class="font-bold text-amber-500"><i class="bi bi-star-fill me-0.5"></i><?= number_format((float) $rStat['avg_rating'], 1, ',', '.') ?> (<?= (int) $rStat['review_count'] ?>)</span>
                            <?php else: ?>
                                <span class="text-[11px]"><?= esc($p['kdproduk']) ?></span>
                            <?php endif ?>
                        </div>

                        <h3 class="mt-1 line-clamp-2 text-base font-bold text-plum-900 dark:text-white">
                            <a href="<?= site_url('detail-produk/' . $p['id']) ?>" class="hover:text-momo-600 dark:hover:text-momo-300"><?= esc($p['nmproduk']) ?></a>
                        </h3>
                        <p class="mt-1 line-clamp-2 text-xs text-plum-500 dark:text-plum-400"><?= esc($p['spesifikasi'] ?: $p['deskripsi']) ?></p>

                        <div class="mt-auto pt-4">
                            <p class="text-lg font-extrabold text-momo-600 dark:text-momo-400"><?= rupiah($p['harga']) ?></p>
                            <div class="mt-3 flex gap-2">
                                <a href="<?= site_url('detail-produk/' . $p['id']) ?>" class="flex-1 rounded-full border border-momo-300 py-2 text-center text-xs font-bold text-momo-700 hover:bg-momo-50 dark:border-plum-700 dark:text-momo-300 dark:hover:bg-plum-800">
                                    Detail
                                </a>
                                <?php if ($stok > 0): ?>
                                    <form action="<?= site_url('keranjang/tambah/' . $p['id']) ?>" method="post" class="flex-1" data-ajax-cart>
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="qty" value="1">
                                        <button type="submit" class="w-full rounded-full bg-momo-600 py-2 text-center text-xs font-bold text-white hover:bg-momo-700">
                                            <i class="bi bi-bag-plus me-1"></i>Keranjang
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="flex-1 rounded-full bg-plum-200 py-2 text-center text-xs font-bold text-plum-500 dark:bg-plum-800">Habis</span>
                                <?php endif ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>

<!-- Tentang UMKM (sesuai catatan Sejarah & Visi Misi Toko Pancing Amien Sound) -->
<section id="tentang" class="scroll-mt-20 bg-momo-100/60 py-14 dark:bg-plum-900/60">
    <div class="mx-auto max-w-6xl px-4">
        <div class="mx-auto max-w-3xl text-center">
            <span class="text-xs font-extrabold uppercase tracking-widest text-momo-600 dark:text-momo-300">Tentang Kami</span>
            <h2 class="mt-1 text-3xl font-bold text-plum-900 dark:text-white">Kenapa Memilih <?= esc($namaToko) ?>?</h2>
            <p class="mt-3 text-sm leading-relaxed text-plum-600 dark:text-plum-300">
                Berawal dari hobi memancing dan tingginya minat komunitas pemancing rekreasi maupun lomba galatama, kami hadir menyediakan perlengkapan pancing dan variasi umpan berkualitas dalam satu tempat yang lengkap dan komunikatif.
            </p>
        </div>
        <div class="mt-8 grid gap-6 sm:grid-cols-3">
            <div class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-momo-100 text-xl text-momo-600 dark:bg-plum-800 dark:text-momo-300"><i class="bi bi-boxes"></i></span>
                <h3 class="mt-4 text-lg font-bold">Alat &amp; Umpan Lengkap</h3>
                <p class="mt-1.5 text-sm text-plum-500 dark:text-plum-300">Tersedia joran, reel, kail, senar, umpan buatan, essen, hingga perlengkapan galatama dengan stok terpantau otomatis.</p>
            </div>
            <div class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-momo-100 text-xl text-momo-600 dark:bg-plum-800 dark:text-momo-300"><i class="bi bi-chat-heart"></i></span>
                <h3 class="mt-4 text-lg font-bold">Rekomendasi Target Ikan</h3>
                <p class="mt-1.5 text-sm text-plum-500 dark:text-plum-300">Setiap produk dilengkapi label rekomendasi (Galatama, Kolam, Harian, Pemula) untuk memudahkan pemilihan racikan yang tepat.</p>
            </div>
            <div class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-momo-100 text-xl text-momo-600 dark:bg-plum-800 dark:text-momo-300"><i class="bi bi-award"></i></span>
                <h3 class="mt-4 text-lg font-bold">Loyalitas Member &amp; Poin</h3>
                <p class="mt-1.5 text-sm text-plum-500 dark:text-plum-300">Kumpulkan poin dari setiap transaksi selesai, naik tier otomatis, dan klaim voucher eksklusif untuk pemancing setia.</p>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
