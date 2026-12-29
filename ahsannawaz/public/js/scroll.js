/* The page's own scrollbar with sparks and a percent ball, and the rocket back to the top.
   Everything rests as soon as the page does. Styles: css/scrollbar.css.
   It stands inside every page (partials/scroll), so a slow or lost file never leaves the plain bar behind. */
(() => {
    const root = document.documentElement;
    const bar = document.getElementById('pageBar'), up = document.getElementById('toTop');
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const own = !still && matchMedia('(hover: hover) and (pointer: fine)').matches;
    window.barReady = true;
    if (!bar || !up) return root.classList.remove('sc-on');
    root.classList.toggle('sc-on', own);

    const thumb = bar.querySelector('.sc-thumb'), flow = bar.querySelector('.sc-flow'), skin = bar.querySelector('.sc-skin');
    const fill = bar.querySelector('.sc-fill'), tail = bar.querySelector('.sc-tail'), ring = up.querySelector('.up-go'), orb = bar.querySelector('.sc-orb'), num = orb.firstElementChild;
    const cv = bar.querySelector('canvas'), g = cv.getContext('2d');
    const PAD = 14, WIDE = 120, COLORS = ['#ffd27a', '#e0953a', '#b5602a', '#c2284f', '#8d1238', '#fff1cf'];
    let vh = 0, max = 1, size = 80, last = scrollY, v = 0, run = 0, quiet = 0, bits = [], ends = true, busy = false, shown = -1, foot = 1e9, lift = 40;

    const measure = () => {
        const chat = document.querySelector('.wa-float a'), ft = document.querySelector('footer.ft');
        vh = innerHeight; max = Math.max(1, root.scrollHeight - vh);
        if (own) {
            bar.hidden = max < 8;
            size = Math.max(74, Math.min(vh * 0.4, vh * vh / (vh + max)));
            thumb.style.height = `${size}px`;
            const d = Math.min(devicePixelRatio || 1, 1.25);
            if (cv.height !== Math.round(vh * d)) { cv.width = WIDE * d; cv.height = Math.round(vh * d); g.setTransform(d, 0, 0, d, 0, 0); }
            foot = ft ? ft.getBoundingClientRect().top + scrollY : 1e9; lift = chat ? chat.offsetHeight + 78 : 40;
        }
        place();
    };
    const spot = (p) => PAD + p * (vh - 2 * PAD - size);
    const place = () => {
        const p = Math.min(1, Math.max(0, scrollY / max));
        up.classList.toggle('on', scrollY > vh * 0.6 || busy);
        const full = Math.round(p * 100);
        if (full !== shown) { shown = full; ring.style.strokeDashoffset = 1 - p; num.textContent = full; }
        if (!own) return p;
        const y = spot(p), s = Math.max(-1, Math.min(1, v / 60)), a = Math.abs(s);
        thumb.style.transform = `translateY(${y.toFixed(1)}px)`;
        thumb.classList.toggle('up-way', v < 0);
        tail.style.transform = `scaleY(${a.toFixed(3)})`; tail.style.opacity = Math.min(1, a * 2.2).toFixed(2);
        skin.style.transform = `scale(${(1 - a * 0.18).toFixed(3)},${(1 + a * 0.16).toFixed(3)})`;
        flow.style.transform = `translateY(${((scrollY * 0.35) % 48.818).toFixed(1)}px)`;
        fill.style.transform = `scaleY(${p.toFixed(4)})`;
        // The ball stays above the WhatsApp button, which rises with the footer.
        const low = Math.min(vh, foot - scrollY) - lift;
        orb.style.transform = `translateY(${Math.min(low, Math.max(118, y + size / 2 - s * 26)).toFixed(1)}px) rotate(${(s * 16).toFixed(1)}deg)`;
        return p;
    };

    /* Sparks: x counts from the right edge of the screen */
    const spark = (y, n, force, way) => {
        for (let i = 0; i < n && bits.length < 170; i++) {
            const a = Math.random() * 6.283, f = force * (0.3 + Math.random());
            bits.push({ x: WIDE - 10, y, vx: -Math.abs(Math.cos(a)) * f * 0.9, vy: Math.sin(a) * f * 0.7 + way * f, r: 0.9 + Math.random() * 2.3, l: 1, d: 0.014 + Math.random() * 0.024, c: COLORS[Math.random() * 6 | 0] });
        }
    };
    const draw = (k) => {
        g.clearRect(0, 0, WIDE, vh);
        bits = bits.filter((b) => (b.l -= b.d * k) > 0);
        for (const b of bits) {
            b.x += b.vx * k; b.y += b.vy * k; b.vx *= 0.975; b.vy = b.vy * 0.975 + 0.05 * k;
            g.globalAlpha = Math.min(1, b.l * 1.6); g.fillStyle = b.c;
            g.beginPath(); g.arc(b.x, b.y, b.r * (0.35 + b.l * 0.65), 0, 6.283); g.fill();
        }
        g.globalAlpha = 1;
    };
    const flash = (el, name, ms) => { el.classList.remove(name); void el.offsetWidth; el.classList.add(name); setTimeout(() => el.classList.remove(name), ms); };

    let t0 = 0;
    const frame = (t) => {
        const k = Math.min(3, (t - t0) / 16.7 || 1); t0 = t;
        const y = scrollY, step = (y - last) / k; last = y;
        v += (step - v) * Math.min(1, 0.22 * k);
        if (Math.abs(v) < 0.15) v = 0;
        const p = place();
        if (step) quiet = t;
        const moving = t - quiet < 750;
        bar.classList.toggle('moving', moving); up.classList.toggle('moving', moving);
        if (own) {
            if (Math.abs(v) > 1.5) spark(v > 0 ? spot(p) : spot(p) + size, Math.min(5, Math.ceil(Math.abs(v) / 14)), Math.min(4.5, 1.1 + Math.abs(v) / 22), v > 0 ? -0.5 : 0.5);
            // The end of the page: the rod bounces and the rocket hops.
            const edge = p > 0.998 || p < 0.002;
            if (edge && !ends) { spark(p > 0.5 ? spot(p) + size : spot(p), 60, 4.6, p > 0.5 ? -0.8 : 0.8); flash(bar, 'hit', 720); }
            if (edge && !ends && p > 0.5 && !busy) flash(up, 'end', 820);
            ends = edge;
            draw(k);
        }
        run = moving || v || bits.length ? requestAnimationFrame(frame) : 0;
        if (!run && own) g.clearRect(0, 0, WIDE, vh);
    };
    const wake = () => { if (still) return place(); if (!run) { quiet = t0 = performance.now(); run = requestAnimationFrame(frame); } };
    addEventListener('scroll', wake, { passive: true });
    addEventListener('resize', measure);
    addEventListener('load', measure);
    if ('ResizeObserver' in window) new ResizeObserver(measure).observe(document.body);

    /* Pull the rod, or press the tube to go there */
    const go = (y, smooth) => {
        const l = window.pageLenis;
        if (l) l.scrollTo(y, smooth ? { duration: smooth, easing: (x) => (x < 0.5 ? 4 * x * x * x : 1 - (-2 * x + 2) ** 3 / 2) } : { immediate: true });
        else scrollTo({ top: y, behavior: smooth && !still ? 'smooth' : 'instant' });
    };
    let grab = null;
    bar.addEventListener('pointerdown', (e) => {
        if (e.button) return;
        e.preventDefault();
        const at = spot(scrollY / max);
        if (!e.target.closest('.sc-thumb')) return go((e.clientY - PAD - size / 2) / (vh - 2 * PAD - size) * max, 0.9);
        grab = e.clientY - at; bar.setPointerCapture(e.pointerId); bar.classList.add('drag');
    });
    bar.addEventListener('pointermove', (e) => { if (grab !== null) go(Math.max(0, Math.min(max, (e.clientY - grab - PAD) / (vh - 2 * PAD - size) * max))); });
    ['pointerup', 'pointercancel', 'lostpointercapture'].forEach((n) => bar.addEventListener(n, () => { grab = null; bar.classList.remove('drag'); }));

    /* The rocket */
    up.addEventListener('click', (e) => {
        e.preventDefault(); e.stopPropagation();
        if (busy) return;
        if (still) return go(0);
        busy = true; up.classList.add('go');
        setTimeout(() => go(0, 1.7), 330);
        setTimeout(() => { busy = false; place(); }, 1500);
        setTimeout(() => up.classList.remove('go'), 2400);
    });
    measure();
})();
