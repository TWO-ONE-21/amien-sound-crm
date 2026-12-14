<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Ringkasan CS & Sales -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-extrabold uppercase tracking-wider text-plum-400">Total Pelanggan</p>
            <p class="mt-1 font-display text-3xl font-bold text-plum-900 dark:text-white"><?= (int) ($totalPelanggan ?? 0) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-extrabold uppercase tracking-wider text-plum-400">Komplain Perlu Ditangani</p>
            <p class="mt-1 font-display text-3xl font-bold text-rose-600 dark:text-rose-400"><?= (int) ($openComplaints ?? 0) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-extrabold uppercase tracking-wider text-plum-400">Pesan Masuk Baru</p>
            <p class="mt-1 font-display text-3xl font-bold text-momo-600 dark:text-momo-400"><?= (int) ($unreadInbox ?? 0) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-extrabold uppercase tracking-wider text-plum-400">Prospek &amp; Negosiasi</p>
            <p class="mt-1 font-display text-3xl font-bold text-amber-600 dark:text-amber-400"><?= (int) ($prospekCount ?? 0) + (int) ($negosiasiCount ?? 0) ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <h2 class="mb-3 font-display text-base font-bold text-plum-900 dark:text-white">Pelanggan Terdaftar Terbaru</h2>
            <div class="divide-y divide-momo-100 dark:divide-plum-800">
                <?php foreach ($recentPelanggan ?? [] as $m): ?>
                    <?php $badge = kategori_pelanggan_badge((string) ($m['kategori_pelanggan'] ?? 'Baru')); ?>
                    <div class="flex items-center justify-between gap-3 py-3 text-xs">
                        <div>
                            <p class="font-bold text-plum-900 dark:text-white"><?= esc($m['nama']) ?></p>
                            <p class="text-plum-400"><?= esc($m['no_hp'] ?: $m['email']) ?></p>
                        </div>
                        <span class="rounded-full px-2.5 py-0.5 font-bold <?= esc($badge['bg']) ?>"><?= esc($badge['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <h2 class="mb-3 font-display text-base font-bold text-plum-900 dark:text-white">Antrean Tiket Komplain</h2>
            <?php if (empty($recentComplaints)): ?>
                <p class="py-6 text-center text-xs text-plum-400">Belum ada tiket komplain.</p>
            <?php else: ?>
                <div class="divide-y divide-momo-100 dark:divide-plum-800 text-xs">
                    <?php foreach ($recentComplaints as $c): ?>
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div>
                                <p class="font-bold text-plum-900 dark:text-white"><?= esc($c['judul']) ?></p>
                                <p class="text-plum-400"><?= esc($c['member_nama'] ?: 'Pelanggan') ?> &middot; <?= esc(strtoupper((string) $c['channel'])) ?></p>
                            </div>
                            <span class="rounded-full bg-momo-100 px-2.5 py-0.5 font-bold text-momo-800 dark:bg-plum-800 dark:text-momo-200"><?= esc(ucfirst((string) $c['status'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
