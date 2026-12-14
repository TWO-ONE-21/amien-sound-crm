<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$base  = $baseRoute ?? 'admin';
$cnt   = $counts ?? ['terbuka' => 0, 'diproses' => 0, 'selesai' => 0];
$flt   = $filters ?? ['status' => '', 'channel' => '', 'q' => ''];
$input = 'w-full rounded-2xl border border-momo-200 bg-momo-50/40 px-3 py-2 text-xs focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800';
?>
<div class="space-y-6" x-data="{ showCreate: false }">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-extrabold uppercase text-plum-400">Terbuka (Menunggu Respon)</p>
            <p class="mt-1 font-display text-3xl font-bold text-rose-600"><?= (int) ($cnt['terbuka'] ?? 0) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-extrabold uppercase text-plum-400">Sedang Diproses</p>
            <p class="mt-1 font-display text-3xl font-bold text-amber-600"><?= (int) ($cnt['diproses'] ?? 0) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-extrabold uppercase text-plum-400">Selesai Ditangani</p>
            <p class="mt-1 font-display text-3xl font-bold text-emerald-600"><?= (int) ($cnt['selesai'] ?? 0) ?></p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-lg font-bold">Pusat Tiket Komplain &amp; Layanan Pelanggan</h2>
            <p class="text-xs text-plum-500 dark:text-plum-300">Kelola komplain dari Portal Member, WhatsApp, Instagram, maupun Email secara terhubung.</p>
        </div>
        <button type="button" @click="showCreate = !showCreate" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-extrabold text-white shadow hover:bg-momo-700">
            <i class="bi bi-plus-circle-fill me-1"></i> Catat Komplain Lintas Saluran
        </button>
    </div>

    <form x-show="showCreate" x-cloak action="<?= site_url($base . '/komplain/simpan') ?>" method="post"
          class="space-y-4 rounded-3xl border border-momo-200 bg-white p-5 text-xs shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <?= csrf_field() ?>
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold">Catat Komplain dari WhatsApp / Instagram / Email / Toko</h3>
                <p class="text-[11px] text-plum-400">Email, No. HP, atau username otomatis mencocokkan ke 1 akun member yang sama.</p>
            </div>
            <button type="button" @click="showCreate = false" class="text-plum-400 hover:text-plum-700"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            <select name="channel" class="<?= $input ?>">
                <?php foreach ($channels ?? [] as $ck => $cl): ?>
                    <option value="<?= esc($ck) ?>"><?= esc($cl) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="member_id" class="<?= $input ?>">
                <option value="">-- Otomatis cocokkan HP/Email --</option>
                <?php foreach ($members ?? [] as $m): ?>
                    <option value="<?= (int) $m['id'] ?>"><?= esc($m['nama']) ?> (<?= esc($m['no_hp'] ?: $m['email']) ?>)</option>
                <?php endforeach; ?>
            </select>
            <select name="prioritas" class="<?= $input ?>">
                <?php foreach ($priorities ?? [] as $pk => $pl): ?>
                    <option value="<?= esc($pk) ?>"><?= esc($pl) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="pelapor_nama" placeholder="Nama Pelapor" class="<?= $input ?>">
            <input type="text" name="pelapor_hp" placeholder="No. HP / WhatsApp" class="<?= $input ?>">
            <input type="email" name="pelapor_email" placeholder="Email Pelapor" class="<?= $input ?>">
            <input type="text" name="pelapor_sosmed" placeholder="Akun Instagram (@...)" class="<?= $input ?>">
            <input type="text" name="kategori_masalah" value="Produk & Perlengkapan" placeholder="Kategori Masalah" class="<?= $input ?>">
            <input type="text" name="judul" required placeholder="Judul Komplain *" class="<?= $input ?>">
        </div>
        <textarea name="deskripsi" rows="3" required placeholder="Uraian lengkap keluhan pelanggan..." class="<?= $input ?>"></textarea>
        <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 font-extrabold text-white">Buat Tiket Komplain</button>
    </form>

    <form method="get" class="grid grid-cols-1 items-end gap-3 rounded-3xl border border-momo-200 bg-white p-4 text-xs shadow-sm dark:border-plum-800 dark:bg-plum-900 md:grid-cols-12">
        <div class="md:col-span-5">
            <label class="mb-1 block font-bold">Cari Tiket, Pelanggan, atau Invoice</label>
            <input type="text" name="q" value="<?= esc($flt['q']) ?>" placeholder="KMP-..., nama, judul..." class="<?= $input ?>">
        </div>
        <div class="md:col-span-3">
            <label class="mb-1 block font-bold">Status</label>
            <select name="status" class="<?= $input ?>">
                <option value="">Semua Status</option>
                <?php foreach ($statuses ?? [] as $sk => $sl): ?>
                    <option value="<?= esc($sk) ?>" <?= $flt['status'] === $sk ? 'selected' : '' ?>><?= esc($sl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="mb-1 block font-bold">Saluran</label>
            <select name="channel" class="<?= $input ?>">
                <option value="">Semua Saluran</option>
                <?php foreach ($channels ?? [] as $ck => $cl): ?>
                    <option value="<?= esc($ck) ?>" <?= $flt['channel'] === $ck ? 'selected' : '' ?>><?= esc($cl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex gap-2 md:col-span-2">
            <button type="submit" class="flex-1 rounded-2xl bg-momo-600 py-2 font-bold text-white">Filter</button>
            <a href="<?= site_url($base . '/komplain') ?>" class="rounded-2xl border border-momo-200 px-3 py-2 font-bold dark:border-plum-700">Reset</a>
        </div>
    </form>

    <div class="overflow-hidden rounded-3xl border border-momo-200 bg-white shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-momo-50 uppercase text-plum-500 dark:bg-plum-950 dark:text-plum-300">
                    <tr>
                        <th class="px-4 py-3 text-left">Tiket &amp; Saluran</th>
                        <th class="px-4 py-3 text-left">Pelanggan Terhubung</th>
                        <th class="px-4 py-3 text-left">Masalah</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                    <?php if (empty($tickets)): ?>
                        <tr><td colspan="5" class="px-4 py-8 text-center text-plum-400">Belum ada tiket komplain.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($tickets ?? [] as $t): ?>
                        <?php
                        $stBadge = match ($t['status']) {
                            'selesai'  => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
                            'diproses' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
                            default    => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
                        };
                        ?>
                        <tr class="hover:bg-momo-50/40 dark:hover:bg-plum-800/30">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="<?= site_url($base . '/komplain/' . (int) $t['id']) ?>" class="font-mono font-extrabold text-momo-600 hover:underline dark:text-momo-300"><?= esc($t['nomor_tiket']) ?></a>
                                <p class="mt-0.5 text-[11px] text-plum-400"><?= esc($channels[$t['channel']] ?? $t['channel']) ?></p>
                            </td>
                            <td class="px-4 py-3">
                                <?php if (! empty($t['member_id'])): ?>
                                    <a href="<?= site_url($base . '/pelanggan/' . (int) $t['member_id']) ?>" class="font-bold text-plum-900 hover:underline dark:text-white"><?= esc($t['member_nama'] ?: $t['pelapor_nama']) ?></a>
                                    <p class="text-[11px] text-emerald-600 dark:text-emerald-400">Terhubung ke Member (<?= esc($t['kategori_pelanggan'] ?: 'Baru') ?>)</p>
                                <?php else: ?>
                                    <p class="font-bold"><?= esc($t['pelapor_nama']) ?></p>
                                    <p class="text-[11px] text-plum-400"><?= esc($t['pelapor_hp'] ?: $t['pelapor_email'] ?: '-') ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="max-w-sm px-4 py-3">
                                <p class="font-bold text-plum-900 dark:text-white"><?= esc($t['judul']) ?></p>
                                <p class="line-clamp-1 text-[11px] text-plum-400"><?= esc($t['deskripsi']) ?></p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase <?= esc($stBadge) ?>"><?= esc($statuses[$t['status']] ?? $t['status']) ?></span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="<?= site_url($base . '/komplain/' . (int) $t['id']) ?>" class="rounded-full bg-momo-600 px-3.5 py-1.5 font-bold text-white">Tangani</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
