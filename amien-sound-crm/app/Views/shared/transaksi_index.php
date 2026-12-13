<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <!-- Filter Bar -->
    <form method="get" action="<?= site_url($baseRoute . '/transaksi') ?>" class="mb-5 flex flex-wrap items-center gap-2.5">
        <input type="text" name="q" value="<?= esc($search ?? '', 'attr') ?>" placeholder="Cari kode AMS / nama pelanggan..."
               class="w-full rounded-full border border-momo-200 bg-momo-50/50 px-4 py-2 text-xs focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800 sm:w-56">
        <select name="status" class="rounded-full border border-momo-200 bg-white px-3.5 py-2 text-xs font-bold dark:border-plum-700 dark:bg-plum-800">
            <option value="all">Semua Status</option>
            <?php foreach (['Menunggu Konfirmasi', 'Diproses', 'Siap Diambil', 'Dikirim', 'Selesai', 'Dibatalkan'] as $stOpt): ?>
                <option value="<?= esc($stOpt, 'attr') ?>" <?= ($status ?? 'all') === $stOpt ? 'selected' : '' ?>><?= esc($stOpt) ?></option>
            <?php endforeach ?>
        </select>
        <select name="channel" class="rounded-full border border-momo-200 bg-white px-3.5 py-2 text-xs font-bold dark:border-plum-700 dark:bg-plum-800">
            <option value="all">Semua Kanal</option>
            <option value="online" <?= ($channel ?? 'all') === 'online' ? 'selected' : '' ?>>Online</option>
            <option value="kasir" <?= ($channel ?? 'all') === 'kasir' ? 'selected' : '' ?>>Kasir POS</option>
        </select>
        <button type="submit" class="rounded-full bg-momo-600 px-4 py-2 text-xs font-bold text-white hover:bg-momo-700">Filter</button>
        <a href="<?= site_url($baseRoute . '/transaksi?payment=proof_uploaded') ?>"
           class="rounded-full px-4 py-2 text-xs font-bold <?= ($payment ?? 'all') === 'proof_uploaded' ? 'bg-amber-500 text-white' : 'border border-amber-300 bg-amber-50 text-amber-800 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300' ?>">
            <i class="bi bi-image me-1"></i>Perlu Cek Bukti (<?= (int) ($proofPending ?? 0) ?>)
        </a>
        <?php if (($status ?? 'all') !== 'all' || ($channel ?? 'all') !== 'all' || ($payment ?? 'all') !== 'all' || ($search ?? '') !== ''): ?>
            <a href="<?= site_url($baseRoute . '/transaksi') ?>" class="text-xs font-bold text-plum-500 hover:text-momo-600">Reset</a>
        <?php endif ?>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="border-b border-momo-100 text-[11px] uppercase text-plum-500 dark:border-plum-800">
                <tr>
                    <th class="py-3 pr-3">Faktur &amp; Tanggal</th>
                    <th class="py-3 pr-3">Pelanggan</th>
                    <th class="py-3 pr-3">Kanal / Kirim</th>
                    <th class="py-3 pr-3">Pembayaran &amp; Bukti</th>
                    <th class="py-3 pr-3">Total</th>
                    <th class="py-3 pr-3">Status</th>
                    <th class="py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-momo-100 dark:divide-plum-800" data-live-orders-body>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" class="py-8 text-center text-plum-500">Belum ada data transaksi sesuai filter.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $ord):
                        $st       = status_pesanan_badge($ord['status']);
                        $stByr    = status_bayar_badge($ord);
                        $bukti    = (string) ($ord['bukti_bayar'] ?? '');
                        $buktiUrl = $bukti !== '' ? base_url($bukti) : '';
                        $isImg    = $bukti !== '' && in_array(strtolower(pathinfo($bukti, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true);
                    ?>
                        <tr>
                            <td class="py-3 pr-3">
                                <a href="<?= site_url($baseRoute . '/transaksi/' . $ord['id']) ?>" class="font-extrabold text-momo-600 hover:underline dark:text-momo-300"><?= esc($ord['kode_invoice'] ?: ('#' . $ord['id'])) ?></a>
                                <p class="text-[11px] text-plum-400"><?= esc(indo_date($ord['created_at'], true)) ?></p>
                            </td>
                            <td class="py-3 pr-3">
                                <?php if (! empty($ord['member_id'])): ?>
                                    <a href="<?= site_url($baseRoute . '/pelanggan/' . $ord['member_id']) ?>" class="font-bold hover:text-momo-600"><?= esc($ord['nama_pelanggan'] ?: $ord['member_nama']) ?></a>
                                <?php else: ?>
                                    <span class="font-semibold"><?= esc($ord['nama_pelanggan'] ?: 'Pembeli Umum') ?></span>
                                <?php endif ?>
                                <p class="text-[11px] text-plum-400"><?= count($ord['items']) ?> item</p>
                            </td>
                            <td class="py-3 pr-3 text-xs">
                                <span class="rounded-full bg-momo-50 px-2 py-0.5 font-bold text-momo-700 dark:bg-plum-800 dark:text-momo-300"><?= ($ord['channel'] ?? 'online') === 'kasir' ? 'Kasir POS' : 'Online' ?></span>
                                <p class="mt-0.5 text-[11px] text-plum-400"><?= ($ord['metode_pemenuhan'] ?? 'pickup') === 'antar' ? 'Antar Kurir' : 'Ambil di Toko' ?></p>
                            </td>
                            <td class="py-3 pr-3 text-xs">
                                <p class="font-bold"><?= esc(metode_bayar_label($ord['pembayaran'])) ?></p>
                                <span class="inline-block rounded-full bg-plum-100 px-2 py-0.5 text-[10px] font-bold text-plum-700 dark:bg-plum-800 dark:text-plum-200"><?= esc($stByr['label']) ?></span>
                                <?php if ($buktiUrl !== ''): ?>
                                    <?php if ($isImg): ?>
                                        <button type="button" @click="$store.lightbox.show('<?= esc($buktiUrl, 'js') ?>', 'Bukti Bayar <?= esc($ord['kode_invoice'] ?: ('#' . $ord['id']), 'js') ?>')"
                                                class="mt-1 inline-flex items-center gap-1 rounded-full bg-momo-100 px-2 py-0.5 text-[10px] font-bold text-momo-700 hover:bg-momo-600 hover:text-white">
                                            <i class="bi bi-image"></i> Lihat Bukti
                                        </button>
                                    <?php else: ?>
                                        <a href="<?= esc($buktiUrl, 'attr') ?>" target="_blank" class="mt-1 inline-block text-[10px] font-bold text-momo-600 underline">Buka PDF</a>
                                    <?php endif ?>
                                <?php endif ?>
                            </td>
                            <td class="py-3 pr-3 font-extrabold"><?= rupiah($ord['total']) ?></td>
                            <td class="py-3 pr-3">
                                <span class="rounded-full bg-momo-100 px-2.5 py-0.5 text-[11px] font-bold text-momo-800 dark:bg-plum-800 dark:text-momo-300"><?= esc($st['label']) ?></span>
                            </td>
                            <td class="py-3 text-right">
                                <a href="<?= site_url($baseRoute . '/transaksi/' . $ord['id']) ?>" class="rounded-full bg-momo-600 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-momo-700">
                                    <?= ! empty($canManage) ? 'Kelola' : 'Detail' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
