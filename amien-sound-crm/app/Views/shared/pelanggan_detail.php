<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
    $tier = $rfm['tier'] ?? tier_member_info(0);
    $buktiOrders = array_values(array_filter($orders, static fn ($o) => ! empty($o['bukti_bayar'])));
?>
<div class="mb-4">
    <a href="<?= site_url($baseRoute . '/pelanggan') ?>" class="inline-flex items-center gap-1.5 text-sm font-bold text-momo-600 hover:underline dark:text-momo-300">
        <i class="bi bi-arrow-left"></i> Kembali ke Data Pelanggan
    </a>
</div>

<div class="mb-6 grid gap-6 md:grid-cols-2">
    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <h2 class="mb-3 text-base font-bold">Profil Member</h2>
        <dl class="space-y-1.5 text-sm">
            <div class="flex justify-between gap-2"><dt class="text-plum-500">Nama</dt><dd class="font-bold"><?= esc($member['nama']) ?> (@<?= esc($member['username'] ?: '-') ?>)</dd></div>
            <div class="flex justify-between gap-2"><dt class="text-plum-500">Email</dt><dd><?= esc($member['email']) ?></dd></div>
            <div class="flex justify-between gap-2"><dt class="text-plum-500">WhatsApp</dt><dd><?= esc($member['no_hp']) ?></dd></div>
            <div class="flex justify-between gap-2"><dt class="text-plum-500">Alamat</dt><dd class="max-w-[65%] text-right"><?= esc($member['alamat'] ?: '-') ?></dd></div>
            <div class="flex justify-between gap-2"><dt class="text-plum-500">Bergabung</dt><dd><?= esc(indo_date($member['created_at'])) ?></dd></div>
        </dl>
    </section>

    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-base font-bold">Loyalitas RFM &amp; Poin</h2>
            <span class="rounded-full bg-momo-600 px-3 py-1 text-xs font-bold text-white"><?= esc($rfm['segment_label']) ?></span>
        </div>
        <dl class="space-y-1.5 text-sm">
            <div class="flex justify-between"><dt class="text-plum-500">Skor RFM</dt><dd class="font-bold"><?= (int) $rfm['total_score'] ?> / 15 (R=<?= (int) $rfm['r_score'] ?>, F=<?= (int) $rfm['f_score'] ?>, M=<?= (int) $rfm['m_score'] ?>)</dd></div>
            <div class="flex justify-between"><dt class="text-plum-500">Badge Tier &amp; Poin</dt><dd class="font-bold text-momo-600 dark:text-momo-300"><?= esc($tier['label']) ?> &middot; <?= (int) ($member['poin'] ?? 0) ?> Poin</dd></div>
            <div class="flex justify-between"><dt class="text-plum-500">Transaksi Selesai</dt><dd class="font-bold"><?= (int) $rfm['frequency'] ?>x (<?= rupiah($rfm['monetary']) ?>)</dd></div>
        </dl>
        <p class="mt-3 rounded-2xl bg-momo-50 p-3 text-xs text-plum-600 dark:bg-plum-800/60 dark:text-plum-300">
            <strong>Rekomendasi Aksi CRM:</strong> <?= esc($rfm['segment_action']) ?>
        </p>
    </section>
</div>

<!-- Galeri Langsung Bukti Transfer / QRIS Pelanggan (Wajib Pak Nasrun) -->
<section id="bukti" class="mb-6 rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <h2 class="mb-3 text-base font-bold"><i class="bi bi-images me-1.5 text-momo-600"></i>Bukti Pembayaran Pelanggan (<?= count($buktiOrders) ?>)</h2>
    <?php if (empty($buktiOrders)): ?>
        <p class="text-xs text-plum-500">Belum ada bukti transfer atau QRIS yang diunggah pelanggan ini.</p>
    <?php else: ?>
        <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            <?php foreach ($buktiOrders as $bo):
                $url   = base_url($bo['bukti_bayar']);
                $isImg = in_array(strtolower(pathinfo($bo['bukti_bayar'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true);
                $inv   = $bo['kode_invoice'] ?: ('#' . $bo['id']);
            ?>
                <div class="overflow-hidden rounded-2xl border border-momo-200 bg-momo-50/50 dark:border-plum-700 dark:bg-plum-800/50">
                    <?php if ($isImg): ?>
                        <button type="button" @click="$store.lightbox.show('<?= esc($url, 'js') ?>', 'Bukti Pembayaran <?= esc($inv . ' — ' . $member['nama'], 'js') ?>')" class="block w-full">
                            <img src="<?= esc($url, 'attr') ?>" alt="Bukti <?= esc($inv, 'attr') ?>" class="h-40 w-full object-cover">
                        </button>
                    <?php else: ?>
                        <a href="<?= esc($url, 'attr') ?>" target="_blank" class="flex h-40 items-center justify-center text-sm font-bold text-momo-600"><i class="bi bi-file-earmark-pdf me-1 text-2xl"></i>Buka PDF</a>
                    <?php endif ?>
                    <div class="p-3 text-xs">
                        <a href="<?= site_url($baseRoute . '/transaksi/' . $bo['id']) ?>" class="font-extrabold text-momo-600 hover:underline"><?= esc($inv) ?></a>
                        <p class="font-bold"><?= rupiah($bo['total']) ?> &middot; <?= esc(metode_bayar_label($bo['pembayaran'])) ?></p>
                        <p class="text-[11px] text-plum-400"><?= ($bo['status_bayar'] ?? 'unpaid') === 'paid' ? 'Lunas' : 'Menunggu Verifikasi' ?></p>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>

<!-- Riwayat Pesanan Member -->
<section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <h2 class="mb-4 text-base font-bold">Riwayat Pesanan &amp; Bukti Transfer</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="border-b border-momo-100 text-[11px] uppercase text-plum-500 dark:border-plum-800">
                <tr>
                    <th class="py-2.5 pr-3">Faktur</th>
                    <th class="py-2.5 pr-3">Tanggal</th>
                    <th class="py-2.5 pr-3">Item</th>
                    <th class="py-2.5 pr-3">Pembayaran &amp; Bukti</th>
                    <th class="py-2.5 pr-3">Total</th>
                    <th class="py-2.5 pr-3">Status</th>
                    <th class="py-2.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" class="py-6 text-center text-plum-500">Belum ada transaksi tercatat.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $ord):
                        $st    = status_pesanan_badge($ord['status']);
                        $stByr = status_bayar_badge($ord);
                        $bukti = (string) ($ord['bukti_bayar'] ?? '');
                        $bUrl  = $bukti !== '' ? base_url($bukti) : '';
                        $isImg = $bukti !== '' && in_array(strtolower(pathinfo($bukti, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true);
                        $inv   = $ord['kode_invoice'] ?: ('#' . $ord['id']);
                    ?>
                        <tr>
                            <td class="py-3 pr-3 font-bold"><a href="<?= site_url($baseRoute . '/transaksi/' . $ord['id']) ?>" class="text-momo-600 hover:underline"><?= esc($inv) ?></a></td>
                            <td class="py-3 pr-3 text-xs text-plum-500"><?= esc(indo_date($ord['created_at'], true)) ?></td>
                            <td class="py-3 pr-3 text-xs"><?= count($ord['items']) ?> item</td>
                            <td class="py-3 pr-3 text-xs">
                                <span class="font-bold"><?= esc(metode_bayar_label($ord['pembayaran'])) ?></span>
                                <span class="ms-1 rounded-full bg-plum-100 px-2 py-0.5 text-[10px] font-bold dark:bg-plum-800"><?= esc($stByr['label']) ?></span>
                                <?php if ($bUrl !== ''): ?>
                                    <div class="mt-1">
                                        <?php if ($isImg): ?>
                                            <button type="button" @click="$store.lightbox.show('<?= esc($bUrl, 'js') ?>', 'Bukti Bayar <?= esc($inv, 'js') ?>')"
                                                    class="inline-flex items-center gap-1.5 rounded-full border border-momo-300 bg-white px-2.5 py-0.5 text-[11px] font-bold text-momo-700 hover:bg-momo-600 hover:text-white dark:bg-plum-800 dark:text-momo-300">
                                                <img src="<?= esc($bUrl, 'attr') ?>" alt="" class="h-4 w-4 rounded object-cover">
                                                <span>Lihat SS Bukti</span>
                                            </button>
                                        <?php else: ?>
                                            <a href="<?= esc($bUrl, 'attr') ?>" target="_blank" class="text-[11px] font-bold text-momo-600 underline">Buka File PDF</a>
                                        <?php endif ?>
                                    </div>
                                <?php endif ?>
                            </td>
                            <td class="py-3 pr-3 font-extrabold"><?= rupiah($ord['total']) ?></td>
                            <td class="py-3 pr-3"><span class="rounded-full bg-momo-100 px-2.5 py-0.5 text-[11px] font-bold text-momo-800 dark:bg-plum-800 dark:text-momo-300"><?= esc($st['label']) ?></span></td>
                            <td class="py-3 text-right"><a href="<?= site_url($baseRoute . '/transaksi/' . $ord['id']) ?>" class="rounded-full border border-momo-300 px-3 py-1 text-xs font-bold text-momo-700 dark:border-plum-600 dark:text-momo-300">Kelola</a></td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
