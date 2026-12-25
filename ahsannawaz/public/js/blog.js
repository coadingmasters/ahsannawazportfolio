/* Blog: search, topics and "load more". Cards glide to their new place (transforms only). */
(() => {
    const $ = (s, el = document) => [...el.querySelectorAll(s)];
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const grid = document.getElementById('jl-grid');
    if (!grid) return;

    const cards = $('[data-card]', grid);
    const none = document.getElementById('none');
    const more = document.getElementById('more');
    const form = document.getElementById('jl-find');
    const word = document.getElementById('jl-q');
    const chips = $('#jl-chips button');
    const FIRST = 6;
    let topic = '', limit = FIRST;

    const draw = (glide = true) => {
        const from = glide && !still ? new Map(cards.filter((c) => !c.hidden).map((c) => [c, c.getBoundingClientRect()])) : null;
        const words = word.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
        // The big article stands above the list, so it is only repeated when somebody searches.
        const hits = cards.filter((c) => (topic || words.length || !('lead' in c.dataset)) && (!topic || c.dataset.topics.split(' ').includes(topic)) && words.every((w) => c.dataset.find.includes(w)));
        const shown = new Set(hits.slice(0, limit));
        cards.forEach((c) => { c.hidden = !shown.has(c); });
        none.hidden = hits.length > 0;
        more.hidden = hits.length <= limit;
        chips.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.topic === topic)));
        if (!from) return;
        shown.forEach((c) => {
            c.classList.add('seen', 'done');
            const a = from.get(c), b = c.getBoundingClientRect();
            c.animate(a
                ? [{ transform: `translate(${a.left - b.left}px, ${a.top - b.top}px)` }, { transform: 'none' }]
                : [{ opacity: 0, transform: 'translateY(4rem) scale(.94)' }, { opacity: 1, transform: 'none' }],
            { duration: 800, easing: 'cubic-bezier(.16, 1, .3, 1)' });
        });
        dispatchEvent(new Event('resize'));     // the page changed its height
    };
    const go = () => document.getElementById('articles').scrollIntoView({ behavior: still ? 'auto' : 'smooth' });
    const pick = (t) => { topic = t; limit = FIRST; draw(); };

    let wait = 0;
    word.addEventListener('input', () => { clearTimeout(wait); wait = setTimeout(() => { limit = FIRST; draw(); }, 160); });
    form.addEventListener('submit', (e) => { e.preventDefault(); clearTimeout(wait); topic = ''; limit = FIRST; draw(); go(); });
    chips.forEach((b) => b.addEventListener('click', () => { pick(b.dataset.topic); go(); }));
    $('a.kd').forEach((a) => a.addEventListener('click', (e) => { e.preventDefault(); word.value = ''; pick(a.dataset.topic); go(); }));
    more.querySelector('button').addEventListener('click', () => { limit += FIRST; draw(); });

    const asked = new URLSearchParams(location.search);
    if (chips.some((b) => b.dataset.topic === asked.get('topic'))) topic = asked.get('topic');
    if (asked.get('q')) word.value = asked.get('q').slice(0, 80);
    draw(false);
})();
