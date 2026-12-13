<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
    $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800';
    $produkJs = array_map(static fn ($p) => [
        'id'       => (int) $p['id'],
        'nama'     => $p['nmproduk'],
        'kategori' => $p['kategori'],
        'rekom'    => $p['rekomendasi_label'] ?: 'Harian',
        'harga'    => (int) $p['harga'],
        'stok'     => (int) $p['stok'],
        'qty'      => 0,
        'catatan'  => '',
    ], $produk);
?>
<section x-data="posState(<?= esc(json_encode($produkJs), 'attr') ?>)"
         class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold">Kasir Penjualan Langsung (POS)</h2>
            <p class="text-xs text-plum-500">Klik tombol + / - untuk memilih perlengkapan pancing tanpa mengetik angka manual.</p>
        </div>
        <div class="relative w-full sm:w-64">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-plum-400"></i>
            <input type="text" x-model="cari" placeholder="Cari produk pancing..."
                   class="w-full rounded-full border border-momo-200 bg-momo-50/50 py-2 pl-9 pr-4 text-xs focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800">
        </div>
    </div>

    <form action="<?= site_url('admin/kasir/proses') ?>" method="post" class="space-y-5">
        <?= csrf_field() ?>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <label class="block text-xs font-bold">Member Terdaftar (opsional)
                <select name="member_id" class="<?= $input ?>">
                    <option value="0">-- Pembeli Langsung (Non-Member) --</option>
                    <?php foreach ($members as $m): ?>
                        <option value="<?= (int) $m['id'] ?>"><?= esc($m['nama']) ?> (@<?= esc($m['username'] ?: $m['email']) ?>)</option>
                    <?php endforeach ?>
                </select>
            </label>
            <label class="block text-xs font-bold">Nama Pembeli (jika Non-Member)
                <input type="text" name="nama_pelanggan" placeholder="Contoh: Pembeli Walk-in" class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Voucher / Promo (opsional)
                <select name="kode_kupon" class="<?= $input ?>">
                    <option value="">-- Tanpa Voucher --</option>
                    <?php foreach ($promos as $pr): ?>
                        <option value="<?= esc($pr['kode'], 'attr') ?>"><?= esc($pr['kode']) ?> (<?= esc($pr['target_segment']) ?>)</option>
                    <?php endforeach ?>
                </select>
            </label>
            <label class="block text-xs font-bold">Metode Pembayaran
                <select name="pembayaran" class="<?= $input ?>">
                    <option value="cod">Tunai di Kasir</option>
                    <option value="qris">QRIS Statis</option>
                    <option value="transfer">Transfer Bank</option>
                </select>
            </label>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-momo-100 dark:border-plum-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-momo-50/80 text-xs uppercase text-plum-500 dark:bg-plum-800/60">
                    <tr>
                        <th class="px-4 py-3">Produk Pancing</th>
                        <th class="px-3 py-3">Harga</th>
                        <th class="px-3 py-3">Stok</th>
                        <th class="px-3 py-3 text-center">Jumlah (+/-)</th>
                        <th class="px-3 py-3">Catatan</th>
                        <th class="px-3 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                    <template x-for="item in filtered()" :key="item.id">
                        <tr :class="item.qty > 0 ? 'bg-momo-50/60 dark:bg-momo-900/20' : ''">
                            <td class="px-4 py-3">
                                <p class="font-bold" x-text="item.nama"></p>
                                <p class="text-[11px] text-plum-500"><span x-text="item.kategori"></span> &middot; <span x-text="item.rekom"></span></p>
                                <input type="hidden" name="produk_id[]" :value="item.id">
                            </td>
                            <td class="px-3 py-3 font-semibold" x-text="fmtRp(item.harga)"></td>
                            <td class="px-3 py-3 text-xs font-bold" x-text="item.stok + ' pcs'"></td>
                            <td class="px-3 py-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" @click="kurang(item)" class="flex h-8 w-8 items-center justify-center rounded-full border border-momo-300 bg-white font-bold text-momo-700 hover:bg-momo-600 hover:text-white dark:border-plum-600 dark:bg-plum-800 dark:text-momo-300" aria-label="Kurangi">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="number" name="qty[]" x-model.number="item.qty" min="0" :max="item.stok" readonly
                                           class="w-12 rounded-xl border border-momo-200 bg-white py-1 text-center text-sm font-extrabold dark:border-plum-700 dark:bg-plum-900">
                                    <button type="button" @click="tambah(item)" class="flex h-8 w-8 items-center justify-center rounded-full bg-momo-600 font-bold text-white hover:bg-momo-700" aria-label="Tambah">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                    <button type="button" x-show="item.qty > 0" @click="item.qty = 0" class="flex h-8 w-8 items-center justify-center rounded-full bg-rose-100 text-rose-600 hover:bg-rose-600 hover:text-white" aria-label="Hapus item">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="px-3 py-3">
                                <input type="text" name="catatan_item[]" x-model="item.catatan" placeholder="Opsional"
                                       class="w-full rounded-xl border border-momo-200 bg-white px-2.5 py-1.5 text-xs dark:border-plum-700 dark:bg-plum-800">
                            </td>
                            <td class="px-3 py-3 text-right font-extrabold text-momo-600 dark:text-momo-300" x-text="fmtRp(item.qty * item.harga)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-momo-50 p-4 dark:bg-plum-800/70">
            <div>
                <p class="text-xs text-plum-500">Total Item Dipilih: <strong x-text="totalItem()"></strong> pcs</p>
                <p class="text-xl font-extrabold text-momo-600 dark:text-momo-300">Estimasi Subtotal: <span x-text="fmtRp(subtotal())"></span></p>
            </div>
            <button type="submit" :disabled="totalItem() <= 0"
                    class="rounded-full bg-momo-600 px-7 py-3 text-sm font-bold text-white shadow-md hover:bg-momo-700 disabled:cursor-not-allowed disabled:opacity-50">
                <i class="bi bi-check2-circle me-1.5"></i>Proses Transaksi Kasir
            </button>
        </div>
    </form>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function posState(items) {
    return {
        cari: '',
        items: items || [],
        filtered() {
            const q = this.cari.trim().toLowerCase();
            if (!q) return this.items;
            return this.items.filter(i =>
                i.nama.toLowerCase().includes(q) ||
                i.kategori.toLowerCase().includes(q) ||
                i.rekom.toLowerCase().includes(q)
            );
        },
        tambah(item) {
            if (item.qty < item.stok) item.qty++;
        },
        kurang(item) {
            if (item.qty > 0) item.qty--;
        },
        totalItem() {
            return this.items.reduce((s, i) => s + Number(i.qty || 0), 0);
        },
        subtotal() {
            return this.items.reduce((s, i) => s + (Number(i.qty || 0) * Number(i.harga || 0)), 0);
        },
        fmtRp(v) {
            return 'Rp ' + Number(v || 0).toLocaleString('id-ID');
        }
    };
}
</script>
<?= $this->endSection() ?>
