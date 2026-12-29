/* HubSpot or an own CRM. The numbers come from app/Support/Rent.php (#hv-data) and are added up here the same way.
   Nothing is sent. What a visitor chose stands in the address, so a result can be shared. */
(() => {
    const root = document.querySelector('[data-rent]'), data = JSON.parse(document.getElementById('hv-data').textContent);
    const $ = (s, el = root) => el.querySelector(s), $$ = (s, el = root) => [...el.querySelectorAll(s)];
    const usd = (n) => `$${Math.round(n).toLocaleString('en-US')}`;
    const form = $('[data-ask]'), team = $('#hv-team'), slide = $('[data-slide]'), server = $('#hv-server'), care = $('#hv-care');
    const now = { product: data.product, plan: data.plan, own: data.own, team: data.team, years: data.years };

    /* ── Adding up, as in Rent.php ── */
    const plan = () => data.products[now.product].plans[now.plan];
    const month = () => plan().base + Math.max(0, now.team - plan().inside) * plan().seat;
    const hub = (m) => plan().once + month() * m;
    const num = (f) => Math.max(0, +f.value || 0);
    const mine = (m) => { const sum = data.sizes[now.own].sum; return sum + m * (num(server) + sum * num(care) / 1200); };
    const even = () => { for (let m = 1; m <= 120; m++) if (mine(m) < hub(m)) return m; return null; };

    /* ── The chart: both sums, month by month ── */
    const chart = $('[data-chart]'), svg = $('svg', chart), tip = $('.hv-tip', chart);
    const W = 560, H = 270, L = 52, R = 14, T = 16, B = 30;
    const add = (tag, at, text) => { const e = document.createElementNS('http://www.w3.org/2000/svg', tag); Object.entries(at).forEach(([k, v]) => e.setAttribute(k, v)); if (text) e.textContent = text; svg.append(e); return e; };
    let x, y, spot = null;
    const draw = () => {
        const months = now.years * 12, most = Math.max(hub(months), mine(months)), raw = most / 4, unit = 10 ** Math.floor(Math.log10(raw));
        const step = [1, 2, 2.5, 5, 10].map((n) => n * unit).find((n) => n >= raw), high = step * Math.ceil(most / step);
        x = (m) => L + (W - L - R) * m / months; y = (v) => T + (H - T - B) * (1 - v / high);
        svg.replaceChildren();
        for (let v = 0; v <= high; v += step) {
            add('line', { class: v ? 'grid' : 'base', x1: L, x2: W - R, y1: y(v), y2: y(v) });
            add('text', { class: 'ax', x: L - 8, y: y(v) + 4, 'text-anchor': 'end' }, v >= 1000 ? `$${+(v / 1000).toFixed(1)}k` : `$${v}`);
        }
        for (let m = 0; m <= months; m += now.years === 1 ? 3 : 12) add('text', { class: 'ax', x: x(m), y: H - 8, 'text-anchor': m ? (m === months ? 'end' : 'middle') : 'start' }, m ? (now.years === 1 ? `Month ${m}` : `Year ${m / 12}`) : 'Start');
        [['hub', hub], ['own', mine]].forEach(([name, sum]) => {
            add('path', { class: name, d: `M${x(0)} ${y(sum(0))}L${x(months)} ${y(sum(months))}` });
            add('circle', { class: name, cx: x(months), cy: y(sum(months)), r: 4.5 });
        });
        const meet = even();
        if (meet && meet <= months) {
            // The exact place where the lines cross lies between two months.
            const at = Math.max(0, (mine(0) - hub(0)) / (month() - (mine(1) - mine(0))));
            add('circle', { class: 'meet', cx: x(at), cy: y(hub(at)), r: 6 });
        }
        spot = [add('line', { class: 'hair', y1: T, y2: H - B, visibility: 'hidden' }), ...['hub', 'own'].map((c) => add('circle', { class: c, r: 4.5, visibility: 'hidden' }))];
        tip.hidden = true;
    };
    let at = 0;
    const point = (m) => {
        at = Math.max(0, Math.min(now.years * 12, m));
        const [line, a, b] = spot, left = x(at);
        line.setAttribute('x1', left); line.setAttribute('x2', left);
        [[a, hub], [b, mine]].forEach(([dot, sum]) => { dot.setAttribute('cx', left); dot.setAttribute('cy', y(sum(at))); });
        spot.forEach((e) => e.setAttribute('visibility', 'visible'));
        const row = (cls, sum, name) => { const p = document.createElement('p'), i = document.createElement('i'), v = document.createElement('b'); i.className = cls; v.textContent = usd(sum); p.append(i, v, ` ${name}`); return p; };
        const head = document.createElement('small'); head.textContent = at ? `After month ${at}` : 'At the start';
        tip.replaceChildren(head, row('hub', hub(at), 'HubSpot'), row('own', mine(at), 'Own CRM'));
        tip.hidden = false; tip.style.left = `${left / W * 100}%`; tip.classList.toggle('back', left > W * 0.55);
    };
    const leave = () => { tip.hidden = true; spot?.forEach((e) => e.setAttribute('visibility', 'hidden')); };
    chart.addEventListener('pointermove', (e) => { const r = svg.getBoundingClientRect(); point(Math.round(((e.clientX - r.left) / r.width * W - L) / (W - L - R) * now.years * 12)); });
    chart.addEventListener('pointerleave', leave); chart.addEventListener('blur', leave);
    chart.addEventListener('focus', () => { if (chart.matches(':focus-visible')) point(now.years * 12); });
    chart.addEventListener('keydown', (e) => { const go = { ArrowLeft: -1, ArrowRight: 1 }[e.key]; if (go) { e.preventDefault(); point(at + go); } });

    /* ── The words ── */
    const show = (first) => {
        const months = now.years * 12, a = hub(months), b = mine(months), less = Math.round(a) - Math.round(b), span = now.years === 1 ? 'one year' : `${now.years} years`, m = even();
        $('[data-hub]').textContent = usd(a); $('[data-mine]').textContent = usd(b);
        $('[data-word]').textContent = less > 0 ? `After ${span} your own CRM costs ${usd(less)} less.` : less < 0 ? `After ${span} HubSpot costs ${usd(-less)} less.` : `After ${span} both cost the same.`;
        $('[data-even]').textContent = !m ? 'Your own CRM does not pay off within ten years. HubSpot is the better deal for you.'
            : m > months ? `Your own CRM gets cheaper only in month ${m}.` : `Your own CRM is cheaper from month ${m} on.`;
        Object.entries(data.products[now.product].plans).forEach(([key, p]) => {
            $(`[data-price="${key}"]`).textContent = p.base ? `From ${usd(p.base)} a month` : `${usd(p.seat)} per person`;
            $(`[data-text="${key}"]`).textContent = p.text;
        });
        $$('[data-years]').forEach((x) => x.setAttribute('aria-pressed', +x.dataset.years === now.years));
        slide.style.setProperty('--at', `${(slide.value - 1) / 49 * 100}%`);
        chart.setAttribute('aria-label', `Total cost after ${span}: HubSpot ${usd(a)}, your own CRM ${usd(b)}`);
        $('[data-to="book"]').href = `${root.dataset.book}?plan=${data.sizes[now.own].code}`;
        draw();
        if (!first) { try { history.replaceState(null, '', address() + location.hash); } catch { /* too many changes at once */ } }
    };
    const address = () => `${location.pathname}?${new URLSearchParams({ team: now.team, use: now.product, plan: now.plan, own: now.own, years: now.years })}`;

    /* ── What the visitor chooses ── */
    const people = (n, from) => {
        now.team = Math.max(1, Math.min(data.most, Math.round(n) || 1));
        if (from !== team) team.value = now.team;
        if (from !== slide) slide.value = now.team;
    };
    const put = () => form.querySelectorAll('input[type=radio]').forEach((r) => { r.checked = now[r.name] === r.value; });
    form.addEventListener('input', (e) => {
        if (e.target === team || e.target === slide) people(+e.target.value, e.target);
        if (e.target.type === 'radio') now[e.target.name] = e.target.value;
        show();
    });
    team.addEventListener('blur', () => { team.value = now.team; });
    $$('[data-years]').forEach((b) => b.addEventListener('click', () => { now.years = +b.dataset.years; show(); }));
    $('[data-copy]').addEventListener('click', async (e) => {
        const b = e.currentTarget, word = b.textContent;
        try { await navigator.clipboard.writeText(location.origin + address()); b.textContent = 'Copied'; } catch { b.textContent = 'Not copied'; }
        setTimeout(() => { b.textContent = word; }, 2200);
    });

    /* ── The floating WhatsApp button steps aside while the chart is on the screen ── */
    const watch = () => { const t = chart.getBoundingClientRect(); document.body.classList.toggle('cc-near', t.top < innerHeight && t.bottom > innerHeight * 0.4); };
    addEventListener('scroll', watch, { passive: true }); addEventListener('resize', watch);

    /* ── A shared result: only values that exist count ── */
    const ask = new URLSearchParams(location.search), has = (list, key) => Object.hasOwn(list, key ?? '');
    if (has(data.products, ask.get('use'))) now.product = ask.get('use');
    if (has(data.names, ask.get('plan'))) now.plan = ask.get('plan');
    if (has(data.sizes, ask.get('own'))) now.own = ask.get('own');
    if (['1', '3', '5'].includes(ask.get('years'))) now.years = +ask.get('years');
    people(+ask.get('team') || data.team); put(); show(true); watch();
})();
