<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-name" content="<?= csrf_token() ?>">
    <title><?= esc($title ?? 'Beranda') ?> | <?= esc($namaToko ?? (toko_profil()['nama_toko'] ?? 'Toko Pancing Amien Sound')) ?></title>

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
                        momo: {
                            50: '#fff7fa', 100: '#ffe6ee', 200: '#ffcfdf', 300: '#ffadc8',
                            400: '#fb86ad', 500: '#ef5f92', 600: '#cc3a70', 700: '#b5325f',
                            800: '#8c2749', 900: '#6b1f39'
                        },
                        plum: {
                            50: '#fbf6fc', 100: '#f3e8f5', 200: '#e6d0ea', 300: '#cdaed3',
                            400: '#a98aae', 500: '#86698c', 600: '#6a5170', 700: '#503c55',
                            800: '#3a2a40', 900: '#2a1f2d', 950: '#1f1623'
                        }
                    }
                }
            }
        };
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        [x-cloak] { display: none !important; }
        h1, h2, h3, .font-display { font-family: 'Fredoka', 'Nunito', sans-serif; }
        ::selection { background: #ffcfdf; color: #6b1f39; }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('tema', {
                gelap: document.documentElement.classList.contains('dark'),
                toggle() {
                    this.gelap = !this.gelap;
                    document.documentElement.classList.toggle('dark', this.gelap);
                    localStorage.theme = this.gelap ? 'dark' : 'light';
                    window.dispatchEvent(new CustomEvent('themechange'));
                }
            });
            Alpine.store('lightbox', {
                open: false,
                src: '',
                caption: '',
                show(src, caption = '') {
                    this.src = src;
                    this.caption = caption;
                    this.open = true;
                },
                close() {
                    this.open = false;
                }
            });
            Alpine.store('toast', {
                items: [],
                push(message, type = 'success') {
                    const id = Date.now() + Math.random();
                    this.items.push({ id, message, type });
                    setTimeout(() => {
                        this.items = this.items.filter(t => t.id !== id);
                    }, 3500);
                }
            });
        });

        function salinTeks(teks, label = 'Berhasil disalin') {
            if (!teks) return;
            navigator.clipboard?.writeText(String(teks)).then(() => {
                if (window.Alpine?.store('toast')) {
                    window.Alpine.store('toast').push(label + ': ' + teks, 'success');
                }
            }).catch(() => {});
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
</head>
<body x-data="{ sidebarOpen: false }" class="min-h-screen bg-momo-50 text-plum-800 antialiased transition-colors dark:bg-plum-950 dark:text-plum-100">
    <div class="flex min-h-screen">
        <!-- Mobile Backdrop -->
        <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-plum-950/60 backdrop-blur-sm lg:hidden"></div>

        <!-- Sidebar Storefront & Portal Member -->
        <?= $this->include('layout/publik_sidebar') ?>

        <!-- Konten Utama -->
        <div class="flex min-w-0 flex-1 flex-col">
            <?= $this->include('layout/publik_navbar') ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="border-b border-emerald-200 bg-emerald-50 px-4 py-3 text-center text-sm font-semibold text-emerald-800 dark:border-emerald-900/50 dark:bg-emerald-950/60 dark:text-emerald-200">
                    <i class="bi bi-check-circle-fill me-1"></i> <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif ?>

            <?php if (session()->getFlashdata('error') && ! str_contains(uri_string(), 'member/login') && ! str_contains(uri_string(), 'member/daftar')): ?>
                <div class="border-b border-rose-200 bg-rose-50 px-4 py-3 text-center text-sm font-semibold text-rose-800 dark:border-rose-900/50 dark:bg-rose-950/60 dark:text-rose-200">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif ?>

            <main class="flex-1">
                <?= $this->renderSection('content') ?>
            </main>

            <?= $this->include('layout/publik_footer') ?>
        </div>
    </div>

    <!-- Lightbox Modal Global -->
    <div x-cloak x-show="$store.lightbox.open" x-transition.opacity
         @keydown.escape.window="$store.lightbox.close()"
         @click.self="$store.lightbox.close()"
         class="fixed inset-0 z-50 flex items-center justify-center bg-plum-950/80 p-4 backdrop-blur-sm">
        <div class="relative max-h-[90vh] max-w-3xl overflow-hidden rounded-3xl border border-momo-200 bg-white shadow-2xl dark:border-plum-700 dark:bg-plum-900">
            <button type="button" @click="$store.lightbox.close()" aria-label="Tutup pratinjau"
                    class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-plum-900/75 text-white hover:bg-momo-600">
                <i class="bi bi-x-lg"></i>
            </button>
            <img :src="$store.lightbox.src" :alt="$store.lightbox.caption" class="max-h-[78vh] w-auto object-contain">
            <div x-show="$store.lightbox.caption" class="border-t border-momo-100 px-5 py-3 text-center text-sm font-semibold text-plum-700 dark:border-plum-800 dark:text-plum-200" x-text="$store.lightbox.caption"></div>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div class="pointer-events-none fixed bottom-5 right-5 z-50 flex flex-col gap-2">
        <template x-for="t in $store.toast.items" :key="t.id">
            <div x-transition class="pointer-events-auto flex items-center gap-2 rounded-2xl border px-4 py-3 text-sm font-semibold shadow-lg"
                 :class="t.type === 'error' ? 'border-rose-300 bg-rose-600 text-white' : 'border-momo-300 bg-momo-600 text-white'">
                <i class="bi" :class="t.type === 'error' ? 'bi-exclamation-circle' : 'bi-check-circle'"></i>
                <span x-text="t.message"></span>
            </div>
        </template>
    </div>

    <script>
        window.BASE_CHECKOUT_URL = '<?= site_url('checkout') ?>';
        window.AMIEN_NOTIF_BASE = '<?= site_url('notif') ?>';
    </script>
    <script defer src="<?= base_url('assets/js/toko-cart.js') ?>"></script>
    <script defer src="<?= base_url('assets/js/amien-crm.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
