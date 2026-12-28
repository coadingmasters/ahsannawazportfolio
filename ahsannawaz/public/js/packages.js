/* Packages: the switch that points to the fitting offer. */
(() => {
    const $ = (s, el = document) => [...el.querySelectorAll(s)];
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;

    const box = document.querySelector('.pk-tabs');
    if (box) {
        const tabs = $('button', box), slide = box.querySelector('.slide');
        const why = document.querySelector('.pk-why span'), offers = $('[data-offer]');
        const place = () => {
            const on = tabs.find((b) => b.getAttribute('aria-pressed') === 'true');
            slide.style.cssText = `width:${on.offsetWidth}px;height:${on.offsetHeight}px;transform:translate(${on.offsetLeft}px,${on.offsetTop}px)`;
        };
        const pick = (tab) => {
            tabs.forEach((b) => b.setAttribute('aria-pressed', String(b === tab)));
            place();
            offers.forEach((o) => o.classList.toggle('pick', o.dataset.offer === tab.dataset.to));
            why.textContent = tab.dataset.why;
            if (!still) why.animate([{ opacity: 0, transform: 'translateY(.6em)' }, { opacity: 1, transform: 'none' }], { duration: 600, easing: 'cubic-bezier(.16, 1, .3, 1)' });
            // On a phone the offers stand below each other, so go to the chosen one.
            const to = offers.find((o) => o.dataset.offer === tab.dataset.to), r = to.getBoundingClientRect();
            if (r.top > innerHeight * .8 || r.bottom < 0) to.scrollIntoView({ behavior: still ? 'auto' : 'smooth', block: 'center' });
        };
        tabs.forEach((b) => b.addEventListener('click', () => pick(b)));
        addEventListener('resize', place);
        document.fonts?.ready.then(place);
        place();
        box.classList.add('ready');
    }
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
