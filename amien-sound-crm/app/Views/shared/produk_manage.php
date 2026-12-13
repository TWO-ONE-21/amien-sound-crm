<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3 py-2 text-xs sm:text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800'; ?>
<div x-data="{ editItem: null, showAdd: false }" class="space-y-6">
    <!-- Toolbar -->
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-3xl border border-momo-200 bg-white p-4 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <form method="get" action="<?= site_url($baseRoute . '/produk') ?>" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="<?= esc($keyword ?? '', 'attr') ?>" placeholder="Cari nama / kode produk..."
                   class="w-48 rounded-full border border-momo-200 bg-momo-50/50 px-4 py-2 text-xs dark:border-plum-700 dark:bg-plum-800">
            <select name="kategori" onchange="this.form.submit()" class="rounded-full border border-momo-200 bg-white px-3.5 py-2 text-xs font-bold dark:border-plum-700 dark:bg-plum-800">
                <option value="all">Semua Kategori</option>
                <?php foreach ($kategoriList as $kVal => $kLbl): ?>
                    <option value="<?= esc($kVal, 'attr') ?>" <?= ($kategoriAktif ?? 'all') === $kVal ? 'selected' : '' ?>><?= esc($kLbl) ?></option>
                <?php endforeach ?>
            </select>
            <button type="submit" class="rounded-full bg-momo-600 px-4 py-2 text-xs font-bold text-white">Cari</button>
        </form>

        <button type="button" @click="showAdd = !showAdd; editItem = null"
                class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white shadow-sm hover:bg-momo-700">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk Baru
        </button>
    </div>

    <!-- Form Tambah Produk -->
    <div x-cloak x-show="showAdd" x-transition class="rounded-3xl border-2 border-momo-300 bg-white p-6 shadow-md dark:border-momo-700 dark:bg-plum-900">
        <h3 class="mb-4 text-lg font-bold"><i class="bi bi-plus-circle me-1.5 text-momo-600"></i>Tambah Produk Pancing Baru</h3>
        <form action="<?= site_url($baseRoute . '/produk/simpan') ?>" method="post" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?= csrf_field() ?>
            <label class="block text-xs font-bold">Kode Produk (otomatis jika kosong)
                <input type="text" name="kdproduk" placeholder="TP-009" class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Nama Produk *
                <input type="text" name="nmproduk" required placeholder="Misal: Joran Tegek Carbon 450" class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Kategori *
                <select name="kategori" class="<?= $input ?>">
                    <?php foreach ($kategoriList as $kVal => $kLbl): ?>
                        <option value="<?= esc($kVal, 'attr') ?>"><?= esc($kLbl) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
            <label class="block text-xs font-bold">Spesifikasi / Ukuran
                <input type="text" name="spesifikasi" placeholder="Misal: 450cm | Carbon | Medium" class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Label Rekomendasi Umpan / Alat
                <select name="rekomendasi_label" class="<?= $input ?>">
                    <?php foreach ($rekomendasiList as $rek): ?>
                        <option value="<?= esc($rek, 'attr') ?>"><?= esc($rek) ?></option>
                    <?php endforeach ?>
                </select>
            </label>
            <label class="block text-xs font-bold">Harga (Rp) *
                <input type="number" name="harga" min="500" required placeholder="50000" class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Stok Awal *
                <input type="number" name="stok" min="0" value="10" required class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Batas Notif Stok Menipis
                <input type="number" name="min_stok" min="1" value="5" required class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Foto Produk (JPG/PNG/WEBP)
                <input type="file" name="gambar" accept="image/*" class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold sm:col-span-2 lg:col-span-3">Deskripsi Produk
                <textarea name="deskripsi" rows="2" placeholder="Keterangan produk, kelebihan, atau cara pakai umpan..." class="<?= $input ?>"></textarea>
            </label>
            <div class="flex gap-2 sm:col-span-2 lg:col-span-3">
                <button type="submit" class="rounded-full bg-momo-600 px-6 py-2.5 text-xs font-bold text-white hover:bg-momo-700">Simpan Produk</button>
                <button type="button" @click="showAdd = false" class="rounded-full border border-momo-200 px-5 py-2.5 text-xs font-bold">Batal</button>
            </div>
        </form>
    </div>

    <!-- Form Edit Produk -->
    <template x-if="editItem">
        <div class="rounded-3xl border-2 border-amber-300 bg-white p-6 shadow-md dark:border-amber-700 dark:bg-plum-900">
            <h3 class="mb-4 text-lg font-bold"><i class="bi bi-pencil-square me-1.5 text-amber-500"></i>Edit Produk: <span x-text="editItem.nmproduk"></span></h3>
            <form :action="'<?= site_url($baseRoute . '/produk/update/') ?>' + editItem.id" method="post" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <?= csrf_field() ?>
                <label class="block text-xs font-bold">Kode Produk
                    <input type="text" name="kdproduk" x-model="editItem.kdproduk" required class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Nama Produk *
                    <input type="text" name="nmproduk" x-model="editItem.nmproduk" required class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Kategori
                    <select name="kategori" x-model="editItem.kategori" class="<?= $input ?>">
                        <?php foreach ($kategoriList as $kVal => $kLbl): ?>
                            <option value="<?= esc($kVal, 'attr') ?>"><?= esc($kLbl) ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
                <label class="block text-xs font-bold">Spesifikasi / Ukuran
                    <input type="text" name="spesifikasi" x-model="editItem.spesifikasi" class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Label Rekomendasi
                    <select name="rekomendasi_label" x-model="editItem.rekomendasi_label" class="<?= $input ?>">
                        <?php foreach ($rekomendasiList as $rek): ?>
                            <option value="<?= esc($rek, 'attr') ?>"><?= esc($rek) ?></option>
                        <?php endforeach ?>
                    </select>
                </label>
                <label class="block text-xs font-bold">Harga (Rp)
                    <input type="number" name="harga" x-model="editItem.harga" min="500" required class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Stok
                    <input type="number" name="stok" x-model="editItem.stok" min="0" required class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Batas Stok Menipis
                    <input type="number" name="min_stok" x-model="editItem.min_stok" min="1" required class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Status Tampil
                    <select name="aktif" x-model="editItem.aktif" class="<?= $input ?>">
                        <option value="Y">Aktif (Tampil di Katalog)</option>
                        <option value="N">Nonaktif (Disembunyikan)</option>
                    </select>
                </label>
                <label class="block text-xs font-bold sm:col-span-2 lg:col-span-3">Ganti Foto Produk (kosongkan jika tetap)
                    <input type="file" name="gambar" accept="image/*" class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold sm:col-span-2 lg:col-span-3">Deskripsi
                    <textarea name="deskripsi" x-model="editItem.deskripsi" rows="2" class="<?= $input ?>"></textarea>
                </label>
                <div class="flex gap-2 sm:col-span-2 lg:col-span-3">
                    <button type="submit" class="rounded-full bg-momo-600 px-6 py-2.5 text-xs font-bold text-white hover:bg-momo-700">Simpan Perubahan</button>
                    <button type="button" @click="editItem = null" class="rounded-full border border-momo-200 px-5 py-2.5 text-xs font-bold">Batal</button>
                </div>
            </form>
        </div>
    </template>

    <!-- Tabel Katalog Produk -->
    <section class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="border-b border-momo-100 text-[11px] uppercase text-plum-500 dark:border-plum-800">
                    <tr>
                        <th class="py-3 pr-3">Produk</th>
                        <th class="py-3 pr-3">Kategori &amp; Rekomendasi</th>
                        <th class="py-3 pr-3">Harga</th>
                        <th class="py-3 pr-3">Stok</th>
                        <th class="py-3 pr-3">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                    <?php foreach ($produk as $p):
                        $imgUrl  = produk_img_url($p['gambar'] ?? null);
                        $menipis = ((int) $p['stok'] <= (int) ($p['min_stok'] ?? 5));
                    ?>
                        <tr>
                            <td class="py-3 pr-3">
                                <div class="flex items-center gap-3">
                                    <button type="button" @click="$store.lightbox.show('<?= esc($imgUrl, 'js') ?>', '<?= esc($p['nmproduk'], 'js') ?>')">
                                        <img src="<?= esc($imgUrl, 'attr') ?>" alt="" class="h-12 w-12 rounded-xl border border-momo-100 object-cover">
                                    </button>
                                    <div>
                                        <p class="font-bold"><?= esc($p['nmproduk']) ?></p>
                                        <p class="text-[11px] text-plum-400"><?= esc($p['kdproduk']) ?> &middot; <?= esc($p['spesifikasi'] ?: '-') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 pr-3 text-xs">
                                <p class="font-bold"><?= esc($p['kategori']) ?></p>
                                <span class="rounded-full bg-momo-100 px-2 py-0.5 text-[10px] font-bold text-momo-700 dark:bg-plum-800 dark:text-momo-300"><?= esc($p['rekomendasi_label'] ?: 'Harian') ?></span>
                            </td>
                            <td class="py-3 pr-3 font-extrabold text-momo-600 dark:text-momo-300"><?= rupiah($p['harga']) ?></td>
                            <td class="py-3 pr-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-extrabold <?= $menipis ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' ?>">
                                    <?= (int) $p['stok'] ?> pcs <?= $menipis ? '!' : '' ?>
                                </span>
                                <p class="mt-0.5 text-[10px] text-plum-400">Min: <?= (int) ($p['min_stok'] ?? 5) ?></p>
                            </td>
                            <td class="py-3 pr-3 text-xs font-bold">
                                <?= ($p['aktif'] ?? 'Y') === 'Y' ? '<span class="text-emerald-600">Aktif</span>' : '<span class="text-plum-400">Nonaktif</span>' ?>
                            </td>
                            <td class="py-3 text-right">
                                <div class="inline-flex gap-1.5">
                                    <button type="button" @click="editItem = <?= esc(json_encode($p), 'attr') ?>; showAdd = false; window.scrollTo({top:0, behavior:'smooth'})"
                                            class="rounded-full border border-momo-300 px-3 py-1 text-xs font-bold text-momo-700 hover:bg-momo-600 hover:text-white dark:border-plum-600 dark:text-momo-300">
                                        Edit
                                    </button>
                                    <form action="<?= site_url($baseRoute . '/produk/hapus/' . $p['id']) ?>" method="post" onsubmit="return confirm('Hapus / nonaktifkan produk ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="rounded-full border border-rose-200 px-3 py-1 text-xs font-bold text-rose-600 hover:bg-rose-600 hover:text-white">Hapus</button>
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
