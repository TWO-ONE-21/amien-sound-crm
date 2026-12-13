<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-lg font-bold">Keranjang Pelanggan Belum Checkout</h2>
            <p class="text-xs text-plum-500">Pelanggan yang sudah memasukkan produk ke keranjang namun belum menyelesaikan pesanan.</p>
        </div>
        <span class="rounded-full bg-momo-100 px-3.5 py-1 text-xs font-bold text-momo-700 dark:bg-plum-800 dark:text-momo-300" data-live-cart-count>
            <?= count($carts) ?> Keranjang Aktif
        </span>
    </div>

    <?php if (empty($carts)): ?>
        <p class="py-10 text-center text-sm text-plum-500">Saat ini tidak ada keranjang yang tertunda.</p>
    <?php else: ?>
        <div class="grid gap-4 md:grid-cols-2" data-live-carts-grid>
            <?php foreach ($carts as $c):
                $wa = wa_link($c['no_hp'] ?? '', 'Halo Kak ' . ($c['nama_member'] ?? '') . ', masih ada ' . (int) $c['jumlah_item'] . ' produk di keranjang Toko Pancing Amien Sound. Ada yang bisa kami bantu?');
            ?>
                <article class="rounded-2xl border border-momo-200 bg-momo-50/50 p-4 dark:border-plum-800 dark:bg-plum-800/40">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <a href="<?= site_url($baseRoute . '/pelanggan/' . $c['member_id']) ?>" class="font-bold text-momo-700 hover:underline dark:text-momo-300"><?= esc($c['nama_member'] ?: 'Member') ?></a>
                            <p class="text-[11px] text-plum-400"><?= esc($c['no_hp'] ?: $c['email']) ?> &middot; Update <?= esc(indo_date($c['updated_at'], true)) ?></p>
                        </div>
                        <span class="rounded-full bg-momo-600 px-2.5 py-0.5 text-[11px] font-bold text-white"><?= (int) $c['jumlah_item'] ?> item</span>
                    </div>

                    <ul class="mt-3 space-y-1 border-y border-momo-100 py-2.5 text-xs dark:border-plum-700">
                        <?php foreach ($c['items'] as $it): ?>
                            <li class="flex justify-between gap-2">
                                <span><?= esc($it['nmproduk'] ?? 'Produk') ?> &times; <?= (int) ($it['qty'] ?? 1) ?></span>
                                <span class="font-bold"><?= rupiah($it['jumlah'] ?? 0) ?></span>
                            </li>
                        <?php endforeach ?>
                    </ul>

                    <div class="mt-3 flex items-center justify-between gap-2">
                        <p class="text-sm font-extrabold text-momo-600 dark:text-momo-300">Subtotal: <?= rupiah($c['subtotal']) ?></p>
                        <a href="<?= esc($wa, 'attr') ?>" <?= $wa !== '#' ? 'target="_blank" rel="noopener"' : '' ?> class="inline-flex items-center gap-1 rounded-full bg-emerald-600 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-emerald-700">
                            <i class="bi bi-whatsapp"></i> Follow-Up WA
                        </a>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
