<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $base = $baseRoute ?? 'owner'; ?>
<div class="space-y-6">
    <!-- Filter Log -->
    <form method="get" class="grid grid-cols-1 items-end gap-3 rounded-3xl border border-momo-200 bg-white p-4 text-xs shadow-sm dark:border-plum-800 dark:bg-plum-900 md:grid-cols-12">
        <div class="md:col-span-3">
            <label class="mb-1 block font-bold">Modul</label>
            <select name="module" class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3 py-2 dark:border-plum-700 dark:bg-plum-950">
                <option value="">Semua Modul</option>
                <?php foreach ($modules ?? [] as $mod): ?>
                    <option value="<?= esc($mod) ?>" <?= ($filters['module'] ?? '') === $mod ? 'selected' : '' ?>><?= esc(strtoupper($mod)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-3">
            <label class="mb-1 block font-bold">Aktor</label>
            <select name="actor_type" class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3 py-2 dark:border-plum-700 dark:bg-plum-950">
                <option value="">Semua Aktor</option>
                <option value="staff" <?= ($filters['actor_type'] ?? '') === 'staff' ? 'selected' : '' ?>>Staff Toko</option>
                <option value="member" <?= ($filters['actor_type'] ?? '') === 'member' ? 'selected' : '' ?>>Member</option>
                <option value="system" <?= ($filters['actor_type'] ?? '') === 'system' ? 'selected' : '' ?>>Otomasi Sistem</option>
                <option value="guest" <?= ($filters['actor_type'] ?? '') === 'guest' ? 'selected' : '' ?>>Tamu</option>
            </select>
        </div>
        <div class="md:col-span-4">
            <label class="mb-1 block font-bold">Cari Aktivitas / Nama</label>
            <input type="text" name="q" value="<?= esc($filters['q'] ?? '') ?>" placeholder="Cari deskripsi, username, IP..."
                   class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3 py-2 dark:border-plum-700 dark:bg-plum-950">
        </div>
        <div class="flex gap-2 md:col-span-2">
            <button type="submit" class="flex-1 rounded-2xl bg-momo-600 py-2 font-bold text-white">Filter</button>
            <a href="<?= site_url($base . '/log-aktivitas') ?>" class="rounded-2xl border border-momo-200 px-3 py-2 font-bold dark:border-plum-700">Reset</a>
        </div>
    </form>

    <!-- Tabel Log Aktivitas -->
    <div class="overflow-hidden rounded-3xl border border-momo-200 bg-white shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <div class="border-b border-momo-100 px-6 py-4 dark:border-plum-800">
            <h2 class="font-display text-base font-bold text-plum-900 dark:text-white">Jejak Audit Aktivitas &amp; Keamanan</h2>
            <p class="text-xs text-plum-500 dark:text-plum-300">Menampilkan <?= count($logs ?? []) ?> catatan aktivitas terbaru.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-momo-50 uppercase text-plum-500 dark:bg-plum-950 dark:text-plum-300">
                    <tr>
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-left">Pelaku</th>
                        <th class="px-4 py-3 text-left">Modul / Aksi</th>
                        <th class="px-4 py-3 text-left">Deskripsi</th>
                        <th class="px-4 py-3 text-left">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="5" class="px-4 py-8 text-center text-plum-400">Belum ada catatan aktivitas yang sesuai.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-momo-50/50 dark:hover:bg-plum-800/40">
                            <td class="px-4 py-3 whitespace-nowrap text-plum-400"><?= esc(date('d M Y H:i:s', strtotime((string) $log['created_at']))) ?></td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-plum-900 dark:text-white"><?= esc($log['actor_name']) ?></p>
                                <p class="text-[11px] uppercase text-plum-400"><?= esc($log['actor_role'] ?: $log['actor_type']) ?></p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-lg bg-momo-100 px-2 py-0.5 text-[10px] font-extrabold uppercase text-momo-800 dark:bg-momo-900/40 dark:text-momo-200"><?= esc($log['module']) ?></span>
                                <p class="mt-0.5 font-mono text-[11px] text-plum-400"><?= esc($log['action']) ?></p>
                            </td>
                            <td class="max-w-md px-4 py-3 text-plum-700 dark:text-plum-200"><?= esc($log['description']) ?></td>
                            <td class="px-4 py-3 font-mono whitespace-nowrap text-plum-400"><?= esc($log['ip_address'] ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
