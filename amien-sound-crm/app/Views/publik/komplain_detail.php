<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
$t       = $ticket ?? [];
$stColor = match ($t['status'] ?? 'terbuka') {
    'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
    'diproses' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
    default    => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
};
?>
<section class="mx-auto max-w-3xl space-y-6 px-4 py-10">
    <div>
        <a href="<?= site_url('komplain') ?>" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">&larr; Kembali ke Daftar Komplain</a>
    </div>

    <div class="space-y-3 rounded-[2rem] border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="font-mono text-xs font-bold text-momo-600 dark:text-momo-300"><?= esc($t['nomor_tiket']) ?></span>
            <span class="rounded-full px-3 py-1 text-xs font-bold uppercase <?= esc($stColor) ?>"><?= esc($t['status']) ?></span>
        </div>
        <h1 class="text-xl font-bold text-plum-900 dark:text-white"><?= esc($t['judul']) ?></h1>
        <p class="text-xs text-plum-500 dark:text-plum-300">
            Kategori: <strong><?= esc($t['kategori_masalah']) ?></strong> &middot; Saluran: <strong><?= esc(strtoupper((string) $t['channel'])) ?></strong>
            <?= ! empty($t['kode_invoice']) ? ' &middot; Invoice: <strong>' . esc($t['kode_invoice']) . '</strong>' : '' ?>
        </p>
    </div>

    <div class="space-y-4 rounded-[2rem] border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <h2 class="text-sm font-bold">Riwayat Percakapan</h2>
        <div class="space-y-3">
            <?php foreach ($replies ?? [] as $r): ?>
                <?php $isStaff = ($r['sender_type'] ?? '') === 'staff'; ?>
                <div class="rounded-2xl p-4 text-xs <?= $isStaff ? 'ml-4 border border-momo-200 bg-momo-50/70 dark:border-momo-800 dark:bg-plum-800' : 'mr-4 border border-momo-100 bg-white dark:border-plum-800 dark:bg-plum-950' ?>">
                    <div class="mb-1 flex items-center justify-between gap-2">
                        <span class="font-extrabold text-plum-900 dark:text-white"><?= esc($r['sender_name']) ?> <?= $isStaff ? '(Tim Amien Sound)' : '(Anda)' ?></span>
                        <span class="text-[11px] text-plum-400"><?= esc(indo_date($r['created_at'], true)) ?></span>
                    </div>
                    <p class="leading-relaxed text-plum-700 dark:text-plum-100"><?= nl2br(esc($r['pesan'])) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <form action="<?= site_url('komplain/balas/' . (int) $t['id']) ?>" method="post" class="space-y-3 border-t border-momo-100 pt-4 text-xs dark:border-plum-800">
            <?= csrf_field() ?>
            <label class="block font-bold">Kirim Pesan Lanjutan</label>
            <textarea name="pesan" rows="3" required placeholder="Tulis balasan Anda untuk tim CS Amien Sound..."
                      class="w-full rounded-2xl border border-momo-200 bg-momo-50/40 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-800"></textarea>
            <button type="submit" class="rounded-full bg-momo-600 px-5 py-2.5 font-extrabold text-white hover:bg-momo-700">Kirim Balasan</button>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
