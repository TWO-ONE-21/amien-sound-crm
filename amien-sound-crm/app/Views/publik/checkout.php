<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php
    $input       = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800';
    $kotak       = 'rounded-3xl border border-momo-200 bg-white p-5 shadow-sm shadow-momo-100/70 dark:border-plum-800 dark:bg-plum-900 dark:shadow-none';
    $nilaiPoin   = \App\Models\PesananModel::NILAI_POIN;
    $poinTersedia = $member ? (int) ($member['poin'] ?? 0) : 0;
    $firstBank   = array_key_first($bankOptions) ?: 'bca';
    $firstKurir  = array_key_first($kurirOptions) ?: 'hemat';
    $qrisUrl     = qris_toko_url($profil);
?>
<section class="mx-auto max-w-6xl px-4 py-10"
         x-data="checkoutState({
             subtotal: <?= (int) $subtotal ?>,
             diskon: <?= (int) $diskon ?>,
             kodeKupon: '<?= esc(session('kupon') ?? '', 'js') ?>',
             poinTersedia: <?= $poinTersedia ?>,
             nilaiPoin: <?= $nilaiPoin ?>,
             pemenuhan: '<?= esc(old('metode_pemenuhan', 'pickup'), 'js') ?>',
             kurirKey: '<?= esc(old('kurir_key', $firstKurir), 'js') ?>',
             bayar: '<?= esc(old('pembayaran', 'transfer'), 'js') ?>',
             bankKey: '<?= esc(old('bank_tujuan', $firstBank), 'js') ?>',
             kurirMap: <?= esc(json_encode($kurirOptions), 'attr') ?>,
             bankMap: <?= esc(json_encode($bankOptions), 'attr') ?>,
             cekPromoUrl: '<?= site_url('checkout/cek-promo') ?>'
         })">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-bold text-plum-900 dark:text-white">Keranjang &amp; Checkout</h1>
            <p class="text-sm text-plum-500">Periksa kembali perlengkapan pancing Anda sebelum membuat pesanan.</p>
        </div>
        <?php if (! empty($items)): ?>
            <form action="<?= site_url('keranjang/kosongkan') ?>" method="post" onsubmit="return confirm('Kosongkan seluruh keranjang belanja?')">
                <?= csrf_field() ?>
                <button type="submit" class="rounded-full border border-rose-200 px-4 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50 dark:border-rose-900 dark:hover:bg-rose-950/40">
                    <i class="bi bi-trash3 me-1"></i>Kosongkan Keranjang
                </button>
            </form>
        <?php endif ?>
    </div>

    <?php if (empty($items)): ?>
        <div class="<?= $kotak ?> py-14 text-center">
            <i class="bi bi-bag-x text-5xl text-momo-400"></i>
            <p class="mt-3 text-lg font-bold">Keranjang belanja Anda masih kosong.</p>
            <p class="mt-1 text-sm text-plum-500">Yuk pilih joran, reel, kail, senar, atau umpan favorit Anda terlebih dahulu.</p>
            <a href="<?= site_url('/') ?>#katalog" class="mt-5 inline-flex items-center gap-2 rounded-full bg-momo-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-momo-700">
                <i class="bi bi-grid"></i> Jelajahi Katalog
            </a>
        </div>
    <?php else: ?>
        <div class="grid gap-8 lg:grid-cols-12">
            <!-- Kolom Kiri: Daftar Item & Voucher -->
            <div class="space-y-4 lg:col-span-7">
                <?php foreach ($items as $i): ?>
                    <div class="<?= $kotak ?> flex flex-wrap items-center gap-4">
                        <img src="<?= esc(produk_img_url($i['gambar'] ?? null), 'attr') ?>" alt="<?= esc($i['nmproduk'], 'attr') ?>" class="h-20 w-20 rounded-2xl border border-momo-100 object-cover dark:border-plum-800">
                        <div class="min-w-0 flex-1">
                            <a href="<?= site_url('detail-produk/' . $i['id']) ?>" class="font-bold text-plum-900 hover:text-momo-600 dark:text-white"><?= esc($i['nmproduk']) ?></a>
                            <p class="text-xs text-plum-500"><?= esc($i['kategori']) ?> &middot; <?= esc($i['rekomendasi_label'] ?: 'Harian') ?> &middot; <?= rupiah($i['harga']) ?></p>
                            <p class="mt-1 text-sm font-extrabold text-momo-600 dark:text-momo-400"><?= rupiah($i['jumlah']) ?></p>
                        </div>
                        <div class="flex items-center gap-2">
                            <form action="<?= site_url('keranjang/ubah/' . $i['id']) ?>" method="post" class="flex items-center overflow-hidden rounded-full border border-momo-200 dark:border-plum-700">
                                <?= csrf_field() ?>
                                <button type="submit" name="qty" value="<?= max(0, (int) $i['qty'] - 1) ?>" class="px-3 py-1 text-sm font-bold hover:bg-momo-100 dark:hover:bg-plum-800" aria-label="Kurangi">-</button>
                                <span class="w-9 text-center text-xs font-extrabold"><?= (int) $i['qty'] ?></span>
                                <button type="submit" name="qty" value="<?= min((int) $i['stok'], (int) $i['qty'] + 1) ?>" class="px-3 py-1 text-sm font-bold hover:bg-momo-100 dark:hover:bg-plum-800" aria-label="Tambah">+</button>
                            </form>
                            <form action="<?= site_url('keranjang/hapus/' . $i['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-full text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/40" aria-label="Hapus item">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach ?>

                <!-- Box Voucher / Promo (AJAX Instan) -->
                <div class="<?= $kotak ?>">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-bold"><i class="bi bi-ticket-perforated-fill me-1.5 text-momo-600"></i>Kode Voucher &amp; Promo</h2>
                        <a href="<?= site_url('promo') ?>" class="text-xs font-bold text-momo-600 hover:underline dark:text-momo-300">Lihat Semua</a>
                    </div>
                    <div class="mt-3 flex gap-2">
                        <input type="text" x-model="inputKupon" @keydown.enter.prevent="cekKupon()" placeholder="Pilih voucher di bawah atau ketik kode"
                               class="flex-1 rounded-2xl border border-momo-200 bg-white px-3.5 py-2 text-sm uppercase focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800">
                        <button type="button" @click="cekKupon()" :disabled="loadingKupon"
                                class="rounded-full bg-momo-600 px-5 py-2 text-xs font-bold text-white hover:bg-momo-700 disabled:opacity-60">
                            <span x-show="!loadingKupon">Terapkan</span>
                            <span x-show="loadingKupon">Cek...</span>
                        </button>
                    </div>

                    <p x-cloak x-show="pesanKupon" class="mt-2 text-xs font-bold" :class="kuponValid ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'" x-text="pesanKupon"></p>
                    <?php if ($errorKupon): ?>
                        <p class="mt-2 text-xs font-bold text-rose-600"><?= esc($errorKupon) ?></p>
                    <?php endif ?>

                    <?php if (! empty($eligiblePromo)): ?>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <?php foreach ($eligiblePromo as $ep):
                                $bisaPakai = $subtotal >= (int) $ep['min_belanja'];
                            ?>
                                <button type="button"
                                        <?= $bisaPakai ? '' : 'disabled' ?>
                                        @click="inputKupon = '<?= esc($ep['kode'], 'js') ?>'; cekKupon();"
                                        class="rounded-full border px-3 py-1 text-[11px] font-bold transition <?= $bisaPakai ? 'border-momo-200 bg-momo-50 text-momo-700 hover:bg-momo-600 hover:text-white dark:border-plum-700 dark:bg-plum-800 dark:text-momo-300' : 'cursor-not-allowed border-plum-200 bg-plum-100 text-plum-400 dark:border-plum-800 dark:bg-plum-800/40' ?>">
                                    <?= esc($ep['kode']) ?> (<?= $ep['jenis'] === 'persen' ? (int) $ep['nilai'] . '%' : rupiah($ep['nilai']) ?>)<?= $bisaPakai ? '' : ' · Min. ' . rupiah($ep['min_belanja']) ?>
                                </button>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                </div>
            </div>

            <!-- Kolom Kanan: Form Pemenuhan, Pembayaran & Ringkasan -->
            <div class="lg:col-span-5">
                <form action="<?= site_url('pesanan/buat') ?>" method="post" enctype="multipart/form-data" class="<?= $kotak ?> space-y-5">
                    <?= csrf_field() ?>
                    <input type="hidden" name="kode_kupon" :value="kodeKupon">

                    <h2 class="text-lg font-bold text-plum-900 dark:text-white">Pengiriman &amp; Pembayaran</h2>

                    <?php if (! $member): ?>
                        <div class="rounded-2xl border border-momo-200 bg-momo-50/80 p-4 text-sm dark:border-plum-700 dark:bg-plum-800/70">
                            <p class="font-bold text-momo-700 dark:text-momo-300"><i class="bi bi-info-circle me-1"></i>Login Member untuk Checkout</p>
                            <p class="mt-1 text-xs text-plum-600 dark:text-plum-300">Keranjang belanja Anda otomatis tersimpan saat Anda masuk atau mendaftar member baru.</p>
                            <div class="mt-4 flex gap-2">
                                <a href="<?= site_url('member/login') ?>" class="flex-1 rounded-full bg-momo-600 py-2.5 text-center text-xs font-bold text-white hover:bg-momo-700">Masuk Member</a>
                                <a href="<?= site_url('member/daftar') ?>" class="flex-1 rounded-full border border-momo-600 py-2.5 text-center text-xs font-bold text-momo-600 dark:text-momo-300">Daftar Baru</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Metode Pemenuhan -->
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-plum-500">1. Metode Pengambilan / Pengiriman</p>
                            <div class="grid grid-cols-2 gap-2.5">
                                <label class="cursor-pointer rounded-2xl border p-3 text-xs font-bold transition"
                                       :class="pemenuhan === 'pickup' ? 'border-momo-600 bg-momo-50 text-momo-700 dark:bg-plum-800 dark:text-momo-300' : 'border-momo-200 dark:border-plum-700'">
                                    <input type="radio" name="metode_pemenuhan" value="pickup" x-model="pemenuhan" class="sr-only">
                                    <i class="bi bi-shop me-1"></i> Ambil di Toko<br><span class="font-normal text-plum-500">Gratis Ongkir</span>
                                </label>
                                <label class="cursor-pointer rounded-2xl border p-3 text-xs font-bold transition"
                                       :class="pemenuhan === 'antar' ? 'border-momo-600 bg-momo-50 text-momo-700 dark:bg-plum-800 dark:text-momo-300' : 'border-momo-200 dark:border-plum-700'">
                                    <input type="radio" name="metode_pemenuhan" value="antar" x-model="pemenuhan" class="sr-only">
                                    <i class="bi bi-truck me-1"></i> Antar Kurir<br><span class="font-normal text-plum-500">Mulai Rp 5.000</span>
                                </label>
                            </div>
                        </div>

                        <div x-cloak x-show="pemenuhan === 'antar'" class="space-y-3">
                            <label class="block text-xs font-bold">Pilih Layanan Kurir
                                <select name="kurir_key" x-model="kurirKey" class="<?= $input ?>">
                                    <?php foreach ($kurirOptions as $kKey => $kInfo): ?>
                                        <option value="<?= esc($kKey, 'attr') ?>"><?= esc($kInfo['label']) ?> — <?= rupiah($kInfo['ongkir']) ?></option>
                                    <?php endforeach ?>
                                </select>
                            </label>
                            <label class="block text-xs font-bold">Alamat Pengiriman
                                <textarea name="alamat" rows="2" :required="pemenuhan === 'antar'" placeholder="Tulis alamat lengkap pengiriman..."
                                          class="<?= $input ?>"><?= esc(old('alamat', $member['alamat'] ?? '')) ?></textarea>
                            </label>
                        </div>

                        <label class="block text-xs font-bold">Catatan Pesanan (opsional)
                            <input type="text" name="catatan" maxlength="255" value="<?= esc(old('catatan'), 'attr') ?>" placeholder="Misal: racikan umpan target ikan mas / kirim sore" class="<?= $input ?>">
                        </label>

                        <!-- Metode Pembayaran -->
                        <div>
                            <p class="mb-2 text-xs font-bold uppercase tracking-wider text-plum-500">2. Metode Pembayaran</p>
                            <div class="grid grid-cols-3 gap-2">
                                <label class="cursor-pointer rounded-2xl border p-2.5 text-center text-xs font-bold transition"
                                       :class="bayar === 'transfer' ? 'border-momo-600 bg-momo-50 text-momo-700 dark:bg-plum-800 dark:text-momo-300' : 'border-momo-200 dark:border-plum-700'">
                                    <input type="radio" name="pembayaran" value="transfer" x-model="bayar" class="sr-only">
                                    <i class="bi bi-bank mb-1 block text-base"></i>Transfer
                                </label>
                                <label class="cursor-pointer rounded-2xl border p-2.5 text-center text-xs font-bold transition"
                                       :class="bayar === 'qris' ? 'border-momo-600 bg-momo-50 text-momo-700 dark:bg-plum-800 dark:text-momo-300' : 'border-momo-200 dark:border-plum-700'">
                                    <input type="radio" name="pembayaran" value="qris" x-model="bayar" class="sr-only">
                                    <i class="bi bi-qr-code-scan mb-1 block text-base"></i>QRIS
                                </label>
                                <label class="cursor-pointer rounded-2xl border p-2.5 text-center text-xs font-bold transition"
                                       :class="bayar === 'cod' ? 'border-momo-600 bg-momo-50 text-momo-700 dark:bg-plum-800 dark:text-momo-300' : 'border-momo-200 dark:border-plum-700'">
                                    <input type="radio" name="pembayaran" value="cod" x-model="bayar" class="sr-only">
                                    <i class="bi bi-cash-coin mb-1 block text-base"></i>COD / Toko
                                </label>
                            </div>
                        </div>

                        <!-- Panel Transfer Bank (Pilih Bank + Salin Rekening + Salin Nominal) -->
                        <div x-cloak x-show="bayar === 'transfer'" class="space-y-3 rounded-2xl border border-momo-200 bg-momo-50/70 p-4 text-xs dark:border-plum-700 dark:bg-plum-800/60">
                            <label class="block font-bold">Pilih Bank Tujuan
                                <select name="bank_tujuan" x-model="bankKey" class="<?= $input ?>">
                                    <?php foreach ($bankOptions as $bKey => $bInfo): ?>
                                        <option value="<?= esc($bKey, 'attr') ?>"><?= esc($bInfo['bank']) ?></option>
                                    <?php endforeach ?>
                                </select>
                            </label>
                            <div class="rounded-2xl bg-white p-3 dark:bg-plum-900">
                                <p class="text-[11px] text-plum-500">Nomor Rekening (<span x-text="selectedBank().bank"></span>)</p>
                                <div class="mt-1 flex items-center justify-between gap-2">
                                    <strong class="text-sm tracking-wide text-momo-700 dark:text-momo-300" x-text="selectedBank().nomor"></strong>
                                    <button type="button" @click="salinTeks(selectedBank().nomor, 'Nomor rekening disalin')"
                                            class="rounded-full border border-momo-300 px-3 py-1 text-[11px] font-bold text-momo-700 hover:bg-momo-600 hover:text-white dark:border-plum-600 dark:text-momo-300">
                                        <i class="bi bi-clipboard me-1"></i>Salin
                                    </button>
                                </div>
                                <p class="mt-1 text-[11px] text-plum-500">a.n. <strong x-text="selectedBank().atas_nama"></strong></p>
                            </div>
                            <label class="block font-bold">Unggah Bukti Transfer (JPG/PNG/PDF, bisa juga menyusul)
                                <input type="file" name="bukti_bayar" accept="image/*,.pdf" :disabled="bayar !== 'transfer'"
                                       class="mt-1 block w-full rounded-2xl border border-momo-200 bg-white px-3 py-2 text-xs dark:border-plum-700 dark:bg-plum-900">
                            </label>
                        </div>

                        <!-- Panel QRIS Toko -->
                        <div x-cloak x-show="bayar === 'qris'" class="space-y-3 rounded-2xl border border-momo-200 bg-momo-50/70 p-4 text-xs dark:border-plum-700 dark:bg-plum-800/60">
                            <p class="font-bold text-momo-700 dark:text-momo-300"><i class="bi bi-qr-code me-1"></i>Pembayaran QRIS Toko</p>
                            <p class="text-plum-600 dark:text-plum-300">Pindai kode QRIS di bawah, masukkan nominal sesuai total bayar, lalu unggah bukti pembayarannya.</p>
                            <div class="flex flex-col items-center gap-2 rounded-2xl bg-white p-3 dark:bg-plum-900">
                                <button type="button" @click="$store.lightbox.show('<?= esc($qrisUrl, 'js') ?>', 'QRIS <?= esc($namaToko, 'js') ?>')" class="group relative">
                                    <img src="<?= esc($qrisUrl, 'attr') ?>" alt="QRIS <?= esc($namaToko, 'attr') ?>" class="h-48 w-auto rounded-xl border border-momo-100">
                                    <span class="mt-1 block text-[11px] font-bold text-momo-600"><i class="bi bi-zoom-in me-1"></i>Klik untuk perbesar QRIS</span>
                                </button>
                                <button type="button" @click="salinTeks(totalAkhir(), 'Total nominal disalin')"
                                        class="rounded-full border border-momo-300 px-3 py-1 text-[11px] font-bold text-momo-700 hover:bg-momo-600 hover:text-white dark:border-plum-600 dark:text-momo-300">
                                    <i class="bi bi-clipboard me-1"></i>Salin Nominal: <span x-text="fmtRp(totalAkhir())"></span>
                                </button>
                            </div>
                            <label class="block font-bold">Unggah Bukti Bayar QRIS (JPG/PNG/PDF, bisa juga menyusul)
                                <input type="file" name="bukti_bayar" accept="image/*,.pdf" :disabled="bayar !== 'qris'"
                                       class="mt-1 block w-full rounded-2xl border border-momo-200 bg-white px-3 py-2 text-xs dark:border-plum-700 dark:bg-plum-900">
                            </label>
                        </div>

                        <!-- Tukar Poin Member -->
                        <?php if ($poinTersedia > 0): ?>
                            <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-momo-200 bg-momo-50/50 p-3 text-xs font-bold dark:border-plum-700 dark:bg-plum-800/50">
                                <input type="checkbox" name="pakai_poin" value="1" x-model="pakaiPoin" class="h-4 w-4 accent-momo-600">
                                <span>Tukar <strong x-text="poinBisaDipakai()"></strong> poin Anda (hemat <strong class="text-momo-600 dark:text-momo-300" x-text="fmtRp(potonganPoin())"></strong>)</span>
                            </label>
                        <?php endif ?>
                    <?php endif ?>

                    <!-- Ringkasan Biaya -->
                    <dl class="space-y-2 border-t border-momo-100 pt-4 text-sm dark:border-plum-800">
                        <div class="flex justify-between"><dt class="text-plum-500">Subtotal</dt><dd class="font-semibold" x-text="fmtRp(subtotal)"></dd></div>
                        <div class="flex justify-between text-emerald-600 dark:text-emerald-400" x-show="diskon > 0">
                            <dt>Diskon Voucher (<span x-text="kodeKupon"></span>)</dt>
                            <dd class="font-semibold">-<span x-text="fmtRp(diskon)"></span></dd>
                        </div>
                        <div class="flex justify-between text-emerald-600 dark:text-emerald-400" x-show="pakaiPoin && potonganPoin() > 0">
                            <dt>Potongan Poin</dt>
                            <dd class="font-semibold">-<span x-text="fmtRp(potonganPoin())"></span></dd>
                        </div>
                        <div class="flex justify-between"><dt class="text-plum-500">Ongkos Kirim</dt><dd class="font-semibold" x-text="ongkir() > 0 ? fmtRp(ongkir()) : 'Gratis'"></dd></div>
                        <div class="flex justify-between border-t border-momo-100 pt-2.5 text-lg font-extrabold dark:border-plum-800">
                            <dt>Total Bayar</dt>
                            <dd class="text-momo-600 dark:text-momo-400" x-text="fmtRp(totalAkhir())"></dd>
                        </div>
                    </dl>

                    <?php if ($member): ?>
                        <button type="submit" class="w-full rounded-full bg-momo-600 py-3 text-sm font-bold text-white shadow-lg shadow-momo-200 hover:bg-momo-700 dark:shadow-none">
                            <i class="bi bi-bag-check-fill me-1.5"></i>Buat Pesanan Sekarang
                        </button>
                    <?php endif ?>
                </form>
            </div>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function checkoutState(cfg) {
    return {
        subtotal: cfg.subtotal,
        diskon: cfg.diskon,
        kodeKupon: cfg.kodeKupon,
        inputKupon: cfg.kodeKupon,
        pesanKupon: cfg.diskon > 0 ? ('Voucher ' + cfg.kodeKupon + ' aktif.') : '',
        kuponValid: cfg.diskon > 0,
        loadingKupon: false,
        poinTersedia: cfg.poinTersedia,
        nilaiPoin: cfg.nilaiPoin,
        pakaiPoin: false,
        pemenuhan: cfg.pemenuhan,
        kurirKey: cfg.kurirKey,
        bayar: cfg.bayar,
        bankKey: cfg.bankKey,
        kurirMap: cfg.kurirMap || {},
        bankMap: cfg.bankMap || {},

        selectedBank() {
            return this.bankMap[this.bankKey] || Object.values(this.bankMap)[0] || { bank: 'Bank', nomor: 'xyz', atas_nama: 'xyz' };
        },
        ongkir() {
            if (this.pemenuhan !== 'antar') return 0;
            const k = this.kurirMap[this.kurirKey];
            return k ? Number(k.ongkir || 0) : 0;
        },
        poinBisaDipakai() {
            const sisa = Math.max(0, this.subtotal - this.diskon);
            return Math.min(this.poinTersedia, Math.floor(sisa / this.nilaiPoin));
        },
        potonganPoin() {
            return this.pakaiPoin ? (this.poinBisaDipakai() * this.nilaiPoin) : 0;
        },
        totalAkhir() {
            return Math.max(0, this.subtotal - this.diskon - this.potonganPoin()) + this.ongkir();
        },
        fmtRp(v) {
            return 'Rp ' + Number(v || 0).toLocaleString('id-ID');
        },
        async cekKupon() {
            this.loadingKupon = true;
            try {
                const csrfName = document.querySelector('meta[name="csrf-name"]')?.content || 'csrf_test_name';
                const csrfTok  = document.querySelector('meta[name="csrf-token"]')?.content || '';
                const fd = new FormData();
                fd.append(csrfName, csrfTok);
                fd.append('kupon', this.inputKupon || '');

                const res = await fetch(cfg.cekPromoUrl, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd
                });
                const json = await res.json();
                if (json.csrf_hash) {
                    const m = document.querySelector('meta[name="csrf-token"]');
                    if (m) m.content = json.csrf_hash;
                }
                this.kuponValid = !!json.valid;
                this.diskon     = Number(json.diskon || 0);
                this.kodeKupon  = json.valid ? (json.kode || '') : '';
                this.pesanKupon = json.message || '';
            } catch (e) {
                this.kuponValid = false;
                this.pesanKupon = 'Gagal memverifikasi voucher.';
            } finally {
                this.loadingKupon = false;
            }
        }
    };
}
</script>
<?= $this->endSection() ?>
