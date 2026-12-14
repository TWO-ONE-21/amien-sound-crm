<?php
    $profilSide  = toko_profil();
    $namaBrand   = $namaToko ?? ($profilSide['nama_toko'] ?? 'Toko Pancing Amien Sound');
    $isiCart     = (new \App\Libraries\Keranjang())->items();
    $jumlahItem  = (int) array_sum(array_column($isiCart, 'qty'));
    $uriNow      = trim((string) uri_string(), '/');
    $isMember    = (bool) session('member_id');
    $isStaff     = (bool) session('isLoggedIn');

    $isActive = static function (string $target) use ($uriNow): bool {
        if ($target === '') {
            return $uriNow === '' || str_starts_with($uriNow, 'detail-produk');
        }
        return str_starts_with($uriNow, $target);
    };

    $linkClass = static function (bool $aktif): string {
        return $aktif
            ? 'bg-momo-600 text-white shadow-md shadow-momo-200 dark:shadow-none'
            : 'text-plum-700 hover:bg-momo-100/70 hover:text-momo-700 dark:text-plum-200 dark:hover:bg-plum-800';
    };
?>
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r border-momo-200 bg-white transition-transform duration-200 dark:border-plum-800 dark:bg-plum-900 lg:sticky lg:top-0 lg:h-screen"
       aria-label="Navigasi Utama">
    <!-- Brand -->
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-momo-100 px-5 dark:border-plum-800">
        <a href="<?= site_url('/') ?>" class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-momo-500 to-momo-700 text-white shadow-sm">
                <i class="bi bi-water text-lg"></i>
            </span>
            <div class="min-w-0 leading-tight">
                <p class="truncate font-display text-sm font-bold text-momo-700 dark:text-momo-300"><?= esc($namaBrand) ?></p>
                <p class="text-[11px] font-bold uppercase tracking-wider text-plum-400">Sistem CRM Penjualan</p>
            </div>
        </a>
        <button type="button" @click="sidebarOpen = false" class="rounded-xl p-1 text-plum-500 hover:bg-momo-100 dark:hover:bg-plum-800 lg:hidden" aria-label="Tutup Menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Identitas Member / Status Pengunjung -->
    <?php if ($isMember): ?>
        <div class="mx-4 mt-4 flex items-center gap-3 rounded-2xl bg-momo-50 p-3 dark:bg-plum-800/70">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-momo-600 text-sm font-bold text-white">
                <?= esc(mb_strtoupper(mb_substr((string) session('member_nama'), 0, 1))) ?>
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-bold text-plum-900 dark:text-white"><?= esc(session('member_nama')) ?></p>
                <span class="inline-block rounded-full bg-momo-200/80 px-2 py-0.5 text-[10px] font-extrabold uppercase text-momo-800 dark:bg-momo-900/50 dark:text-momo-200">
                    Member Aktif
                </span>
            </div>
        </div>
    <?php endif ?>

    <!-- Menu Navigasi -->
    <nav class="mt-4 flex-1 space-y-1 overflow-y-auto px-3 pb-4">
        <p class="px-3 pb-1 text-[11px] font-extrabold uppercase tracking-wider text-plum-400">
            <?= $isMember ? 'Portal Pelanggan' : 'Belanja Online' ?>
        </p>

        <a href="<?= site_url('/') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('')) ?>">
            <i class="bi bi-grid-1x2 text-base"></i>
            <span>Katalog Alat Pancing</span>
        </a>

        <a href="<?= site_url('checkout') ?>" class="flex items-center justify-between gap-2 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('checkout')) ?>">
            <span class="flex items-center gap-3">
                <i class="bi bi-bag-check text-base"></i>
                <span>Keranjang &amp; Checkout</span>
            </span>
            <span data-cart-badge class="<?= $jumlahItem > 0 ? '' : 'hidden' ?> flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-momo-500 px-1.5 text-[11px] font-bold text-white ring-1 ring-white/40">
                <?= $jumlahItem > 99 ? '99+' : $jumlahItem ?>
            </span>
        </a>

        <?php if ($isMember): ?>
            <a href="<?= site_url('pesanan') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('pesanan')) ?>">
                <i class="bi bi-box-seam text-base"></i>
                <span>Pesanan Saya</span>
            </a>
        <?php endif ?>

        <a href="<?= site_url('promo') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('promo')) ?>">
            <i class="bi bi-ticket-perforated text-base"></i>
            <span><?= $isMember ? 'Promo Tersedia' : 'Promo &amp; Voucher' ?></span>
        </a>

        <?php if ($isMember): ?>
            <a href="<?= site_url('member/profil') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('member/profil')) ?>">
                <i class="bi bi-person-badge text-base"></i>
                <span>Profil &amp; Loyalitas</span>
            </a>
            <a href="<?= site_url('komplain') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('komplain')) ?>">
                <i class="bi bi-headset text-base"></i>
                <span>Komplain &amp; Bantuan</span>
            </a>
        <?php endif ?>

        <a href="<?= site_url('ulasan') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('ulasan')) ?>">
            <i class="bi bi-star text-base"></i>
            <span>Ulasan Pelanggan</span>
        </a>

        <a href="<?= site_url('kontak') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('kontak')) ?>">
            <i class="bi bi-chat-square-text text-base"></i>
            <span>Hubungi Kami</span>
        </a>

        <a href="<?= site_url('dokumentasi') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('dokumentasi')) ?>">
            <i class="bi bi-images text-base"></i>
            <span>Dokumentasi UMKM</span>
        </a>

        <p class="px-3 pb-1 pt-4 text-[11px] font-extrabold uppercase tracking-wider text-plum-400">
            Akun &amp; Akses
        </p>

        <?php if ($isMember): ?>
            <form action="<?= site_url('member/logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="flex w-full items-center gap-3 rounded-2xl px-3.5 py-2.5 text-left text-sm font-bold text-rose-600 transition hover:bg-rose-50 dark:hover:bg-rose-950/40">
                    <i class="bi bi-box-arrow-right text-base"></i>
                    <span>Keluar Member</span>
                </button>
            </form>
        <?php else: ?>
            <a href="<?= site_url('member/login') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('member/login')) ?>">
                <i class="bi bi-box-arrow-in-right text-base"></i>
                <span>Masuk Member</span>
            </a>
            <a href="<?= site_url('member/daftar') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('member/daftar')) ?>">
                <i class="bi bi-person-plus text-base"></i>
                <span>Daftar Member</span>
            </a>
        <?php endif ?>

        <?php if ($isStaff): ?>
            <a href="<?= staff_home_url((string) session('role')) ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold text-momo-700 transition hover:bg-momo-100/70 dark:text-momo-300 dark:hover:bg-plum-800">
                <i class="bi bi-speedometer2 text-base"></i>
                <span>Panel <?= esc(ucfirst((string) session('role'))) ?></span>
            </a>
        <?php else: ?>
            <a href="<?= site_url('login') ?>" class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $linkClass($isActive('login')) ?>">
                <i class="bi bi-shield-lock text-base"></i>
                <span>Login Owner / Admin</span>
            </a>
        <?php endif ?>
    </nav>

    <!-- Info Toko Ringkas di Footer Sidebar -->
    <div class="border-t border-momo-100 px-4 py-3 text-xs text-plum-500 dark:border-plum-800 dark:text-plum-400">
        <p class="flex items-center gap-1.5 truncate font-semibold text-plum-700 dark:text-plum-200">
            <i class="bi bi-geo-alt text-momo-600"></i>
            <span class="truncate"><?= esc($profilSide['alamat'] ?? 'xyz') ?></span>
        </p>
        <p class="mt-1 flex items-center gap-1.5 truncate">
            <i class="bi bi-clock text-momo-600"></i>
            <span class="truncate"><?= esc($profilSide['jam_buka'] ?? 'xyz') ?></span>
        </p>
    </div>
</aside>
