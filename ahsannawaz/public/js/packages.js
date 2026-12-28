/* Packages: the tabs turn the fitting card to the front. Without this script all cards stand next to each other. */
(() => {
    const box = document.querySelector('.pk-tabs'), deck = document.querySelector('[data-deck]');
    if (!box || !deck) return;
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const tabs = [...box.querySelectorAll('button')], slide = box.querySelector('.slide'), why = document.querySelector('.pk-why span');
    const spots = [...deck.querySelectorAll('.po-spot')], count = spots.length, ease = 'cubic-bezier(.16, 1, .3, 1)';
    let at = -1;
    const place = () => {
        const on = tabs[at];
        slide.style.cssText = `width:${on.offsetWidth}px;height:${on.offsetHeight}px;transform:translate(${on.offsetLeft}px,${on.offsetTop}px)`;
    };
    const pick = (i, show = true) => {
        i = (i + count) % count;
        if (i === at) return;
        at = i;
        tabs.forEach((b, n) => b.setAttribute('aria-pressed', String(n === at)));
        place();
        why.textContent = tabs[at].dataset.why;
        spots.forEach((s, n) => {
            let d = (n - at + count) % count;
            if (d > count / 2) d -= count;
            s.style.setProperty('--d', d);
            s.style.setProperty('--a', Math.abs(d));
            s.classList.toggle('on', !d);
            s.classList.toggle('back', Math.abs(d) > 1);
            s.querySelector('.po-card').classList.toggle('pick', !d);
        });
        if (!show || still) return;
        const card = spots[at];
        why.animate([{ opacity: 0, transform: 'translateY(.6em)' }, { opacity: 1, transform: 'none' }], { duration: 600, easing: ease });
        card.querySelector('.view img').animate([{ transform: 'scale(1.3)' }, { transform: 'none' }], { duration: 1600, easing: ease });
        card.querySelectorAll('li').forEach((li, n) => li.animate([{ opacity: 0, transform: 'translateX(-1.6rem)' }, { opacity: 1, transform: 'none' }], { duration: 700, delay: 350 + n * 90, easing: ease, fill: 'backwards' }));
    };
    tabs.forEach((b, n) => b.addEventListener('click', () => pick(n)));
    // A click on a card at the side brings it to the front; its links still work.
    spots.forEach((s, n) => s.addEventListener('click', (e) => { if (!e.target.closest('a')) pick(n); }));
    spots.forEach((s, n) => s.addEventListener('focusin', () => { if (s.matches(':has(:focus-visible)')) pick(n); }));
    let from = null;
    deck.addEventListener('touchstart', (e) => { from = [e.touches[0].clientX, e.touches[0].clientY]; }, { passive: true });
    deck.addEventListener('touchend', (e) => {
        if (!from) return;
        const x = e.changedTouches[0].clientX - from[0], y = e.changedTouches[0].clientY - from[1];
        from = null;
        if (Math.abs(x) > 50 && Math.abs(x) > Math.abs(y) * 1.5) pick(at + (x < 0 ? 1 : -1));
    }, { passive: true });
    const asked = spots.findIndex((s) => s.querySelector('.po-card').id === location.hash.slice(1));
    deck.classList.add('deck');
    pick(asked < 0 ? 1 : asked, false);
    addEventListener('resize', place);
    document.fonts?.ready.then(place);
    requestAnimationFrame(() => { box.classList.add('ready'); deck.classList.add('ready'); });
})();

/* Detail pages: the real screens turn in 3D. --d is the place next to the front one, --a the same without a sign. */
(() => {
    const flow = document.querySelector('[data-flow]');
    if (!flow) return;
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const slides = [...flow.querySelectorAll('li')], dots = [...flow.querySelectorAll('.dots button')], count = slides.length;
    let at = 0, busy = false, seen = false, timer;
    const show = (i) => {
        at = (i + count) % count;
        slides.forEach((s, n) => {
            let d = (n - at + count) % count;
            if (d > count / 2) d -= count;
            s.style.setProperty('--d', d);
            s.style.setProperty('--a', Math.abs(d));
            s.classList.toggle('on', !d);
        });
        dots.forEach((dot, n) => dot.setAttribute('aria-current', String(n === at)));
    };
    const play = () => {
        clearInterval(timer);
        if (!still && seen && !busy) timer = setInterval(() => show(at + 1), 3800);
    };
    const go = (i) => { show(i); play(); };
    flow.querySelector('.prev').addEventListener('click', () => go(at - 1));
    flow.querySelector('.next').addEventListener('click', () => go(at + 1));
    dots.forEach((dot, n) => dot.addEventListener('click', () => go(n)));
    slides.forEach((s, n) => s.addEventListener('click', () => go(n)));
    let from = null;
    flow.addEventListener('touchstart', (e) => { from = e.touches[0].clientX; }, { passive: true });
    flow.addEventListener('touchend', (e) => {
        const way = from === null ? 0 : e.changedTouches[0].clientX - from;
        from = null;
        if (Math.abs(way) > 40) go(at + (way < 0 ? 1 : -1));
    }, { passive: true });
    const hold = (on) => (e) => { if (e.pointerType !== 'touch') { busy = on; play(); } };
    ['pointerenter', 'focusin'].forEach((e) => flow.addEventListener(e, hold(true)));
    ['pointerleave', 'focusout'].forEach((e) => flow.addEventListener(e, hold(false)));
    new IntersectionObserver(([e]) => { seen = e.isIntersecting; play(); }, { threshold: .3 }).observe(flow);
    show(0);
})();

/* Detail pages: the bar with the next step, between the hero and the last section. */
(() => {
    const bar = document.querySelector('[data-buy]'), hero = document.getElementById('top'), last = document.getElementById('packages');
    if (!bar || !hero || !last) return;
    bar.hidden = false;
    const on = new Set([hero]);
    const watch = new IntersectionObserver((all) => {
        all.forEach((e) => {
            // Past the last section counts as reached too.
            const hide = e.isIntersecting || (e.target === last && e.boundingClientRect.top < 0);
            on[hide ? 'add' : 'delete'](e.target);
        });
        bar.classList.toggle('show', !on.size);
        document.body.classList.toggle('has-bar', !on.size);
    });
    watch.observe(hero);
    watch.observe(last);
})();
