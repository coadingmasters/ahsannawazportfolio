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
