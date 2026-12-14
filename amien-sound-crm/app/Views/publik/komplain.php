<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-momo-50/40 px-3.5 py-2.5 text-xs focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800'; ?>
<section class="mx-auto max-w-6xl space-y-6 px-4 py-10">
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-[2rem] bg-gradient-to-r from-momo-600 to-momo-700 p-6 text-white shadow-lg sm:p-8">
        <div>
            <span class="mb-2 inline-block rounded-full bg-white/20 px-3 py-1 text-xs font-bold">Portal Layanan Pelanggan</span>
            <h1 class="text-2xl font-bold sm:text-3xl">Komplain &amp; Bantuan Pesanan</h1>
            <p class="mt-1 text-xs text-momo-100">Laporkan kendala joran, reel, salah kirim umpan, atau pengiriman langsung dari akun Anda.</p>
        </div>
        <span class="rounded-2xl bg-white/15 px-4 py-2 text-xs font-bold">Total Tiket Anda: <?= count($tickets ?? []) ?></span>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <form action="<?= site_url('komplain/kirim') ?>" method="post"
              class="h-fit space-y-4 rounded-[2rem] border border-momo-200 bg-white p-6 text-xs shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-5">
            <?= csrf_field() ?>
            <h2 class="flex items-center gap-2 font-display text-base font-bold text-plum-900 dark:text-white">
                <i class="bi bi-plus-circle-fill text-momo-600"></i>
                Buat Tiket Komplain Baru
            </h2>
            <div>
                <label class="font-bold">Terkait Pesanan (Opsional)</label>
                <select name="pesanan_id" class="<?= $input ?>">
                    <option value="">-- Tidak terkait invoice tertentu --</option>
                    <?php foreach ($orders ?? [] as $o): ?>
                        <option value="<?= (int) $o['id'] ?>"><?= esc($o['kode_invoice']) ?> &middot; <?= rupiah($o['total']) ?> (<?= esc($o['status']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold">Kategori Keluhan</label>
                    <select name="kategori_masalah" class="<?= $input ?>">
                        <option value="Barang Kurang / Salah">Barang Kurang / Salah</option>
                        <option value="Kualitas Alat / Umpan">Kualitas Alat / Umpan</option>
                        <option value="Pengiriman">Pengiriman</option>
                        <option value="Pembayaran">Pembayaran</option>
                        <option value="Layanan Toko">Layanan Toko</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold">Prioritas</label>
                    <select name="prioritas" class="<?= $input ?>">
                        <option value="normal">Normal</option>
                        <option value="tinggi">Tinggi</option>
                        <option value="mendesak">Mendesak</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="font-bold">Judul Keluhan *</label>
                <input type="text" name="judul" required placeholder="Mis. Ukuran kail tidak sesuai pesanan" class="<?= $input ?>">
            </div>
            <div>
                <label class="font-bold">Uraian Detail *</label>
                <textarea name="deskripsi" rows="4" required placeholder="Jelaskan kendala Anda agar tim CS kami segera menindaklanjuti..." class="<?= $input ?>"></textarea>
            </div>
            <button type="submit" class="w-full rounded-full bg-momo-600 py-3 text-sm font-extrabold text-white shadow-md hover:bg-momo-700">
                Kirim Tiket Komplain
            </button>
        </form>

        <div class="overflow-hidden rounded-[2rem] border border-momo-200 bg-white shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-7">
            <div class="border-b border-momo-100 px-6 py-4 dark:border-plum-800">
                <h2 class="font-display text-base font-bold text-plum-900 dark:text-white">Riwayat Tiket Komplain Saya</h2>
                <p class="text-xs text-plum-500 dark:text-plum-300">Klik tiket untuk melihat percakapan dan membalas tim CS Amien Sound.</p>
            </div>
            <div class="divide-y divide-momo-100 dark:divide-plum-800">
                <?php if (empty($tickets)): ?>
                    <p class="p-8 text-center text-xs text-plum-400">Anda belum memiliki tiket komplain.</p>
                <?php endif; ?>
                <?php foreach ($tickets ?? [] as $t): ?>
                    <?php
                    $stColor = match ($t['status']) {
                        'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                        'diproses' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                        default    => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
                    };
                    ?>
                    <a href="<?= site_url('komplain/' . (int) $t['id']) ?>" class="block space-y-1.5 p-5 text-xs transition hover:bg-momo-50/50 dark:hover:bg-plum-800/40">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono font-bold text-momo-600 dark:text-momo-300"><?= esc($t['nomor_tiket']) ?></span>
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase <?= esc($stColor) ?>"><?= esc($t['status']) ?></span>
                        </div>
                        <p class="text-sm font-extrabold text-plum-900 dark:text-white"><?= esc($t['judul']) ?></p>
                        <p class="line-clamp-2 text-plum-500 dark:text-plum-300"><?= esc($t['deskripsi']) ?></p>
                        <div class="flex justify-between pt-1 text-[11px] text-plum-400">
                            <span><?= esc($t['kategori_masalah']) ?><?= ! empty($t['kode_invoice']) ? ' &middot; ' . esc($t['kode_invoice']) : '' ?></span>
                            <span>Diperbarui <?= esc(indo_date($t['updated_at'], true)) ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
