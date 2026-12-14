<?php
    $role    = (string) session('role');
    $uriNow  = trim((string) uri_string(), '/');
    $profilS = toko_profil();

    $sections = match ($role) {
        'owner' => [
            'Analitik & Manajemen CRM' => [
                ['label' => 'Dashboard Analitik',     'url' => 'owner/dashboard',     'icon' => 'bi-speedometer2'],
                ['label' => 'Metode CRM & RFM',       'url' => 'owner/rfm',           'icon' => 'bi-diagram-3'],
                ['label' => 'Data Pelanggan',         'url' => 'owner/pelanggan',     'icon' => 'bi-people'],
                ['label' => 'Interaksi & Follow-Up',  'url' => 'owner/interaksi',     'icon' => 'bi-chat-left-text'],
                ['label' => 'Sales Pipeline',         'url' => 'owner/pipeline',      'icon' => 'bi-kanban'],
                ['label' => 'Tiket Komplain',         'url' => 'owner/komplain',      'icon' => 'bi-headset'],
                ['label' => 'Kotak Masuk Digital',    'url' => 'owner/inbox',         'icon' => 'bi-inboxes'],
                ['label' => 'Otomatisasi & Email',    'url' => 'owner/otomatisasi',   'icon' => 'bi-envelope-paper'],
                ['label' => 'Keranjang Aktif',        'url' => 'owner/keranjang',     'icon' => 'bi-cart-check'],
                ['label' => 'Transaksi & Pengiriman', 'url' => 'owner/transaksi',     'icon' => 'bi-receipt'],
                ['label' => 'Katalog Produk',         'url' => 'owner/produk',        'icon' => 'bi-box-seam'],
                ['label' => 'Voucher & Promo',        'url' => 'owner/promo',         'icon' => 'bi-ticket-perforated'],
                ['label' => 'Rating & Ulasan',        'url' => 'owner/ulasan',        'icon' => 'bi-star'],
                ['label' => 'Profil & Target Toko',   'url' => 'owner/profil',        'icon' => 'bi-shop'],
            ],
            'Tim, Audit & Pelaporan' => [
                ['label' => 'Kelola Staff & CS',      'url' => 'owner/staff',         'icon' => 'bi-person-badge'],
                ['label' => 'Log Aktivitas',          'url' => 'owner/log-aktivitas', 'icon' => 'bi-shield-check'],
                ['label' => 'Laporan Penjualan',      'url' => 'owner/laporan',       'icon' => 'bi-file-earmark-bar-graph'],
                ['label' => 'Dokumentasi UMKM',       'url' => 'dokumentasi',         'icon' => 'bi-images'],
            ],
        ],
        'cs' => [
            'Layanan CS & Sales' => [
                ['label' => 'Dashboard CS & Sales',   'url' => 'cs/dashboard',        'icon' => 'bi-speedometer2'],
                ['label' => 'Data Pelanggan',         'url' => 'cs/pelanggan',        'icon' => 'bi-people'],
                ['label' => 'Interaksi & Follow-Up',  'url' => 'cs/interaksi',        'icon' => 'bi-chat-left-text'],
                ['label' => 'Sales Pipeline',         'url' => 'cs/pipeline',         'icon' => 'bi-kanban'],
                ['label' => 'Tiket Komplain',         'url' => 'cs/komplain',         'icon' => 'bi-headset'],
                ['label' => 'Kotak Masuk Digital',    'url' => 'cs/inbox',            'icon' => 'bi-inboxes'],
                ['label' => 'Log Aktivitas',          'url' => 'cs/log-aktivitas',    'icon' => 'bi-shield-check'],
            ],
        ],
        default => [
            'Operasional Harian' => [
                ['label' => 'Dashboard Operasional',  'url' => 'admin/dashboard',     'icon' => 'bi-speedometer2'],
                ['label' => 'Kasir Langsung POS',     'url' => 'admin/kasir',         'icon' => 'bi-calculator'],
                ['label' => 'Transaksi & Bukti',      'url' => 'admin/transaksi',     'icon' => 'bi-receipt-cutoff'],
                ['label' => 'Katalog Produk',         'url' => 'admin/produk',        'icon' => 'bi-box-seam'],
                ['label' => 'Data Pelanggan',         'url' => 'admin/pelanggan',     'icon' => 'bi-people'],
                ['label' => 'Interaksi & Follow-Up',  'url' => 'admin/interaksi',     'icon' => 'bi-chat-left-text'],
                ['label' => 'Sales Pipeline',         'url' => 'admin/pipeline',      'icon' => 'bi-kanban'],
                ['label' => 'Tiket Komplain',         'url' => 'admin/komplain',      'icon' => 'bi-headset'],
                ['label' => 'Kotak Masuk Digital',    'url' => 'admin/inbox',         'icon' => 'bi-inboxes'],
                ['label' => 'Keranjang Aktif',        'url' => 'admin/keranjang',     'icon' => 'bi-cart-check'],
                ['label' => 'Voucher & Promo',        'url' => 'admin/promo',         'icon' => 'bi-ticket-perforated'],
                ['label' => 'Rating & Ulasan',        'url' => 'admin/ulasan',        'icon' => 'bi-star'],
                ['label' => 'Log Aktivitas',          'url' => 'admin/log-aktivitas', 'icon' => 'bi-shield-check'],
                ['label' => 'Dokumentasi UMKM',       'url' => 'dokumentasi',         'icon' => 'bi-images'],
            ],
        ],
    };
?>
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col border-r border-momo-200 bg-white transition-transform duration-200 dark:border-plum-800 dark:bg-plum-900 lg:sticky lg:top-0 lg:h-screen">
    <!-- Brand -->
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-momo-100 px-5 dark:border-plum-800">
        <a href="<?= staff_home_url($role) ?>" class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-momo-500 to-momo-700 text-white shadow-sm">
                <i class="bi bi-water"></i>
            </span>
            <div class="min-w-0 leading-tight">
                <p class="truncate font-display text-sm font-bold text-momo-700 dark:text-momo-300"><?= esc($profilS['nama_toko']) ?></p>
                <p class="text-[11px] font-bold uppercase tracking-wider text-plum-400">Panel <?= esc(role_label($role)) ?></p>
            </div>
        </a>
        <button type="button" @click="sidebarOpen = false" class="rounded-xl p-1 text-plum-500 hover:bg-momo-100 dark:hover:bg-plum-800 lg:hidden" aria-label="Tutup Menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Staff Badge -->
    <div class="mx-4 mt-4 flex items-center gap-3 rounded-2xl bg-momo-50 p-3 dark:bg-plum-800/70">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-momo-600 text-sm font-bold text-white">
            <?= esc(mb_strtoupper(mb_substr((string) session('nama'), 0, 1))) ?>
        </span>
        <div class="min-w-0">
            <p class="truncate text-sm font-bold text-plum-900 dark:text-white"><?= esc(session('nama')) ?></p>
            <span class="inline-block rounded-full bg-momo-200/80 px-2 py-0.5 text-[10px] font-extrabold uppercase text-momo-800 dark:bg-momo-900/50 dark:text-momo-200">
                <?= esc(role_label($role)) ?>
            </span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="mt-4 flex-1 space-y-1 overflow-y-auto px-3 pb-4">
        <?php foreach ($sections as $secTitle => $menus): ?>
            <p class="px-3 pb-1 pt-2 first:pt-0 text-[11px] font-extrabold uppercase tracking-wider text-plum-400">
                <?= esc($secTitle) ?>
            </p>
            <?php foreach ($menus as $m):
                $aktif = str_starts_with($uriNow, $m['url']);
            ?>
                <a href="<?= site_url($m['url']) ?>"
                   class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-bold transition <?= $aktif ? 'bg-momo-600 text-white shadow-md shadow-momo-200 dark:shadow-none' : 'text-plum-700 hover:bg-momo-100/70 hover:text-momo-700 dark:text-plum-200 dark:hover:bg-plum-800' ?>">
                    <i class="bi <?= esc($m['icon']) ?> text-base"></i>
                    <span><?= esc($m['label']) ?></span>
                </a>
            <?php endforeach ?>
        <?php endforeach ?>
    </nav>

    <!-- Bottom Links -->
    <div class="border-t border-momo-100 p-3 text-xs font-bold dark:border-plum-800">
        <a href="<?= site_url('/') ?>" target="_blank" class="flex items-center gap-2.5 rounded-2xl px-3 py-2 text-plum-600 hover:bg-momo-50 dark:text-plum-300 dark:hover:bg-plum-800">
            <i class="bi bi-box-arrow-up-right text-momo-600"></i> Lihat Katalog Publik
        </a>
        <a href="<?= site_url('akun') ?>" class="flex items-center gap-2.5 rounded-2xl px-3 py-2 text-plum-600 hover:bg-momo-50 dark:text-plum-300 dark:hover:bg-plum-800">
            <i class="bi bi-person-gear text-momo-600"></i> Pengaturan Akun
        </a>
        <a href="<?= site_url('logout') ?>" class="flex items-center gap-2.5 rounded-2xl px-3 py-2 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</aside>
