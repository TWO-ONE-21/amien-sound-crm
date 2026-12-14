<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
    $tier  = $rfm['tier'] ?? tier_member_info(0);
    $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800';
?>
<section class="mx-auto max-w-6xl px-4 py-10">
    <h1 class="mb-6 text-3xl font-bold text-plum-900 dark:text-white">Profil &amp; Loyalitas Member</h1>

    <!-- Kartu Status RFM + Poin + Tier -->
    <div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl bg-gradient-to-br from-momo-600 to-momo-700 p-5 text-white shadow-md">
            <p class="text-xs font-semibold text-momo-100">Segmen RFM Otomatis</p>
            <p class="mt-1 text-2xl font-bold"><?= esc($rfm['segment_label']) ?></p>
            <p class="mt-1 text-xs text-momo-100">Skor <?= (int) $rfm['total_score'] ?>/15 (R:<?= (int) $rfm['r_score'] ?> F:<?= (int) $rfm['f_score'] ?> M:<?= (int) $rfm['m_score'] ?>)</p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-5 dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-semibold text-plum-500">Badge Tier (Gamifikasi)</p>
            <p class="mt-1 text-2xl font-bold text-momo-600 dark:text-momo-300"><i class="bi bi-award-fill me-1"></i><?= esc($tier['label']) ?></p>
            <p class="mt-1 text-xs text-plum-500">
                <?= $tier['next_label'] ? 'Menuju ' . esc($tier['next_label']) . ' (' . rupiah($tier['next_min']) . ')' : 'Tier tertinggi tercapai!' ?>
            </p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-5 dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-semibold text-plum-500">Poin Belanja Aktif</p>
            <p class="mt-1 text-2xl font-bold text-plum-900 dark:text-white"><?= (int) ($member['poin'] ?? 0) ?> Poin</p>
            <p class="mt-1 text-xs text-plum-500">Senilai <?= rupiah((int) ($member['poin'] ?? 0) * 100) ?> potongan</p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-5 dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-semibold text-plum-500">Total Belanja Selesai</p>
            <p class="mt-1 text-2xl font-bold text-plum-900 dark:text-white"><?= rupiah($rfm['monetary']) ?></p>
            <p class="mt-1 text-xs text-plum-500"><?= (int) $rfm['frequency'] ?> transaksi selesai</p>
        </div>
    </div>

    <div class="grid gap-8 lg:grid-cols-12">
        <!-- Form Edit Profil -->
        <form action="<?= site_url('member/profil/simpan') ?>" method="post" class="space-y-4 rounded-[2rem] border border-momo-200 bg-white p-6 dark:border-plum-800 dark:bg-plum-900 lg:col-span-5">
            <?= csrf_field() ?>
            <h2 class="text-lg font-bold">Pengaturan Data Akun</h2>
            <label class="block text-xs font-bold">Nama Lengkap
                <input type="text" name="nama" value="<?= esc(old('nama', $member['nama'] ?? ''), 'attr') ?>" required class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Username
                <input type="text" name="username" value="<?= esc(old('username', $member['username'] ?? ''), 'attr') ?>" required class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Email
                <input type="email" name="email" value="<?= esc(old('email', $member['email'] ?? ''), 'attr') ?>" required class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">No. HP / WhatsApp
                <input type="tel" name="no_hp" value="<?= esc(old('no_hp', $member['no_hp'] ?? ''), 'attr') ?>" required class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Tanggal Lahir
                <input type="date" name="tanggal_lahir" value="<?= esc(old('tanggal_lahir', $member['tanggal_lahir'] ?? ''), 'attr') ?>" class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Alamat Pengiriman
                <textarea name="alamat" rows="2" class="<?= $input ?>"><?= esc(old('alamat', $member['alamat'] ?? '')) ?></textarea>
            </label>
            <label class="block text-xs font-bold">Password Baru (opsional)
                <input type="password" name="password" minlength="6" autocomplete="new-password" placeholder="Kosongkan jika tidak diganti" class="<?= $input ?>">
            </label>
            <button type="submit" class="w-full rounded-full bg-momo-600 py-2.5 text-sm font-bold text-white hover:bg-momo-700">Simpan Perubahan</button>
        </form>

        <!-- Riwayat Belanja Terakhir -->
        <div class="rounded-[2rem] border border-momo-200 bg-white p-6 dark:border-plum-800 dark:bg-plum-900 lg:col-span-7">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold">Riwayat Pesanan Terakhir</h2>
                <a href="<?= site_url('pesanan') ?>" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">Kelola Semua Pesanan</a>
            </div>
            <?php if (empty($riwayat)): ?>
                <p class="text-sm text-plum-500">Belum ada riwayat pesanan.</p>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($riwayat as $r): $st = status_pesanan_badge($r['status']); ?>
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-momo-100 bg-momo-50/50 p-3.5 text-sm dark:border-plum-800 dark:bg-plum-800/40">
                            <div>
                                <p class="font-bold"><?= esc($r['kode_invoice'] ?: ('Pesanan #' . $r['id'])) ?></p>
                                <p class="text-xs text-plum-500"><?= esc(indo_date($r['created_at'], true)) ?> &middot; <?= esc(metode_bayar_label($r['pembayaran'])) ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-extrabold text-momo-600 dark:text-momo-300"><?= rupiah($r['total']) ?></p>
                                <span class="inline-block rounded-full bg-momo-100 px-2.5 py-0.5 text-[11px] font-bold text-momo-700 dark:bg-plum-700 dark:text-momo-200"><?= esc($st['label']) ?></span>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
