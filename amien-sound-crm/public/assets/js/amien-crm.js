(function () {
    function escHtml(s) {
        return String(s || '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function getCsrf() {
        return {
            name: document.querySelector('meta[name="csrf-name"]')?.content || 'csrf_test_name',
            hash: document.querySelector('meta[name="csrf-token"]')?.content || '',
        };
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

    function iconForType(tipe) {
        if (tipe === 'warning') return 'bi-exclamation-triangle-fill text-amber-500';
        if (tipe === 'danger') return 'bi-x-circle-fill text-rose-500';
        if (tipe === 'success') return 'bi-check-circle-fill text-emerald-500';
        return 'bi-bell-fill text-momo-600';
    }

    function initNotifWidget(widget) {
        const base = window.AMIEN_NOTIF_BASE;
        if (!base) return;
        const scope = widget.getAttribute('data-notif-scope') || '';
        const badge = widget.querySelector('[data-notif-badge]');
        const listEl = widget.querySelector('[data-notif-list]');
        const readAllBtn = widget.querySelector('[data-notif-read-all]');

        function render(data) {
            const unread = Number(data.unread_count || 0);
            if (badge) {
                badge.textContent = unread > 99 ? '99+' : String(unread);
                badge.classList.toggle('hidden', unread <= 0);
            }
            if (!listEl) return;
            const items = data.items || [];
            if (items.length === 0) {
                listEl.innerHTML = '<p class="px-4 py-6 text-center text-xs text-plum-500">Belum ada notifikasi baru.</p>';
                return;
            }
            listEl.innerHTML = items.map(function (it) {
                const isUnread = Number(it.is_read) === 0;
                const rowBg = isUnread ? 'bg-momo-50/80 dark:bg-momo-900/20' : '';
                const dot = isUnread ? '<span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-momo-600"></span>' : '';
                return '<button type="button" data-notif-id="' + Number(it.id) + '" data-notif-url="' + escHtml(it.full_url) + '" '
                    + 'class="flex w-full items-start gap-2.5 px-4 py-3 text-left transition hover:bg-momo-50 dark:hover:bg-plum-800 ' + rowBg + '">'
                    + '<i class="bi ' + iconForType(it.tipe) + ' mt-0.5 text-base shrink-0"></i>'
                    + '<div class="min-w-0 flex-1">'
                    + '<p class="truncate text-xs font-bold text-plum-900 dark:text-white">' + escHtml(it.judul) + '</p>'
                    + '<p class="mt-0.5 line-clamp-2 text-[11px] text-plum-600 dark:text-plum-300">' + escHtml(it.pesan) + '</p>'
                    + '<p class="mt-1 text-[10px] text-plum-400">' + escHtml(it.waktu) + '</p>'
                    + '</div>' + dot + '</button>';
            }).join('');
        }

        async function poll() {
            if (document.hidden) return;
            try {
                const url = base + '/poll' + (scope ? ('?scope=' + encodeURIComponent(scope)) : '');
                const res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, cache: 'no-store' });
                if (!res.ok) return;
                const json = await res.json();
                if (json && json.ok) {
                    syncCsrf(json.csrf_hash);
                    render(json);
                }
            } catch (e) {}
        }

        if (listEl) {
            listEl.addEventListener('click', async function (e) {
                const btn = e.target.closest('[data-notif-id]');
                if (!btn) return;
                const id = btn.getAttribute('data-notif-id');
                const dest = btn.getAttribute('data-notif-url');
                try {
                    const c = getCsrf();
                    const fd = new FormData();
                    fd.append(c.name, c.hash);
                    if (scope) fd.append('scope', scope);
                    const res = await fetch(base + '/baca/' + id, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: fd
                    });
                    const json = await res.json();
                    syncCsrf(json.csrf_hash);
                    if (dest) {
                        window.location.href = dest;
                    } else {
                        poll();
                    }
                } catch (err) {
                    if (dest) window.location.href = dest;
                }
            });
        }

        if (readAllBtn) {
            readAllBtn.addEventListener('click', async function () {
                try {
                    const c = getCsrf();
                    const fd = new FormData();
                    fd.append(c.name, c.hash);
                    if (scope) fd.append('scope', scope);
                    const res = await fetch(base + '/baca-semua', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: fd
                    });
                    const json = await res.json();
                    syncCsrf(json.csrf_hash);
                    poll();
                } catch (err) {}
            });
        }

        poll();
        setInterval(poll, 10000);
    }

    function initLiveDashboard() {
        const el = document.querySelector('[data-live-dashboard-url]');
        if (!el) return;
        const url = el.getAttribute('data-live-dashboard-url');
        setInterval(async function () {
            if (document.hidden) return;
            try {
                const res = await fetch(url, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                if (!res.ok) return;
                const d = await res.json();
                if (!d || !d.ok) return;
                const setTxt = (sel, val) => { const n = document.querySelector(sel); if (n) n.textContent = val; };
                setTxt('[data-live-pending]', d.pendingCount);
                setTxt('[data-live-proofs]', d.proofPending);
                setTxt('[data-live-active]', d.activeCount);
                setTxt('[data-live-revenue]', d.todayRevenueFmt);
                setTxt('[data-live-today-orders]', d.todayOrders);
                setTxt('[data-live-carts]', d.activeCarts);
            } catch (e) {}
        }, 12000);
    }

    function initLiveOrderTracking() {
        const el = document.querySelector('[data-live-order-url]');
        if (!el) return;
        const url = el.getAttribute('data-live-order-url');
        let lastSig = el.getAttribute('data-live-order-sig') || '';
        setInterval(async function () {
            if (document.hidden) return;
            try {
                const res = await fetch(url, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                if (!res.ok) return;
                const d = await res.json();
                if (!d || !d.ok) return;
                const sig = [d.status, d.status_bayar, d.balasan_admin || ''].join('|');
                if (lastSig && sig !== lastSig) {
                    window.location.reload();
                }
                lastSig = sig;
            } catch (e) {}
        }, 10000);
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-notif-widget]').forEach(initNotifWidget);
        initLiveDashboard();
        initLiveOrderTracking();
    });
})();
