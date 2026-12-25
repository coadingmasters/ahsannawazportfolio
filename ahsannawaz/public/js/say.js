/* The carousel of "What Clients Say": the card, the facts next to it, the dots
   and the list change together. Moves on by itself while nobody uses it. */
(() => {
    const box = document.getElementById('say');
    if (!box) return;
    const all = (s, el = box) => [...el.querySelectorAll(s)];
    const area = box.closest('.ts');
    const cards = all('.ts-card'), sides = all('.ts-side'), picks = all('[data-say]', area);
    const N = cards.length, still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let now = 0, timer = 0, busy = false;

    const show = (to, by) => {
        to = (to + N) % N;
        const dir = by || (to > now ? 1 : -1);
        if (to !== now) box.style.setProperty('--dir', dir);
        now = to;
        [cards, sides].forEach((list) => list.forEach((el, i) => {
            const on = i === now, was = el.classList.contains('on');
            el.classList.toggle('gone', was && !on);
            el.classList.toggle('on', on);
            el.inert = !on;
            el.setAttribute('aria-hidden', String(!on));
        }));
        picks.forEach((b) => { const on = +b.dataset.say === now; b.classList.toggle('on', on); if (on) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current'); });
        wait();
    };
    const wait = () => {
        clearTimeout(timer);
        if (still || N < 2) return;
        timer = setTimeout(() => (busy || document.hidden || !area.classList.contains('live') ? wait() : show(now + 1, 1)), 8000);
    };

    area.querySelector('.ts-prev').addEventListener('click', () => show(now - 1, -1));
    area.querySelector('.ts-next').addEventListener('click', () => show(now + 1, 1));
    picks.forEach((b) => b.addEventListener('click', () => show(+b.dataset.say)));
    box.addEventListener('keydown', (e) => {
        const by = { ArrowLeft: -1, ArrowRight: 1 }[e.key];
        if (by) { e.preventDefault(); show(now + by, by); }
    });
    area.addEventListener('pointerenter', () => { busy = true; });
    area.addEventListener('pointerleave', () => { busy = false; });
    area.addEventListener('focusin', () => { busy = true; });
    area.addEventListener('focusout', () => { busy = false; });

    /* swipe */
    let x = null, y = 0;
    box.addEventListener('touchstart', (e) => { x = e.touches[0].clientX; y = e.touches[0].clientY; }, { passive: true });
    box.addEventListener('touchend', (e) => {
        if (x === null) return;
        const dx = e.changedTouches[0].clientX - x, dy = e.changedTouches[0].clientY - y;
        x = null; busy = false;
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.4) show(now - Math.sign(dx), -Math.sign(dx));
    });
    show(0, 1);
})();
