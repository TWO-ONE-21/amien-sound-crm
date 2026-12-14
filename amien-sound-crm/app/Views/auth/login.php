<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login Staff') ?></title>
    <script>
        if (localStorage.theme === 'dark' || (!localStorage.theme && matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Nunito', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        momo: { 50:'#fff7fa',100:'#ffe6ee',200:'#ffcfdf',300:'#ffadc8',400:'#fb86ad',500:'#ef5f92',600:'#cc3a70',700:'#b5325f',800:'#8c2749',900:'#6b1f39' },
                        plum: { 50:'#fbf6fc',100:'#f3e8f5',200:'#e6d0ea',300:'#cdaed3',400:'#a98aae',500:'#86698c',600:'#6a5170',700:'#503c55',800:'#3a2a40',900:'#2a1f2d',950:'#1f1623' }
                    }
                }
            }
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>h1,h2,.font-display{font-family:'Fredoka','Nunito',sans-serif;}</style>
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-momo-100 via-momo-50 to-plum-100 p-4 text-plum-800 dark:from-plum-950 dark:via-plum-900 dark:to-momo-900/30 dark:text-plum-100">
    <div class="w-full max-w-md rounded-[2rem] border border-momo-200 bg-white p-8 shadow-2xl shadow-momo-200/50 dark:border-plum-800 dark:bg-plum-900 dark:shadow-none">
        <div class="mb-6 text-center">
            <a href="<?= site_url('/') ?>" class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-momo-500 to-momo-700 text-2xl text-white shadow-md">
                <i class="bi bi-shield-lock-fill"></i>
            </a>
            <h1 class="text-2xl font-bold text-plum-900 dark:text-white">Portal Staff CRM</h1>
            <p class="mt-1 text-xs font-semibold text-momo-600 dark:text-momo-300"><?= esc(toko_profil()['nama_toko'] ?? 'Toko Pancing Amien Sound') ?> &middot; Owner, Admin &amp; CS</p>
        </div>

        <?php if (session()->getFlashdata('gagal')): ?>
            <div class="mb-4 rounded-2xl bg-rose-100 p-3 text-xs font-semibold text-rose-700 dark:bg-rose-950/60 dark:text-rose-200">
                <?php foreach ((array) session()->getFlashdata('gagal') as $err): ?>
                    <p><?= esc($err) ?></p>
                <?php endforeach ?>
            </div>
        <?php endif ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-4 rounded-2xl bg-amber-100 p-3 text-xs font-semibold text-amber-800"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif ?>
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="mb-4 rounded-2xl bg-emerald-100 p-3 text-xs font-semibold text-emerald-800"><?= esc(session()->getFlashdata('pesan')) ?></div>
        <?php endif ?>

        <form action="<?= site_url('proses-login') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <label class="block text-xs font-bold">Username atau Email
                <input type="text" name="username" value="<?= esc(old('username'), 'attr') ?>" required autofocus placeholder="owner, admin, atau cs"
                       class="mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800">
            </label>
            <label class="block text-xs font-bold">Password
                <input type="password" name="password" required placeholder="Masukkan password"
                       class="mt-1 w-full rounded-2xl border border-momo-200 bg-white px-3.5 py-2.5 text-sm focus:border-momo-500 focus:outline-none dark:border-plum-700 dark:bg-plum-800">
            </label>
            <button type="submit" class="w-full rounded-full bg-momo-600 py-3 text-sm font-bold text-white shadow-md shadow-momo-200 hover:bg-momo-700 dark:shadow-none">
                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk Panel
            </button>
        </form>

        <div class="mt-6 flex items-center justify-between border-t border-momo-100 pt-4 text-xs dark:border-plum-800">
            <a href="<?= site_url('/') ?>" class="font-bold text-plum-500 hover:text-momo-600"><i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog</a>
            <a href="<?= site_url('member/login') ?>" class="font-bold text-momo-600 hover:underline dark:text-momo-300">Login Member &rarr;</a>
        </div>
    </div>
</body>
</html>
