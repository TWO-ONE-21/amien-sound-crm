<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3 py-2 text-xs sm:text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800'; ?>
<div x-data="{ editPromo: null }" class="space-y-6">
    <!-- Form Tambah Voucher -->
    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <h2 class="mb-4 text-base font-bold"><i class="bi bi-ticket-perforated-fill me-1.5 text-momo-600"></i>Buat Voucher / Promo Baru</h2>
        <form action="<?= site_url($baseRoute . '/promo/simpan') ?>" method="post" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <?= csrf_field() ?>
            <label class="block text-xs font-bold">Kode Voucher *<input type="text" name="kode" required placeholder="GALATAMA15" class="<?= $input ?> uppercase"></label>
            <label class="block text-xs font-bold">Judul Promo *<input type="text" name="judul" required placeholder="Promo Mancing Akhir Pekan" class="<?= $input ?>"></label>
            <label class="block text-xs font-bold">Jenis Diskon
                <select name="jenis" class="<?= $input ?>">
                    <option value="persen">Persen (%)</option>
                    <option value="nominal">Potongan Nominal (Rp)</option>
                </select>
            </label>
            <label class="block text-xs font-bold">Nilai (% atau Rp) *<input type="number" name="nilai" min="1" required placeholder="10" class="<?= $input ?>"></label>
            <label class="block text-xs font-bold">Maks. Diskon (Rp, 0=bebas)<input type="number" name="maks_diskon" min="0" value="0" class="<?= $input ?>"></label>
            <label class="block text-xs font-bold">Min. Belanja (Rp)<input type="number" name="min_belanja" min="0" value="0" class="<?= $input ?>"></label>
            <label class="block text-xs font-bold">Kuota Total (0=tanpa batas)<input type="number" name="kuota" min="0" value="0" class="<?= $input ?>"></label>
            <label class="block text-xs font-bold">Target Segmen CRM
                <select name="target_segment" class="<?= $input ?>">
                    <?php foreach ($segmentLabels as $sKey => $sLbl): ?>
                        <option value="<?= esc($sKey, 'attr') ?>"><?= esc($sLbl) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
            <label class="block text-xs font-bold">Tanggal Mulai<input type="date" name="mulai_tanggal" value="<?= date('Y-m-d') ?>" class="<?= $input ?>"></label>
            <label class="block text-xs font-bold">Tanggal Berakhir<input type="date" name="sampai_tanggal" value="<?= date('Y-m-d', strtotime('+90 days')) ?>" class="<?= $input ?>"></label>
            <label class="block text-xs font-bold sm:col-span-2">Deskripsi Singkat<input type="text" name="deskripsi" placeholder="Keterangan syarat & manfaat voucher" class="<?= $input ?>"></label>
            <div class="sm:col-span-2 lg:col-span-4">
                <button type="submit" class="rounded-full bg-momo-600 px-6 py-2.5 text-xs font-bold text-white hover:bg-momo-700">Simpan Voucher</button>
            </div>
        </form>
    </section>

    <!-- Form Edit Voucher -->
    <template x-if="editPromo">
        <section class="rounded-3xl border-2 border-amber-300 bg-white p-5 shadow-md dark:border-amber-700 dark:bg-plum-900">
            <h3 class="mb-4 text-base font-bold">Edit Voucher: <span x-text="editPromo.kode"></span></h3>
            <form :action="'<?= site_url($baseRoute . '/promo/update/') ?>' + editPromo.id" method="post" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <?= csrf_field() ?>
                <label class="block text-xs font-bold">Kode<input type="text" name="kode" x-model="editPromo.kode" required class="<?= $input ?> uppercase"></label>
                <label class="block text-xs font-bold">Judul<input type="text" name="judul" x-model="editPromo.judul" required class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Jenis
                    <select name="jenis" x-model="editPromo.jenis" class="<?= $input ?>">
                        <option value="persen">Persen (%)</option>
                        <option value="nominal">Nominal (Rp)</option>
                    </select>
                </label>
                <label class="block text-xs font-bold">Nilai<input type="number" name="nilai" x-model="editPromo.nilai" min="1" required class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Maks. Diskon<input type="number" name="maks_diskon" x-model="editPromo.maks_diskon" min="0" class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Min. Belanja<input type="number" name="min_belanja" x-model="editPromo.min_belanja" min="0" class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Kuota<input type="number" name="kuota" x-model="editPromo.kuota" min="0" class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Target Segmen
                    <select name="target_segment" x-model="editPromo.target_segment" class="<?= $input ?>">
                        <?php foreach ($segmentLabels as $sKey => $sLbl): ?>
                            <option value="<?= esc($sKey, 'attr') ?>"><?= esc($sLbl) ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
                <label class="block text-xs font-bold">Mulai<input type="date" name="mulai_tanggal" x-model="editPromo.mulai_tanggal" class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Berakhir<input type="date" name="sampai_tanggal" x-model="editPromo.sampai_tanggal" class="<?= $input ?>"></label>
                <label class="block text-xs font-bold sm:col-span-2">Deskripsi<input type="text" name="deskripsi" x-model="editPromo.deskripsi" class="<?= $input ?>"></label>
                <div class="flex gap-2 sm:col-span-2 lg:col-span-4">
                    <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white">Simpan Perubahan</button>
                    <button type="button" @click="editPromo = null" class="rounded-full border border-momo-200 px-4 py-2 text-xs font-bold">Batal</button>
                </div>
            </form>
        </section>
    </template>

    <!-- Daftar Voucher & Efektivitas -->
    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="border-b border-momo-100 text-[11px] uppercase text-plum-500 dark:border-plum-800">
                    <tr>
                        <th class="py-3 pr-3">Kode &amp; Program</th>
                        <th class="py-3 pr-3">Benefit &amp; Syarat</th>
                        <th class="py-3 pr-3">Target Segmen</th>
                        <th class="py-3 pr-3">Efektivitas</th>
                        <th class="py-3 pr-3">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                    <?php foreach ($promotions as $pr): ?>
                        <tr>
                            <td class="py-3 pr-3">
                                <p class="font-extrabold text-momo-600 dark:text-momo-300"><?= esc($pr['kode']) ?></p>
                                <p class="text-xs font-semibold"><?= esc($pr['judul'] ?: '-') ?></p>
                            </td>
                            <td class="py-3 pr-3 text-xs">
                                <p class="font-bold"><?= $pr['jenis'] === 'persen' ? (int) $pr['nilai'] . '%' : rupiah($pr['nilai']) ?></p>
                                <p class="text-plum-400">Min. <?= rupiah($pr['min_belanja']) ?></p>
                            </td>
                            <td class="py-3 pr-3 text-xs">
                                <span class="rounded-full bg-momo-100 px-2.5 py-0.5 font-bold text-momo-700 dark:bg-plum-800 dark:text-momo-300"><?= esc($segmentLabels[$pr['target_segment']] ?? $pr['target_segment']) ?></span>
                            </td>
                            <td class="py-3 pr-3 text-xs">
                                <p class="font-bold"><?= (int) ($pr['total_dipakai'] ?? 0) ?>x dipakai</p>
                                <p class="text-plum-400">Omzet: <?= rupiah($pr['total_omzet'] ?? 0) ?></p>
                            </td>
                            <td class="py-3 pr-3 text-xs font-bold">
                                <?= $pr['aktif'] === 'Y' ? '<span class="text-emerald-600">Aktif</span>' : '<span class="text-plum-400">Nonaktif</span>' ?>
                            </td>
                            <td class="py-3 text-right">
                                <div class="inline-flex flex-wrap justify-end gap-1">
                                    <button type="button" @click="editPromo = <?= esc(json_encode($pr), 'attr') ?>; window.scrollTo({top:0, behavior:'smooth'})"
                                            class="rounded-full border border-momo-300 px-2.5 py-1 text-[11px] font-bold text-momo-700 dark:border-plum-600 dark:text-momo-300">Edit</button>
                                    <form action="<?= site_url($baseRoute . '/promo/toggle/' . $pr['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="rounded-full border border-amber-300 px-2.5 py-1 text-[11px] font-bold text-amber-700"><?= $pr['aktif'] === 'Y' ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                                    </form>
                                    <form action="<?= site_url($baseRoute . '/promo/hapus/' . $pr['id']) ?>" method="post" onsubmit="return confirm('Hapus voucher ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="rounded-full border border-rose-200 px-2.5 py-1 text-[11px] font-bold text-rose-600">Hapus</button>
                                    </form>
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
