/* The frame of the admin area: side menu, drop-downs, search, live dashboard. */
(() => {
    const $ = (s, root = document) => root.querySelector(s);
    const $$ = (s, root = document) => [...root.querySelectorAll(s)];
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const number = new Intl.NumberFormat('en');

    /* ── Side menu on small screens ── */
    const side = $('#sidebar'), burger = $('#nav-open'), small = matchMedia('(max-width: 1180px)');
    const nav = (open) => {
        document.body.classList.toggle('nav-open', open);
        burger.setAttribute('aria-expanded', open);
        side.inert = small.matches && !open;
        if (open) $('[data-nav-close]', side).focus({ preventScroll: true });
        else if (small.matches && document.activeElement === document.body) burger.focus({ preventScroll: true });
    };
    burger.addEventListener('click', () => nav(true));
    $$('[data-nav-close]').forEach((el) => el.addEventListener('click', () => nav(false)));
    small.addEventListener('change', () => nav(false));
    side.inert = small.matches;

    /* ── Drop-downs ── */
    const shut = (but) => $$('.ash-pop[open]').forEach((el) => { if (el !== but) el.open = false; });
    document.addEventListener('click', (e) => shut(e.target.closest('.ash-pop')));

    /* ── Search ── */
    const find = $('#find'), list = $('#find-list');
    let wait, at = -1, turn = 0;
    const hide = () => { list.hidden = true; at = -1; find.setAttribute('aria-expanded', 'false'); };
    const show = (rows) => {
        list.replaceChildren(...(rows.length ? rows.map((row, i) => {
            const a = Object.assign(document.createElement('a'), { href: row.url, id: 'find-' + i });
            a.setAttribute('role', 'option');
            a.append(Object.assign(document.createElement('small'), { textContent: row.kind }), Object.assign(document.createElement('b'), { textContent: row.title }));
            return a;
        }) : [Object.assign(document.createElement('p'), { textContent: 'Nothing found.' })]));
        list.hidden = false; at = -1; find.setAttribute('aria-expanded', 'true');
    };
    const look = async () => {
        const word = find.value.trim(), mine = ++turn;
        if (word.length < 2) return hide();
        try {
            const rows = await (await fetch(find.dataset.url + '?q=' + encodeURIComponent(word), { headers: { Accept: 'application/json' } })).json();
            if (mine === turn) show(rows);
        } catch { hide(); }
    };
    find.addEventListener('input', () => { clearTimeout(wait); wait = setTimeout(look, 180); });
    find.addEventListener('focus', () => find.value.trim().length > 1 && look());
    find.addEventListener('keydown', (e) => {
        const rows = $$('a', list);
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            if (!rows.length) return;
            e.preventDefault();
            at = (at + (e.key === 'ArrowDown' ? 1 : -1) + rows.length) % rows.length;
            rows.forEach((row, i) => row.setAttribute('aria-selected', i === at));
            find.setAttribute('aria-activedescendant', rows[at].id);
        } else if (e.key === 'Enter' && !list.hidden && rows.length) location.href = rows[Math.max(0, at)].href;
    });
    document.addEventListener('click', (e) => { if (!e.target.closest('.ash-find')) hide(); });
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); find.focus(); find.select(); }
        if (e.key === 'Escape') { hide(); shut(); if (document.body.classList.contains('nav-open')) { nav(false); burger.focus(); } }
    });

    /* ── Copy buttons ── */
    document.addEventListener('click', async (e) => {
        const el = e.target.closest('[data-copy]');
        if (!el) return;
        try { await navigator.clipboard.writeText(el.dataset.copy); el.classList.add('done'); setTimeout(() => el.classList.remove('done'), 1400); }
        catch { prompt('Copy this address:', el.dataset.copy); }
    });

    /* ── Numbers that count up, once ── */
    if (!calm) $$('[data-count]').forEach((el) => {
        const end = +el.dataset.count, start = performance.now();
        if (end < 5) return;
        const step = (now) => {
            const t = Math.min(1, (now - start) / 1100);
            el.textContent = number.format(Math.round(end * (1 - (1 - t) ** 4)));
            if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });
    setTimeout(() => document.body.classList.remove('fresh'), 2200);

    /* ── The big chart: the point and the box follow the pointer ── */
    let point = null;
    const place = (plot, i) => {
        const steps = JSON.parse(plot.dataset.steps), n = steps.length;
        i = Math.max(0, Math.min(n - 1, i ?? n - 1));
        const s = steps[i], x = n > 1 ? i / (n - 1) * 100 : 100;
        const spot = $('.spot', plot), tip = $('.tip', plot), names = (plot.dataset.names ?? 'Visitors|Project Views').split('|');
        spot.style.left = x + '%';
        spot.style.top = 100 - s.visitors / plot.dataset.scale * 100 + '%';
        spot.classList.toggle('last', i === n - 1);
        const line = (t, v) => { const p = document.createElement('p'); p.append(t, Object.assign(document.createElement('b'), { textContent: number.format(v) })); return p; };
        tip.replaceChildren(line(names[0], s.visitors), line(names[1], s.projects), Object.assign(document.createElement('small'), { textContent: s.full }));
        tip.style.left = x + '%';
        tip.classList.toggle('left', x > 50);
        return i;
    };
    const plots = () => $$('.ash-plot').forEach((plot) => {
        const n = JSON.parse(plot.dataset.steps).length;
        place(plot, point);
        const move = (e) => { const r = plot.getBoundingClientRect(); point = place(plot, Math.round((e.clientX - r.left) / r.width * (n - 1))); };
        plot.addEventListener('pointermove', move);
        plot.addEventListener('pointerdown', move);
        plot.addEventListener('pointerleave', () => { point = null; place(plot); });
        plot.addEventListener('keydown', (e) => {
            const d = { ArrowLeft: -1, ArrowRight: 1 }[e.key];
            if (d) { e.preventDefault(); point = place(plot, (point ?? n - 1) + d); }
        });
    });
    plots();

    /* ── Live dashboard: load the page again in the background and change the parts ── */
    if (!$('[data-part="live"]')) return;
    let busy = false, next = null;
    const refresh = async (url = location.href, move = false, force = move) => {
        if (busy && force) { next = [url, move, true]; return; }
        if (busy || (!force && ($('.ash-board .ash-pop[open]') || $('.modal-backdrop.open') || $('.toggle.busy')))) return;
        busy = true;
        try {
            const r = await fetch(url, { headers: { 'X-Requested-With': 'fetch' } });
            if (r.redirected) return location.reload();   // signed out
            if (!r.ok) throw new Error(r.status);
            const page = new DOMParser().parseFromString(await r.text(), 'text/html');
            const held = document.activeElement, focus = held?.closest('[data-part]')?.dataset.part, key = held?.dataset?.toggleUrl;
            $$('[data-part]').forEach((old) => {
                const now = $(`[data-part="${old.dataset.part}"]`, page);
                if (now && now.innerHTML !== old.innerHTML && !(focus === old.dataset.part && !force)) {
                    old.replaceChildren(...document.adoptNode(now).childNodes);
                    if (move && !calm) old.animate([{ opacity: .35 }, { opacity: 1 }], { duration: 450, easing: 'cubic-bezier(.16,1,.3,1)' });
                }
            });
            if (key) $(`[data-toggle-url="${key}"]`)?.focus({ preventScroll: true });
            if (move) { point = null; history.replaceState(null, '', url); }
            plots();
            document.body.classList.remove('offline');
        } catch { if (move) location.href = url; else document.body.classList.add('offline'); }
        finally { busy = false; if (next) { const again = next; next = null; refresh(...again); } }
    };
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[data-live]');
        if (a && !e.ctrlKey && !e.metaKey) { e.preventDefault(); refresh(a.href, true); }
    });
    document.addEventListener('admin:changed', () => refresh(location.href, false, true));
    setInterval(() => { if (!document.hidden) refresh(); }, 20000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
})();
