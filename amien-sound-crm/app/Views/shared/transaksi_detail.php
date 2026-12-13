<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
    $inv      = $pesanan['kode_invoice'] ?: ('#' . $pesanan['id']);
    $st       = status_pesanan_badge($pesanan['status']);
    $stByr    = status_bayar_badge($pesanan);
    $bukti    = (string) ($pesanan['bukti_bayar'] ?? '');
    $buktiUrl = $bukti !== '' ? base_url($bukti) : '';
    $isImg    = $bukti !== '' && in_array(strtolower(pathinfo($bukti, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true);
    $bankInfo = ($pesanan['pembayaran'] === 'transfer') ? bank_toko_info($pesanan['bank_tujuan'] ?? null) : null;
    $opsiNext = \App\Models\PesananModel::ALUR[$pesanan['status']] ?? [];
?>
<div class="mb-4 flex flex-wrap items-center justify-between gap-2">
    <a href="<?= site_url($baseRoute . '/transaksi') ?>" class="inline-flex items-center gap-1.5 text-sm font-bold text-momo-600 hover:underline dark:text-momo-300">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Transaksi
    </a>
    <div class="flex gap-2">
        <?php if (! empty($pesanan['member_id'])): ?>
            <a href="<?= site_url($baseRoute . '/pelanggan/' . $pesanan['member_id']) ?>" class="rounded-full border border-momo-300 bg-white px-4 py-1.5 text-xs font-bold text-momo-700 hover:bg-momo-50 dark:border-plum-700 dark:bg-plum-900 dark:text-momo-300">
                <i class="bi bi-person-badge me-1"></i>Profil Pelanggan
            </a>
        <?php endif ?>
        <a href="<?= site_url($baseRoute . '/transaksi/struk/' . $pesanan['id']) ?>" target="_blank" class="rounded-full bg-momo-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-momo-700">
            <i class="bi bi-printer me-1"></i>Cetak Struk
        </a>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-12">
    <!-- Kiri: Info Pesanan, Item & Bukti Bayar -->
    <div class="space-y-6 lg:col-span-7">
        <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <div class="mb-4 flex flex-wrap items-start justify-between gap-2 border-b border-momo-100 pb-3 dark:border-plum-800">
                <div>
                    <h2 class="text-xl font-bold"><?= esc($inv) ?></h2>
                    <p class="text-xs text-plum-500"><?= esc(indo_date($pesanan['created_at'], true)) ?> &middot; Kanal: <?= ($pesanan['channel'] ?? 'online') === 'kasir' ? 'Kasir POS' : 'Online' ?></p>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <span class="rounded-full bg-plum-100 px-3 py-1 text-xs font-bold text-plum-700 dark:bg-plum-800 dark:text-plum-200"><?= esc($stByr['label']) ?></span>
                    <span class="rounded-full bg-momo-100 px-3 py-1 text-xs font-bold text-momo-800 dark:bg-plum-800 dark:text-momo-300"><?= esc($st['label']) ?></span>
                </div>
            </div>

            <div class="grid gap-3 text-xs sm:grid-cols-2">
                <div class="rounded-2xl bg-momo-50/70 p-3 dark:bg-plum-800/50">
                    <p class="font-bold text-momo-600 dark:text-momo-300">Pelanggan</p>
                    <p class="mt-0.5 text-sm font-bold"><?= esc($pesanan['nama_pelanggan'] ?: ($pesanan['member_nama'] ?? 'Pembeli Umum')) ?></p>
                    <p class="text-plum-500"><?= esc($pesanan['member_hp'] ?: '-') ?></p>
                </div>
                <div class="rounded-2xl bg-momo-50/70 p-3 dark:bg-plum-800/50">
                    <p class="font-bold text-momo-600 dark:text-momo-300">Pengiriman / Pengambilan</p>
                    <p class="mt-0.5 font-bold"><?= ($pesanan['metode_pemenuhan'] ?? 'pickup') === 'antar' ? 'Antar Kurir' : 'Ambil di Toko' ?></p>
                    <p class="text-plum-500"><?= esc($pesanan['alamat'] ?: '-') ?></p>
                </div>
            </div>

            <!-- Rincian Item -->
            <div class="mt-5 divide-y divide-momo-100 text-sm dark:divide-plum-800">
                <?php foreach ($pesanan['items'] as $it): ?>
                    <div class="flex items-center justify-between py-2.5">
                        <div>
                            <p class="font-bold"><?= esc($it['nmproduk']) ?></p>
                            <p class="text-xs text-plum-500"><?= (int) $it['qty'] ?> &times; <?= rupiah($it['harga']) ?></p>
                        </div>
                        <p class="font-bold"><?= rupiah((int) $it['harga'] * (int) $it['qty']) ?></p>
                    </div>
                <?php endforeach ?>
            </div>

            <dl class="mt-4 space-y-1.5 border-t border-momo-100 pt-3 text-sm dark:border-plum-800">
                <div class="flex justify-between"><dt class="text-plum-500">Subtotal</dt><dd><?= rupiah($pesanan['subtotal']) ?></dd></div>
                <?php if ((int) $pesanan['diskon'] > 0): ?>
                    <div class="flex justify-between text-emerald-600"><dt>Diskon (<?= esc($pesanan['kode_kupon'] ?: '-') ?>)</dt><dd>-<?= rupiah($pesanan['diskon']) ?></dd></div>
                <?php endif ?>
                <?php if ((int) $pesanan['poin_dipakai'] > 0): ?>
                    <div class="flex justify-between text-emerald-600"><dt>Potongan Poin (<?= (int) $pesanan['poin_dipakai'] ?>)</dt><dd>-<?= rupiah((int) $pesanan['poin_dipakai'] * \App\Models\PesananModel::NILAI_POIN) ?></dd></div>
                <?php endif ?>
                <div class="flex justify-between"><dt class="text-plum-500">Ongkir</dt><dd><?= rupiah($pesanan['ongkir'] ?? 0) ?></dd></div>
                <div class="flex justify-between border-t border-momo-100 pt-2 text-base font-extrabold dark:border-plum-800"><dt>Total</dt><dd class="text-momo-600 dark:text-momo-400"><?= rupiah($pesanan['total']) ?></dd></div>
            </dl>
        </section>

        <!-- Bukti Pembayaran Transfer / QRIS Statis -->
        <?php if (in_array($pesanan['pembayaran'], ['transfer', 'qris'], true)): ?>
            <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-base font-bold"><i class="bi bi-image me-1.5 text-momo-600"></i>Bukti Pembayaran (<?= esc(metode_bayar_label($pesanan['pembayaran'])) ?>)</h3>
                    <?php if ($bankInfo): ?>
                        <span class="text-xs font-bold text-plum-500"><?= esc($bankInfo['bank']) ?> &middot; <?= esc($bankInfo['nomor']) ?></span>
                    <?php endif ?>
                </div>

                <?php if ($buktiUrl !== ''): ?>
                    <?php if ($isImg): ?>
                        <button type="button" @click="$store.lightbox.show('<?= esc($buktiUrl, 'js') ?>', 'Bukti Pembayaran <?= esc($inv, 'js') ?>')"
                                class="group relative block overflow-hidden rounded-2xl border border-momo-200 dark:border-plum-700">
                            <img src="<?= esc($buktiUrl, 'attr') ?>" alt="Bukti pembayaran" class="max-h-72 w-auto object-contain transition group-hover:scale-105">
                            <span class="absolute bottom-2 right-2 rounded-full bg-plum-900/75 px-3 py-1 text-xs font-bold text-white"><i class="bi bi-zoom-in me-1"></i>Perbesar</span>
                        </button>
                    <?php else: ?>
                        <a href="<?= esc($buktiUrl, 'attr') ?>" target="_blank" class="inline-flex items-center gap-2 rounded-full border border-momo-300 px-4 py-2 text-xs font-bold text-momo-700">
                            <i class="bi bi-file-earmark-pdf"></i> Buka Dokumen Bukti Bayar
                        </a>
                    <?php endif ?>
                <?php else: ?>
                    <p class="rounded-2xl bg-amber-50 p-3 text-xs font-semibold text-amber-800 dark:bg-amber-950/40 dark:text-amber-200">
                        Pelanggan belum mengunggah foto bukti pembayaran.
                    </p>
                <?php endif ?>
            </section>
        <?php endif ?>
    </div>

    <!-- Kanan: Panel Aksi Admin & Ulasan -->
    <div class="space-y-6 lg:col-span-5">
        <?php if (! empty($canManage)): ?>
            <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
                <h3 class="mb-3 text-base font-bold">Kontrol Status &amp; Verifikasi</h3>
                <p class="mb-4 text-xs text-plum-500"><strong>Catatan saat ini:</strong> <?= esc($pesanan['catatan_tracking'] ?: '-') ?></p>

                <?php if (($pesanan['status_bayar'] ?? 'unpaid') !== 'paid' && $pesanan['status'] !== 'Dibatalkan'): ?>
                    <form action="<?= site_url('admin/transaksi/verifikasi/' . $pesanan['id']) ?>" method="post" class="mb-4">
                        <?= csrf_field() ?>
                        <button type="submit" class="w-full rounded-full bg-emerald-600 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-700">
                            <i class="bi bi-patch-check-fill me-1.5"></i>Verifikasi Pembayaran Lunas
                        </button>
                    </form>
                <?php endif ?>

                <?php if (! empty($opsiNext)): ?>
                    <form action="<?= site_url('admin/transaksi/status/' . $pesanan['id']) ?>" method="post" class="space-y-3 border-t border-momo-100 pt-4 dark:border-plum-800">
                        <?= csrf_field() ?>
                        <label class="block text-xs font-bold">Ubah Status Pesanan
                            <select name="status" class="mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-sm dark:border-plum-700 dark:bg-plum-800">
                                <?php foreach ($opsiNext as $stNext): ?>
                                    <option value="<?= esc($stNext, 'attr') ?>"><?= esc($stNext) ?></option>
                                <?php endforeach ?>
                            </select>
                        </label>
                        <label class="block text-xs font-bold">Catatan Tracking (opsional)
                            <input type="text" name="catatan_tracking" placeholder="Misal: Pesanan siap diambil di kasir / diantar kurir"
                                   class="mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2 text-sm dark:border-plum-700 dark:bg-plum-800">
                        </label>
                        <button type="submit" class="w-full rounded-full bg-momo-600 py-2.5 text-xs font-bold text-white hover:bg-momo-700">
                            <i class="bi bi-arrow-repeat me-1"></i>Simpan Status Pesanan
                        </button>
                    </form>
                <?php else: ?>
                    <p class="rounded-2xl bg-momo-50 p-3 text-xs font-semibold text-plum-600 dark:bg-plum-800 dark:text-plum-300">
                        Pesanan sudah berada pada status akhir (<?= esc($pesanan['status']) ?>).
                    </p>
                <?php endif ?>
            </section>
        <?php endif ?>

        <!-- Ulasan & Balasan -->
        <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <h3 class="mb-3 text-base font-bold"><i class="bi bi-star-fill me-1.5 text-amber-500"></i>Rating &amp; Ulasan</h3>
            <?php if (! $ulasan): ?>
                <p class="text-xs text-plum-500">Pelanggan belum memberikan ulasan untuk pesanan ini.</p>
            <?php else: ?>
                <p class="text-lg text-amber-500"><?= str_repeat('★', (int) $ulasan['rating']) . str_repeat('☆', 5 - (int) $ulasan['rating']) ?></p>
                <p class="mt-1.5 text-sm"><?= esc($ulasan['ulasan'] ?: '-') ?></p>
                <?php if (! empty($ulasan['balasan_admin'])): ?>
                    <div class="mt-3 rounded-2xl border-l-4 border-momo-500 bg-momo-50/70 p-3 text-xs dark:bg-plum-800/60">
                        <p class="font-bold text-momo-700 dark:text-momo-300">Balasan <?= esc(ucfirst((string) $ulasan['role_pembalas'])) ?>:</p>
                        <p class="mt-0.5"><?= esc($ulasan['balasan_admin']) ?></p>
                    </div>
                <?php endif ?>
                <form action="<?= site_url($baseRoute . '/ulasan/balas/' . $ulasan['id']) ?>" method="post" class="mt-4 space-y-2">
                    <?= csrf_field() ?>
                    <textarea name="balasan_admin" rows="2" required placeholder="Tulis balasan untuk pelanggan..."
                              class="w-full rounded-2xl border border-momo-200 bg-white px-3 py-2 text-xs dark:border-plum-700 dark:bg-plum-800"><?= esc($ulasan['balasan_admin'] ?? '') ?></textarea>
                    <button type="submit" class="rounded-full bg-momo-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-momo-700">Kirim Balasan</button>
                </form>
            <?php endif ?>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
