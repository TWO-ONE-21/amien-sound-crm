<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
    $p       = $profil ?? toko_profil();
    $waHref  = wa_link($p['no_wa'] ?? '', 'Halo ' . ($p['nama_toko'] ?? 'Toko Pancing Amien Sound'));
    $mapHref = (isset($p['maps_url']) && str_starts_with((string) $p['maps_url'], 'http')) ? $p['maps_url'] : '#';
    $fotoOutlet  = base_url($p['foto_outlet'] ?: 'uploads/toko/doc-outlet.svg');
    $fotoOwner   = base_url($p['foto_owner'] ?: 'uploads/toko/doc-owner.svg');
    $fotoSuasana = base_url($p['foto_suasana'] ?: 'uploads/toko/doc-suasana.svg');
?>
<section class="mx-auto max-w-6xl px-4 py-10">
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-widest text-momo-600 dark:text-momo-300">Dokumentasi UMKM</span>
            <h1 class="mt-1 text-3xl font-bold text-plum-900 dark:text-white"><?= esc($p['nama_toko']) ?></h1>
            <p class="mt-1 text-sm text-plum-500 dark:text-plum-300">Pemilik Usaha: <strong><?= esc($p['nama_pemilik']) ?></strong></p>
        </div>
        <div class="flex flex-wrap gap-2">
            <?php if ($mapHref !== '#'): ?>
                <a href="<?= esc($mapHref, 'attr') ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full bg-momo-600 px-5 py-2.5 text-xs font-bold text-white hover:bg-momo-700">
                    <i class="bi bi-geo-alt-fill"></i> Buka Google Maps
                </a>
            <?php endif ?>
            <a href="<?= esc($waHref, 'attr') ?>" <?= $waHref !== '#' ? 'target="_blank" rel="noopener"' : '' ?> class="inline-flex items-center gap-1.5 rounded-full border border-momo-300 bg-white px-5 py-2.5 text-xs font-bold text-momo-700 hover:bg-momo-50 dark:border-plum-700 dark:bg-plum-900 dark:text-momo-300">
                <i class="bi bi-whatsapp"></i> Hubungi Outlet
            </a>
        </div>
    </div>

    <!-- Identitas & Lokasi Outlet -->
    <div class="grid gap-6 rounded-[2rem] border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900 md:grid-cols-12">
        <div class="md:col-span-7">
            <button type="button" @click="$store.lightbox.show('<?= esc($fotoOutlet, 'js') ?>', 'Outlet <?= esc($p['nama_toko'], 'js') ?>')"
                    class="group relative block w-full overflow-hidden rounded-3xl border border-momo-200 dark:border-plum-700">
                <img src="<?= esc($fotoOutlet, 'attr') ?>" alt="Outlet <?= esc($p['nama_toko'], 'attr') ?>" class="h-72 w-full object-cover transition duration-300 group-hover:scale-105">
                <span class="absolute bottom-3 right-3 rounded-full bg-plum-900/75 px-3 py-1 text-xs font-semibold text-white"><i class="bi bi-zoom-in me-1"></i>Perbesar</span>
            </button>
        </div>
        <div class="flex flex-col justify-center space-y-3 md:col-span-5">
            <h2 class="text-xl font-bold text-plum-900 dark:text-white">Profil &amp; Alamat Outlet</h2>
            <div class="space-y-2.5 text-sm">
                <div class="rounded-2xl bg-momo-50 p-3 dark:bg-plum-800/60">
                    <p class="text-xs font-bold text-momo-600 dark:text-momo-300">Pemilik Usaha</p>
                    <p class="font-semibold"><?= esc($p['nama_pemilik']) ?></p>
                </div>
                <div class="rounded-2xl bg-momo-50 p-3 dark:bg-plum-800/60">
                    <p class="text-xs font-bold text-momo-600 dark:text-momo-300">Alamat Outlet</p>
                    <p class="font-semibold"><?= esc($p['alamat']) ?></p>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div class="rounded-2xl bg-momo-50 p-3 dark:bg-plum-800/60">
                        <p class="text-xs font-bold text-momo-600 dark:text-momo-300">Jam Buka</p>
                        <p class="font-semibold"><?= esc($p['jam_buka']) ?></p>
                    </div>
                    <div class="rounded-2xl bg-momo-50 p-3 dark:bg-plum-800/60">
                        <p class="text-xs font-bold text-momo-600 dark:text-momo-300">WhatsApp</p>
                        <p class="font-semibold"><?= esc($p['no_wa']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sejarah, Visi & Misi (dari catatan Salsa) -->
    <div class="mt-8 grid gap-6 md:grid-cols-2">
        <div class="rounded-[2rem] border border-momo-200 bg-white p-6 dark:border-plum-800 dark:bg-plum-900">
            <h2 class="text-lg font-bold text-momo-700 dark:text-momo-300"><i class="bi bi-clock-history me-2"></i>Sejarah Singkat UMKM</h2>
            <p class="mt-3 text-sm leading-relaxed text-plum-600 dark:text-plum-300">
                Berawal dari hobi memancing pemilik yang melihat tingginya minat masyarakat sekitar terhadap kegiatan memancing, baik untuk rekreasi maupun lomba galatama. Toko ini didirikan untuk mempermudah pemancing lokal mendapatkan alat dan umpan berkualitas dalam satu tempat tanpa harus pergi jauh ke pusat kota.
            </p>
            <p class="mt-2.5 text-sm leading-relaxed text-plum-600 dark:text-plum-300">
                Seiring waktu, pelanggan terus bertambah berkat pelayanan yang komunikatif dalam membantu pemancing pemula maupun profesional memilih racikan essen dan peralatan yang tepat.
            </p>
        </div>

        <div class="rounded-[2rem] border border-momo-200 bg-white p-6 dark:border-plum-800 dark:bg-plum-900">
            <h2 class="text-lg font-bold text-momo-700 dark:text-momo-300"><i class="bi bi-bullseye me-2"></i>Visi &amp; Misi</h2>
            <p class="mt-3 text-sm font-bold text-plum-900 dark:text-white">Visi:</p>
            <p class="mt-1 text-sm text-plum-600 dark:text-plum-300">
                Menjadi toko perlengkapan pancing terlengkap, terpercaya, dan menjadi pusat rujukan utama bagi komunitas pemancing di wilayah sekitar.
            </p>
            <p class="mt-3 text-sm font-bold text-plum-900 dark:text-white">Misi:</p>
            <ul class="mt-1 list-disc space-y-1 pl-5 text-sm text-plum-600 dark:text-plum-300">
                <li>Menyediakan peralatan pancing dan variasi umpan (buatan, essen, hidup) berkualitas dengan harga terjangkau.</li>
                <li>Memberikan pelayanan ramah dan konsultasi rekomendasi alat/umpan sesuai target ikan pelanggan.</li>
                <li>Memanfaatkan teknologi digital untuk mempermudah cek stok barang, transaksi, dan promosi komunitas mancing.</li>
            </ul>
        </div>
    </div>

    <!-- Galeri Dokumentasi Lapangan -->
    <div class="mt-8 rounded-[2rem] border border-momo-200 bg-white p-6 dark:border-plum-800 dark:bg-plum-900">
        <h2 class="mb-5 text-xl font-bold"><i class="bi bi-camera me-2 text-momo-600"></i>Dokumentasi Survei Lapangan &amp; Suasana Toko</h2>
        <div class="grid gap-6 md:grid-cols-2">
            <figure>
                <button type="button" @click="$store.lightbox.show('<?= esc($fotoOwner, 'js') ?>', 'Dokumentasi Bersama Pemilik <?= esc($p['nama_toko'], 'js') ?>')"
                        class="group relative block w-full overflow-hidden rounded-3xl border border-momo-200 dark:border-plum-700">
                    <img src="<?= esc($fotoOwner, 'attr') ?>" alt="Dokumentasi Pemilik Usaha" class="h-64 w-full object-cover transition duration-300 group-hover:scale-105">
                    <span class="absolute bottom-3 right-3 rounded-full bg-plum-900/75 px-3 py-1 text-xs font-semibold text-white"><i class="bi bi-zoom-in me-1"></i>Perbesar</span>
                </button>
                <figcaption class="mt-2 text-xs font-semibold text-plum-500">Dokumentasi kunjungan bersama pemilik <?= esc($p['nama_toko']) ?> (<?= esc($p['nama_pemilik']) ?>).</figcaption>
            </figure>
            <figure>
                <button type="button" @click="$store.lightbox.show('<?= esc($fotoSuasana, 'js') ?>', 'Suasana Etalase & Rak Umpan <?= esc($p['nama_toko'], 'js') ?>')"
                        class="group relative block w-full overflow-hidden rounded-3xl border border-momo-200 dark:border-plum-700">
                    <img src="<?= esc($fotoSuasana, 'attr') ?>" alt="Suasana Toko Pancing" class="h-64 w-full object-cover transition duration-300 group-hover:scale-105">
                    <span class="absolute bottom-3 right-3 rounded-full bg-plum-900/75 px-3 py-1 text-xs font-semibold text-white"><i class="bi bi-zoom-in me-1"></i>Perbesar</span>
                </button>
                <figcaption class="mt-2 text-xs font-semibold text-plum-500">Etalase joran, reel, kail, senar, dan variasi umpan di <?= esc($p['nama_toko']) ?>.</figcaption>
            </figure>
        </div>
    </div>

    <!-- Galeri Produk UMKM -->
    <div class="mt-8 rounded-[2rem] border border-momo-200 bg-white p-6 dark:border-plum-800 dark:bg-plum-900">
        <h2 class="mb-5 text-xl font-bold"><i class="bi bi-grid-3x3-gap me-2 text-momo-600"></i>Galeri Produk UMKM</h2>
        <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-4">
            <?php foreach ($produk as $pr): $img = produk_img_url($pr['gambar'] ?? null); ?>
                <button type="button" @click="$store.lightbox.show('<?= esc($img, 'js') ?>', '<?= esc($pr['nmproduk'] . ' — ' . rupiah($pr['harga']), 'js') ?>')"
                        class="group overflow-hidden rounded-2xl border border-momo-100 bg-momo-50/50 text-left dark:border-plum-800 dark:bg-plum-800/40">
                    <img src="<?= esc($img, 'attr') ?>" alt="<?= esc($pr['nmproduk'], 'attr') ?>" class="h-36 w-full object-cover transition group-hover:scale-105" loading="lazy">
                    <div class="p-3">
                        <p class="truncate text-xs font-bold"><?= esc($pr['nmproduk']) ?></p>
                        <p class="text-xs font-extrabold text-momo-600 dark:text-momo-300"><?= rupiah($pr['harga']) ?></p>
                    </div>
                </button>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
