<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$base  = $baseRoute ?? 'admin';
$input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3 py-2 text-xs sm:text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800';
$sum   = $summary ?? ['total' => 0, 'baru' => 0, 'loyal' => 0, 'vip' => 0];
$flt   = $filters ?? ['q' => '', 'kategori' => '', 'pipeline' => ''];
?>
<div x-data="{ showAdd: false, editCust: null }" class="space-y-6">
    <!-- Ringkasan Kategori Pelanggan -->
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-plum-400">Total Pelanggan</p>
            <p class="mt-1 font-display text-2xl font-bold text-plum-900 dark:text-white"><?= (int) ($sum['total'] ?? 0) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-plum-400">Pelanggan Baru</p>
            <p class="mt-1 font-display text-2xl font-bold text-sky-600 dark:text-sky-400"><?= (int) ($sum['baru'] ?? 0) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-plum-400">Pelanggan Loyal</p>
            <p class="mt-1 font-display text-2xl font-bold text-emerald-600 dark:text-emerald-400"><?= (int) ($sum['loyal'] ?? 0) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-plum-400">Pelanggan VIP</p>
            <p class="mt-1 font-display text-2xl font-bold text-amber-600 dark:text-amber-400"><?= (int) ($sum['vip'] ?? 0) ?></p>
        </div>
    </div>

    <?php if (! empty($canEdit)): ?>
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs text-plum-500">Kelola data member, kategori <strong>Baru / Loyal / VIP</strong>, tahap penjualan, dan <strong>foto bukti transfer/QRIS</strong>.</p>
            <button type="button" @click="showAdd = !showAdd; editCust = null" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white hover:bg-momo-700">
                <i class="bi bi-person-plus-fill me-1"></i>Tambah Pelanggan Baru
            </button>
        </div>

        <!-- Form Tambah Pelanggan -->
        <div x-cloak x-show="showAdd" x-transition class="rounded-3xl border-2 border-momo-300 bg-white p-5 shadow-md dark:border-momo-700 dark:bg-plum-900">
            <h3 class="mb-4 text-base font-bold">Daftarkan Pelanggan Baru (Password Awal: member123)</h3>
            <form action="<?= site_url($base . '/pelanggan/tambah') ?>" method="post" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <?= csrf_field() ?>
                <label class="block text-xs font-bold">Nama Lengkap *<input type="text" name="nama" required class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Username (otomatis jika kosong)<input type="text" name="username" class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Email *<input type="email" name="email" required class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">No. HP / WA<input type="text" name="no_hp" class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Tanggal Lahir<input type="date" name="tanggal_lahir" class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Kategori
                    <select name="kategori_pelanggan" class="<?= $input ?>">
                        <option value="Baru">Baru</option>
                        <option value="Loyal">Loyal</option>
                        <option value="VIP">VIP</option>
                    </select>
                </label>
                <label class="block text-xs font-bold">Tahap Pipeline
                    <select name="pipeline_stage" class="<?= $input ?>">
                        <option value="prospek">Prospek</option>
                        <option value="negosiasi">Negosiasi</option>
                        <option value="deal">Deal</option>
                        <option value="loyal">Loyal</option>
                    </select>
                </label>
                <label class="block text-xs font-bold">Password (Opsional)<input type="password" name="password" placeholder="Default: member123" class="<?= $input ?>"></label>
                <label class="block text-xs font-bold sm:col-span-2 lg:col-span-4">Alamat<input type="text" name="alamat" class="<?= $input ?>"></label>
                <div class="flex gap-2 sm:col-span-2 lg:col-span-4">
                    <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white">Simpan Pelanggan</button>
                    <button type="button" @click="showAdd = false" class="rounded-full border border-momo-200 px-4 py-2 text-xs font-bold">Batal</button>
                </div>
            </form>
        </div>

        <!-- Form Edit Cepat -->
        <template x-if="editCust">
            <div class="rounded-3xl border-2 border-amber-300 bg-white p-5 shadow-md dark:border-amber-700 dark:bg-plum-900">
                <h3 class="mb-4 text-base font-bold">Edit Pelanggan: <span x-text="editCust.nama"></span></h3>
                <form :action="'<?= site_url($base . '/pelanggan/update/') ?>' + editCust.id" method="post" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <?= csrf_field() ?>
                    <label class="block text-xs font-bold">Nama Lengkap *<input type="text" name="nama" x-model="editCust.nama" required class="<?= $input ?>"></label>
                    <label class="block text-xs font-bold">Email *<input type="email" name="email" x-model="editCust.email" required class="<?= $input ?>"></label>
                    <label class="block text-xs font-bold">No. HP / WA<input type="text" name="no_hp" x-model="editCust.no_hp" class="<?= $input ?>"></label>
                    <label class="block text-xs font-bold">Tanggal Lahir<input type="date" name="tanggal_lahir" x-model="editCust.tanggal_lahir" class="<?= $input ?>"></label>
                    <label class="block text-xs font-bold">Kategori
                        <select name="kategori_pelanggan" x-model="editCust.kategori_pelanggan" class="<?= $input ?>">
                            <option value="Baru">Baru</option>
                            <option value="Loyal">Loyal</option>
                            <option value="VIP">VIP</option>
                        </select>
                    </label>
                    <label class="block text-xs font-bold">Pipeline
                        <select name="pipeline_stage" x-model="editCust.pipeline_stage" class="<?= $input ?>">
                            <option value="prospek">Prospek</option>
                            <option value="negosiasi">Negosiasi</option>
                            <option value="deal">Deal</option>
                            <option value="loyal">Loyal</option>
                        </select>
                    </label>
                    <label class="block text-xs font-bold">Password Baru (opsional)<input type="password" name="password" minlength="6" class="<?= $input ?>"></label>
                    <label class="block text-xs font-bold">Alamat<input type="text" name="alamat" x-model="editCust.alamat" class="<?= $input ?>"></label>
                    <div class="flex gap-2 sm:col-span-2 lg:col-span-4">
                        <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white">Simpan Perubahan</button>
                        <button type="button" @click="editCust = null" class="rounded-full border border-momo-200 px-4 py-2 text-xs font-bold">Batal</button>
                    </div>
                </form>
            </div>
        </template>
    <?php endif ?>

    <!-- Pencarian & Filter -->
    <form method="get" class="grid grid-cols-1 items-end gap-3 rounded-3xl border border-momo-200 bg-white p-4 text-xs shadow-sm dark:border-plum-800 dark:bg-plum-900 md:grid-cols-12">
        <div class="md:col-span-5">
            <label class="mb-1 block font-bold">Cari Nama, No. HP, Email, atau Alamat</label>
            <input type="text" name="q" value="<?= esc($flt['q']) ?>" placeholder="Ketik nama / WA / email..." class="<?= $input ?> mt-0">
        </div>
        <div class="md:col-span-3">
            <label class="mb-1 block font-bold">Kategori Pelanggan</label>
            <select name="kategori" class="<?= $input ?> mt-0">
                <option value="">Semua Kategori</option>
                <option value="Baru" <?= $flt['kategori'] === 'Baru' ? 'selected' : '' ?>>Baru</option>
                <option value="Loyal" <?= $flt['kategori'] === 'Loyal' ? 'selected' : '' ?>>Loyal</option>
                <option value="VIP" <?= $flt['kategori'] === 'VIP' ? 'selected' : '' ?>>VIP</option>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="mb-1 block font-bold">Tahap Pipeline</label>
            <select name="pipeline" class="<?= $input ?> mt-0">
                <option value="">Semua Tahap</option>
                <option value="prospek" <?= $flt['pipeline'] === 'prospek' ? 'selected' : '' ?>>Prospek</option>
                <option value="negosiasi" <?= $flt['pipeline'] === 'negosiasi' ? 'selected' : '' ?>>Negosiasi</option>
                <option value="deal" <?= $flt['pipeline'] === 'deal' ? 'selected' : '' ?>>Deal</option>
                <option value="loyal" <?= $flt['pipeline'] === 'loyal' ? 'selected' : '' ?>>Loyal</option>
            </select>
        </div>
        <div class="flex gap-2 md:col-span-2">
            <button type="submit" class="flex-1 rounded-2xl bg-momo-600 py-2 font-bold text-white">Cari</button>
            <a href="<?= site_url($base . '/pelanggan') ?>" class="rounded-2xl border border-momo-200 px-3 py-2 font-bold dark:border-plum-700">Reset</a>
        </div>
    </form>

    <!-- Tabel Pelanggan -->
    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="border-b border-momo-100 text-[11px] uppercase text-plum-500 dark:border-plum-800">
                    <tr>
                        <th class="py-3 pr-3">Nama Pelanggan</th>
                        <th class="py-3 pr-3">Kategori &amp; Pipeline</th>
                        <th class="py-3 pr-3">Segmen RFM &amp; Tier</th>
                        <th class="py-3 pr-3">Poin</th>
                        <th class="py-3 pr-3">Belanja Selesai</th>
                        <th class="py-3 pr-3">Bukti Bayar</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                    <?php if (empty($customers)): ?>
                        <tr><td colspan="7" class="py-8 text-center text-plum-400">Belum ada pelanggan yang cocok dengan filter pencarian.</td></tr>
                    <?php endif ?>
                    <?php foreach ($customers as $c): ?>
                        <?php
                        $katBadge = kategori_pelanggan_badge((string) ($c['kategori_pelanggan'] ?? 'Baru'));
                        $pipeMeta = pipeline_stage_meta((string) ($c['pipeline_stage'] ?? 'prospek'));
                        ?>
                        <tr>
                            <td class="py-3 pr-3">
                                <a href="<?= site_url($base . '/pelanggan/' . $c['id']) ?>" class="font-extrabold text-momo-600 hover:underline dark:text-momo-300">
                                    <?= esc($c['nama']) ?>
                                </a>
                                <p class="text-[11px] text-plum-400">@<?= esc($c['username'] ?: '-') ?> &middot; <?= esc($c['no_hp']) ?></p>
                                <p class="text-[11px] text-plum-400"><?= esc($c['email']) ?></p>
                            </td>
                            <td class="py-3 pr-3 text-xs space-y-1">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold <?= esc($katBadge['bg']) ?>"><?= esc($katBadge['label']) ?></span>
                                <div><span class="inline-flex rounded-lg px-2 py-0.5 text-[10px] font-bold <?= esc($pipeMeta['bg']) ?>"><?= esc($pipeMeta['label']) ?></span></div>
                            </td>
                            <td class="py-3 pr-3 text-xs">
                                <span class="rounded-full bg-momo-100 px-2.5 py-0.5 font-bold text-momo-800 dark:bg-plum-800 dark:text-momo-300"><?= esc($c['segment_label']) ?></span>
                                <span class="ms-1 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800"><?= esc($c['tier']['label']) ?></span>
                                <p class="mt-0.5 text-[10px] text-plum-400">Skor RFM <?= (int) $c['total_score'] ?>/15</p>
                            </td>
                            <td class="py-3 pr-3 font-bold"><?= (int) $c['poin'] ?> pt</td>
                            <td class="py-3 pr-3">
                                <p class="font-extrabold"><?= rupiah($c['monetary']) ?></p>
                                <p class="text-[11px] text-plum-400"><?= (int) $c['frequency'] ?> transaksi</p>
                            </td>
                            <td class="py-3 pr-3 text-xs">
                                <?php if ((int) $c['total_bukti'] > 0): ?>
                                    <a href="<?= site_url($base . '/pelanggan/' . $c['id']) ?>#bukti" class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 font-bold text-emerald-700 hover:bg-emerald-600 hover:text-white">
                                        <i class="bi bi-image"></i> <?= (int) $c['total_bukti'] ?> Bukti
                                    </a>
                                <?php else: ?>
                                    <span class="text-plum-400">-</span>
                                <?php endif ?>
                            </td>
                            <td class="py-3 text-right whitespace-nowrap">
                                <div class="inline-flex gap-1.5">
                                    <a href="<?= site_url($base . '/pelanggan/' . $c['id']) ?>" class="rounded-full bg-momo-600 px-3 py-1 text-xs font-bold text-white hover:bg-momo-700">Detail</a>
                                    <?php if (! empty($canEdit)): ?>
                                        <button type="button" @click="editCust = <?= esc(json_encode($c), 'attr') ?>; showAdd = false; window.scrollTo({top:0, behavior:'smooth'})"
                                                class="rounded-full border border-momo-300 px-3 py-1 text-xs font-bold text-momo-700 dark:border-plum-600 dark:text-momo-300">
                                            Edit
                                        </button>
                                        <form action="<?= site_url($base . '/pelanggan/hapus/' . (int) $c['id']) ?>" method="post" class="inline"
                                              onsubmit="return confirm('Hapus data pelanggan ini secara permanen?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700 hover:bg-rose-100 dark:bg-rose-950/40 dark:text-rose-300">
                                                Hapus
                                            </button>
                                        </form>
                                    <?php endif ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
