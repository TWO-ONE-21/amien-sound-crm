<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2 text-xs sm:text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800'; ?>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <div>
        <h2 class="text-lg font-bold text-plum-900 dark:text-white"><i class="bi bi-robot me-2 text-momo-600"></i>Mesin Otomatisasi &amp; Notifikasi Email Hybrid</h2>
        <p class="mt-0.5 text-xs text-plum-500">
            Menjalankan ucapan ulang tahun otomatis, voucher win-back pelanggan pasif &ge; <?= (int) ($cfg['inactive_days'] ?? 30) ?> hari, serta pengingat pesanan belum dibayar.
            Terakhir dijalankan: <strong><?= esc($cfg['last_daily_run'] ?: 'Belum pernah') ?></strong>.
        </p>
    </div>
    <form action="<?= site_url('owner/otomatisasi/jalankan') ?>" method="post">
        <?= csrf_field() ?>
        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-momo-600 to-momo-700 px-6 py-2.5 text-xs font-bold text-white shadow-md hover:opacity-95">
            <i class="bi bi-play-circle-fill"></i> Jalankan Otomatisasi Sekarang
        </button>
    </form>
</div>

<div class="grid gap-6 lg:grid-cols-12">
    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-6">
        <h3 class="mb-4 text-base font-bold"><i class="bi bi-sliders me-1.5 text-momo-600"></i>Aturan Otomatisasi &amp; Konfigurasi SMTP</h3>
        <form action="<?= site_url('owner/otomatisasi/simpan') ?>" method="post" class="space-y-4 text-xs">
            <?= csrf_field() ?>
            <div class="space-y-2 rounded-2xl bg-momo-50/70 p-4 dark:bg-plum-800/40">
                <label class="flex items-center gap-2 font-bold">
                    <input type="checkbox" name="enabled" value="1" <?= ! empty($cfg['enabled']) ? 'checked' : '' ?> class="h-4 w-4 rounded text-momo-600">
                    Aktifkan eksekusi harian otomatis saat dashboard dibuka
                </label>
                <label class="flex items-center gap-2 font-semibold">
                    <input type="checkbox" name="birthday_enabled" value="1" <?= ! empty($cfg['birthday_enabled']) ? 'checked' : '' ?> class="h-4 w-4 rounded text-momo-600">
                    Kirim ucapan ulang tahun &amp; notifikasi promo otomatis
                </label>
                <label class="flex items-center gap-2 font-semibold">
                    <input type="checkbox" name="winback_enabled" value="1" <?= ! empty($cfg['winback_enabled']) ? 'checked' : '' ?> class="h-4 w-4 rounded text-momo-600">
                    Kirim promo reaktivasi (win-back) untuk pelanggan lama tidak belanja
                </label>
                <label class="flex items-center gap-2 font-semibold">
                    <input type="checkbox" name="payment_reminder_enabled" value="1" <?= ! empty($cfg['payment_reminder_enabled']) ? 'checked' : '' ?> class="h-4 w-4 rounded text-momo-600">
                    Kirim pengingat pembayaran pesanan transfer/QRIS yang belum lunas
                </label>
            </div>

            <div class="grid gap-3 sm:grid-cols-3">
                <label class="block font-bold">Ambang Pasif (Hari)
                    <input type="number" name="inactive_days" min="7" max="365" value="<?= (int) ($cfg['inactive_days'] ?? 30) ?>" class="<?= $input ?>">
                </label>
                <label class="block font-bold">Kode Kupon Ultah
                    <input type="text" name="birthday_voucher_code" value="<?= esc($cfg['birthday_voucher_code'] ?? 'STRIKE10', 'attr') ?>" class="<?= $input ?>">
                </label>
                <label class="block font-bold">Kode Kupon Win-Back
                    <input type="text" name="winback_voucher_code" value="<?= esc($cfg['winback_voucher_code'] ?? 'WINBACK15K', 'attr') ?>" class="<?= $input ?>">
                </label>
            </div>

            <div class="space-y-3 rounded-2xl border border-momo-100 p-4 dark:border-plum-800">
                <div class="flex items-center justify-between">
                    <p class="font-bold"><i class="bi bi-envelope-at me-1 text-momo-600"></i>Pengiriman SMTP Asli (Opsional)</p>
                    <label class="flex items-center gap-1.5 font-bold text-momo-700 dark:text-momo-300">
                        <input type="checkbox" name="smtp_enabled" value="1" <?= ! empty($cfg['smtp_enabled']) ? 'checked' : '' ?> class="h-4 w-4 rounded text-momo-600">
                        Aktifkan SMTP
                    </label>
                </div>
                <p class="text-[11px] text-plum-500">Jika SMTP dimatikan, seluruh email otomatis tetap tercatat lengkap di Outbox Email untuk pratinjau &amp; pengiriman aman di lingkungan lokal.</p>
                <div class="grid gap-3 sm:grid-cols-3">
                    <label class="block font-bold">SMTP Host
                        <input type="text" name="smtp_host" value="<?= esc($cfg['smtp_host'] ?? 'smtp.gmail.com', 'attr') ?>" class="<?= $input ?>">
                    </label>
                    <label class="block font-bold">Port
                        <input type="number" name="smtp_port" value="<?= (int) ($cfg['smtp_port'] ?? 587) ?>" class="<?= $input ?>">
                    </label>
                    <label class="block font-bold">Enkripsi
                        <select name="smtp_crypto" class="<?= $input ?>">
                            <option value="tls" <?= ($cfg['smtp_crypto'] ?? 'tls') === 'tls' ? 'selected' : '' ?>>TLS</option>
                            <option value="ssl" <?= ($cfg['smtp_crypto'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                            <option value="" <?= ($cfg['smtp_crypto'] ?? '') === '' ? 'selected' : '' ?>>Tanpa Enkripsi</option>
                        </select>
                    </label>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="block font-bold">SMTP User
                        <input type="text" name="smtp_user" value="<?= esc($cfg['smtp_user'] ?? '', 'attr') ?>" class="<?= $input ?>" placeholder="akun@gmail.com">
                    </label>
                    <label class="block font-bold">SMTP App Password
                        <input type="password" name="smtp_pass" class="<?= $input ?>" placeholder="Kosongkan jika tidak diubah">
                    </label>
                    <label class="block font-bold">Nama Pengirim
                        <input type="text" name="from_name" value="<?= esc($cfg['from_name'] ?? 'Toko Pancing Amien Sound', 'attr') ?>" class="<?= $input ?>">
                    </label>
                    <label class="block font-bold">Email Pengirim
                        <input type="email" name="from_email" value="<?= esc($cfg['from_email'] ?? 'halo@amiensound.id', 'attr') ?>" class="<?= $input ?>">
                    </label>
                </div>
            </div>

            <button type="submit" class="rounded-full bg-momo-600 px-6 py-2.5 text-xs font-bold text-white hover:bg-momo-700">
                <i class="bi bi-save me-1"></i>Simpan Pengaturan Otomatisasi
            </button>
        </form>
    </section>

    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-6">
        <h3 class="mb-4 text-base font-bold"><i class="bi bi-send-check-fill me-1.5 text-momo-600"></i>Kirim Email &amp; Notifikasi Personal</h3>
        <form action="<?= site_url('owner/otomatisasi/kirim-manual') ?>" method="post" class="space-y-3 text-xs">
            <?= csrf_field() ?>
            <label class="block font-bold">Pilih Member Tujuan *
                <select name="member_id" required class="<?= $input ?>">
                    <?php foreach ($members as $m): ?>
                        <option value="<?= (int) $m['id'] ?>"><?= esc($m['nama']) ?> &mdash; <?= esc($m['email'] ?: 'Tanpa Email') ?> (<?= esc($m['kategori_pelanggan'] ?? 'Baru') ?>)</option>
                    <?php endforeach ?>
                </select>
            </label>
            <label class="block font-bold">Subjek Email / Notifikasi *
                <input type="text" name="subject" required class="<?= $input ?>" placeholder="Misal: Undangan Promo Restock Joran Carbon & Reel Spinning">
            </label>
            <label class="block font-bold">Isi Pesan *
                <textarea name="message" rows="5" required class="<?= $input ?>" placeholder="Tulis pesan penawaran personal atau ucapan khusus untuk pelanggan..."></textarea>
            </label>
            <button type="submit" class="rounded-full bg-emerald-600 px-6 py-2.5 text-xs font-bold text-white hover:bg-emerald-700">
                <i class="bi bi-envelope-fill me-1"></i>Kirim Email &amp; Notifikasi Member
            </button>
        </form>

        <div class="mt-6 border-t border-momo-100 pt-5 dark:border-plum-800">
            <h4 class="mb-3 text-sm font-bold text-plum-900 dark:text-white"><i class="bi bi-envelope-plus-fill me-1.5 text-momo-600"></i>Kirim Email Kustom (Alamat Email Bebas)</h4>
            <form action="<?= site_url('owner/otomatisasi/kirim-kustom') ?>" method="post" class="space-y-3 text-xs">
                <?= csrf_field() ?>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="block font-bold">Email Tujuan *
                        <input type="email" name="custom_email" required class="<?= $input ?>" placeholder="contoh@gmail.com">
                    </label>
                    <label class="block font-bold">Nama Penerima (Opsional)
                        <input type="text" name="custom_name" class="<?= $input ?>" placeholder="Nama penerima / tamu">
                    </label>
                </div>
                <label class="block font-bold">Subjek Email *
                    <input type="text" name="subject" required class="<?= $input ?>" placeholder="Misal: Uji SMTP Gmail atau Penawaran Khusus">
                </label>
                <label class="block font-bold">Isi Pesan *
                    <textarea name="message" rows="4" required class="<?= $input ?>" placeholder="Tulis isi email kustom untuk alamat email bebas..."></textarea>
                </label>
                <button type="submit" class="rounded-full bg-momo-600 px-6 py-2.5 text-xs font-bold text-white hover:bg-momo-700">
                    <i class="bi bi-send-fill me-1"></i>Kirim Email Kustom
                </button>
            </form>
        </div>

        <div class="mt-6 rounded-2xl border border-momo-100 bg-momo-50/50 p-4 dark:border-plum-800 dark:bg-plum-800/40">
            <h4 class="mb-2 text-xs font-extrabold uppercase text-momo-700 dark:text-momo-300">Ringkasan Target Pelanggan Pasif (&ge; 30 Hari)</h4>
            <?php $dormants = $indicators['dormant_customers'] ?? []; ?>
            <?php if (empty($dormants)): ?>
                <p class="text-xs text-emerald-600">Semua pelanggan aktif berbelanja dalam 30 hari terakhir.</p>
            <?php else: ?>
                <ul class="space-y-1.5 text-xs">
                    <?php foreach ($dormants as $dm): ?>
                        <li class="flex justify-between">
                            <span><?= esc($dm['nama']) ?> (<?= esc($dm['email'] ?? '-') ?>)</span>
                            <strong class="text-amber-700 dark:text-amber-300"><?= (int) $dm['hari_pasif'] ?> hari pasif</strong>
                        </li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
        </div>
    </section>
</div>

<section class="mt-6 rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <h3 class="mb-4 text-base font-bold"><i class="bi bi-mailbox2 me-1.5 text-momo-600"></i>Outbox &amp; Riwayat Pengiriman Email (Terbaru)</h3>
    <?php if (empty($logs)): ?>
        <p class="py-6 text-center text-xs text-plum-500">Belum ada riwayat email otomatis maupun manual.</p>
    <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($logs as $lg): ?>
                <details class="rounded-2xl border border-momo-100 bg-momo-50/40 p-3.5 dark:border-plum-800 dark:bg-plum-800/40">
                    <summary class="flex cursor-pointer flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-momo-100 px-2.5 py-0.5 text-[11px] font-bold text-momo-800 dark:bg-plum-700 dark:text-momo-200"><?= esc($lg['automation_type']) ?></span>
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold <?= $lg['status'] === 'failed' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' ?>">
                                <?= esc($lg['delivery_mode']) ?> / <?= esc($lg['status']) ?>
                            </span>
                            <strong class="text-plum-900 dark:text-white"><?= esc($lg['subject']) ?></strong>
                            <span class="text-plum-500">&rarr; <?= esc($lg['recipient_name']) ?> (<?= esc($lg['recipient_email']) ?>)</span>
                        </div>
                        <span class="text-[11px] text-plum-400"><?= esc(date('d M Y H:i', strtotime((string) $lg['created_at']))) ?></span>
                    </summary>
                    <div class="mt-3 rounded-xl border border-momo-100 bg-white p-4 text-xs dark:border-plum-700 dark:bg-plum-900">
                        <?php if (! empty($lg['error_message'])): ?>
                            <div class="mb-3 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-[11px] font-semibold text-rose-700 dark:border-rose-900/50 dark:bg-rose-950/40 dark:text-rose-200">
                                <?= esc($lg['error_message']) ?>
                            </div>
                        <?php endif ?>
                        <?= $lg['body_html'] ?>
                    </div>
                </details>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
