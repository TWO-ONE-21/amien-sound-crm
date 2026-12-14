<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
    $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2 text-xs sm:text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800';
    $base  = $baseRoute ?? 'cs';
?>

<!-- Ringkasan Status Inbox -->
<div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-3xl border border-rose-200 bg-rose-50/70 p-4 dark:border-rose-900/50 dark:bg-rose-950/30">
        <p class="text-[11px] font-bold text-rose-700 dark:text-rose-300">Pesan Baru</p>
        <p class="mt-1 text-2xl font-extrabold text-rose-800 dark:text-rose-200"><?= (int) ($counts['baru'] ?? 0) ?></p>
    </div>
    <div class="rounded-3xl border border-sky-200 bg-sky-50/70 p-4 dark:border-sky-900/50 dark:bg-sky-950/30">
        <p class="text-[11px] font-bold text-sky-700 dark:text-sky-300">Sudah Dibaca</p>
        <p class="mt-1 text-2xl font-extrabold text-sky-800 dark:text-sky-200"><?= (int) ($counts['dibaca'] ?? 0) ?></p>
    </div>
    <div class="rounded-3xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/50 dark:bg-emerald-950/30">
        <p class="text-[11px] font-bold text-emerald-700 dark:text-emerald-300">Sudah Dibalas</p>
        <p class="mt-1 text-2xl font-extrabold text-emerald-800 dark:text-emerald-200"><?= (int) ($counts['dibalas'] ?? 0) ?></p>
    </div>
    <div class="rounded-3xl border border-amber-200 bg-amber-50/70 p-4 dark:border-amber-900/50 dark:bg-amber-950/30">
        <p class="text-[11px] font-bold text-amber-800 dark:text-amber-300">Jadi Tiket Komplain</p>
        <p class="mt-1 text-2xl font-extrabold text-amber-800 dark:text-amber-200"><?= (int) ($counts['tiket_komplain'] ?? 0) ?></p>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-12">
    <!-- Catat Pesan Masuk WA / IG / Email -->
    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-4">
        <h2 class="mb-1 text-base font-bold"><i class="bi bi-plus-circle-fill me-1.5 text-momo-600"></i>Catat Pesan Lintas Kanal</h2>
        <p class="mb-4 text-[11px] text-plum-500">Arsipkan chat WhatsApp, DM Instagram, atau Email pelanggan agar tersentralisasi &amp; terhubung ke profil member.</p>

        <form action="<?= site_url($base . '/inbox/simpan') ?>" method="post" class="space-y-3">
            <?= csrf_field() ?>
            <label class="block text-xs font-bold">Pilih Member (Opsional — Otomatis Cocokkan)
                <select name="member_id" class="<?= $input ?>">
                    <option value="">-- Cocokkan Otomatis via Email/HP --</option>
                    <?php foreach ($members as $m): ?>
                        <option value="<?= (int) $m['id'] ?>"><?= esc($m['nama']) ?> (<?= esc($m['no_hp'] ?: $m['email']) ?>)</option>
                    <?php endforeach ?>
                </select>
            </label>
            <div class="grid grid-cols-2 gap-2.5">
                <label class="block text-xs font-bold">Saluran
                    <select name="channel" class="<?= $input ?>">
                        <?php foreach ($channels as $k => $meta): ?>
                            <option value="<?= esc($k, 'attr') ?>" <?= $k === 'whatsapp' ? 'selected' : '' ?>><?= esc($meta['label']) ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
                <label class="block text-xs font-bold">Nama Pengirim *
                    <input type="text" name="sender_name" required class="<?= $input ?>" placeholder="Nama pelanggan">
                </label>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <label class="block text-xs font-bold">No. HP / WA
                    <input type="text" name="sender_phone" class="<?= $input ?>" placeholder="08xxx">
                </label>
                <label class="block text-xs font-bold">Akun Sosmed
                    <input type="text" name="sender_handle" class="<?= $input ?>" placeholder="@akun">
                </label>
            </div>
            <label class="block text-xs font-bold">Email
                <input type="email" name="sender_email" class="<?= $input ?>" placeholder="email@pelanggan.com">
            </label>
            <label class="block text-xs font-bold">Subjek / Topik
                <input type="text" name="subject" class="<?= $input ?>" placeholder="Tanya stok / garansi / retur">
            </label>
            <label class="block text-xs font-bold">Isi Pesan *
                <textarea name="message" rows="3" required class="<?= $input ?>" placeholder="Salin atau ringkas pesan masuk..."></textarea>
            </label>
            <button type="submit" class="w-full rounded-full bg-momo-600 py-2.5 text-xs font-bold text-white hover:bg-momo-700">
                <i class="bi bi-inbox-fill me-1"></i>Simpan ke Kotak Masuk
            </button>
        </form>
    </section>

    <!-- Daftar Pesan Omnichannel -->
    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-8">
        <form method="get" action="<?= site_url($base . '/inbox') ?>" class="mb-4 flex flex-wrap gap-2">
            <input type="text" name="q" value="<?= esc($filters['q'] ?? '', 'attr') ?>" placeholder="Cari pengirim / email / isi pesan..."
                   class="min-w-[180px] flex-1 rounded-full border border-momo-200 bg-white px-4 py-1.5 text-xs dark:border-plum-700 dark:bg-plum-800">
            <select name="channel" class="rounded-full border border-momo-200 bg-white px-3 py-1.5 text-xs font-bold dark:border-plum-700 dark:bg-plum-800">
                <option value="">Semua Kanal</option>
                <?php foreach ($channels as $k => $meta): ?>
                    <option value="<?= esc($k, 'attr') ?>" <?= ($filters['channel'] ?? '') === $k ? 'selected' : '' ?>><?= esc($meta['label']) ?></option>
                <?php endforeach ?>
            </select>
            <select name="status" class="rounded-full border border-momo-200 bg-white px-3 py-1.5 text-xs font-bold dark:border-plum-700 dark:bg-plum-800">
                <option value="">Semua Status</option>
                <?php foreach ($statuses as $k => $meta): ?>
                    <option value="<?= esc($k, 'attr') ?>" <?= ($filters['status'] ?? '') === $k ? 'selected' : '' ?>><?= esc($meta['label']) ?></option>
                <?php endforeach ?>
            </select>
            <button type="submit" class="rounded-full bg-momo-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-momo-700">Filter</button>
        </form>

        <?php if (empty($messages)): ?>
            <p class="py-8 text-center text-xs text-plum-500">Belum ada pesan omnichannel yang sesuai filter.</p>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($messages as $msg):
                    $ch = $channels[$msg['channel']] ?? ['label' => $msg['channel'], 'icon' => 'bi-chat', 'badge' => 'bg-plum-100 text-plum-700'];
                    $st = $statuses[$msg['status']] ?? ['label' => $msg['status'], 'badge' => 'bg-plum-100 text-plum-700'];
                ?>
                    <article class="rounded-2xl border border-momo-100 bg-momo-50/30 p-4 dark:border-plum-800 dark:bg-plum-800/30">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold <?= esc($ch['badge'], 'attr') ?>">
                                        <i class="bi <?= esc($ch['icon'], 'attr') ?> me-1"></i><?= esc($ch['label']) ?>
                                    </span>
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold <?= esc($st['badge'], 'attr') ?>"><?= esc($st['label']) ?></span>
                                    <?php if (! empty($msg['member_id'])): ?>
                                        <a href="<?= site_url($base . '/pelanggan/' . (int) $msg['member_id']) ?>" class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800 hover:underline">
                                            Member: <?= esc($msg['member_nama']) ?> (<?= esc($msg['kategori_pelanggan'] ?? 'Baru') ?>)
                                        </a>
                                    <?php else: ?>
                                        <span class="rounded-full bg-plum-100 px-2.5 py-0.5 text-[11px] font-bold text-plum-600">Tamu Non-Member</span>
                                    <?php endif ?>
                                </div>
                                <h3 class="mt-2 text-sm font-bold"><?= esc($msg['sender_name']) ?> &mdash; <span class="text-momo-700 dark:text-momo-300"><?= esc($msg['subject'] ?: 'Pesan Masuk') ?></span></h3>
                                <p class="text-[11px] text-plum-500">
                                    <?= esc($msg['sender_email'] ?: '-') ?> &middot; <?= esc($msg['sender_phone'] ?: '-') ?> <?= ! empty($msg['sender_handle']) ? ('&middot; ' . esc($msg['sender_handle'])) : '' ?>
                                    &middot; <?= esc(date('d M Y H:i', strtotime((string) $msg['created_at']))) ?>
                                </p>
                            </div>
                            <div class="shrink-0">
                                <?php if (! empty($msg['converted_complaint_id'])): ?>
                                    <a href="<?= site_url($base . '/komplain/' . (int) $msg['converted_complaint_id']) ?>" class="inline-flex items-center gap-1 rounded-full bg-amber-600 px-3 py-1 text-[11px] font-bold text-white hover:bg-amber-700">
                                        <i class="bi bi-ticket-detailed"></i> <?= esc($msg['nomor_tiket'] ?: ('Tiket #' . $msg['converted_complaint_id'])) ?>
                                    </a>
                                <?php else: ?>
                                    <form action="<?= site_url($base . '/inbox/konversi/' . (int) $msg['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-full border border-amber-400 bg-amber-50 px-3 py-1 text-[11px] font-bold text-amber-800 hover:bg-amber-100">
                                            <i class="bi bi-arrow-up-right-circle"></i> Jadikan Tiket Komplain
                                        </button>
                                    </form>
                                <?php endif ?>
                            </div>
                        </div>

                        <p class="mt-2.5 rounded-xl bg-white p-3 text-xs text-plum-800 dark:bg-plum-900 dark:text-plum-100"><?= nl2br(esc($msg['message'])) ?></p>

                        <?php if (! empty($msg['reply_text'])): ?>
                            <div class="mt-2 rounded-xl border border-emerald-200 bg-emerald-50/70 p-2.5 text-xs text-emerald-900 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-200">
                                <span class="text-[10px] font-extrabold uppercase">Dibalas oleh <?= esc($msg['replier_name'] ?? 'Staff') ?>:</span>
                                <p class="mt-0.5"><?= nl2br(esc($msg['reply_text'])) ?></p>
                            </div>
                        <?php endif ?>

                        <form action="<?= site_url($base . '/inbox/balas/' . (int) $msg['id']) ?>" method="post" class="mt-3 flex gap-2">
                            <?= csrf_field() ?>
                            <input type="text" name="reply_text" required placeholder="Tulis balasan cepat (akan muncul di Live Chat / terkirim ke email pengirim)..."
                                   class="flex-1 rounded-full border border-momo-200 bg-white px-3.5 py-1.5 text-xs focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800">
                            <button type="submit" class="rounded-full bg-momo-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-momo-700">Balas</button>
                        </form>
                    </article>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </section>
</div>
<?= $this->endSection() ?>
