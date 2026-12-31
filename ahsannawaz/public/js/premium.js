/* Motion of the pages with the 3D design: smooth scrolling, scroll reveals, parallax, pointer depth
   and the gold dust in the process section. Only transforms and opacity are
   animated, and everything off screen is paused. */
(function () {
    const root = document.documentElement;
    const $ = (s, el = document) => [...el.querySelectorAll(s)];
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const mouse = matchMedia('(hover: hover) and (pointer: fine)').matches;
    window.homeReady = true;

    let lenis = null;
    document.addEventListener('drawer', (e) => { if (lenis) e.detail ? lenis.stop() : lenis.start(); });

    /* ── Smooth scrolling ── */
    if (!still && window.Lenis) {
        lenis = new Lenis({ lerp: 0.095, wheelMultiplier: 1, anchors: true });
        window.pageLenis = lenis;
    }

    /* ── Sections: which are on screen ── */
    const io = new IntersectionObserver((es) => es.forEach((e) => e.target.classList.toggle('live', e.isIntersecting)), { rootMargin: '80px' });
    $('[data-live]').forEach((s) => io.observe(s));


    /* ── Reveals ── */
    // All reading comes before the first change: a phone would work out the whole page again for every element.
    const show = (els) => {
        const waits = els.map((el) => 1400 + 95 * (parseFloat(getComputedStyle(el).getPropertyValue('--i')) || 0));
        els.forEach((el, i) => { el.classList.add('seen'); setTimeout(() => el.classList.add('done'), waits[i]); });
    };
    let check = () => {};
    if (still) $('[data-r]').forEach((el) => el.classList.add('seen'));
    else {
        // The hidden state is rotated and shifted, so watch the resting box instead.
        const pending = new Set($('[data-r]'));
        check = () => {
            if (!pending.size) return;
            const line = scrollY + innerHeight * 0.9, now = [];
            pending.forEach((el) => {
                let y = 0, n = el;
                while (n) { y += n.offsetTop; n = n.offsetParent; }
                if (y < line) { pending.delete(el); now.push(el); }
            });
            if (now.length) show(now);
        };
        addEventListener('scroll', check, { passive: true });
        addEventListener('resize', check);
    }

    /* ── Scroll + pointer depth ── */
    const board = document.getElementById('board');
    const stage = document.getElementById('stage');
    const layers = $('[data-p], [data-m]').map((el) => ({ el, p: +el.dataset.p || 0, m: +el.dataset.m || 0, y: 0, h: 0 }));
    const measure = () => layers.forEach((l) => {
        // Hero layers rest at the top of the page; the rest when centred.
        let y = 0, n = l.el;
        while (n) { y += n.offsetTop; n = n.offsetParent; }
        l.h = l.el.offsetHeight;
        l.y = y;
        l.top = !!l.el.closest('.hero');
    });
    // Things that follow the scroll position: a line that draws itself and the
    // points on it ([data-at], 0 to 1) that light up as it passes them.
    const tracks = $('[data-track]').map((el) => ({ el, bar: el.querySelector('[data-bar]'), at: $('[data-at]', el), p: 0, to: 0 }));
    if (still) tracks.forEach((t) => { t.bar.style.setProperty('--go', 1); t.at.forEach((n) => n.classList.add('lit')); });
    let px = 0, py = 0, cx = 0, cy = 0, lastY = -1, idle = false;
    if (mouse && !still) {
        addEventListener('pointermove', (e) => { px = e.clientX / innerWidth - 0.5; py = e.clientY / innerHeight - 0.5; }, { passive: true });
    }
    const paint = () => {
        const y = scrollY, vh = innerHeight;
        if (still) return;
        const small = innerWidth <= 860;
        for (const t of tracks) {
            const b = t.el.getBoundingClientRect();
            t.to = Math.max(t.to, Math.min(1, Math.max(0, (vh * 0.86 - b.top) / Math.max(vh * 0.5, b.height * 0.75))));
        }
        const near = board && y < stage.offsetHeight + 200;
        for (const l of layers) {
            if (l.y + l.h < y - 400 || l.y > y + vh + 400) continue;
            const from = l.top ? y : y + vh / 2 - (l.y + l.h / 2);
            const ty = from * l.p * (small ? 0.4 : 1) + cy * l.m;
            l.el.style.transform = `translate3d(${(cx * l.m).toFixed(2)}px,${ty.toFixed(2)}px,0)`;
        }
        if (near) {
            const s = Math.min(1, y / 600);
            board.style.setProperty('--b1', (-cy * 7 + s * 9).toFixed(2));
            board.style.setProperty('--b2', (cx * 9 + s * 9).toFixed(2));
        }
    };
    const frame = (t) => {
        if (lenis) lenis.raf(t);
        const dx = px - cx, dy = py - cy;
        const moving = Math.abs(dx) + Math.abs(dy) > 0.0006;
        if (moving) { cx += dx * 0.06; cy += dy * 0.06; }
        if (moving || scrollY !== lastY || !idle) { lastY = scrollY; idle = true; paint(); }
        for (const k of tracks) {
            if (k.to - k.p < 0.0005) continue;
            k.p += Math.max(0.0004, (k.to - k.p) * 0.045);
            k.bar.style.setProperty('--go', Math.min(1, k.p).toFixed(4));
            k.at.forEach((n) => { if (k.p >= +n.dataset.at) n.classList.add('lit'); });
        }
        dust(t);
        requestAnimationFrame(frame);
    };
    const refresh = () => { measure(); idle = false; };

    /* ── Cards lean towards the pointer, buttons drift with it ── */
    if (mouse && !still) {
        $('[data-tilt]').forEach((el) => {
            const max = el.offsetWidth > 350 ? 5 : 10;
            el.addEventListener('pointermove', (e) => {
                const r = el.getBoundingClientRect();
                el.style.setProperty('--ty', `${((e.clientX - r.left) / r.width - 0.5) * max}deg`);
                el.style.setProperty('--tx', `${(0.5 - (e.clientY - r.top) / r.height) * max}deg`);
                el.style.setProperty('--tz', '1.6rem');
            });
            el.addEventListener('pointerleave', () => ['--tx', '--ty', '--tz'].forEach((v) => el.style.removeProperty(v)));
        });
        $('[data-magnet]').forEach((el) => {
            el.addEventListener('pointermove', (e) => {
                const r = el.getBoundingClientRect();
                el.style.setProperty('--bx', `${(e.clientX - r.left - r.width / 2) * 0.14}px`);
                el.style.setProperty('--by', `${(e.clientY - r.top - r.height / 2) * 0.24}px`);
            });
            el.addEventListener('pointerleave', () => { el.style.removeProperty('--bx'); el.style.removeProperty('--by'); });
        });
    }

    /* ── Gold dust circling the process ring ── */
    const cv = document.getElementById('dust');
    const g = cv && cv.getContext('2d');
    const host = cv && cv.closest('section');
    const flow = cv && cv.dataset.dust === 'flow';
    let W = 0, H = 0, u = 10, bits = [];
    const size = () => {
        if (!cv) return;
        const d = Math.min(devicePixelRatio || 1, 1.5);
        W = cv.clientWidth; H = cv.clientHeight; u = parseFloat(getComputedStyle(root).fontSize);
        cv.width = W * d; cv.height = H * d; g.setTransform(d, 0, 0, d, 0, 0);
        const n = innerWidth <= 860 ? 90 : 240;
        bits = Array.from({ length: n }, () => ({ a: Math.random() * 6.283, r: 1 + (Math.random() ** 2) * (Math.random() < 0.5 ? 0.9 : -0.25), v: 0.00004 + Math.random() * 0.00009, s: 0.4 + Math.random() * 1.3, f: Math.random() * 6.283 }));
    };
    function dust(t) {
        if (!cv || !host.classList.contains('live')) return;
        g.clearRect(0, 0, W, H);
        const small = innerWidth <= 860;
        const ox = W / 2 - (small ? 0 : 0.6 * u), oy = small ? H * 0.55 : 26 * u, rx = small ? W * 0.42 : 25 * u, ry = small ? H * 0.3 : 13 * u;
        if (flow) {
            // Sparks drifting along a gentle wave from left to right.
            for (const b of bits) {
                const x = ((b.a / 6.283 + t * b.v * 0.22) % 1) * W;
                const y = H * 0.5 + Math.sin(x / W * 6.283 + b.f * 0.4) * 3 * u + Math.sin(t * 0.0004 + b.f) * 2 * u + (b.r - 1) * H * 0.5;
                g.globalAlpha = 0.15 + 0.6 * Math.abs(Math.sin(t * 0.0011 + b.f));
                g.fillStyle = b.s > 1.2 ? '#ffe2a6' : '#d9953f';
                g.fillRect(x, y, b.s, b.s);
            }
            return;
        }
        for (const b of bits) {
            const a = b.a + t * b.v;
            g.globalAlpha = 0.25 + 0.6 * Math.abs(Math.sin(t * 0.0011 + b.f));
            g.fillStyle = b.s > 1.2 ? '#ffe2a6' : '#d9953f';
            g.fillRect(ox + Math.cos(a) * rx * b.r, oy + Math.sin(a) * ry * b.r, b.s, b.s);
        }
    }

    size();
    measure();
    check();
    addEventListener('resize', () => { size(); refresh(); });
    addEventListener('load', () => {
        refresh();
        // Fetch and decode the pictures further down while the page is idle,
        // one at a time, so scrolling never has to wait for them.
        const queue = $('img[loading=lazy]');
        const idleRun = window.requestIdleCallback || ((f) => setTimeout(f, 60));
        const next = () => {
            const img = queue.shift();
            if (!img) return;
            img.loading = 'eager';
            img.decode().catch(() => {}).then(() => idleRun(next));
        };
        idleRun(next);
    });
    // The next page is fetched while the pointer rests on its link, so it opens at once,
    // and a pressed button shows that the page is on its way.
    const rules = document.createElement('script');
    rules.type = 'speculationrules';
    // Written as CSS: Google took address patterns with a star for links and reported them.
    rules.textContent = JSON.stringify({ prefetch: [{ source: 'document', eagerness: 'moderate', where: { and: [{ selector_matches: `a[href^="${location.origin}"], a[href^="/"]` }, { not: { selector_matches: 'a[href*="admin"], a[href*="newsletter"], a[href*="storage"], a[href$="cv"], a[download]' } }] } }] });
    document.body.append(rules);
    addEventListener('click', (e) => {
        const a = e.target.closest?.('a.btn');
        if (!a || e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || a.target || a.hasAttribute('download') || a.origin !== location.origin || (a.pathname === location.pathname && a.hash)) return;
        a.classList.add('going');
        setTimeout(() => a.classList.remove('going'), 8000);
    });
    addEventListener('pageshow', () => $('.going').forEach((a) => a.classList.remove('going')));
    paint();
    if (still) addEventListener('scroll', paint, { passive: true });
    else requestAnimationFrame(frame);
})();
