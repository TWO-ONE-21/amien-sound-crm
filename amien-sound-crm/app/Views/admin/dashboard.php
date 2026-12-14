<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- 8 Kartu KPI Operasional Admin -->
<section class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" data-live-dashboard-url="<?= site_url('admin/dashboard/data') ?>">
    <a href="<?= site_url('admin/transaksi?status=Menunggu+Konfirmasi') ?>" class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm transition hover:border-momo-400 dark:border-plum-800 dark:bg-plum-900">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-plum-500">Menunggu Konfirmasi</span>
            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-amber-100 text-amber-700"><i class="bi bi-hourglass-split"></i></span>
        </div>
        <p class="mt-2 text-2xl font-extrabold" data-live-pending><?= (int) $pendingCount ?></p>
        <p class="text-[11px] text-plum-400">Pesanan baru perlu diproses</p>
    </a>

    <a href="<?= site_url('admin/transaksi?payment=proof_uploaded') ?>" class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm transition hover:border-momo-400 dark:border-plum-800 dark:bg-plum-900">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-plum-500">Verifikasi Bukti Bayar</span>
            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-momo-100 text-momo-700"><i class="bi bi-receipt-cutoff"></i></span>
        </div>
        <p class="mt-2 text-2xl font-extrabold text-momo-600 dark:text-momo-300" data-live-proofs><?= (int) $proofPending ?></p>
        <p class="text-[11px] text-plum-400">Transfer &amp; QRIS menunggu cek</p>
    </a>

    <a href="<?= site_url('admin/transaksi?status=Diproses') ?>" class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm transition hover:border-momo-400 dark:border-plum-800 dark:bg-plum-900">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-plum-500">Pesanan Aktif</span>
            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-sky-100 text-sky-700"><i class="bi bi-truck"></i></span>
        </div>
        <p class="mt-2 text-2xl font-extrabold" data-live-active><?= (int) $activeCount ?></p>
        <p class="text-[11px] text-plum-400">Diproses / siap diambil / dikirim</p>
    </a>

    <div class="rounded-3xl bg-gradient-to-br from-momo-600 to-momo-700 p-5 text-white shadow-md">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-momo-100">Omzet Selesai Hari Ini</span>
            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-white/20"><i class="bi bi-cash-stack"></i></span>
        </div>
        <p class="mt-2 text-2xl font-extrabold" data-live-revenue><?= rupiah($todayRevenue) ?></p>
        <p class="text-[11px] text-momo-100"><span data-live-today-orders><?= (int) $todayOrders ?></span> transaksi selesai hari ini</p>
    </div>

    <a href="<?= site_url('admin/produk') ?>" class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm transition hover:border-momo-400 dark:border-plum-800 dark:bg-plum-900">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-plum-500">Produk Stok Menipis</span>
            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-rose-100 text-rose-700"><i class="bi bi-exclamation-triangle"></i></span>
        </div>
        <p class="mt-2 text-2xl font-extrabold text-rose-600"><?= (int) $lowStockCount ?></p>
        <p class="text-[11px] text-plum-400">Di bawah batas minimum stok</p>
    </a>

    <a href="<?= site_url('admin/keranjang') ?>" class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm transition hover:border-momo-400 dark:border-plum-800 dark:bg-plum-900">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-plum-500">Keranjang Belum Checkout</span>
            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-amber-100 text-amber-700"><i class="bi bi-cart-dash"></i></span>
        </div>
        <p class="mt-2 text-2xl font-extrabold" data-live-carts><?= (int) $activeCarts ?></p>
        <p class="text-[11px] text-plum-400">Pelanggan potensial follow-up</p>
    </a>

    <a href="<?= site_url('admin/pelanggan') ?>" class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm transition hover:border-momo-400 dark:border-plum-800 dark:bg-plum-900">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-plum-500">Member Baru (7 Hari)</span>
            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700"><i class="bi bi-person-plus"></i></span>
        </div>
        <p class="mt-2 text-2xl font-extrabold">+<?= (int) $memberBaru7h ?></p>
        <p class="text-[11px] text-plum-400">Pendaftaran member baru</p>
    </a>

    <a href="<?= site_url('admin/ulasan') ?>" class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm transition hover:border-momo-400 dark:border-plum-800 dark:bg-plum-900">
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-plum-500">Rating Kepuasan</span>
            <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-amber-100 text-amber-600"><i class="bi bi-star-fill"></i></span>
        </div>
        <p class="mt-2 text-2xl font-extrabold"><?= number_format((float) ($ratingToko['avg_rating'] ?? 0), 1, ',', '.') ?> / 5,0</p>
        <p class="text-[11px] text-plum-400"><?= (int) ($ratingToko['total_ulasan'] ?? 0) ?> ulasan masuk</p>
    </a>
</section>

<!-- Quick Action Bar -->
<div class="mb-6 flex flex-wrap gap-2.5">
    <a href="<?= site_url('admin/kasir') ?>" class="inline-flex items-center gap-2 rounded-full bg-momo-600 px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-momo-700">
        <i class="bi bi-calculator-fill"></i> Buka Kasir POS
    </a>
    <a href="<?= site_url('admin/produk') ?>" class="inline-flex items-center gap-2 rounded-full border border-momo-300 bg-white px-5 py-2.5 text-xs font-bold text-momo-700 hover:bg-momo-50 dark:border-plum-700 dark:bg-plum-900 dark:text-momo-300">
        <i class="bi bi-plus-circle"></i> Kelola / Tambah Produk
    </a>
    <a href="<?= site_url('admin/transaksi?payment=proof_uploaded') ?>" class="inline-flex items-center gap-2 rounded-full border border-momo-300 bg-white px-5 py-2.5 text-xs font-bold text-momo-700 hover:bg-momo-50 dark:border-plum-700 dark:bg-plum-900 dark:text-momo-300">
        <i class="bi bi-check2-square"></i> Cek Bukti Pembayaran (<?= (int) $proofPending ?>)
    </a>
</div>

<?= view('shared/executive_indicators_card', ['execIndicators' => $execIndicators ?? [], 'baseRoute' => 'admin']) ?>

<div class="grid gap-6 lg:grid-cols-12">
    <!-- Pesanan Terbaru -->
    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-8">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-base font-bold">Transaksi Terbaru</h2>
            <a href="<?= site_url('admin/transaksi') ?>" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="border-b border-momo-100 text-[11px] uppercase text-plum-500 dark:border-plum-800">
                    <tr>
                        <th class="py-2.5 pr-3">Faktur</th>
                        <th class="py-2.5 pr-3">Pelanggan</th>
                        <th class="py-2.5 pr-3">Bayar</th>
                        <th class="py-2.5 pr-3">Total</th>
                        <th class="py-2.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-momo-100 dark:divide-plum-800" data-live-recent-orders>
                    <?php foreach ($recentOrders as $ord):
                        $st    = status_pesanan_badge($ord['status']);
                        $stByr = status_bayar_badge($ord);
                    ?>
                        <tr>
                            <td class="py-3 pr-3 font-bold">
                                <a href="<?= site_url('admin/transaksi/' . $ord['id']) ?>" class="text-momo-600 hover:underline dark:text-momo-300"><?= esc($ord['kode_invoice'] ?: ('#' . $ord['id'])) ?></a>
                            </td>
                            <td class="py-3 pr-3">
                                <?php if (! empty($ord['member_id'])): ?>
                                    <a href="<?= site_url('admin/pelanggan/' . $ord['member_id']) ?>" class="font-semibold hover:text-momo-600"><?= esc($ord['nama_pelanggan'] ?: $ord['member_nama']) ?></a>
                                <?php else: ?>
                                    <span><?= esc($ord['nama_pelanggan'] ?: 'Pembeli Umum') ?></span>
                                <?php endif ?>
                            </td>
                            <td class="py-3 pr-3 text-xs">
                                <span class="rounded-full bg-plum-100 px-2 py-0.5 font-bold text-plum-700 dark:bg-plum-800 dark:text-plum-200"><?= esc($stByr['label']) ?></span>
                            </td>
                            <td class="py-3 pr-3 font-bold"><?= rupiah($ord['total']) ?></td>
                            <td class="py-3">
                                <span class="rounded-full bg-momo-100 px-2.5 py-0.5 text-[11px] font-bold text-momo-800 dark:bg-plum-800 dark:text-momo-300"><?= esc($st['label']) ?></span>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Stok Menipis & Ulasan Terbaru -->
    <div class="space-y-6 lg:col-span-4">
        <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base font-bold text-rose-600 dark:text-rose-400"><i class="bi bi-exclamation-circle me-1.5"></i>Stok Menipis</h2>
                <a href="<?= site_url('admin/produk') ?>" class="text-xs font-bold text-momo-600 hover:underline">Restock</a>
            </div>
            <?php if (empty($lowStocks)): ?>
                <p class="text-xs text-plum-500">Semua stok produk dalam kondisi aman.</p>
            <?php else: ?>
                <ul class="space-y-2.5 text-xs">
                    <?php foreach ($lowStocks as $ls): ?>
                        <li class="flex items-center justify-between gap-2 rounded-2xl bg-rose-50/80 p-2.5 dark:bg-rose-950/30">
                            <div class="min-w-0">
                                <p class="truncate font-bold"><?= esc($ls['nmproduk']) ?></p>
                                <p class="text-[11px] text-plum-500"><?= esc($ls['kategori']) ?> &middot; Min <?= (int) $ls['min_stok'] ?></p>
                            </div>
                            <span class="shrink-0 rounded-full bg-rose-600 px-2.5 py-1 font-extrabold text-white"><?= (int) $ls['stok'] ?> pcs</span>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
        </section>

        <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base font-bold"><i class="bi bi-star-fill me-1.5 text-amber-500"></i>Ulasan Terbaru</h2>
                <a href="<?= site_url('admin/ulasan') ?>" class="text-xs font-bold text-momo-600 hover:underline">Kelola</a>
            </div>
            <?php if (empty($recentReviews)): ?>
                <p class="text-xs text-plum-500">Belum ada ulasan masuk.</p>
            <?php else: ?>
                <div class="space-y-3 text-xs">
                    <?php foreach ($recentReviews as $rv): ?>
                        <div class="rounded-2xl bg-momo-50/70 p-3 dark:bg-plum-800/50">
                            <div class="flex justify-between">
                                <strong class="truncate"><?= esc($rv['nama_member'] ?: 'Pelanggan') ?></strong>
                                <span class="text-amber-500"><?= str_repeat('★', (int) $rv['rating']) ?></span>
                            </div>
                            <p class="mt-1 line-clamp-2 text-plum-600 dark:text-plum-300"><?= esc($rv['ulasan'] ?: '-') ?></p>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
