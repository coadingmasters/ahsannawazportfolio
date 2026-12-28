/* Packages: the switch that points to the fitting offer, and the questions. */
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

    const rows = $('.pk-qa');
    rows.forEach((row) => row.querySelector('button').addEventListener('click', () => {
        const open = !row.classList.contains('open');
        rows.forEach((r) => {
            const on = r === row && open;
            r.classList.toggle('open', on);
            r.querySelector('button').setAttribute('aria-expanded', String(on));
        });
    }));
})();

/* Detail pages: the row of example screens. */
(() => {
    const reel = document.querySelector('[data-reel]');
    if (!reel) return;
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const list = reel.querySelector('ol'), slides = [...list.children], dots = [...reel.querySelectorAll('.dots button')];
    let at = 0, busy = false, seen = false, timer;
    const show = (i, move = true) => {
        at = (i + slides.length) % slides.length;
        slides.forEach((s, n) => s.classList.toggle('on', n === at));
        dots.forEach((d, n) => d.setAttribute('aria-current', String(n === at)));
        // On a phone the row is wider than the screen, so it glides to the chosen one.
        if (move && list.scrollWidth > list.clientWidth + 4) {
            const s = slides[at];
            list.scrollTo({ left: s.offsetLeft - (list.clientWidth - s.offsetWidth) / 2, behavior: still ? 'auto' : 'smooth' });
        }
    };
    const play = () => {
        clearInterval(timer);
        if (!still && seen && !busy) timer = setInterval(() => show(at + 1), 3600);
    };
    const go = (i) => { show(i); play(); };
    reel.querySelector('.prev').addEventListener('click', () => go(at - 1));
    reel.querySelector('.next').addEventListener('click', () => go(at + 1));
    dots.forEach((d, n) => d.addEventListener('click', () => go(n)));
    slides.forEach((s, n) => s.addEventListener('click', () => go(n)));
    let wait;
    list.addEventListener('scroll', () => {
        clearTimeout(wait);
        wait = setTimeout(() => {
            const mid = list.scrollLeft + list.clientWidth / 2;
            const near = slides.reduce((b, s, n) => Math.abs(s.offsetLeft + s.offsetWidth / 2 - mid) < Math.abs(slides[b].offsetLeft + slides[b].offsetWidth / 2 - mid) ? n : b, 0);
            if (list.scrollWidth > list.clientWidth + 4 && near !== at) show(near, false);
        }, 120);
    }, { passive: true });
    const hold = (on) => () => { busy = on; play(); };
    ['pointerenter', 'focusin', 'touchstart'].forEach((e) => reel.addEventListener(e, hold(true), { passive: true }));
    ['pointerleave', 'focusout'].forEach((e) => reel.addEventListener(e, hold(false)));
    new IntersectionObserver(([e]) => { seen = e.isIntersecting; play(); }, { threshold: .4 }).observe(reel);
})();
