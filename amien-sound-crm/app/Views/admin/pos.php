<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
    $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800';

    $oldIds     = (array) (old('produk_id') ?? []);
    $oldQtys    = (array) (old('qty') ?? []);
    $oldNotes   = (array) (old('catatan_item') ?? []);
    $oldQtyMap  = [];
    $oldNoteMap = [];
    foreach ($oldIds as $idx => $pid) {
        $oldQtyMap[(int) $pid]  = max(0, (int) ($oldQtys[$idx] ?? 0));
        $oldNoteMap[(int) $pid] = (string) ($oldNotes[$idx] ?? '');
    }

    $produkJs = array_map(static fn ($p) => [
        'id'       => (int) $p['id'],
        'nama'     => $p['nmproduk'],
        'kategori' => $p['kategori'],
        'rekom'    => $p['rekomendasi_label'] ?: 'Harian',
        'harga'    => (int) $p['harga'],
        'stok'     => (int) $p['stok'],
        'qty'      => min((int) $p['stok'], $oldQtyMap[(int) $p['id']] ?? 0),
        'catatan'  => $oldNoteMap[(int) $p['id']] ?? '',
    ], $produk);

    $oldState = [
        'memberId'      => (int) (old('member_id') ?? 0),
        'namaPelanggan' => (string) (old('nama_pelanggan') ?? ''),
        'kodeKupon'     => (string) (old('kode_kupon') ?? ''),
        'pembayaran'    => (string) (old('pembayaran') ?? 'cod'),
    ];
?>
<section x-data="posState(<?= esc(json_encode($produkJs), 'attr') ?>, <?= esc(json_encode($members), 'attr') ?>, <?= esc(json_encode($promos), 'attr') ?>, <?= esc(json_encode($oldState), 'attr') ?>)"
         class="rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold">Kasir Penjualan Langsung (POS)</h2>
            <p class="text-xs text-plum-500">Klik + / - untuk pilih barang. Pilihan voucher otomatis menyesuaikan pelanggan &amp; subtotal agar tidak salah pilih.</p>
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
            <label class="block text-xs font-bold">Pelanggan (Member / Walk-in)
                <select name="member_id" x-model.number="memberId" class="<?= $input ?>">
                    <option value="0">-- Pembeli Langsung (Non-Member) --</option>
                    <?php foreach ($members as $m): ?>
                        <option value="<?= (int) $m['id'] ?>">
                            <?= esc($m['nama']) ?> (@<?= esc($m['username']) ?>) &mdash; <?= esc($m['segment_label']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <span class="mt-1 inline-block text-[11px] font-semibold text-momo-600 dark:text-momo-300" x-text="'Segmen aktif: ' + customerInfo().label"></span>
            </label>

            <label class="block text-xs font-bold">Nama Pembeli (jika Non-Member)
                <input type="text" name="nama_pelanggan"
                       x-model="namaPelanggan"
                       :disabled="memberId > 0"
                       :placeholder="memberId > 0 ? ('Akun: ' + customerInfo().nama) : 'Contoh: Pembeli Walk-in'"
                       class="<?= $input ?> disabled:bg-plum-100/70 disabled:text-plum-400 dark:disabled:bg-plum-800/40">
            </label>

            <label class="block text-xs font-bold">Voucher Tersedia (Otomatis Sesuai Segmen)
                <select name="kode_kupon" x-model="kodeKupon" class="<?= $input ?>">
                    <option value="">-- Tanpa Voucher --</option>
                    <template x-for="pr in segmentPromos()" :key="pr.kode">
                        <option :value="pr.kode" :selected="kodeKupon === pr.kode" :disabled="!pr.memenuhiSubtotal" x-text="labelPromo(pr)"></option>
                    </template>
                </select>
                <span class="mt-1 block text-[11px] text-plum-500" x-text="promoHint()"></span>
            </label>

            <label class="block text-xs font-bold">Metode Pembayaran
                <select name="pembayaran" x-model="pembayaran" class="<?= $input ?>">
                    <option value="cod">Tunai di Kasir</option>
                    <option value="qris">QRIS</option>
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
                            </td>
                            <td class="px-3 py-3 font-semibold" x-text="fmtRp(item.harga)"></td>
                            <td class="px-3 py-3 text-xs font-bold" x-text="item.stok + ' pcs'"></td>
                            <td class="px-3 py-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" @click="kurang(item)" class="flex h-8 w-8 items-center justify-center rounded-full border border-momo-300 bg-white font-bold text-momo-700 hover:bg-momo-600 hover:text-white dark:border-plum-600 dark:bg-plum-800 dark:text-momo-300" aria-label="Kurangi">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <input type="number" x-model.number="item.qty" min="0" :max="item.stok" readonly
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
                                <input type="text" x-model="item.catatan" placeholder="Opsional"
                                       class="w-full rounded-xl border border-momo-200 bg-white px-2.5 py-1.5 text-xs dark:border-plum-700 dark:bg-plum-800">
                            </td>
                            <td class="px-3 py-3 text-right font-extrabold text-momo-600 dark:text-momo-300" x-text="fmtRp(item.qty * item.harga)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Payload item terpilih agar pencarian tidak menghilangkan item yang sudah diklik -->
        <template x-for="sel in items.filter(i => i.qty > 0)" :key="'post-' + sel.id">
            <div>
                <input type="hidden" name="produk_id[]" :value="sel.id">
                <input type="hidden" name="qty[]" :value="sel.qty">
                <input type="hidden" name="catatan_item[]" :value="sel.catatan">
            </div>
        </template>

        <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-momo-50 p-4 dark:bg-plum-800/70">
            <div class="space-y-0.5">
                <p class="text-xs text-plum-500">
                    Total Item Dipilih: <strong x-text="totalItem()"></strong> pcs
                    &bull; Subtotal: <strong x-text="fmtRp(subtotal())"></strong>
                    <span x-show="diskonAktif() > 0" class="font-bold text-emerald-600 dark:text-emerald-400">
                        &bull; Diskon: -<span x-text="fmtRp(diskonAktif())"></span>
                    </span>
                </p>
                <p class="text-xl font-extrabold text-momo-600 dark:text-momo-300">
                    Total Bayar Akhir: <span x-text="fmtRp(Math.max(0, subtotal() - diskonAktif()))"></span>
                </p>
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
function posState(items, members, promos, oldState) {
    return {
        cari: '',
        items: items || [],
        members: members || [],
        promos: promos || [],
        memberId: Number(oldState?.memberId || 0),
        namaPelanggan: oldState?.namaPelanggan || '',
        kodeKupon: oldState?.kodeKupon || '',
        pembayaran: oldState?.pembayaran || 'cod',
        init() {
            this.$watch('memberId', () => this.syncKodeKupon());
            this.$watch('items', () => this.syncKodeKupon(), { deep: true });
            this.syncKodeKupon();
        },
        customerInfo() {
            const m = this.members.find(x => Number(x.id) === Number(this.memberId));
            if (!m) {
                return { id: 0, nama: 'Pembeli Walk-in', segment_key: 'non_member', label: 'Non-Member (Walk-in)', is_baru: true, used_kupons: [] };
            }
            return {
                id: Number(m.id),
                nama: m.nama,
                segment_key: m.segment_key,
                label: m.segment_label + (m.is_baru ? ' · Pembeli Baru' : ''),
                is_baru: Boolean(m.is_baru),
                used_kupons: Array.isArray(m.used_kupons) ? m.used_kupons : [],
            };
        },
        hitungDiskon(pr, sub) {
            if (!pr || sub <= 0 || sub < Number(pr.min_belanja || 0)) return 0;
            let raw = pr.jenis === 'persen'
                ? Math.round(sub * (Number(pr.nilai || 0) / 100))
                : Number(pr.nilai || 0);
            const maks = Number(pr.maks_diskon || 0);
            if (pr.jenis === 'persen' && maks > 0) {
                raw = Math.min(raw, maks);
            }
            return Math.min(sub, Math.max(0, raw));
        },
        segmentPromos() {
            const cust = this.customerInfo();
            const sub  = this.subtotal();
            return this.promos
                .filter(pr => {
                    if (pr.kuota_habis) return false;
                    if (cust.used_kupons.includes(pr.kode)) return false;
                    const t = pr.target_segment;
                    return t === 'all'
                        || t === cust.segment_key
                        || (t === 'non_member' && (cust.is_baru || cust.segment_key === 'non_member'));
                })
                .map(pr => {
                    const minBelanja = Number(pr.min_belanja || 0);
                    const memenuhi   = sub >= minBelanja && sub > 0;
                    return {
                        ...pr,
                        memenuhiSubtotal: memenuhi,
                        kurang: Math.max(0, minBelanja - sub),
                        hemat: memenuhi ? this.hitungDiskon(pr, sub) : 0,
                    };
                });
        },
        syncKodeKupon() {
            if (!this.kodeKupon) return;
            const ok = this.segmentPromos().some(pr => pr.kode === this.kodeKupon && pr.memenuhiSubtotal);
            if (!ok) this.kodeKupon = '';
        },
        labelPromo(pr) {
            const pot = pr.jenis === 'persen' ? (pr.nilai + '%') : this.fmtRp(pr.nilai);
            if (pr.memenuhiSubtotal) {
                return `${pr.kode} — ${pr.judul} (Hemat ${this.fmtRp(pr.hemat)})`;
            }
            return `${pr.kode} (${pot}) — Min. ${this.fmtRp(pr.min_belanja)}`;
        },
        promoHint() {
            const list = this.segmentPromos();
            if (list.length === 0) return 'Tidak ada voucher aktif yang memenuhi syarat pelanggan ini.';
            const ready = list.filter(x => x.memenuhiSubtotal).length;
            return ready > 0
                ? `${ready} voucher siap pakai untuk ${this.customerInfo().label}.`
                : `Tambah belanja agar memenuhi minimal voucher (${list.length} voucher tersedia di segmen ini).`;
        },
        diskonAktif() {
            if (!this.kodeKupon) return 0;
            const found = this.segmentPromos().find(pr => pr.kode === this.kodeKupon && pr.memenuhiSubtotal);
            return found ? Number(found.hemat || 0) : 0;
        },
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
