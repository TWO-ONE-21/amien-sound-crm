<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$base = $baseRoute ?? 'admin';
$t    = $ticket ?? [];
$stBadge = match ($t['status'] ?? 'terbuka') {
    'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
    'diproses' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
    default    => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
};
?>
<div class="space-y-6">
    <div>
        <a href="<?= site_url($base . '/komplain') ?>" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">&larr; Kembali ke Pusat Komplain</a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="space-y-5 text-xs lg:col-span-4">
            <div class="space-y-3 rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
                <div class="flex items-center justify-between">
                    <span class="font-mono font-extrabold text-momo-600 dark:text-momo-300"><?= esc($t['nomor_tiket']) ?></span>
                    <span class="rounded-full px-2.5 py-0.5 font-bold uppercase <?= esc($stBadge) ?>"><?= esc($statuses[$t['status']] ?? $t['status']) ?></span>
                </div>
                <h2 class="font-display text-base font-bold text-plum-900 dark:text-white"><?= esc($t['judul']) ?></h2>
                <p><strong>Saluran Asal:</strong> <?= esc($channels[$t['channel']] ?? $t['channel']) ?></p>
                <p><strong>Kategori:</strong> <?= esc($t['kategori_masalah']) ?> &middot; <strong>Prioritas:</strong> <?= esc(strtoupper((string) $t['prioritas'])) ?></p>
                <hr class="border-momo-100 dark:border-plum-800">
                <p><strong>Pelapor:</strong> <?= esc($t['member_nama'] ?: $t['pelapor_nama']) ?></p>
                <p><strong>No. HP/WA:</strong> <?= esc($t['member_hp'] ?: ($t['pelapor_hp'] ?: '-')) ?></p>
                <p><strong>Email:</strong> <?= esc($t['member_email'] ?: ($t['pelapor_email'] ?: '-')) ?></p>
                <?php if (! empty($t['member_id'])): ?>
                    <a href="<?= site_url($base . '/pelanggan/' . (int) $t['member_id']) ?>" class="inline-flex items-center gap-1 rounded-full bg-momo-100 px-3 py-1.5 font-bold text-momo-800 dark:bg-plum-800 dark:text-momo-200">
                        <i class="bi bi-person-check"></i> Buka Profil Pelanggan Terhubung
                    </a>
                <?php endif; ?>
                <?php if (! empty($t['pesanan_id']) && ! empty($t['kode_invoice'])): ?>
                    <p class="pt-1"><strong>Invoice Terkait:</strong> <a href="<?= site_url($base . '/transaksi/' . (int) $t['pesanan_id']) ?>" class="font-bold text-momo-600 hover:underline"><?= esc($t['kode_invoice']) ?></a> (<?= rupiah($t['order_total'] ?? 0) ?>)</p>
                <?php endif; ?>
            </div>

            <?php if (empty($t['merged_into_id']) && ! empty($mergeCandidates)): ?>
                <form action="<?= site_url($base . '/komplain/merge/' . (int) $t['id']) ?>" method="post" class="space-y-3 rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
                    <?= csrf_field() ?>
                    <h3 class="font-display text-sm font-bold">Gabungkan Tiket Lintas Saluran</h3>
                    <p class="text-[11px] text-plum-400">Satukan laporan IG / WA / Email pelanggan yang sama ke 1 tiket utama.</p>
                    <select name="target_ticket_id" required class="w-full rounded-2xl border border-momo-200 bg-momo-50/40 px-3 py-2 dark:border-plum-700 dark:bg-plum-800">
                        <option value="">-- Pilih Tiket Tujuan --</option>
                        <?php foreach ($mergeCandidates as $mc): ?>
                            <option value="<?= (int) $mc['id'] ?>"><?= esc($mc['nomor_tiket']) ?> &middot; <?= esc($mc['judul']) ?> (<?= esc($mc['channel']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="w-full rounded-full border border-momo-600 py-2 font-bold text-momo-700 dark:text-momo-300">Gabungkan ke Tiket Terpilih</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="space-y-4 rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-8">
            <h3 class="font-display text-base font-bold">Riwayat Penanganan &amp; Percakapan</h3>
            <div class="space-y-3">
                <?php foreach ($replies ?? [] as $r): ?>
                    <?php $isStaff = ($r['sender_type'] ?? '') === 'staff'; ?>
                    <div class="rounded-2xl p-4 text-xs <?= $isStaff ? 'ml-6 border border-momo-200 bg-momo-50/70 dark:border-momo-800 dark:bg-plum-800' : 'mr-6 border border-momo-100 bg-white dark:border-plum-800 dark:bg-plum-950' ?>">
                        <div class="mb-1 flex items-center justify-between gap-2">
                            <span class="font-extrabold text-plum-900 dark:text-white"><?= esc($r['sender_name']) ?> <?= $isStaff ? '(Staff)' : '(Pelanggan)' ?></span>
                            <span class="text-[11px] text-plum-400"><?= esc(indo_date($r['created_at'], true)) ?></span>
                        </div>
                        <p class="leading-relaxed text-plum-700 dark:text-plum-100"><?= nl2br(esc($r['pesan'])) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <form action="<?= site_url($base . '/komplain/balas/' . (int) $t['id']) ?>" method="post" class="space-y-3 border-t border-momo-100 pt-4 text-xs dark:border-plum-800">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label class="mb-1 block font-bold">Balasan untuk Pelanggan</label>
                        <textarea name="pesan" rows="3" required placeholder="Tulis solusi atau pembaruan penanganan komplain..."
                                  class="w-full rounded-2xl border border-momo-200 bg-momo-50/40 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-800"></textarea>
                    </div>
                    <div>
                        <label class="mb-1 block font-bold">Update Status</label>
                        <select name="status" class="w-full rounded-2xl border border-momo-200 bg-momo-50/40 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-800">
                            <?php foreach ($statuses ?? [] as $sk => $sl): ?>
                                <option value="<?= esc($sk) ?>" <?= ($t['status'] ?? '') === $sk ? 'selected' : '' ?>><?= esc($sl) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="mt-3 w-full rounded-full bg-momo-600 py-2.5 font-extrabold text-white">Kirim &amp; Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
