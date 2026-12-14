<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$base  = $baseRoute ?? 'admin';
$flt   = $filters ?? ['channel' => '', 'interaction_type' => '', 'status' => '', 'q' => ''];
$input = 'w-full rounded-2xl border border-momo-200 bg-momo-50/40 px-3.5 py-2.5 text-xs focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800';
?>
<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    <!-- Form Tambah Interaksi -->
    <form action="<?= site_url($base . '/interaksi/simpan') ?>" method="post"
          class="h-fit space-y-3.5 rounded-3xl border border-momo-200 bg-white p-6 text-xs shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-4">
        <?= csrf_field() ?>
        <h2 class="flex items-center gap-2 font-display text-base font-bold text-plum-900 dark:text-white">
            <i class="bi bi-chat-dots-fill text-momo-600"></i>
            Catat Interaksi Pelanggan
        </h2>
        <p class="text-plum-500 dark:text-plum-300">Dokumentasikan chat WA, Instagram, konsultasi joran/umpan, komplain, maupun janji tindak lanjut.</p>

        <div>
            <label class="mb-1 block font-bold">Pelanggan *</label>
            <select name="member_id" required class="<?= $input ?>">
                <option value="">-- Pilih Pelanggan --</option>
                <?php foreach ($members ?? [] as $m): ?>
                    <option value="<?= (int) $m['id'] ?>"><?= esc($m['nama']) ?> (<?= esc($m['no_hp'] ?: $m['username']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label class="mb-1 block font-bold">Saluran</label>
                <select name="channel" class="<?= $input ?>">
                    <?php foreach ($channels ?? [] as $k => $label): ?>
                        <option value="<?= esc($k) ?>"><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="mb-1 block font-bold">Jenis Interaksi</label>
                <select name="interaction_type" class="<?= $input ?>">
                    <?php foreach ($types ?? [] as $k => $label): ?>
                        <option value="<?= esc($k) ?>"><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div>
            <label class="mb-1 block font-bold">Ringkasan Komunikasi *</label>
            <textarea name="ringkasan" rows="3" required placeholder="Mis. Kak Rizky menanyakan joran carbon 180cm untuk lomba galatama..." class="<?= $input ?>"></textarea>
        </div>
        <div>
            <label class="mb-1 block font-bold">Janji / Komitmen Tindak Lanjut</label>
            <input type="text" name="hasil_komitmen" placeholder="Mis. Kirim foto stok joran sore ini via WA" class="<?= $input ?>">
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label class="mb-1 block font-bold">Jadwal Follow-Up</label>
                <input type="datetime-local" name="follow_up_at" class="<?= $input ?>">
            </div>
            <div>
                <label class="mb-1 block font-bold">Status</label>
                <select name="status_tindak_lanjut" class="<?= $input ?>">
                    <?php foreach ($statuses ?? [] as $k => $label): ?>
                        <option value="<?= esc($k) ?>"><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <button type="submit" class="w-full rounded-full bg-momo-600 py-2.5 font-extrabold text-white shadow-md shadow-momo-200 hover:bg-momo-700 dark:shadow-none">
            Simpan Catatan Interaksi
        </button>
    </form>

    <!-- Daftar & Filter Interaksi -->
    <div class="space-y-4 lg:col-span-8">
        <form method="get" class="grid grid-cols-1 items-end gap-2.5 rounded-3xl border border-momo-200 bg-white p-4 text-xs shadow-sm dark:border-plum-800 dark:bg-plum-900 sm:grid-cols-12">
            <div class="sm:col-span-4">
                <label class="mb-1 block font-bold">Cari Pelanggan / Isi Chat</label>
                <input type="text" name="q" value="<?= esc($flt['q']) ?>" placeholder="Nama, WA, ringkasan..." class="<?= $input ?>">
            </div>
            <div class="sm:col-span-3">
                <label class="mb-1 block font-bold">Saluran</label>
                <select name="channel" class="<?= $input ?>">
                    <option value="">Semua Saluran</option>
                    <?php foreach ($channels ?? [] as $k => $label): ?>
                        <option value="<?= esc($k) ?>" <?= $flt['channel'] === $k ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="sm:col-span-3">
                <label class="mb-1 block font-bold">Status</label>
                <select name="status" class="<?= $input ?>">
                    <option value="">Semua Status</option>
                    <?php foreach ($statuses ?? [] as $k => $label): ?>
                        <option value="<?= esc($k) ?>" <?= $flt['status'] === $k ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="w-full rounded-2xl bg-momo-600 py-2.5 font-bold text-white">Filter</button>
            </div>
        </form>

        <div class="divide-y divide-momo-100 overflow-hidden rounded-3xl border border-momo-200 bg-white shadow-sm dark:divide-plum-800 dark:border-plum-800 dark:bg-plum-900">
            <?php if (empty($interactions)): ?>
                <p class="p-8 text-center text-xs text-plum-400">Belum ada catatan interaksi pelanggan.</p>
            <?php endif; ?>
            <?php foreach ($interactions ?? [] as $ix): ?>
                <?php $badge = kategori_pelanggan_badge((string) ($ix['kategori_pelanggan'] ?? 'Baru')); ?>
                <div class="space-y-2 p-4 text-xs hover:bg-momo-50/40 dark:hover:bg-plum-800/30">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="<?= site_url($base . '/pelanggan/' . (int) $ix['member_id']) ?>" class="text-sm font-extrabold text-momo-600 hover:underline dark:text-momo-300">
                                <?= esc($ix['member_nama']) ?>
                            </a>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold <?= esc($badge['bg']) ?>"><?= esc($badge['label']) ?></span>
                            <span class="rounded-lg bg-momo-50 px-2 py-0.5 text-[10px] font-bold uppercase dark:bg-plum-800">
                                <?= esc($channels[$ix['channel']] ?? $ix['channel']) ?> &middot; <?= esc($types[$ix['interaction_type']] ?? $ix['interaction_type']) ?>
                            </span>
                        </div>
                        <span class="text-[11px] text-plum-400"><?= esc(indo_date($ix['created_at'], true)) ?> &middot; <?= esc($ix['staff_nama'] ?: 'Tim Toko') ?></span>
                    </div>
                    <p class="leading-relaxed text-plum-800 dark:text-plum-100"><?= esc($ix['ringkasan']) ?></p>
                    <?php if (! empty($ix['hasil_komitmen'])): ?>
                        <p class="text-[11px] font-semibold text-amber-700 dark:text-amber-300">Komitmen: <?= esc($ix['hasil_komitmen']) ?></p>
                    <?php endif; ?>
                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                        <span class="text-[11px] text-plum-500">Status: <strong><?= esc($statuses[$ix['status_tindak_lanjut']] ?? $ix['status_tindak_lanjut']) ?></strong></span>
                        <form action="<?= site_url($base . '/interaksi/status/' . (int) $ix['id']) ?>" method="post" class="flex items-center gap-1.5">
                            <?= csrf_field() ?>
                            <select name="status_tindak_lanjut" class="rounded-xl border border-momo-200 bg-white px-2.5 py-1 text-[11px] dark:border-plum-700 dark:bg-plum-800">
                                <?php foreach ($statuses ?? [] as $sk => $sl): ?>
                                    <option value="<?= esc($sk) ?>" <?= ($ix['status_tindak_lanjut'] ?? '') === $sk ? 'selected' : '' ?>><?= esc($sl) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="rounded-full bg-momo-600 px-3 py-1 text-[11px] font-bold text-white">Update</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
