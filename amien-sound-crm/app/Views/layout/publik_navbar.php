<?php
    $profilNav        = toko_profil();
    $namaBrand        = $namaToko ?? ($profilNav['nama_toko'] ?? 'Toko Pancing Amien Sound');
    $isiKeranjang     = (new \App\Libraries\Keranjang())->items();
    $jumlahItem       = (int) array_sum(array_column($isiKeranjang, 'qty'));
    $pageHeading      = (! empty($title) && $title !== 'Beranda') ? $title : $namaBrand;
    $memberNotifCount = session('member_id')
        ? (new \App\Models\NotifikasiModel())->countBelumDibaca('member', (int) session('member_id'))
        : 0;
?>
<header class="sticky top-0 z-30 border-b border-momo-200/80 bg-white/90 backdrop-blur-md dark:border-plum-800 dark:bg-plum-900/90">
    <nav class="flex h-16 items-center justify-between gap-3 px-4 sm:px-6">
        <!-- Tombol Sidebar Mobile + Judul Halaman -->
        <div class="flex min-w-0 items-center gap-3">
            <button type="button" @click="sidebarOpen = true" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-2xl border border-momo-200 text-plum-700 hover:bg-momo-50 dark:border-plum-700 dark:text-plum-200 lg:hidden" aria-label="Buka Sidebar Navigasi">
                <i class="bi bi-list text-xl"></i>
            </button>
            <div class="min-w-0">
                <h1 class="truncate font-display text-base font-bold text-plum-900 dark:text-white sm:text-lg"><?= esc($pageHeading) ?></h1>
            </div>
        </div>

        <!-- Pencarian Cepat Desktop -->
        <form method="get" action="<?= site_url('/') ?>#katalog" class="hidden w-full max-w-xs items-center md:flex">
            <div class="relative w-full">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-plum-400"></i>
                <input type="text" name="q" value="<?= esc($keyword ?? '', 'attr') ?>" placeholder="Cari joran, reel, umpan..."
                       class="w-full rounded-full border border-momo-200 bg-momo-50/70 py-1.5 pl-9 pr-4 text-xs font-semibold focus:border-momo-500 focus:bg-white focus:outline-none dark:border-plum-700 dark:bg-plum-800 dark:focus:bg-plum-800">
            </div>
        </form>

        <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
            <!-- Toggle Dark / Light Mode -->
            <button type="button" @click="$store.tema.toggle()" class="flex h-9 w-9 items-center justify-center rounded-2xl text-plum-700 hover:bg-momo-100 dark:text-plum-200 dark:hover:bg-plum-800" aria-label="Ganti tema gelap atau terang">
                <i class="bi bi-moon-stars text-lg dark:hidden"></i>
                <i class="bi bi-sun hidden text-lg text-amber-300 dark:inline"></i>
            </button>

            <!-- Lonceng Notifikasi Member -->
            <?php if (session('member_id')): ?>
                <div x-data="{ open: false }" class="relative" @keydown.escape="open = false" data-notif-widget data-notif-scope="member">
                    <button type="button" @click="open = !open" class="relative flex h-9 w-9 items-center justify-center rounded-2xl text-plum-700 hover:bg-momo-100 dark:text-plum-200 dark:hover:bg-plum-800" aria-label="Notifikasi">
                        <i class="bi bi-bell text-lg"></i>
                        <span data-notif-badge class="<?= $memberNotifCount > 0 ? '' : 'hidden' ?> absolute -right-0.5 -top-0.5 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-momo-600 px-1 text-[11px] font-bold text-white"><?= $memberNotifCount ?></span>
                    </button>
                    <div x-cloak x-show="open" x-transition @click.outside="open = false"
                         class="absolute right-0 mt-2 w-80 overflow-hidden rounded-3xl border border-momo-200 bg-white shadow-xl dark:border-plum-700 dark:bg-plum-900">
                        <div class="flex items-center justify-between border-b border-momo-100 px-4 py-3 dark:border-plum-800">
                            <span class="text-sm font-bold">Notifikasi Saya</span>
                            <button type="button" data-notif-read-all class="text-xs font-semibold text-momo-600 hover:underline dark:text-momo-300">Tandai semua dibaca</button>
                        </div>
                        <div data-notif-list class="max-h-72 divide-y divide-momo-100 overflow-y-auto text-sm dark:divide-plum-800">
                            <p class="px-4 py-6 text-center text-xs text-plum-500">Notifikasi pesanan &amp; balasan ulasan tampil di sini.</p>
                        </div>
                    </div>
                </div>
            <?php endif ?>

            <!-- Keranjang Popover -->
            <div x-data="{ open: false }" class="relative" @keydown.escape="open = false">
                <button type="button" @click="open = !open" class="relative flex h-9 items-center gap-1.5 rounded-2xl border border-momo-200 bg-momo-50/70 px-2.5 text-plum-700 hover:bg-momo-100 dark:border-plum-700 dark:bg-plum-800 dark:text-plum-200 dark:hover:bg-plum-700" aria-label="Keranjang Belanja">
                    <i class="bi bi-bag text-base"></i>
                    <span class="hidden text-xs font-bold sm:inline">Keranjang</span>
                    <span data-cart-badge class="<?= $jumlahItem > 0 ? '' : 'hidden' ?> flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-momo-600 px-1 text-[11px] font-bold text-white"><?= $jumlahItem ?></span>
                </button>
                <div x-cloak x-show="open" x-transition @click.outside="open = false"
                     class="absolute right-0 mt-2 w-80 rounded-3xl border border-momo-200 bg-white p-4 text-sm shadow-xl dark:border-plum-700 dark:bg-plum-900">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="font-bold">Keranjang Belanja</span>
                        <span class="text-xs text-plum-500" data-cart-count-text><?= $jumlahItem ?> item</span>
                    </div>
                    <div data-cart-dropdown-body>
                        <?php if (! $isiKeranjang): ?>
                            <p class="py-4 text-center text-xs text-plum-500">Keranjang masih kosong.</p>
                        <?php else: ?>
                            <ul class="max-h-56 space-y-2.5 overflow-y-auto py-1">
                                <?php foreach ($isiKeranjang as $i): ?>
                                    <li class="flex items-center justify-between gap-2 text-xs">
                                        <span class="truncate font-semibold"><?= esc($i['nmproduk']) ?> <span class="text-plum-400">&times;<?= (int) $i['qty'] ?></span></span>
                                        <span class="whitespace-nowrap font-bold text-momo-600 dark:text-momo-300"><?= rupiah($i['jumlah']) ?></span>
                                    </li>
                                <?php endforeach ?>
                            </ul>
                            <a href="<?= site_url('checkout') ?>" class="mt-3 block rounded-full bg-momo-600 py-2.5 text-center text-xs font-bold text-white shadow-sm hover:bg-momo-700">
                                Lihat Keranjang &amp; Checkout
                            </a>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <!-- Profil Member / Masuk & Daftar -->
            <?php if (session('member_id')): ?>
                <div x-data="{ open: false }" class="relative" @keydown.escape="open = false">
                    <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-full border border-momo-200 bg-white px-2 py-1 pr-3 text-xs font-bold shadow-sm hover:border-momo-400 dark:border-plum-700 dark:bg-plum-800">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-momo-600 text-xs font-bold text-white">
                            <?= esc(mb_strtoupper(mb_substr((string) session('member_nama'), 0, 1))) ?>
                        </span>
                        <span class="hidden max-w-[90px] truncate sm:inline"><?= esc(session('member_nama')) ?></span>
                        <i class="bi bi-chevron-down text-[10px] text-plum-400"></i>
                    </button>
                    <div x-cloak x-show="open" x-transition @click.outside="open = false"
                         class="absolute right-0 mt-2 w-52 overflow-hidden rounded-3xl border border-momo-200 bg-white py-2 shadow-xl dark:border-plum-700 dark:bg-plum-900">
                        <div class="border-b border-momo-100 px-4 py-2.5 dark:border-plum-800">
                            <p class="truncate text-sm font-bold"><?= esc(session('member_nama')) ?></p>
                            <p class="truncate text-xs text-plum-500"><?= esc(session('member_email') ?: '@' . session('member_username')) ?></p>
                        </div>
                        <a href="<?= site_url('member/profil') ?>" class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-momo-50 dark:hover:bg-plum-800"><i class="bi bi-person-badge text-momo-600"></i>Profil &amp; Loyalitas</a>
                        <a href="<?= site_url('pesanan') ?>" class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-momo-50 dark:hover:bg-plum-800"><i class="bi bi-box-seam text-momo-600"></i>Pesanan Saya</a>
                        <a href="<?= site_url('promo') ?>" class="flex items-center gap-2 px-4 py-2.5 text-sm hover:bg-momo-50 dark:hover:bg-plum-800"><i class="bi bi-ticket-perforated text-momo-600"></i>Voucher Member</a>
                        <form action="<?= site_url('member/logout') ?>" method="post" class="mt-1 border-t border-momo-100 pt-1 dark:border-plum-800">
                            <?= csrf_field() ?>
                            <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                                <i class="bi bi-box-arrow-right"></i>Keluar
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= site_url('member/login') ?>" class="hidden rounded-full px-3 py-2 text-xs font-bold text-plum-700 hover:bg-momo-50 hover:text-momo-600 dark:text-plum-200 dark:hover:bg-plum-800 sm:inline-block">Masuk</a>
                <a href="<?= site_url('member/daftar') ?>" class="rounded-full bg-momo-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm hover:bg-momo-700">Daftar Member</a>
            <?php endif ?>
        </div>
    </nav>
</header>
