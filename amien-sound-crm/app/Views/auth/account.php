<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800'; ?>
<div class="max-w-xl rounded-3xl border border-momo-200 bg-white p-6 shadow-sm dark:border-plum-800 dark:bg-plum-900">
    <h2 class="mb-1 text-xl font-bold">Pengaturan Akun Login</h2>
    <p class="mb-5 text-xs text-plum-500">Peran aktif: <strong class="uppercase text-momo-600"><?= esc($user['role'] ?? 'staff') ?></strong></p>

    <form action="<?= site_url('akun/simpan') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>
        <label class="block text-xs font-bold">Nama Lengkap
            <input type="text" name="nama" value="<?= esc(old('nama', $user['nama'] ?? ''), 'attr') ?>" required class="<?= $input ?>">
        </label>
        <label class="block text-xs font-bold">Username
            <input type="text" name="username" value="<?= esc(old('username', $user['username'] ?? ''), 'attr') ?>" required class="<?= $input ?>">
        </label>
        <label class="block text-xs font-bold">Email
            <input type="email" name="email" value="<?= esc(old('email', $user['email'] ?? ''), 'attr') ?>" class="<?= $input ?>">
        </label>
        <label class="block text-xs font-bold">No. HP / WhatsApp
            <input type="text" name="no_hp" value="<?= esc(old('no_hp', $user['no_hp'] ?? ''), 'attr') ?>" class="<?= $input ?>">
        </label>
        <label class="block text-xs font-bold">Password Baru (opsional)
            <input type="password" name="password" minlength="6" autocomplete="new-password" placeholder="Kosongkan jika tidak diubah" class="<?= $input ?>">
        </label>
        <button type="submit" class="rounded-full bg-momo-600 px-6 py-2.5 text-sm font-bold text-white hover:bg-momo-700">
            <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
        </button>
    </form>
</div>
<?= $this->endSection() ?>
