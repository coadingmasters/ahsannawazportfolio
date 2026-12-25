/* The 3D wheel of screens on the Services, Skills and project pages.
   data-step, -depth, -turn and -dim on #reel shape it, data-start picks
   the screen that comes first. `at` is where the wheel
   stands (0 = first screen in front) and may be any number while it turns.
   Only transforms and opacity move, and nothing runs while it stands still. */
(() => {
    const reel = document.getElementById('reel');
    if (!reel) return;
    const $ = (s, el = reel) => [...el.querySelectorAll(s)];
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const deck = reel.querySelector('.deck');
    const shots = $('.scr');
    const dots = $('.dots button:not(.hold)');
    const hold = reel.querySelector('.hold');
    const tabs = $('.tabs [data-go]', document);
    const spots = $('.spot');
    const note = reel.querySelector('.note');
    const N = shots.length;
    // With few screens the ones at the back fade out earlier, so none jumps.
    const FAR = Math.min(1.9, N / 2), FADE = N < 4 ? 2.5 : 1.6;
    if (N < 2) reel.classList.add('single');
    const STAY = 6000;
    const set = (k, d) => parseFloat(reel.dataset[k] ?? d);
    const STEP = set('step', 56), DEPTH = set('depth', 19), TURN = set('turn', 29), DIM = set('dim', .2);
    const round = (n) => ((n % N) + N) % N;

    let at = set('start', 0), goal = at, now = -1, raf = 0, last = 0;
    let stopped = still || N < 2, over = false, focused = false, shown = false, timer = 0;

    /* ── Placing every screen on the wheel ── */
    const place = () => {
        const phone = innerWidth <= 860;
        const step = phone ? 74 : STEP;          // % of a screen's own width
        shots.forEach((el, i) => {
            let d = round(i - at);
            if (d > N / 2) d -= N;
            const a = Math.abs(d), s = Math.sign(d), n = Math.min(a, 1), far = Math.max(0, a - 1);
            const off = a > FAR;
            el.style.visibility = off ? 'hidden' : '';
            if (off) return;
            el.style.transform = `translate3d(${(s * (n * step + far * 26)).toFixed(3)}%,0,${(-n * DEPTH - far * 24).toFixed(2)}rem) rotateY(${(-s * (n * TURN + far * 22)).toFixed(2)}deg)`;
            el.style.zIndex = String(100 - Math.round(a * 20));
            el.style.opacity = String(Math.min(1, Math.max(0, FAR - a) * FADE));
            el.style.setProperty('--dim', (n * DIM).toFixed(3));
        });
    };

    /* ── The screen in front: dots, buttons, and its charts draw again ── */
    const close = () => {
        reel.classList.remove('noted');
        spots.forEach((b) => b.setAttribute('aria-expanded', 'false'));
    };
    const front = () => {
        const i = round(Math.round(goal));
        if (i === now) return;
        now = i;
        close();
        shots.forEach((el, n) => { el.classList.toggle('on', n === i); el.setAttribute('aria-hidden', String(n !== i)); });
        dots.forEach((b, n) => { b.classList.toggle('on', n === i); if (n === i) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current'); });
        tabs.forEach((b) => b.setAttribute('aria-pressed', String(+b.dataset.go === i)));
        reel.dispatchEvent(new CustomEvent('front', { detail: i }));
    };

    /* ── Turning: a soft spring towards the goal ── */
    let speed = 0;
    const turn = (t) => {
        const dt = Math.min(0.034, (t - last) / 1000 || 0.016);
        last = t;
        speed += ((goal - at) * 62 - speed * 14.5) * dt;
        at += speed * dt;
        if (Math.abs(goal - at) < 0.0008 && Math.abs(speed) < 0.004) {
            at = goal = round(goal);
            speed = 0;
            raf = 0;
            place();
            return;
        }
        place();
        raf = requestAnimationFrame(turn);
    };
    const run = () => {
        front();
        if (still) { at = goal = round(goal); place(); return; }
        if (!raf) { last = performance.now(); raf = requestAnimationFrame(turn); }
    };
    const by = (n) => { if (N < 2) return; goal = Math.round(goal) + n; run(); wait(); };
    const to = (i) => {
        let d = round(i - round(Math.round(goal)));
        if (d > N / 2) d -= N;
        by(d);
    };

    /* ── Moves on by itself, but never while someone is looking closely ── */
    const wait = () => {
        clearTimeout(timer);
        reel.classList.remove('playing');
        if (stopped || over || focused || !shown || document.hidden || reel.classList.contains('noted')) return;
        void reel.offsetWidth;                  // restart the filling dot
        reel.classList.add('playing');
        timer = setTimeout(() => by(1), STAY);
    };
    reel.style.setProperty('--stay', `${STAY}ms`);
    reel.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') { over = true; wait(); } });
    reel.addEventListener('pointerleave', () => { over = false; wait(); });
    reel.addEventListener('focusin', (e) => { focused = e.target.matches(':focus-visible'); wait(); });
    reel.addEventListener('focusout', () => { focused = false; wait(); });
    document.addEventListener('visibilitychange', wait);
    new IntersectionObserver(([e]) => { shown = e.isIntersecting; reel.classList.toggle('in-view', shown); wait(); }, { threshold: 0.45 }).observe(deck);
    const label = () => {
        reel.classList.toggle('stopped', stopped);
        hold.setAttribute('aria-label', stopped ? 'Play the slides' : 'Pause the slides');
    };
    hold.addEventListener('click', () => { stopped = !stopped; label(); wait(); });
    label();

    /* ── Buttons and keys ── */
    reel.querySelector('.t-prev').addEventListener('click', () => by(-1));
    reel.querySelector('.t-next').addEventListener('click', () => by(1));
    dots.forEach((b, i) => b.addEventListener('click', () => to(i)));
    tabs.forEach((b) => b.addEventListener('click', () => to(+b.dataset.go)));
    deck.addEventListener('keydown', (e) => {
        const n = { ArrowLeft: -1, ArrowRight: 1 }[e.key];
        if (n) { e.preventDefault(); by(n); }
    });

    /* ── The round + buttons tell a little about the screen in front ── */
    spots.forEach((b) => b.addEventListener('click', () => {
        const open = b.getAttribute('aria-expanded') === 'true';
        close();
        if (!open) {
            note.textContent = JSON.parse(shots[now].dataset.notes)[+b.dataset.note];
            note.dataset.at = b.dataset.note;
            b.setAttribute('aria-expanded', 'true');
            reel.classList.add('noted');
        }
        wait();
    }));
    addEventListener('keydown', (e) => { if (e.key === 'Escape') { close(); wait(); } });

    /* ── Dragging and swiping ── */
    let grab = null;
    deck.addEventListener('pointerdown', (e) => {
        if (e.button || N < 2) return;
        grab = { x: e.clientX, y: e.clientY, at, t: performance.now(), on: false, id: e.pointerId };
    });
    deck.addEventListener('pointermove', (e) => {
        if (!grab || e.pointerId !== grab.id) return;
        const dx = e.clientX - grab.x;
        if (!grab.on) {
            if (Math.abs(dx) < 7 || Math.abs(dx) < Math.abs(e.clientY - grab.y)) return;
            grab.on = true;
            deck.setPointerCapture(e.pointerId);
            deck.classList.add('held');
            cancelAnimationFrame(raf); raf = 0; speed = 0;
            clearTimeout(timer); reel.classList.remove('playing');
            close();
        }
        at = grab.at - dx / (shots[0].offsetWidth * 0.72);
        place();
    });
    const drop = (e) => {
        if (!grab || e.pointerId !== grab.id) return;
        const g = grab;
        grab = null;
        deck.classList.remove('held');
        if (!g.on) {
            // A click on a side screen brings it to the front.
            if (e.type === 'pointerup') {
                const r = deck.getBoundingClientRect(), x = (e.clientX - r.left) / r.width;
                if (x < 0.22) by(-1); else if (x > 0.78) by(1);
            }
            return;
        }
        const fast = (g.at - at) / Math.max(60, performance.now() - g.t) * 260;
        const pull = at - fast - g.at;
        goal = Math.round(g.at) + (Math.abs(pull) < 0.18 ? 0 : Math.sign(pull) * Math.max(1, Math.round(Math.abs(pull))));
        run();
        wait();
    };
    deck.addEventListener('pointerup', drop);
    deck.addEventListener('pointercancel', drop);

    addEventListener('resize', place);
    reel.classList.add('ready');
    place();
    front();
})();
