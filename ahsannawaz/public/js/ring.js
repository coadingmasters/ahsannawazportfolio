/* "Real Products": the cards move on the circle all the time, evenly along its line.
   Pull the circle, use the arrows, or choose a card or a name; the middle and the side card follow. */
(() => {
    const root = document.querySelector('[data-ring]');
    if (!root) return;
    const $ = (s, el = root) => [...el.querySelectorAll(s)], one = (s, el = root) => el.querySelector(s);
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const stage = one('.rp-stage'), cards = $('.rp-card'), beads = $('.rp-bead'), infos = $('.rp-info'), picks = $('[data-pick]'), dots = $('.rp-dots i'), comets = $('.rp-comet');
    const view = one('.rp-view'), foot = one('.rp-foot'), N = infos.length;
    let at = 0, turn = 0, speed = 0, push = 0, seen = false, over = false, drag = null, moved = false, last = 0, since = 0, shown = [], line = [], box;

    /* Points at equal distances on the ellipse, so nothing runs faster at the sides. */
    const measure = () => {
        const css = getComputedStyle(stage), em = parseFloat(css.fontSize), v = (n) => parseFloat(css.getPropertyValue(n)) * em;
        box = { x: v('--cx'), y: v('--cy'), rx: v('--rx'), ry: v('--ry') };
        const max = parseInt(css.getPropertyValue('--max'), 10), S = 720, raw = [[0, 0]];
        shown = cards.slice(0, max);
        cards.forEach((c, i) => { const hide = i >= max; c.hidden = hide; if (beads[i]) beads[i].hidden = hide; });
        let sum = 0, px = box.rx, py = 0;
        for (let i = 1; i <= S; i++) { const a = i / S * Math.PI * 2, x = box.rx * Math.cos(a), y = box.ry * Math.sin(a); sum += Math.hypot(x - px, y - py); raw.push([sum, a]); px = x; py = y; }
        line = [];
        for (let i = 0, k = 0; i <= S; i++) { const want = sum * i / S; while (k < S && raw[k + 1][0] < want) k++; const [d0, a0] = raw[k], [d1, a1] = raw[Math.min(k + 1, S)]; line.push(a0 + (a1 - a0) * (d1 > d0 ? (want - d0) / (d1 - d0) : 0)); }
        stage.style.setProperty('--cw', `${Math.min(parseFloat(css.getPropertyValue('--card')) * em, sum / shown.length * .84)}px`);
    };
    const angle = (p) => { const f = (p - Math.floor(p)) * 720, i = f | 0; return line[i] + (line[Math.min(i + 1, 720)] - line[i]) * (f - i); };
    const draw = () => {
        const M = shown.length;
        comets.forEach((el, i) => { const a = angle(turn * 4.5 + i / 2); el.style.transform = `translate3d(${(box.x + box.rx * Math.cos(a)).toFixed(2)}px,${(box.y + box.ry * Math.sin(a)).toFixed(2)}px,0)`; });
        shown.forEach((el, i) => {
            const a = angle(turn + i / M), c = Math.cos(a), s = Math.sin(a), b = angle(turn + (i + .5) / M);
            el.style.transform = `translate3d(${(box.x + box.rx * c).toFixed(2)}px,${(box.y + box.ry * s).toFixed(2)}px,0) rotate(${(c * 11 + s * c * 5).toFixed(2)}deg) scale(${(.96 + .06 * s).toFixed(3)})`;
            beads[i].style.transform = `translate3d(${(box.x + box.rx * Math.cos(b)).toFixed(2)}px,${(box.y + box.ry * Math.sin(b)).toFixed(2)}px,0)`;
        });
    };
    const frame = (t) => {
        if (!seen) { last = 0; return; }
        const dt = Math.min((t - last) / 1000 || 0, .1); last = t;
        if (!drag) {
            const want = still ? 0 : (over ? .006 : .021);      /* one round in about 48 seconds */
            speed += (want - speed) * Math.min(dt * 2.5, 1);
            push *= Math.exp(-dt * 2.6);
            turn += (speed + push) * dt;
            since += over || document.hidden ? 0 : dt;
            if (!still && N > 1 && since > 6) show(at + 1);
        }
        draw();
        requestAnimationFrame(frame);
    };

    function show(i) {
        since = 0;
        i = (i + N) % N;
        if (i === at) return;
        at = i;
        const info = infos[i], name = one('.rp-name', info), card = cards.find((c) => +c.dataset.i === i);
        infos.forEach((el, n) => { el.classList.toggle('on', n === i); el.inert = n !== i; });
        cards.forEach((c) => c.classList.toggle('on', +c.dataset.i === i));
        picks.forEach((b) => b.setAttribute('aria-pressed', String(+b.dataset.pick === i)));
        dots.forEach((d, n) => d.classList.toggle('on', n === Math.floor(i * dots.length / N)));
        /* The middle: the new screen opens over the old one. */
        $('.rp-layer', view).slice(0, -1).forEach((el) => el.remove());
        const old = one('.rp-layer', view), layer = document.createElement('div');
        layer.className = 'rp-layer new';
        const screen = one('.psc', card).cloneNode(true);
        $('img', screen).forEach((img) => { img.loading = 'eager'; });
        layer.append(screen);
        view.append(layer);
        setTimeout(() => old?.remove(), 1000);
        foot.classList.remove('go'); void foot.offsetWidth; foot.classList.add('go');
        one('.rp-logo', foot).innerHTML = one('.rp-logo', name).innerHTML;
        one('b', foot).textContent = one('h3', name).textContent;
        one('small', foot).textContent = one('p', name).textContent;
        one('.rp-go', foot).href = info.dataset.url;
    }

    infos.forEach((el, n) => { el.inert = n !== 0; });
    cards.forEach((c) => {
        c.classList.toggle('on', c.dataset.i === '0');
        /* The first click chooses, a click on the chosen one opens its case study. */
        c.addEventListener('click', (e) => { if (moved || +c.dataset.i !== at) { e.preventDefault(); if (!moved) show(+c.dataset.i); } });
    });
    picks.forEach((b) => b.addEventListener('click', () => { show(+b.dataset.pick); push = .12; }));
    one('.rp-prev')?.addEventListener('click', () => { show(at - 1); push = -.22; });
    one('.rp-next')?.addEventListener('click', () => { show(at + 1); push = .16; });

    stage.addEventListener('pointerdown', (e) => {
        if (e.button || e.target.closest('.rp-mid')) return;
        const r = stage.getBoundingClientRect();
        drag = { a: Math.atan2(e.clientY - r.top - box.y, e.clientX - r.left - box.x), x: e.clientX, y: e.clientY, t: performance.now(), v: 0, id: e.pointerId };
        moved = false;
    });
    addEventListener('pointermove', (e) => {
        if (!drag || e.pointerId !== drag.id) return;
        if (!moved && Math.hypot(e.clientX - drag.x, e.clientY - drag.y) < 6) return;
        moved = true; stage.classList.add('pull');
        const r = stage.getBoundingClientRect(), a = Math.atan2(e.clientY - r.top - box.y, e.clientX - r.left - box.x);
        let d = a - drag.a; if (d > Math.PI) d -= Math.PI * 2; if (d < -Math.PI) d += Math.PI * 2;
        const now = performance.now(), step = d / (Math.PI * 2);
        turn += step; drag.v = drag.v * .6 + step / Math.max((now - drag.t) / 1000, .008) * .4; drag.a = a; drag.t = now; since = 0;
    });
    const drop = () => { if (!drag) return; if (moved) push = Math.max(-.6, Math.min(.6, performance.now() - drag.t > 90 ? 0 : drag.v)); drag = null; stage.classList.remove('pull'); setTimeout(() => { moved = false; }, 0); };
    addEventListener('pointerup', drop); addEventListener('pointercancel', drop);
    stage.addEventListener('dragstart', (e) => e.preventDefault());
    root.addEventListener('pointerover', (e) => { if (e.pointerType === 'mouse') over = !!e.target.closest('.rp-stage a, .rp-mid, .rp-side'); });
    root.addEventListener('pointerleave', () => { over = false; });
    root.addEventListener('focusin', (e) => { if (e.target.matches(':focus-visible')) over = true; });
    root.addEventListener('focusout', () => { over = false; });

    measure(); draw(); stage.classList.add('on');
    let w = innerWidth;
    addEventListener('resize', () => { if (innerWidth === w) return; w = innerWidth; measure(); draw(); });
    document.fonts?.ready.then(() => { measure(); draw(); });
    new IntersectionObserver(([e]) => { const was = seen; seen = e.isIntersecting; if (seen && !was) requestAnimationFrame(frame); }, { rootMargin: '80px' }).observe(stage);
})();
