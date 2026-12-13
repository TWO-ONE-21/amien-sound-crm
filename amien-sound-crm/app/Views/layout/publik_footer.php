<?php
    $pFooter   = toko_profil();
    $namaBrand = $namaToko ?? ($pFooter['nama_toko'] ?? 'Toko Pancing Amien Sound');
    $waHref    = wa_link($pFooter['no_wa'] ?? '', 'Halo ' . $namaBrand . ', saya ingin konsultasi alat pancing dan umpan.');
    $mapsHref  = (isset($pFooter['maps_url']) && str_starts_with((string) $pFooter['maps_url'], 'http')) ? $pFooter['maps_url'] : '#';
?>
<footer class="mt-14 rounded-t-[2.5rem] border-t border-momo-200 bg-momo-100/80 text-plum-700 dark:border-plum-800 dark:bg-plum-900 dark:text-plum-300">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 md:grid-cols-4">
        <div class="md:col-span-2">
            <h3 class="mb-3 flex items-center gap-2 text-xl font-bold text-momo-700 dark:text-momo-300">
                <i class="bi bi-water"></i> <?= esc($namaBrand) ?>
            </h3>
            <p class="max-w-md text-sm leading-relaxed text-plum-600 dark:text-plum-300">
                Pusat perlengkapan pancing dan variasi umpan untuk pemancing pemula maupun galatama. Cek stok real-time, pesan online, kumpulkan poin, dan nikmati promo member.
            </p>
            <div class="mt-4 flex flex-wrap gap-2">
                <a href="<?= esc($waHref, 'attr') ?>" <?= $waHref !== '#' ? 'target="_blank" rel="noopener"' : '' ?> class="inline-flex items-center gap-1.5 rounded-full bg-momo-600 px-4 py-2 text-xs font-bold text-white hover:bg-momo-700">
                    <i class="bi bi-whatsapp"></i> Chat WhatsApp
                </a>
                <a href="<?= site_url('dokumentasi') ?>" class="inline-flex items-center gap-1.5 rounded-full border border-momo-300 bg-white/80 px-4 py-2 text-xs font-bold text-momo-700 hover:bg-momo-600 hover:text-white dark:border-plum-700 dark:bg-plum-800 dark:text-momo-300">
                    <i class="bi bi-geo-alt"></i> Lokasi &amp; Dokumentasi
                </a>
            </div>
        </div>

        <div>
            <h4 class="mb-3 text-sm font-bold uppercase tracking-wider text-momo-700 dark:text-momo-300">Informasi Outlet</h4>
            <ul class="space-y-2 text-sm">
                <li class="flex items-start gap-2"><i class="bi bi-person mt-0.5 text-momo-600"></i><span>Pemilik: <?= esc($pFooter['nama_pemilik'] ?? 'xyz') ?></span></li>
                <li class="flex items-start gap-2"><i class="bi bi-geo-alt mt-0.5 text-momo-600"></i><span><?= esc($pFooter['alamat'] ?? 'xyz') ?></span></li>
                <li class="flex items-start gap-2"><i class="bi bi-clock mt-0.5 text-momo-600"></i><span><?= esc($pFooter['jam_buka'] ?? 'xyz') ?></span></li>
                <li class="flex items-start gap-2"><i class="bi bi-telephone mt-0.5 text-momo-600"></i><span><?= esc($pFooter['no_wa'] ?? 'xyz') ?></span></li>
            </ul>
        </div>

        <div>
            <h4 class="mb-3 text-sm font-bold uppercase tracking-wider text-momo-700 dark:text-momo-300">Navigasi</h4>
            <ul class="space-y-2 text-sm font-semibold">
                <li><a href="<?= site_url('/') ?>#katalog" class="hover:text-momo-600">Katalog Alat Pancing</a></li>
                <li><a href="<?= site_url('promo') ?>" class="hover:text-momo-600">Voucher &amp; Promo</a></li>
                <li><a href="<?= site_url('ulasan') ?>" class="hover:text-momo-600">Rating &amp; Ulasan</a></li>
                <li><a href="<?= site_url('dokumentasi') ?>" class="hover:text-momo-600">Dokumentasi UMKM</a></li>
                <?php if ($mapsHref !== '#'): ?>
                    <li><a href="<?= esc($mapsHref, 'attr') ?>" target="_blank" rel="noopener" class="hover:text-momo-600">Google Maps</a></li>
                <?php endif ?>
                <li class="pt-2"><a href="<?= site_url('login') ?>" class="text-xs text-plum-500 hover:text-momo-600 dark:text-plum-400"><i class="bi bi-shield-lock me-1"></i>Portal Admin &amp; Owner</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-momo-200/80 py-4 text-center text-xs text-plum-500 dark:border-plum-800 dark:text-plum-400">
        &copy; <?= date('Y') ?> <?= esc($namaBrand) ?> &middot; Sistem CRM &amp; Pemesanan Online
    </div>
</footer>
