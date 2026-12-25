/* The article page of the admin area: contents, SEO score, readability and preview, while you type. */
(() => {
    const $ = (s) => document.querySelector(s), form = $('#article'), canvas = window.Editor?.canvas;
    if (!form || !canvas) return;
    const field = (name) => form.elements[name], text = (s) => (s || '').replace(/\s+/g, ' ').trim();
    const set = (id, v) => { const el = $('#' + id); if (el.textContent !== String(v)) el.textContent = v; };
    const make = (tag, props = {}) => Object.assign(document.createElement(tag), props);
    let pic = $('[data-pic]').dataset.has === '1', wait;

    const look = () => {
        const body = text(canvas.innerText), words = body ? body.split(' ').length : 0, minutes = Math.max(1, Math.round(words / 200));
        const heads = [...canvas.querySelectorAll('h2, h3')].filter((h) => text(h.textContent));
        const h2 = heads.filter((h) => h.tagName === 'H2');
        const paras = [...canvas.querySelectorAll('p')].filter((p) => text(p.textContent));
        const links = [...canvas.querySelectorAll('a[href]')];
        const inside = links.filter((a) => { const h = a.getAttribute('href'); return h.startsWith('/') || h.startsWith(form.dataset.site); });
        const said = paras.map((p) => text(p.textContent)).join(' ').split(/[.!?]+\s/).filter((s) => text(s).split(' ').length > 1);
        const long = said.length ? Math.round(said.reduce((n, s) => n + text(s).split(' ').length, 0) / said.length) : 0;
        const title = text(field('title').value), seo = text(field('seo_title').value) || title, about = text(field('seo_description').value) || text(field('excerpt').value);
        const key = text(field('keyword').value).toLowerCase(), has = (s) => !!key && s.toLowerCase().includes(key);
        const first = text(paras[0]?.textContent);

        /* score: [worth, good, text when good, text when not] */
        const need = Math.max(0, 2 - inside.length);
        const checks = [
            [15, seo.length >= 25 && seo.length <= 65, 'SEO title has a good length', seo.length > 65 ? 'Make the SEO title shorter (60 is best)' : 'Make the title longer (25 or more)'],
            [15, about.length >= 100 && about.length <= 165, 'Meta description has a good length', about.length > 165 ? 'Shorten the SEO description (160 is best)' : 'Write a description of 100 to 160 letters'],
            [15, has(seo), 'Keyword in the title', key ? 'Put the focus keyword in the title' : 'Choose a focus keyword'],
            [10, has(first), 'Keyword in first paragraph', 'Use the keyword in the first paragraph'],
            [10, pic, 'Cover image added', 'Add a cover image'],
            [15, words >= 600, 'Long enough for Google', `Write more, ${Math.max(0, 600 - words)} words to go`],
            [10, h2.length >= 2, 'Clear headings', 'Use at least two H2 headings'],
            [10, !need, 'Links to your own pages', `Add ${need} more internal ${need === 1 ? 'link' : 'links'}`],
        ];
        const score = checks.reduce((n, [w, ok]) => n + (ok ? w : 0), 0);
        set('score', score); set('score-word', score >= 80 ? 'Good' : score >= 50 ? 'Okay' : 'Needs work');
        $('#score-arc').setAttribute('stroke-dasharray', `${score} 100`);
        $('#checks').replaceChildren(...[...checks].sort((a, b) => b[1] - a[1]).map(([, ok, good, bad]) => make('li', { className: ok ? 'ok' : 'no', textContent: ok ? good : bad })));

        const easy = !long ? 0 : Math.max(8, Math.min(100, 100 - Math.max(0, long - 13) * 6));
        set('read-word', !long ? '–' : easy >= 70 ? 'Good' : easy >= 45 ? 'Okay' : 'Hard to read');
        $('#read-bar').style.setProperty('--w', easy + '%');
        set('r-sentence', long + ' words'); set('r-paragraphs', paras.length); set('r-headings', heads.length);
        set('s-words', words.toLocaleString('en')); set('s-time', minutes + ' min'); set('s-images', canvas.querySelectorAll('img').length); set('s-links', links.length); set('v-time', minutes);

        const n = key ? body.toLowerCase().split(key).length - 1 : 0, dense = words ? n * key.split(' ').length / words * 100 : 0;
        set('density', !key ? '' : !n ? 'The keyword is not in the text yet.' : dense > 3 && n > 4 ? `Used ${n} times. That is a lot, use it less.` : `✓ Used ${n} ${n === 1 ? 'time' : 'times'}, good.`);

        const toc = $('#toc');
        toc.replaceChildren(...(h2.length ? h2.map((h) => {
            const li = make('li'), b = make('button', { type: 'button', textContent: text(h.textContent) });
            b.onclick = () => { canvas.scrollTo({ top: h.offsetTop - canvas.offsetTop - 12, behavior: 'smooth' }); canvas.focus({ preventScroll: true }); };
            li.append(b); return li;
        }) : [make('li', { className: 'none', textContent: 'Add an H2 heading to the text.' })]));
        [...toc.children].slice(8).forEach((li, i, all) => { if (i) li.remove(); else if (all.length > 1) li.textContent = `and ${all.length} more`; });
    };
    const soon = () => { clearTimeout(wait); wait = setTimeout(look, 250); };
    document.addEventListener('editor:change', soon);
    form.addEventListener('input', soon);
    document.addEventListener('work:picture', () => { pic = true; $('[data-pic]').classList.remove('art'); $('.po-view img').classList.remove('art'); soon(); });
    field('category').addEventListener('change', (e) => set('v-topic', e.target.selectedOptions[0].textContent));
    look();

    /* the main button knows about the date */
    const date = field('published_at'), word = $('#publish span'), usual = word.textContent;
    const when = () => { word.textContent = date.value && new Date(date.value) > new Date() ? 'Schedule Article' : usual; };
    date.addEventListener('input', when); when();

    /* internal links */
    $('#link-find').addEventListener('input', (e) => {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('.po-links li').forEach((li) => { li.hidden = !li.textContent.toLowerCase().includes(q); });
    });
    $('#link-find').addEventListener('keydown', (e) => { if (e.key === 'Enter') e.preventDefault(); });
    document.querySelectorAll('[data-link]').forEach((b) => {
        b.addEventListener('mousedown', (e) => e.preventDefault());
        b.addEventListener('click', () => { window.Editor.link(b.dataset.link, b.dataset.title); b.classList.add('done'); setTimeout(() => b.classList.remove('done'), 1200); });
    });
})();
