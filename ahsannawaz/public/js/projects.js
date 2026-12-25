/* Projects page: search, kind, order, grid or list, "load more", and the text
   under the moving screens. Cards glide to their new place (transforms only). */
(() => {
    const $ = (s, el = document) => [...el.querySelectorAll(s)];
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ── The name under the screen in front ── */
    const reel = document.getElementById('reel');
    if (reel) {
        const caps = $('.cap', reel);
        reel.addEventListener('front', (e) => caps.forEach((c, i) => c.classList.toggle('on', i === e.detail)));
        // A click on the screen in front opens its case study, a drag does not.
        let from = 0;
        reel.addEventListener('pointerdown', (e) => { from = e.clientX; });
        reel.addEventListener('click', (e) => {
            const link = e.target.closest('.scr.on') && caps.find((c) => c.classList.contains('on'))?.querySelector('a');
            if (link && Math.abs(e.clientX - from) < 8) link.click();
        });
    }

    /* ── More about each point ── */
    $('.pv-b').forEach((b) => b.addEventListener('click', () => {
        const open = b.parentElement.classList.toggle('open');
        b.setAttribute('aria-expanded', String(open));
    }));

    /* ── The grid ── */
    const works = document.getElementById('works');
    const cards = $('[data-card]', works);
    const first = cards.slice();
    const none = document.getElementById('none');
    const more = document.getElementById('more');
    const word = document.getElementById('f-q');
    const sort = document.getElementById('f-sort');
    const kinds = $('.hx-kinds button');
    const views = $('.f-view button');
    const FIRST = 5, NEXT = 4;
    let kind = '', limit = FIRST;

    const draw = (glide = true) => {
        const from = glide && !still ? new Map(cards.filter((c) => !c.hidden).map((c) => [c, c.getBoundingClientRect()])) : null;
        const words = word.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
        const order = first.slice();
        if (sort.value === 'old') order.reverse();
        if (sort.value === 'az') order.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name));
        const hits = order.filter((c) => (!kind || c.dataset.type === kind) && words.every((w) => c.dataset.find.includes(w)));
        const shown = new Set(hits.slice(0, limit));
        order.forEach((c) => { works.append(c); c.hidden = !shown.has(c); });
        none.hidden = hits.length > 0;
        more.hidden = hits.length <= limit;
        kinds.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.type === kind)));
        if (!from) return;
        // From where each card was to where it is now.
        shown.forEach((c) => {
            c.classList.add('seen', 'done');
            const a = from.get(c), b = c.getBoundingClientRect();
            c.getAnimations().forEach((m) => m.id === 'move' && m.cancel());
            c.animate(a
                ? [{ transform: `translate(${a.left - b.left}px, ${a.top - b.top}px)` }, { transform: 'none' }]
                : [{ opacity: 0, transform: 'translateY(4rem) scale(.94)' }, { opacity: 1, transform: 'none' }],
            { id: 'move', duration: 800, easing: 'cubic-bezier(.16, 1, .3, 1)' });
        });
        dispatchEvent(new Event('resize'));     // the page changed its height
    };
    const pick = (type) => { kind = type; limit = FIRST; draw(); };

    let wait = 0;
    word.addEventListener('input', () => { clearTimeout(wait); wait = setTimeout(() => { limit = FIRST; draw(); }, 160); });
    sort.addEventListener('change', () => draw());
    kinds.forEach((b) => b.addEventListener('click', () => { pick(b.dataset.type); go(); }));
    views.forEach((b) => b.addEventListener('click', () => {
        const from = new Map(cards.map((c) => [c, c.getBoundingClientRect()]));
        works.dataset.view = b.dataset.view;
        views.forEach((v) => v.setAttribute('aria-pressed', String(v === b)));
        if (!still) cards.filter((c) => !c.hidden).forEach((c) => {
            const a = from.get(c), n = c.getBoundingClientRect();
            c.animate([{ transform: `translate(${a.left - n.left}px, ${a.top - n.top}px)`, opacity: .4 }, { transform: 'none', opacity: 1 }], { duration: 700, easing: 'cubic-bezier(.16, 1, .3, 1)' });
        });
        dispatchEvent(new Event('resize'));
    }));
    more.querySelector('button').addEventListener('click', () => { limit += NEXT; draw(); });

    /* ── The dark cards further down choose a kind and go back up ── */
    const go = () => document.getElementById('work').scrollIntoView({ behavior: still ? 'auto' : 'smooth' });
    $('.kd').forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); word.value = ''; pick(a.dataset.type); go(); }));

    document.getElementById('hx-find').addEventListener('submit', (e) => { e.preventDefault(); clearTimeout(wait); limit = FIRST; draw(); go(); });

    const asked = new URLSearchParams(location.search).get('type');
    if (asked && /^[a-z]+$/.test(asked)) kind = asked;
    draw(false);
})();
