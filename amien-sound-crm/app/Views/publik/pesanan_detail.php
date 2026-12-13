<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
    $inv      = $pesanan['kode_invoice'] ?: ('Pesanan #' . $pesanan['id']);
    $st       = status_pesanan_badge($pesanan['status']);
    $stByr    = status_bayar_badge($pesanan);
    $isPaid   = (($pesanan['status_bayar'] ?? 'unpaid') === 'paid');
    $isCancel = ($pesanan['status'] === 'Dibatalkan');
    $bankInfo = ($pesanan['pembayaran'] === 'transfer') ? bank_toko_info($pesanan['bank_tujuan'] ?? null) : null;
    $qrisUrl  = base_url($profil['qris_image'] ?: 'uploads/toko/qris-statis.svg');
    $bukti    = (string) ($pesanan['bukti_bayar'] ?? '');
    $buktiUrl = $bukti !== '' ? base_url($bukti) : '';
    $buktiExt = $bukti !== '' ? strtolower(pathinfo($bukti, PATHINFO_EXTENSION)) : '';
    $isImgBukti = in_array($buktiExt, ['jpg', 'jpeg', 'png', 'webp'], true);

    $stepIdx = match ($pesanan['status']) {
        'Menunggu Konfirmasi', 'Menunggu Pembayaran' => 1,
        'Diproses'                                   => 2,
        'Siap Diambil', 'Dikirim'                    => 3,
        'Selesai'                                    => 4,
        default                                      => 0,
    };
    $step3Label = ($pesanan['metode_pemenuhan'] ?? 'pickup') === 'antar' ? '3. Sedang Dikirim' : '3. Siap Diambil';
?>
<section class="mx-auto max-w-5xl px-4 py-10"
         data-live-order-url="<?= site_url('pesanan/status/' . $pesanan['id']) ?>"
         data-live-order-sig="<?= esc($pesanan['status'] . '|' . ($pesanan['status_bayar'] ?? 'unpaid') . '|' . ($ulasan['balasan_admin'] ?? ''), 'attr') ?>">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="<?= site_url('pesanan') ?>" class="inline-flex items-center gap-1.5 text-sm font-bold text-momo-600 hover:underline dark:text-momo-300">
            <i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-momo-100 px-3 py-1 text-xs font-bold text-momo-800 dark:bg-plum-800 dark:text-momo-300"><?= esc($st['label']) ?></span>
            <a href="<?= site_url('pesanan/struk/' . $pesanan['id']) ?>" target="_blank" class="rounded-full border border-momo-300 bg-white px-4 py-1.5 text-xs font-bold text-momo-700 hover:bg-momo-50 dark:border-plum-700 dark:bg-plum-900 dark:text-momo-300">
                <i class="bi bi-printer me-1"></i>Cetak Faktur
            </a>
        </div>
    </div>

    <!-- Stepper Pelacakan Pesanan (Alur Ala Kopi Kenangan) -->
    <div class="mb-6 rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h1 class="text-2xl font-bold text-plum-900 dark:text-white"><?= esc($inv) ?></h1>
                <p class="text-xs text-plum-500">Dibuat pada <?= esc(indo_date($pesanan['created_at'], true)) ?></p>
            </div>
            <span class="rounded-full bg-plum-100 px-3 py-1 text-xs font-bold text-plum-700 dark:bg-plum-800 dark:text-plum-200"><?= esc($stByr['label']) ?></span>
        </div>

        <?php if (! $isCancel): ?>
            <div class="mt-5 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                <?php foreach ([1 => '1. Menunggu Konfirmasi', 2 => '2. Diproses', 3 => $step3Label, 4 => '4. Selesai Diterima'] as $idx => $lbl):
                    $aktif = $stepIdx >= $idx;
                ?>
                    <div class="rounded-2xl border p-3 text-center text-xs font-bold <?= $aktif ? 'border-momo-500 bg-momo-600 text-white shadow-sm' : 'border-momo-100 bg-momo-50/50 text-plum-400 dark:border-plum-800 dark:bg-plum-800/40' ?>">
                        <?= esc($lbl) ?>
                    </div>
                <?php endforeach ?>
            </div>
        <?php else: ?>
            <div class="mt-4 rounded-2xl bg-rose-50 p-3 text-xs font-bold text-rose-700 dark:bg-rose-950/60 dark:text-rose-200">
                <i class="bi bi-x-circle-fill me-1"></i>Pesanan ini telah dibatalkan.
            </div>
        <?php endif ?>

        <p class="mt-4 text-xs text-plum-600 dark:text-plum-300">
            <strong>Info Status:</strong> <?= esc($pesanan['catatan_tracking'] ?: 'Menunggu pembaruan dari admin.') ?>
        </p>

        <div class="mt-4 flex flex-wrap gap-3">
            <?php if (in_array($pesanan['status'], ['Siap Diambil', 'Dikirim'], true)): ?>
                <form action="<?= site_url('pesanan/terima/' . $pesanan['id']) ?>" method="post" onsubmit="return confirm('Pastikan barang sudah diterima dengan baik. Lanjutkan konfirmasi selesai?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="rounded-full bg-emerald-600 px-6 py-2.5 text-sm font-bold text-white shadow-md hover:bg-emerald-700">
                        <i class="bi bi-check2-circle me-1.5"></i>Pesanan Diterima / Selesai
                    </button>
                </form>
            <?php endif ?>

            <?php if (in_array($pesanan['status'], ['Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Diproses'], true)): ?>
                <form action="<?= site_url('pesanan/batal/' . $pesanan['id']) ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini? Stok dan poin yang digunakan akan dikembalikan.')">
                    <?= csrf_field() ?>
                    <button type="submit" class="rounded-full border border-rose-300 px-5 py-2.5 text-xs font-bold text-rose-600 hover:bg-rose-50 dark:border-rose-800 dark:hover:bg-rose-950/40">
                        Batalkan Pesanan
                    </button>
                </form>
            <?php endif ?>
        </div>
    </div>

    <!-- Box Pembayaran Transfer Bank atau QRIS Statis -->
    <?php if (in_array($pesanan['pembayaran'], ['transfer', 'qris'], true)): ?>
        <div class="mb-6 rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-bold">
                    <i class="bi <?= $pesanan['pembayaran'] === 'qris' ? 'bi-qr-code-scan' : 'bi-bank' ?> me-2 text-momo-600"></i>
                    <?= $pesanan['pembayaran'] === 'qris' ? 'Pembayaran QRIS Statis Toko' : 'Pembayaran ' . esc($bankInfo['bank'] ?? 'Transfer Bank') ?>
                </h2>
                <span class="rounded-full px-3 py-1 text-xs font-bold <?= $isPaid ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' ?>">
                    <?= esc($stByr['label']) ?>
                </span>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <!-- Info Rekening / Gambar QRIS Statis -->
                <div class="rounded-2xl border border-momo-100 bg-momo-50/70 p-4 dark:border-plum-800 dark:bg-plum-800/50">
                    <?php if ($pesanan['pembayaran'] === 'transfer'): ?>
                        <p class="text-xs text-plum-500">Bank Tujuan</p>
                        <p class="text-base font-bold"><?= esc($bankInfo['bank'] ?? 'Transfer Bank') ?></p>

                        <p class="mt-3 text-xs text-plum-500">Nomor Rekening</p>
                        <div class="mt-0.5 flex items-center justify-between gap-2">
                            <strong class="text-lg tracking-wide text-momo-700 dark:text-momo-300"><?= esc($bankInfo['nomor'] ?? 'xyz') ?></strong>
                            <button type="button" onclick="salinTeks('<?= esc($bankInfo['nomor'] ?? '', 'js') ?>', 'Nomor rekening disalin')"
                                    class="rounded-full border border-momo-300 bg-white px-3 py-1 text-xs font-bold text-momo-700 hover:bg-momo-600 hover:text-white dark:border-plum-600 dark:bg-plum-900 dark:text-momo-300">
                                <i class="bi bi-clipboard me-1"></i>Salin
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-plum-500">a.n. <strong><?= esc($bankInfo['atas_nama'] ?? 'xyz') ?></strong></p>
                    <?php else: ?>
                        <div class="text-center">
                            <button type="button" @click="$store.lightbox.show('<?= esc($qrisUrl, 'js') ?>', 'QRIS Statis <?= esc($namaToko, 'js') ?>')">
                                <img src="<?= esc($qrisUrl, 'attr') ?>" alt="QRIS Statis" class="mx-auto h-52 w-auto rounded-2xl border border-momo-200">
                                <span class="mt-1.5 block text-xs font-bold text-momo-600"><i class="bi bi-zoom-in me-1"></i>Klik untuk perbesar QRIS</span>
                            </button>
                        </div>
                    <?php endif ?>

                    <div class="mt-4 flex items-center justify-between gap-2 border-t border-momo-200/70 pt-3 dark:border-plum-700">
                        <div>
                            <p class="text-xs text-plum-500">Total Pembayaran</p>
                            <p class="text-xl font-extrabold text-momo-600 dark:text-momo-400"><?= rupiah($pesanan['total']) ?></p>
                        </div>
                        <button type="button" onclick="salinTeks('<?= (int) $pesanan['total'] ?>', 'Nominal transfer disalin')"
                                class="rounded-full border border-momo-300 bg-white px-3 py-1.5 text-xs font-bold text-momo-700 hover:bg-momo-600 hover:text-white dark:border-plum-600 dark:bg-plum-900 dark:text-momo-300">
                            <i class="bi bi-clipboard me-1"></i>Salin Nominal
                        </button>
                    </div>
                </div>

                <!-- Preview & Upload Bukti Pembayaran -->
                <div class="space-y-4">
                    <?php if ($buktiUrl !== ''): ?>
                        <div>
                            <p class="mb-2 text-xs font-bold text-plum-500">Bukti Pembayaran Terunggah</p>
                            <?php if ($isImgBukti): ?>
                                <button type="button" @click="$store.lightbox.show('<?= esc($buktiUrl, 'js') ?>', 'Bukti Pembayaran <?= esc($inv, 'js') ?>')"
                                        class="group relative block overflow-hidden rounded-2xl border border-momo-200 dark:border-plum-700">
                                    <img src="<?= esc($buktiUrl, 'attr') ?>" alt="Bukti bayar" class="h-44 w-full max-w-xs object-cover transition group-hover:scale-105">
                                    <span class="absolute bottom-2 right-2 rounded-full bg-plum-900/75 px-2.5 py-1 text-[11px] font-semibold text-white"><i class="bi bi-zoom-in me-1"></i>Perbesar</span>
                                </button>
                            <?php else: ?>
                                <a href="<?= esc($buktiUrl, 'attr') ?>" target="_blank" class="inline-flex items-center gap-1.5 rounded-full border border-momo-300 px-4 py-2 text-xs font-bold text-momo-700">
                                    <i class="bi bi-file-earmark-pdf"></i> Buka File Bukti Bayar
                                </a>
                            <?php endif ?>
                        </div>
                    <?php endif ?>

                    <?php if (! $isPaid && ! $isCancel): ?>
                        <form action="<?= site_url('pesanan/bukti/' . $pesanan['id']) ?>" method="post" enctype="multipart/form-data" class="space-y-3">
                            <?= csrf_field() ?>
                            <label class="block text-xs font-bold">
                                <?= $buktiUrl !== '' ? 'Ganti Bukti Pembayaran' : 'Unggah Bukti Pembayaran (JPG/PNG/WEBP/PDF)' ?>
                                <input type="file" name="bukti_bayar" accept="image/*,.pdf" required
                                       class="mt-1.5 block w-full rounded-2xl border border-momo-200 bg-white px-3 py-2 text-xs dark:border-plum-700 dark:bg-plum-800">
                            </label>
                            <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white hover:bg-momo-700">
                                <i class="bi bi-upload me-1"></i><?= $buktiUrl !== '' ? 'Perbarui Bukti' : 'Kirim Bukti Pembayaran' ?>
                            </button>
                        </form>
                    <?php endif ?>
                </div>
            </div>
        </div>
    <?php endif ?>

    <!-- Rincian Item & Biaya -->
    <div class="mb-6 grid gap-6 md:grid-cols-12">
        <div class="rounded-3xl border border-momo-200 bg-white p-6 dark:border-plum-800 dark:bg-plum-900 md:col-span-7">
            <h2 class="mb-4 text-base font-bold">Rincian Produk</h2>
            <div class="divide-y divide-momo-100 text-sm dark:divide-plum-800">
                <?php foreach ($pesanan['items'] as $it): ?>
                    <div class="flex items-center justify-between gap-3 py-2.5">
                        <div>
                            <p class="font-bold"><?= esc($it['nmproduk']) ?></p>
                            <p class="text-xs text-plum-500"><?= (int) $it['qty'] ?> &times; <?= rupiah($it['harga']) ?><?= ! empty($it['catatan_item']) ? ' · ' . esc($it['catatan_item']) : '' ?></p>
                        </div>
                        <p class="font-bold text-momo-600 dark:text-momo-400"><?= rupiah((int) $it['harga'] * (int) $it['qty']) ?></p>
                    </div>
                <?php endforeach ?>
            </div>
        </div>

        <div class="rounded-3xl border border-momo-200 bg-white p-6 text-sm dark:border-plum-800 dark:bg-plum-900 md:col-span-5">
            <h2 class="mb-4 text-base font-bold">Ringkasan Pembayaran</h2>
            <dl class="space-y-2">
                <div class="flex justify-between"><dt class="text-plum-500">Pemenuhan</dt><dd class="font-semibold"><?= ($pesanan['metode_pemenuhan'] ?? 'pickup') === 'antar' ? 'Antar Kurir' : 'Ambil di Toko' ?></dd></div>
                <?php if (! empty($pesanan['kurir'])): ?>
                    <div class="flex justify-between"><dt class="text-plum-500">Kurir</dt><dd class="text-right text-xs font-semibold"><?= esc($pesanan['kurir']) ?></dd></div>
                <?php endif ?>
                <div class="flex justify-between"><dt class="text-plum-500">Alamat</dt><dd class="max-w-[60%] text-right text-xs font-semibold"><?= esc($pesanan['alamat'] ?: '-') ?></dd></div>
                <div class="flex justify-between border-t border-momo-100 pt-2 dark:border-plum-800"><dt class="text-plum-500">Subtotal</dt><dd><?= rupiah($pesanan['subtotal']) ?></dd></div>
                <?php if ((int) $pesanan['diskon'] > 0): ?>
                    <div class="flex justify-between text-emerald-600"><dt>Diskon <?= esc($pesanan['kode_kupon'] ?: '') ?></dt><dd>-<?= rupiah($pesanan['diskon']) ?></dd></div>
                <?php endif ?>
                <?php if ((int) $pesanan['poin_dipakai'] > 0): ?>
                    <div class="flex justify-between text-emerald-600"><dt>Poin Dipakai (<?= (int) $pesanan['poin_dipakai'] ?>)</dt><dd>-<?= rupiah((int) $pesanan['poin_dipakai'] * \App\Models\PesananModel::NILAI_POIN) ?></dd></div>
                <?php endif ?>
                <div class="flex justify-between"><dt class="text-plum-500">Ongkos Kirim</dt><dd><?= (int) ($pesanan['ongkir'] ?? 0) > 0 ? rupiah($pesanan['ongkir']) : 'Gratis' ?></dd></div>
                <div class="flex justify-between border-t border-momo-100 pt-2 text-base font-extrabold dark:border-plum-800"><dt>Total</dt><dd class="text-momo-600 dark:text-momo-400"><?= rupiah($pesanan['total']) ?></dd></div>
                <div class="flex justify-between text-xs text-momo-600 dark:text-momo-300"><dt>Poin Didapat</dt><dd>+<?= (int) $pesanan['poin_didapat'] ?> poin</dd></div>
            </dl>
        </div>
    </div>

    <!-- Box Rating & Ulasan -->
    <?php if ($pesanan['status'] === 'Selesai'): ?>
        <div id="ulasan" class="scroll-mt-20 rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <h2 class="mb-3 text-lg font-bold"><i class="bi bi-star-fill me-2 text-amber-500"></i>Rating &amp; Ulasan Pelanggan</h2>
            <?php if ($ulasan): ?>
                <div class="rounded-2xl border border-momo-100 bg-momo-50/60 p-4 dark:border-plum-800 dark:bg-plum-800/40">
                    <div class="flex items-center justify-between">
                        <span class="text-lg text-amber-500"><?= str_repeat('★', (int) $ulasan['rating']) . str_repeat('☆', 5 - (int) $ulasan['rating']) ?></span>
                        <span class="text-xs text-plum-400"><?= esc(indo_date($ulasan['created_at'], true)) ?></span>
                    </div>
                    <?php if (! empty($ulasan['ulasan'])): ?>
                        <p class="mt-2 text-sm"><?= esc($ulasan['ulasan']) ?></p>
                    <?php endif ?>
                    <?php if (! empty($ulasan['balasan_admin'])): ?>
                        <div class="mt-3 rounded-xl border-l-4 border-momo-500 bg-white p-3 text-xs dark:bg-plum-900">
                            <p class="font-bold text-momo-600 dark:text-momo-300">Balasan <?= esc(ucfirst((string) ($ulasan['role_pembalas'] ?: 'Toko'))) ?>:</p>
                            <p class="mt-1"><?= esc($ulasan['balasan_admin']) ?></p>
                        </div>
                    <?php endif ?>
                </div>
            <?php else: ?>
                <form action="<?= site_url('pesanan/rating/' . $pesanan['id']) ?>" method="post" x-data="{ stars: 5 }" class="space-y-4">
                    <?= csrf_field() ?>
                    <div>
                        <p class="mb-1.5 text-xs font-bold">Pilih Penilaian Bintang</p>
                        <div class="flex items-center gap-2">
                            <input type="hidden" name="rating" :value="stars">
                            <template x-for="n in [1,2,3,4,5]" :key="n">
                                <button type="button" @click="stars = n" class="text-3xl transition hover:scale-110"
                                        :class="n <= stars ? 'text-amber-400' : 'text-plum-300 dark:text-plum-700'">★</button>
                            </template>
                            <span class="ms-2 text-xs font-bold text-plum-500" x-text="stars + ' / 5 Bintang'"></span>
                        </div>
                    </div>
                    <label class="block text-xs font-bold">Tulis Ulasan Anda (opsional)
                        <textarea name="ulasan" rows="3" placeholder="Ceritakan pengalaman belanja joran, umpan, atau pelayanan kami..."
                                  class="mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800"></textarea>
                    </label>
                    <button type="submit" class="rounded-full bg-momo-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-momo-700">
                        <i class="bi bi-send-fill me-1.5"></i>Kirim Rating &amp; Ulasan
                    </button>
                </form>
            <?php endif ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
