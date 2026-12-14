<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div x-data="{ editModal: false, editItem: { id: 0, nama: '', email: '', role: 'cs' } }" class="space-y-6">
    <!-- Ringkasan Akses Staff -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-extrabold uppercase tracking-wider text-plum-400">Total Akun Staff</p>
            <p class="mt-1 font-display text-3xl font-bold text-plum-900 dark:text-white"><?= count($staffList ?? []) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-extrabold uppercase tracking-wider text-plum-400">Staff Aktif</p>
            <p class="mt-1 font-display text-3xl font-bold text-emerald-600 dark:text-emerald-400"><?= (int) ($activeCount ?? 0) ?></p>
        </div>
        <div class="rounded-3xl border border-momo-200 bg-white p-5 shadow-sm dark:border-plum-800 dark:bg-plum-900">
            <p class="text-xs font-extrabold uppercase tracking-wider text-plum-400">Tim CS &amp; Sales</p>
            <p class="mt-1 font-display text-3xl font-bold text-momo-600 dark:text-momo-400"><?= (int) ($csCount ?? 0) ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Form Tambah Staff -->
        <div class="h-fit rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-4">
            <h2 class="flex items-center gap-2 font-display text-base font-bold text-plum-900 dark:text-white">
                <i class="bi bi-person-plus-fill text-momo-600"></i>
                Tambah Akun Staff Baru
            </h2>
            <p class="mt-1 text-xs text-plum-500 dark:text-plum-300">
                Tambahkan akun Admin atau CS / Sales. Bila staff berhenti, nonaktifkan akun agar akses data pelanggan langsung tertutup seketika.
            </p>

            <form action="<?= site_url('owner/staff/simpan') ?>" method="post" class="mt-4 space-y-3.5 text-xs">
                <?= csrf_field() ?>
                <div>
                    <label class="mb-1 block font-bold">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= esc(old('nama')) ?>" required placeholder="Mis. Rina CS Pancing"
                           class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-950">
                </div>
                <div>
                    <label class="mb-1 block font-bold">Username Login</label>
                    <input type="text" name="username" value="<?= esc(old('username')) ?>" required placeholder="mis. cs_rina"
                           class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-950">
                </div>
                <div>
                    <label class="mb-1 block font-bold">Email Staff</label>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" required placeholder="rina@amiensound.id"
                           class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-950">
                </div>
                <div>
                    <label class="mb-1 block font-bold">Peran / Hak Akses</label>
                    <select name="role" class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-950">
                        <option value="cs" <?= old('role') === 'cs' ? 'selected' : '' ?>>CS / Sales</option>
                        <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Admin Kasir</option>
                        <option value="owner" <?= old('role') === 'owner' ? 'selected' : '' ?>>Owner</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block font-bold">Password Awal</label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                           class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-950">
                </div>
                <button type="submit" class="w-full rounded-2xl bg-momo-600 py-2.5 font-extrabold text-white shadow-md shadow-momo-200 hover:bg-momo-700 dark:shadow-none">
                    Simpan Akun Staff
                </button>
            </form>
        </div>

        <!-- Tabel Daftar Staff -->
        <div class="overflow-hidden rounded-3xl border border-momo-200 bg-white shadow-sm dark:border-plum-800 dark:bg-plum-900 lg:col-span-8">
            <div class="border-b border-momo-100 px-6 py-4 dark:border-plum-800">
                <h2 class="font-display text-base font-bold text-plum-900 dark:text-white">Daftar Staff Toko Pancing Amien Sound</h2>
                <p class="text-xs text-plum-500 dark:text-plum-300">Kelola peran, reset sandi, atau cabut akses staff kapan saja.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-momo-50 text-xs uppercase text-plum-500 dark:bg-plum-950 dark:text-plum-300">
                        <tr>
                            <th class="px-4 py-3 text-left">Staff</th>
                            <th class="px-4 py-3 text-left">Role</th>
                            <th class="px-4 py-3 text-left">Status &amp; Login Terakhir</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-momo-100 dark:divide-plum-800">
                        <?php foreach ($staffList as $s): ?>
                            <?php $isSelf = (int) $s['id'] === (int) session('id'); ?>
                            <tr class="hover:bg-momo-50/60 dark:hover:bg-plum-800/40">
                                <td class="px-4 py-3.5">
                                    <p class="font-bold text-plum-900 dark:text-white"><?= esc($s['nama']) ?></p>
                                    <p class="text-xs text-plum-500 dark:text-plum-300">@<?= esc($s['username']) ?> &middot; <?= esc($s['email'] ?: '-') ?></p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-extrabold
                                        <?= $s['role'] === 'owner' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' : ($s['role'] === 'cs' ? 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-300' : 'bg-momo-100 text-momo-800 dark:bg-momo-900/40 dark:text-momo-200') ?>">
                                        <?= esc(role_label((string) $s['role'])) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    <?php if (($s['aktif'] ?? 'Y') === 'Y'): ?>
                                        <span class="inline-flex items-center gap-1.5 font-bold text-emerald-600 dark:text-emerald-400">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 font-bold text-rose-600 dark:text-rose-400">
                                            <span class="h-2 w-2 rounded-full bg-rose-500"></span> Nonaktif (Akses Diblokir)
                                        </span>
                                    <?php endif; ?>
                                    <p class="mt-0.5 text-[11px] text-plum-400">
                                        <?= ! empty($s['last_login_at']) ? 'Terakhir masuk: ' . date('d M Y H:i', strtotime($s['last_login_at'])) : 'Belum ada riwayat login terbaru' ?>
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-1.5 text-xs">
                                    <button type="button"
                                            @click="editItem = { id: <?= (int) $s['id'] ?>, nama: <?= htmlspecialchars(json_encode($s['nama']), ENT_QUOTES, 'UTF-8') ?>, email: <?= htmlspecialchars(json_encode($s['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>, role: <?= htmlspecialchars(json_encode($s['role']), ENT_QUOTES, 'UTF-8') ?> }; editModal = true;"
                                            class="inline-flex items-center gap-1 rounded-xl border border-momo-200 px-3 py-1.5 font-bold hover:bg-momo-50 dark:border-plum-700 dark:hover:bg-plum-800">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <?php if (! $isSelf): ?>
                                        <form action="<?= site_url('owner/staff/toggle/' . (int) $s['id']) ?>" method="post" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 rounded-xl px-3 py-1.5 font-bold <?= ($s['aktif'] ?? 'Y') === 'Y' ? 'bg-rose-50 text-rose-700 hover:bg-rose-100 dark:bg-rose-950/40 dark:text-rose-300' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300' ?>">
                                                <?= ($s['aktif'] ?? 'Y') === 'Y' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Edit Staff -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-plum-950/70 p-4 backdrop-blur-sm">
        <div @click.outside="editModal = false" class="w-full max-w-md rounded-3xl border border-momo-200 bg-white p-6 shadow-2xl dark:border-plum-700 dark:bg-plum-900">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="font-display text-base font-bold text-plum-900 dark:text-white">Edit Akun Staff</h3>
                <button type="button" @click="editModal = false" class="text-plum-400 hover:text-plum-700 dark:hover:text-white"><i class="bi bi-x-lg"></i></button>
            </div>
            <form :action="'<?= site_url('owner/staff/update') ?>/' + editItem.id" method="post" class="space-y-3.5 text-xs">
                <?= csrf_field() ?>
                <div>
                    <label class="mb-1 block font-bold">Nama Lengkap</label>
                    <input type="text" name="nama" x-model="editItem.nama" required class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-950">
                </div>
                <div>
                    <label class="mb-1 block font-bold">Email</label>
                    <input type="email" name="email" x-model="editItem.email" required class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-950">
                </div>
                <div>
                    <label class="mb-1 block font-bold">Role</label>
                    <select name="role" x-model="editItem.role" class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-950">
                        <option value="cs">CS / Sales</option>
                        <option value="admin">Admin Kasir</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block font-bold">Password Baru <span class="font-normal text-plum-400">(opsional)</span></label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full rounded-2xl border border-momo-200 bg-momo-50/50 px-3.5 py-2.5 dark:border-plum-700 dark:bg-plum-950">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModal = false" class="rounded-2xl border border-momo-200 px-4 py-2 font-bold dark:border-plum-700">Batal</button>
                    <button type="submit" class="rounded-2xl bg-momo-600 px-4 py-2 font-bold text-white">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
