<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<?php $input = 'mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800'; ?>
<section class="mx-auto max-w-md px-4 py-12">
    <div class="rounded-[2rem] border border-momo-200 bg-white p-7 shadow-xl shadow-momo-100/70 dark:border-plum-800 dark:bg-plum-900 dark:shadow-none">
        <div class="mb-6 text-center">
            <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-momo-100 text-2xl text-momo-600 dark:bg-plum-800 dark:text-momo-300">
                <i class="bi bi-person-plus-fill"></i>
            </span>
            <h1 class="text-2xl font-bold text-plum-900 dark:text-white">Daftar Member Baru</h1>
            <p class="mt-1 text-xs text-plum-500">Kumpulkan poin, naik tier otomatis, &amp; klaim voucher <?= esc($namaToko) ?></p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="mb-4 rounded-2xl bg-rose-100 p-3 text-xs font-semibold text-rose-700"><?= esc(session()->getFlashdata('error')) ?></p>
        <?php endif ?>
        <?php foreach (session()->getFlashdata('errors') ?? [] as $error): ?>
            <p class="mb-2 rounded-2xl bg-rose-100 p-3 text-xs font-semibold text-rose-700"><?= esc($error) ?></p>
        <?php endforeach ?>

        <form action="<?= site_url('member/daftar') ?>" method="post" class="space-y-3.5">
            <?= csrf_field() ?>
            <label class="block text-xs font-bold">Nama Lengkap
                <input type="text" name="nama" value="<?= esc(old('nama'), 'attr') ?>" required class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Username (opsional)
                <input type="text" name="username" value="<?= esc(old('username'), 'attr') ?>" placeholder="contoh: angler_pro" class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Email
                <input type="email" name="email" value="<?= esc(old('email'), 'attr') ?>" required class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">No. HP / WhatsApp
                <input type="tel" name="no_hp" value="<?= esc(old('no_hp'), 'attr') ?>" required class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Tanggal Lahir <span class="font-normal text-plum-400">(opsional, untuk voucher ulang tahun)</span>
                <input type="date" name="tanggal_lahir" value="<?= esc(old('tanggal_lahir'), 'attr') ?>" class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Alamat Pengiriman (opsional)
                <textarea name="alamat" rows="2" class="<?= $input ?>"><?= esc(old('alamat')) ?></textarea>
            </label>
            <label class="block text-xs font-bold">Password (min. 6 karakter)
                <input type="password" name="password" required minlength="6" class="<?= $input ?>">
            </label>
            <label class="block text-xs font-bold">Konfirmasi Password
                <input type="password" name="password_confirm" required minlength="6" class="<?= $input ?>">
            </label>
            <button type="submit" class="w-full rounded-full bg-momo-600 py-2.5 text-sm font-bold text-white shadow-md shadow-momo-200 hover:bg-momo-700 dark:shadow-none">
                Buat Akun Member
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-plum-500">
            Sudah punya akun? <a class="font-bold text-momo-600 hover:underline dark:text-momo-300" href="<?= site_url('member/login') ?>">Masuk di sini</a>
        </p>
    </div>
</section>
<?= $this->endSection() ?>
