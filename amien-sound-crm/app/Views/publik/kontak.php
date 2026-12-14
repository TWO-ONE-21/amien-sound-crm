<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800'; ?>

<div class="mb-6 rounded-3xl bg-gradient-to-r from-momo-600 to-plum-800 p-6 text-white shadow-md">
    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 text-[11px] font-bold">
        <i class="bi bi-headset"></i> Layanan Pelanggan Terpadu
    </span>
    <h1 class="mt-2 font-display text-2xl font-bold sm:text-3xl">Hubungi <?= esc($profil['nama_toko'] ?? 'Amien Sound') ?></h1>
    <p class="mt-1 text-xs text-momo-100 sm:text-sm">Pesan dari form ini, Live Chat Web, WhatsApp, Instagram, maupun Email akan masuk ke satu dashboard tim kami agar cepat ditanggapi.</p>
</div>

<div class="grid gap-6 lg:grid-cols-12">
    <!-- Form Kontak Website -->
    <section class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-7">
        <h2 class="mb-1 text-lg font-bold"><i class="bi bi-envelope-paper-fill me-2 text-momo-600"></i>Kirim Pesan / Pertanyaan</h2>
        <p class="mb-4 text-xs text-plum-500">Tanyakan stok joran, konsultasi senar &amp; umpan, atau lacak pesanan Anda.</p>

        <form action="<?= site_url('kontak/kirim') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-xs font-bold">Nama Lengkap *
                    <input type="text" name="nama" required value="<?= esc($member['nama'] ?? '', 'attr') ?>" class="<?= $input ?>" placeholder="Nama Anda">
                </label>
                <label class="block text-xs font-bold">Email
                    <input type="email" name="email" value="<?= esc($member['email'] ?? '', 'attr') ?>" class="<?= $input ?>" placeholder="email@contoh.com">
                </label>
                <label class="block text-xs font-bold">No. HP / WhatsApp
                    <input type="text" name="no_hp" value="<?= esc($member['no_hp'] ?? '', 'attr') ?>" class="<?= $input ?>" placeholder="08xxxxxxxxxx">
                </label>
                <label class="block text-xs font-bold">Akun Instagram (Opsional)
                    <input type="text" name="sosmed" class="<?= $input ?>" placeholder="@username">
                </label>
            </div>
            <label class="block text-xs font-bold">Subjek / Topik
                <input type="text" name="subjek" class="<?= $input ?>" placeholder="Misal: Konsultasi joran galatama atau status pesanan">
            </label>
            <label class="block text-xs font-bold">Pesan Anda *
                <textarea name="pesan" rows="4" required class="<?= $input ?>" placeholder="Tuliskan pertanyaan atau pesan Anda secara lengkap..."></textarea>
            </label>
            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-momo-600 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-momo-700">
                <i class="bi bi-send-fill"></i> Kirim Pesan Sekarang
            </button>
        </form>
    </section>

    <!-- Saluran Resmi & Riwayat Live Chat -->
    <div class="space-y-6 lg:col-span-5">
        <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <h2 class="mb-3 text-base font-bold"><i class="bi bi-broadcast me-1.5 text-momo-600"></i>Saluran Resmi Toko</h2>
            <div class="space-y-2.5 text-xs">
                <a href="<?= esc(wa_link($profil['no_wa'] ?? ''), 'attr') ?>" target="_blank" rel="noopener"
                   class="flex items-center justify-between rounded-2xl bg-emerald-50 p-3 text-emerald-800 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-200">
                    <span class="flex items-center gap-2 font-bold"><i class="bi bi-whatsapp text-base"></i> WhatsApp Toko</span>
                    <span><?= esc($profil['no_wa'] ?? '-') ?></span>
                </a>
                <div class="flex items-center justify-between rounded-2xl bg-pink-50 p-3 text-pink-800 dark:bg-pink-950/30 dark:text-pink-200">
                    <span class="flex items-center gap-2 font-bold"><i class="bi bi-instagram text-base"></i> Instagram</span>
                    <span><?= esc($profil['contact_instagram'] ?? '@amiensound.pancing') ?></span>
                </div>
                <div class="flex items-center justify-between rounded-2xl bg-sky-50 p-3 text-sky-800 dark:bg-sky-950/30 dark:text-sky-200">
                    <span class="flex items-center gap-2 font-bold"><i class="bi bi-envelope-fill text-base"></i> Email Layanan</span>
                    <span><?= esc($profil['contact_email'] ?? 'halo@amiensound.id') ?></span>
                </div>
                <div class="rounded-2xl bg-momo-50/70 p-3 text-plum-700 dark:bg-plum-800/50 dark:text-plum-200">
                    <p class="font-bold"><i class="bi bi-geo-alt-fill me-1 text-momo-600"></i>Alamat Outlet</p>
                    <p class="mt-1 text-[11px]"><?= esc($profil['alamat'] ?? '') ?></p>
                    <p class="mt-1 text-[11px] font-semibold text-momo-700 dark:text-momo-300">Buka: <?= esc($profil['jam_buka'] ?? '') ?></p>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base font-bold"><i class="bi bi-chat-dots-fill me-1.5 text-momo-600"></i>Riwayat Live Chat Anda</h2>
                <?php if ($member): ?>
                    <a href="<?= site_url('komplain') ?>" class="text-xs font-bold text-momo-600 hover:underline">Buat Tiket Komplain &rarr;</a>
                <?php endif ?>
            </div>
            <?php if (empty($recentLiveChats)): ?>
                <p class="text-xs text-plum-500">Belum ada percakapan live chat pada sesi ini. Klik ikon chat di kanan bawah untuk menyapa CS kami.</p>
            <?php else: ?>
                <div class="max-h-72 space-y-2.5 overflow-y-auto pr-1 text-xs">
                    <?php foreach ($recentLiveChats as $lc): ?>
                        <div class="rounded-2xl bg-momo-50/80 p-3 dark:bg-plum-800/60">
                            <div class="flex justify-between text-[11px] text-plum-500">
                                <strong><?= esc($lc['sender_name']) ?></strong>
                                <span><?= esc(date('d M H:i', strtotime((string) $lc['created_at']))) ?></span>
                            </div>
                            <p class="mt-1 text-plum-800 dark:text-plum-100"><?= esc($lc['message']) ?></p>
                            <?php if (! empty($lc['reply_text'])): ?>
                                <div class="mt-2 rounded-xl border border-momo-200 bg-white p-2 text-momo-800 dark:border-plum-700 dark:bg-plum-900 dark:text-momo-200">
                                    <span class="text-[10px] font-extrabold uppercase">Balasan CS:</span>
                                    <p><?= esc($lc['reply_text']) ?></p>
                                </div>
                            <?php endif ?>
                        </div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
