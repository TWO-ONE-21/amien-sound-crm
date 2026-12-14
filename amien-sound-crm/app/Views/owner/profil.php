<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2 text-xs sm:text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800'; ?>
<div class="space-y-6">
    <!-- 1. Profil Toko, Rekening Bank, QRIS & Foto Dokumentasi -->
    <section class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold"><i class="bi bi-shop me-2 text-momo-600"></i>Profil Usaha, Rekening Bank, QRIS &amp; Dokumentasi</h2>
            <a href="<?= site_url('owner/backup-db') ?>" class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-5 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-700">
                <i class="bi bi-database-down"></i> Download Backup Database (.sql)
            </a>
        </div>

        <form action="<?= site_url('owner/profil/simpan') ?>" method="post" enctype="multipart/form-data" class="space-y-6">
            <?= csrf_field() ?>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <label class="block text-xs font-bold">Nama Usaha / Toko *
                    <input type="text" name="nama_toko" value="<?= esc($profil['nama_toko'] ?? '', 'attr') ?>" required class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Nama Pemilik *
                    <input type="text" name="nama_pemilik" value="<?= esc($profil['nama_pemilik'] ?? 'xyz', 'attr') ?>" required class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">NMID QRIS
                    <input type="text" name="nmid" value="<?= esc($profil['nmid'] ?? 'xyz', 'attr') ?>" class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Jam Operasional
                    <input type="text" name="jam_buka" value="<?= esc($profil['jam_buka'] ?? 'xyz', 'attr') ?>" class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">No. WhatsApp
                    <input type="text" name="no_wa" value="<?= esc($profil['no_wa'] ?? 'xyz', 'attr') ?>" class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Email Layanan Pelanggan
                    <input type="email" name="contact_email" value="<?= esc($profil['contact_email'] ?? 'halo@amiensound.id', 'attr') ?>" class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Akun Instagram Resmi
                    <input type="text" name="contact_instagram" value="<?= esc($profil['contact_instagram'] ?? '@amiensound.pancing', 'attr') ?>" class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold">Tautan Google Maps
                    <input type="text" name="maps_url" value="<?= esc($profil['maps_url'] ?? 'xyz', 'attr') ?>" class="<?= $input ?>">
                </label>
                <label class="block text-xs font-bold sm:col-span-2 lg:col-span-3">Alamat Lengkap Toko
                    <textarea name="alamat" rows="2" class="<?= $input ?>"><?= esc($profil['alamat'] ?? 'xyz') ?></textarea>
                </label>
            </div>

            <!-- Daftar Rekening Transfer Bank -->
            <div class="rounded-2xl border border-momo-100 bg-momo-50/50 p-4 dark:border-plum-800 dark:bg-plum-800/40">
                <h3 class="mb-3 text-sm font-bold"><i class="bi bi-bank me-1.5 text-momo-600"></i>Daftar Rekening Bank Transfer</h3>
                <div class="space-y-3">
                    <?php foreach ($banks as $idx => $bk): ?>
                        <div class="grid gap-3 sm:grid-cols-3">
                            <input type="hidden" name="bank_kode[]" value="<?= esc($bk['kode'], 'attr') ?>">
                            <label class="block text-xs font-bold">Nama Bank
                                <input type="text" name="bank_nama[]" value="<?= esc($bk['bank'], 'attr') ?>" class="<?= $input ?>">
                            </label>
                            <label class="block text-xs font-bold">Nomor Rekening
                                <input type="text" name="bank_nomor[]" value="<?= esc($bk['nomor'], 'attr') ?>" class="<?= $input ?>">
                            </label>
                            <label class="block text-xs font-bold">Atas Nama
                                <input type="text" name="bank_atas_nama[]" value="<?= esc($bk['atas_nama'], 'attr') ?>" class="<?= $input ?>">
                            </label>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>

            <!-- Upload QRIS & Foto Dokumentasi UMKM -->
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <?php
                    $uploads = [
                        'qris_image'   => ['label' => 'Gambar QRIS',        'cur' => $profil['qris_image'] ?? 'uploads/toko/qris.svg', 'url' => qris_toko_url($profil)],
                        'foto_outlet'  => ['label' => 'Foto Outlet UMKM',   'cur' => $profil['foto_outlet'] ?? 'uploads/toko/doc-outlet.svg', 'url' => base_url($profil['foto_outlet'] ?? 'uploads/toko/doc-outlet.svg')],
                        'foto_owner'   => ['label' => 'Foto Bersama Owner', 'cur' => $profil['foto_owner'] ?? 'uploads/toko/doc-owner.svg', 'url' => base_url($profil['foto_owner'] ?? 'uploads/toko/doc-owner.svg')],
                        'foto_suasana' => ['label' => 'Foto Suasana Toko',  'cur' => $profil['foto_suasana'] ?? 'uploads/toko/doc-suasana.svg', 'url' => base_url($profil['foto_suasana'] ?? 'uploads/toko/doc-suasana.svg')],
                    ];
                    foreach ($uploads as $field => $meta):
                ?>
                    <div class="rounded-2xl border border-momo-100 p-3 dark:border-plum-800">
                        <p class="mb-2 text-xs font-bold"><?= esc($meta['label']) ?></p>
                        <img src="<?= esc($meta['url'], 'attr') ?>" alt="" class="mb-2 h-28 w-full rounded-xl object-cover">
                        <input type="file" name="<?= esc($field, 'attr') ?>" accept="image/*" class="block w-full text-[11px]">
                    </div>
                <?php endforeach ?>
            </div>

            <button type="submit" class="rounded-full bg-momo-600 px-7 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-momo-700">
                <i class="bi bi-check2-circle me-1"></i>Simpan Profil &amp; Aset Toko
            </button>
        </form>
    </section>

    <div class="grid gap-6 lg:grid-cols-2">
        <!-- 2. Target Penjualan Bulanan -->
        <section id="target" class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <h2 class="mb-4 text-base font-bold"><i class="bi bi-bullseye me-1.5 text-momo-600"></i>Target Pendapatan Bulanan</h2>
            <form action="<?= site_url('owner/target/simpan') ?>" method="post" class="mb-5 grid gap-3 sm:grid-cols-3">
                <?= csrf_field() ?>
                <label class="block text-xs font-bold">Tahun<input type="number" name="tahun" value="<?= date('Y') ?>" min="2020" max="2100" required class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Bulan (1-12)<input type="number" name="bulan" value="<?= date('n') ?>" min="1" max="12" required class="<?= $input ?>"></label>
                <label class="block text-xs font-bold">Target (Rp)<input type="number" name="target_nominal" value="2500000" min="0" required class="<?= $input ?>"></label>
                <div class="sm:col-span-3">
                    <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white hover:bg-momo-700">Simpan Target</button>
                </div>
            </form>

            <div class="max-h-56 overflow-y-auto text-xs">
                <table class="w-full text-left">
                    <thead class="border-b border-momo-100 uppercase text-plum-500 dark:border-plum-800">
                        <tr><th class="py-2">Periode</th><th class="py-2 text-right">Target Nominal</th></tr>
                    </thead>
                    <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                        <?php foreach ($targets as $t): ?>
                            <tr>
                                <td class="py-2 font-bold"><?= sprintf('%04d-%02d', (int) $t['tahun'], (int) $t['bulan']) ?></td>
                                <td class="py-2 text-right font-extrabold text-momo-600 dark:text-momo-300"><?= rupiah($t['target_nominal']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 3. Pengaturan Ambang Batas Skoring RFM -->
        <section id="rfm-config" class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <h2 class="mb-4 text-base font-bold"><i class="bi bi-sliders me-1.5 text-momo-600"></i>Konfigurasi Ambang Batas Skor RFM</h2>
            <form action="<?= site_url('owner/rfm-config/simpan') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <p class="mb-1 text-xs font-bold text-momo-600">Recency — Maksimal Hari Sejak Belanja Terakhir</p>
                    <div class="grid grid-cols-4 gap-2">
                        <label class="text-[11px] font-bold">Skor 5<input type="number" name="r_s5" value="<?= (int) $rfmConfig['recency']['s5'] ?>" class="<?= $input ?>"></label>
                        <label class="text-[11px] font-bold">Skor 4<input type="number" name="r_s4" value="<?= (int) $rfmConfig['recency']['s4'] ?>" class="<?= $input ?>"></label>
                        <label class="text-[11px] font-bold">Skor 3<input type="number" name="r_s3" value="<?= (int) $rfmConfig['recency']['s3'] ?>" class="<?= $input ?>"></label>
                        <label class="text-[11px] font-bold">Skor 2<input type="number" name="r_s2" value="<?= (int) $rfmConfig['recency']['s2'] ?>" class="<?= $input ?>"></label>
                    </div>
                </div>
                <div>
                    <p class="mb-1 text-xs font-bold text-momo-600">Frequency — Minimal Jumlah Transaksi Selesai</p>
                    <div class="grid grid-cols-4 gap-2">
                        <label class="text-[11px] font-bold">Skor 5<input type="number" name="f_s5" value="<?= (int) $rfmConfig['frequency']['s5'] ?>" class="<?= $input ?>"></label>
                        <label class="text-[11px] font-bold">Skor 4<input type="number" name="f_s4" value="<?= (int) $rfmConfig['frequency']['s4'] ?>" class="<?= $input ?>"></label>
                        <label class="text-[11px] font-bold">Skor 3<input type="number" name="f_s3" value="<?= (int) $rfmConfig['frequency']['s3'] ?>" class="<?= $input ?>"></label>
                        <label class="text-[11px] font-bold">Skor 2<input type="number" name="f_s2" value="<?= (int) $rfmConfig['frequency']['s2'] ?>" class="<?= $input ?>"></label>
                    </div>
                </div>
                <div>
                    <p class="mb-1 text-xs font-bold text-momo-600">Monetary — Minimal Total Belanja (Rp)</p>
                    <div class="grid grid-cols-4 gap-2">
                        <label class="text-[11px] font-bold">Skor 5<input type="number" name="m_s5" value="<?= (int) $rfmConfig['monetary']['s5'] ?>" class="<?= $input ?>"></label>
                        <label class="text-[11px] font-bold">Skor 4<input type="number" name="m_s4" value="<?= (int) $rfmConfig['monetary']['s4'] ?>" class="<?= $input ?>"></label>
                        <label class="text-[11px] font-bold">Skor 3<input type="number" name="m_s3" value="<?= (int) $rfmConfig['monetary']['s3'] ?>" class="<?= $input ?>"></label>
                        <label class="text-[11px] font-bold">Skor 2<input type="number" name="m_s2" value="<?= (int) $rfmConfig['monetary']['s2'] ?>" class="<?= $input ?>"></label>
                    </div>
                </div>
                <button type="submit" class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white hover:bg-momo-700">Simpan Ambang Batas RFM</button>
            </form>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
