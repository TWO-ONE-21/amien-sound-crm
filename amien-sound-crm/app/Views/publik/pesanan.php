<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php $tier = $rfm['tier'] ?? tier_member_info(0); ?>
<section class="mx-auto max-w-5xl px-4 py-10">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold text-plum-900 dark:text-white">Pesanan Saya</h1>
            <p class="text-sm text-plum-500">Pantau status pesanan, unggah bukti bayar, dan konfirmasi penerimaan barang.</p>
        </div>
        <a href="<?= site_url('/') ?>#katalog" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white hover:bg-momo-700">
            <i class="bi bi-bag-plus me-1"></i>Belanja Lagi
        </a>
    </div>

    <!-- Ringkasan Loyalitas RFM + Gamifikasi PBL -->
    <div class="mb-8 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl bg-gradient-to-br from-momo-600 to-momo-700 p-4 text-white shadow-md">
            <p class="text-xs text-momo-100">Segmen RFM</p>
            <p class="mt-0.5 text-xl font-bold"><?= esc($rfm['segment_label']) ?></p>
            <p class="text-[11px] text-momo-100">Skor <?= (int) $rfm['total_score'] ?>/15</p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-4 dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs text-plum-500">Badge Tier</p>
            <p class="mt-0.5 text-xl font-bold text-momo-600 dark:text-momo-300"><i class="bi bi-award-fill me-1"></i><?= esc($tier['label']) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-4 dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs text-plum-500">Poin Belanja</p>
            <p class="mt-0.5 text-xl font-bold"><?= (int) ($member['poin'] ?? 0) ?> Poin</p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-4 dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs text-plum-500">Total Belanja Selesai</p>
            <p class="mt-0.5 text-xl font-bold"><?= rupiah($rfm['monetary']) ?></p>
        </div>
    </div>

    <?php if (empty($daftar)): ?>
        <div class="rounded-3xl border border-momo-200 bg-white p-12 text-center text-sm text-plum-500 dark:border-plum-800 dark:bg-plum-900">
            Belum ada pesanan tercatat.
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($daftar as $p):
                $st     = status_pesanan_badge($p['status']);
                $stByr  = status_bayar_badge($p);
                $ulasan = $ulasanMap[(int) $p['id']] ?? null;
                $inv    = $p['kode_invoice'] ?: ('Pesanan #' . $p['id']);
                $toneBg = match ($st['tone']) {
                    'success' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300',
                    'danger'  => 'bg-rose-100 text-rose-800 dark:bg-rose-950/70 dark:text-rose-300',
                    'warning' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300',
                    default   => 'bg-momo-100 text-momo-800 dark:bg-plum-800 dark:text-momo-300',
                };
            ?>
                <article class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm transition hover:border-momo-400 dark:border-plum-800 dark:bg-plum-900">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-momo-100 pb-3 dark:border-plum-800">
                        <div>
                            <a href="<?= site_url('pesanan/' . $p['id']) ?>" class="text-base font-extrabold text-plum-900 hover:text-momo-600 dark:text-white"><?= esc($inv) ?></a>
                            <span class="ms-2 text-xs text-plum-400"><?= esc(indo_date($p['created_at'], true)) ?></span>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="rounded-full bg-plum-100 px-3 py-1 text-[11px] font-bold text-plum-700 dark:bg-plum-800 dark:text-plum-200"><?= esc($stByr['label']) ?></span>
                            <span class="rounded-full px-3 py-1 text-[11px] font-bold <?= $toneBg ?>"><?= esc($st['label']) ?></span>
                        </div>
                    </div>

                    <ul class="mt-3 space-y-1 text-sm">
                        <?php foreach ($p['items'] as $it): ?>
                            <li class="flex justify-between gap-2">
                                <span class="text-plum-700 dark:text-plum-200"><?= esc($it['nmproduk']) ?> <span class="text-plum-400">&times;<?= (int) $it['qty'] ?></span></span>
                                <span class="font-semibold"><?= rupiah((int) $it['harga'] * (int) $it['qty']) ?></span>
                            </li>
                        <?php endforeach ?>
                    </ul>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-momo-100 pt-3 dark:border-plum-800">
                        <div class="text-xs text-plum-500">
                            <span><?= esc(metode_bayar_label($p['pembayaran'])) ?></span>
                            &middot; <span><?= ($p['metode_pemenuhan'] ?? 'pickup') === 'antar' ? 'Antar Kurir' : 'Ambil di Toko' ?></span>
                            <?php if ((int) $p['diskon'] > 0): ?> &middot; <span class="text-emerald-600">Diskon <?= rupiah($p['diskon']) ?></span><?php endif ?>
                            <p class="mt-1 text-base font-extrabold text-momo-600 dark:text-momo-400">Total: <?= rupiah($p['total']) ?></p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <?php if (in_array($p['status'], ['Siap Diambil', 'Dikirim'], true)): ?>
                                <form action="<?= site_url('pesanan/terima/' . $p['id']) ?>" method="post" onsubmit="return confirm('Konfirmasi bahwa pesanan sudah Anda terima dengan baik?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="rounded-full bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">
                                        <i class="bi bi-check2-circle me-1"></i>Pesanan Diterima
                                    </button>
                                </form>
                            <?php elseif ($p['status'] === 'Selesai' && ! $ulasan): ?>
                                <a href="<?= site_url('pesanan/' . $p['id'] . '#ulasan') ?>" class="rounded-full bg-amber-500 px-4 py-2 text-xs font-bold text-white hover:bg-amber-600">
                                    <i class="bi bi-star-fill me-1"></i>Beri Rating
                                </a>
                            <?php elseif ($ulasan): ?>
                                <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-600 dark:bg-amber-950/50 dark:text-amber-300">
                                    <?= str_repeat('★', (int) $ulasan['rating']) ?> Diulas
                                </span>
                            <?php endif ?>

                            <a href="<?= site_url('pesanan/' . $p['id']) ?>" class="rounded-full bg-momo-600 px-4 py-2 text-xs font-bold text-white hover:bg-momo-700">
                                Detail &amp; Lacak
                            </a>
                            <a href="<?= site_url('pesanan/struk/' . $p['id']) ?>" target="_blank" class="rounded-full border border-momo-300 px-3 py-2 text-xs font-bold text-momo-700 hover:bg-momo-50 dark:border-plum-700 dark:text-momo-300">
                                <i class="bi bi-printer"></i>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
