(function () {
    function formatRp(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    }

    function escapeHtml(s) {
        return String(s || '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function syncCsrf(newHash) {
        if (!newHash) return;
        const meta = document.querySelector('meta[name="csrf-token"]');
        const name = document.querySelector('meta[name="csrf-name"]')?.content || 'csrf_test_name';
        if (meta) meta.content = newHash;
        document.querySelectorAll('input[name="' + name + '"]').forEach(function (inp) {
            inp.value = newHash;
        });
    }

    function updateCartUi(data) {
        const count = Number(data.count || 0);
        document.querySelectorAll('[data-cart-badge]').forEach(function (el) {
            el.textContent = count;
            el.classList.toggle('hidden', count <= 0);
        });
        document.querySelectorAll('[data-cart-count-text]').forEach(function (el) {
            el.textContent = count + ' item';
        });
        const body = document.querySelector('[data-cart-dropdown-body]');
        if (!body) return;
        if (!data.items || data.items.length === 0) {
            body.innerHTML = '<p class="py-4 text-center text-xs text-plum-500">Keranjang masih kosong.</p>';
            return;
        }
        const checkoutUrl = body.getAttribute('data-checkout-url') || (window.BASE_CHECKOUT_URL || '/checkout');
        let list = '<ul class="max-h-56 space-y-2.5 overflow-y-auto py-1">';
        data.items.forEach(function (i) {
            list += '<li class="flex items-center justify-between gap-2 text-xs">'
                + '<span class="truncate font-semibold">' + escapeHtml(i.nmproduk) + ' <span class="text-plum-400">&times;' + Number(i.qty) + '</span></span>'
                + '<span class="whitespace-nowrap font-bold text-momo-600 dark:text-momo-300">' + formatRp(i.jumlah) + '</span>'
                + '</li>';
        });
        list += '</ul>';
        list += '<a href="' + checkoutUrl + '" class="mt-3 block rounded-full bg-momo-600 py-2.5 text-center text-xs font-bold text-white shadow-sm hover:bg-momo-700">Lihat Keranjang &amp; Checkout</a>';
        body.innerHTML = list;
    }

    document.addEventListener('submit', async function (e) {
        const form = e.target.closest('form[data-ajax-cart]');
        if (!form) return;
        e.preventDefault();

        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;

        try {
            const fd = new FormData(form);
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            });
            const json = await res.json();
            syncCsrf(json.csrf_hash);
            if (json.ok) {
                updateCartUi(json);
                window.Alpine?.store('toast')?.push(json.message || 'Masuk ke keranjang', 'success');
            } else {
                window.Alpine?.store('toast')?.push(json.message || 'Gagal memperbarui keranjang', 'error');
            }
        } catch (err) {
            window.Alpine?.store('toast')?.push('Koneksi terganggu, coba lagi.', 'error');
        } finally {
            if (btn) btn.disabled = false;
        }
    });
})();
