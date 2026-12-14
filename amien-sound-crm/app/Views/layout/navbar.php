<?php
    $staffRole  = (string) session('role');
    $staffId    = (int) session('id');
    $notifCount = (new \App\Models\NotifikasiModel())->countBelumDibaca($staffRole, $staffId);
?>
<header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-momo-200/80 bg-white/90 px-4 backdrop-blur-md dark:border-plum-800 dark:bg-plum-900/90 sm:px-6">
    <div class="flex items-center gap-3">
        <button type="button" @click="sidebarOpen = true" class="flex h-9 w-9 items-center justify-center rounded-2xl border border-momo-200 text-plum-700 hover:bg-momo-50 dark:border-plum-700 dark:text-plum-200 lg:hidden" aria-label="Buka Sidebar">
            <i class="bi bi-list text-xl"></i>
        </button>
        <div>
            <h1 class="text-base font-bold text-plum-900 dark:text-white sm:text-lg"><?= esc($pageTitle ?? $title ?? 'Dashboard') ?></h1>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <!-- Toggle Tema -->
        <button type="button" @click="$store.tema.toggle()" class="flex h-9 w-9 items-center justify-center rounded-2xl text-plum-600 hover:bg-momo-100 dark:text-plum-200 dark:hover:bg-plum-800" aria-label="Ganti Tema">
            <i class="bi bi-moon-stars text-lg dark:hidden"></i>
            <i class="bi bi-sun hidden text-lg text-amber-300 dark:inline"></i>
        </button>

        <!-- Lonceng Notifikasi Staff -->
        <div x-data="{ open: false }" class="relative" @keydown.escape="open = false" data-notif-widget data-notif-scope="staff">
            <button type="button" @click="open = !open" class="relative flex h-9 w-9 items-center justify-center rounded-2xl text-plum-600 hover:bg-momo-100 dark:text-plum-200 dark:hover:bg-plum-800" aria-label="Notifikasi">
                <i class="bi bi-bell text-lg"></i>
                <span data-notif-badge class="<?= $notifCount > 0 ? '' : 'hidden' ?> absolute -right-0.5 -top-0.5 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-momo-600 px-1 text-[11px] font-bold text-white"><?= $notifCount ?></span>
            </button>
            <div x-cloak x-show="open" x-transition @click.outside="open = false"
                 class="absolute right-0 mt-2 w-80 overflow-hidden rounded-3xl border border-momo-200 bg-white shadow-xl dark:border-plum-700 dark:bg-plum-900">
                <div class="flex items-center justify-between border-b border-momo-100 px-4 py-3 dark:border-plum-800">
                    <span class="text-sm font-bold">Notifikasi <?= esc(role_label($staffRole)) ?></span>
                    <button type="button" data-notif-read-all class="text-xs font-semibold text-momo-600 hover:underline dark:text-momo-300">Tandai semua dibaca</button>
                </div>
                <div data-notif-list class="max-h-72 divide-y divide-momo-100 overflow-y-auto text-sm dark:divide-plum-800">
                    <p class="px-4 py-6 text-center text-xs text-plum-500">Memuat notifikasi...</p>
                </div>
            </div>
        </div>

        <!-- Dropdown Akun -->
        <div x-data="{ open: false }" class="relative" @keydown.escape="open = false">
            <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-full border border-momo-200 bg-momo-50/70 px-2.5 py-1 text-xs font-bold hover:border-momo-400 dark:border-plum-700 dark:bg-plum-800">
                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-momo-600 text-xs text-white">
                    <?= esc(mb_strtoupper(mb_substr((string) session('nama'), 0, 1))) ?>
                </span>
                <span class="hidden max-w-[110px] truncate sm:inline"><?= esc(session('nama')) ?></span>
                <i class="bi bi-chevron-down text-[10px]"></i>
            </button>
            <div x-cloak x-show="open" x-transition @click.outside="open = false"
                 class="absolute right-0 mt-2 w-48 overflow-hidden rounded-2xl border border-momo-200 bg-white py-1.5 text-sm shadow-xl dark:border-plum-700 dark:bg-plum-900">
                <a href="<?= site_url('akun') ?>" class="flex items-center gap-2 px-4 py-2 hover:bg-momo-50 dark:hover:bg-plum-800"><i class="bi bi-person-gear text-momo-600"></i>Pengaturan Akun</a>
                <a href="<?= site_url('/') ?>" target="_blank" class="flex items-center gap-2 px-4 py-2 hover:bg-momo-50 dark:hover:bg-plum-800"><i class="bi bi-shop text-momo-600"></i>Katalog Publik</a>
                <a href="<?= site_url('logout') ?>" class="flex items-center gap-2 border-t border-momo-100 px-4 py-2 font-semibold text-rose-600 hover:bg-rose-50 dark:border-plum-800 dark:hover:bg-rose-950/40"><i class="bi bi-box-arrow-right"></i>Logout</a>
            </div>
        </div>
    </div>
</header>
