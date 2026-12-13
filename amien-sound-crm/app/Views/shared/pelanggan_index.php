<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3 py-2 text-xs sm:text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800'; ?>
<div x-data="{ showAdd: false, editCust: null }" class="space-y-6">
    <?php if (! empty($canEdit)): ?>
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs text-plum-500">Klik nama pelanggan untuk langsung melihat profil, skor RFM, riwayat belanja, dan <strong>foto bukti transfer/QRIS</strong>.</p>
            <button type="button" @click="showAdd = !showAdd; editCust = null" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white hover:bg-momo-700">
                <i class="bi bi-person-plus-fill me-1"></i>Tambah Member Baru
            </button>
        </div>

        <!-- Form Tambah Member -->
        <div x-cloak x-show="showAdd" x-transition class="rounded-3xl border-2 border-momo-300 bg-white p-5 shadow-md dark:border-momo-700 dark:bg-plum-900">
            <h3 class="mb-4 text-base font-bold">Daftarkan Member Baru (Password Awal: member123)</h3>
            <form action="<?= site_url('admin/pelanggan/tambah') ?>" method="post" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <?= csrf_field() ?>
                <label class="block text-xs font-bold">Nama Lengkap *<input type="text" name="nama" required class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Username (opsional)<input type="text" name="username" class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Email *<input type="email" name="email" required class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">No. HP / WA *<input type="text" name="no_hp" required class="<?= $input ?>"></label>
                <label class="block text-xs font-bold sm:col-span-2">Alamat<input type="text" name="alamat" class="<?= $input ?>"></label>
                <div class="flex gap-2 sm:col-span-2 lg:col-span-3">
                    <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white">Simpan Member</button>
                    <button type="button" @click="showAdd = false" class="rounded-full border border-momo-200 px-4 py-2 text-xs font-bold">Batal</button>
                </div>
            </form>
        </div>

        <!-- Form Edit Member -->
        <template x-if="editCust">
            <div class="rounded-3xl border-2 border-amber-300 bg-white p-5 shadow-md dark:border-amber-700 dark:bg-plum-900">
                <h3 class="mb-4 text-base font-bold">Edit Member: <span x-text="editCust.nama"></span></h3>
                <form :action="'<?= site_url('admin/pelanggan/update/') ?>' + editCust.id" method="post" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <?= csrf_field() ?>
                    <label class="block text-xs font-bold">Nama Lengkap *<input type="text" name="nama" x-model="editCust.nama" required class="<?= $input ?>"></label>
                    <label class="block text-xs font-bold">Username *<input type="text" name="username" x-model="editCust.username" required class="<?= $input ?>"></label>
                    <label class="block text-xs font-bold">Email *<input type="email" name="email" x-model="editCust.email" required class="<?= $input ?>"></label>
                    <label class="block text-xs font-bold">No. HP / WA *<input type="text" name="no_hp" x-model="editCust.no_hp" required class="<?= $input ?>"></label>
                    <label class="block text-xs font-bold">Password Baru (opsional)<input type="password" name="password" minlength="6" class="<?= $input ?>"></label>
                    <label class="block text-xs font-bold">Alamat<input type="text" name="alamat" x-model="editCust.alamat" class="<?= $input ?>"></label>
                    <div class="flex gap-2 sm:col-span-2 lg:col-span-3">
                        <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white">Simpan Perubahan</button>
                        <button type="button" @click="editCust = null" class="rounded-full border border-momo-200 px-4 py-2 text-xs font-bold">Batal</button>
                    </div>
                </form>
            </div>
        </template>
    <?php endif ?>

    <!-- Tabel Pelanggan -->
    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="border-b border-momo-100 text-[11px] uppercase text-plum-500 dark:border-plum-800">
                    <tr>
                        <th class="py-3 pr-3">Nama Pelanggan</th>
                        <th class="py-3 pr-3">Kontak</th>
                        <th class="py-3 pr-3">Segmen RFM &amp; Tier</th>
                        <th class="py-3 pr-3">Poin</th>
                        <th class="py-3 pr-3">Belanja Selesai</th>
                        <th class="py-3 pr-3">Bukti Bayar</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                    <?php foreach ($customers as $c): ?>
                        <tr>
                            <td class="py-3 pr-3">
                                <a href="<?= site_url($baseRoute . '/pelanggan/' . $c['id']) ?>" class="font-extrabold text-momo-600 hover:underline dark:text-momo-300">
                                    <?= esc($c['nama']) ?>
                                </a>
                                <p class="text-[11px] text-plum-400">@<?= esc($c['username'] ?: '-') ?></p>
                            </td>
                            <td class="py-3 pr-3 text-xs">
                                <p><?= esc($c['email']) ?></p>
                                <p class="text-plum-400"><?= esc($c['no_hp']) ?></p>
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
                                    <a href="<?= site_url($baseRoute . '/pelanggan/' . $c['id']) ?>#bukti" class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 font-bold text-emerald-700 hover:bg-emerald-600 hover:text-white">
                                        <i class="bi bi-image"></i> <?= (int) $c['total_bukti'] ?> Bukti
                                    </a>
                                <?php else: ?>
                                    <span class="text-plum-400">-</span>
                                <?php endif ?>
                            </td>
                            <td class="py-3 text-right">
                                <div class="inline-flex gap-1.5">
                                    <a href="<?= site_url($baseRoute . '/pelanggan/' . $c['id']) ?>" class="rounded-full bg-momo-600 px-3 py-1 text-xs font-bold text-white hover:bg-momo-700">Detail</a>
                                    <?php if (! empty($canEdit)): ?>
                                        <button type="button" @click="editCust = <?= esc(json_encode($c), 'attr') ?>; showAdd = false; window.scrollTo({top:0, behavior:'smooth'})"
                                                class="rounded-full border border-momo-300 px-3 py-1 text-xs font-bold text-momo-700 dark:border-plum-600 dark:text-momo-300">
                                            Edit
                                        </button>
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
