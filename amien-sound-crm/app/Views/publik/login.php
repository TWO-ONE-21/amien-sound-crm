<?= $this->extend('layout/publik') ?>

<?= $this->section('content') ?>
<section class="mx-auto max-w-md px-4 py-14">
    <div class="rounded-[2rem] border border-momo-200 bg-white p-7 shadow-xl shadow-momo-100/70 dark:border-plum-800 dark:bg-plum-900 dark:shadow-none">
        <div class="mb-6 text-center">
            <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-momo-100 text-2xl text-momo-600 dark:bg-plum-800 dark:text-momo-300">
                <i class="bi bi-person-heart"></i>
            </span>
            <h1 class="text-2xl font-bold text-plum-900 dark:text-white">Masuk Member</h1>
            <p class="mt-1 text-xs text-plum-500"><?= esc($namaToko) ?></p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="mb-4 rounded-2xl bg-rose-100 p-3 text-xs font-semibold text-rose-700 dark:bg-rose-950/60 dark:text-rose-200"><?= esc(session()->getFlashdata('error')) ?></p>
        <?php endif ?>
        <?php foreach (session()->getFlashdata('errors') ?? [] as $error): ?>
            <p class="mb-2 rounded-2xl bg-rose-100 p-3 text-xs font-semibold text-rose-700"><?= esc($error) ?></p>
        <?php endforeach ?>

        <form action="<?= site_url('member/login') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <label class="block text-xs font-bold">Email atau Username
                <input type="text" name="email" value="<?= esc(old('email'), 'attr') ?>" required placeholder="salsa atau salsa@member.local"
                       class="mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800">
            </label>
            <label class="block text-xs font-bold">Password
                <input type="password" name="password" required placeholder="Masukkan password"
                       class="mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800">
            </label>
            <button type="submit" class="w-full rounded-full bg-momo-600 py-2.5 text-sm font-bold text-white shadow-md shadow-momo-200 hover:bg-momo-700 dark:shadow-none">
                Masuk Sekarang
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-plum-500">
            Belum punya akun member? <a class="font-bold text-momo-600 hover:underline dark:text-momo-300" href="<?= site_url('member/daftar') ?>">Daftar di sini</a>
        </p>
        <p class="mt-2 text-center text-[11px] text-plum-400">
            Owner / Admin / CS? <a class="font-semibold hover:text-momo-600" href="<?= site_url('login') ?>">Masuk Portal Staff</a>
        </p>
    </div>
</section>
<?= $this->endSection() ?>
