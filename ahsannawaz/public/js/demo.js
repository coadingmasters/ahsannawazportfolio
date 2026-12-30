/* The live CRM demo (demo.blade.php, config/demo.php). It runs only here in the browser: nothing is sent, nothing is saved.
   Every text goes in as text, never as HTML, because visitors type names here. */
(() => {
    const app = document.querySelector('[data-demo]'), data = JSON.parse(document.getElementById('dm-data').textContent);
    const $ = (s, el = document) => el.querySelector(s), $$ = (s, el = document) => [...el.querySelectorAll(s)];
    const view = $('[data-view]', app), dlg = $('[data-dlg]'), toast = $('[data-toast]', app), icons = $('#dm-icons').content;
    const usd = (n) => `$${Math.round(n).toLocaleString('en-US')}`;
    const LAST = 4, QUIET = 7;

    const h = (tag, at = {}, ...kids) => {
        const e = document.createElement(tag);
        Object.entries(at).forEach(([k, v]) => { if (k.startsWith('on')) e.addEventListener(k.slice(2), v); else if (v === true) e.setAttribute(k, ''); else if (v !== false && v != null) e.setAttribute(k, v); });
        e.append(...kids.flat().filter((x) => x !== null && x !== undefined && x !== false));
        return e;
    };
    const ico = (n) => icons.querySelector(`[data-n="${n}"]`).firstElementChild.cloneNode(true);

    /* ── What the demo knows ── */
    let now;
    const fresh = (kind = 'agency') => ({
        kind, role: 'owner', tab: 'board', find: '', next: data.deals.length,
        rules: Object.fromEntries(Object.keys(data.rules).map((k) => [k, true])),
        deals: data.deals.map(([who, sum, step, by, from, quiet, due], id) => ({ id, who, sum, step, by, from, quiet, due, log: [] })),
        feed: [],
    });
    const words = () => data.kinds[now.kind];
    const done = () => words().done ?? words().steps[LAST];
    const what = (d) => d.what ?? words().what[d.id];
    const mail = (d) => `${d.who.toLowerCase().normalize('NFD').replace(/[^a-z ]/g, '').trim().split(/ +/)[0] || 'lead'}@example.com`;
    // What this role may see and do. In a real CRM the server decides this.
    const seen = () => now.deals.filter((d) => now.role === 'owner' || (now.role === 'sales' ? d.by === 'jake' : d.step === LAST));
    const may = { change: () => now.role !== 'books', tab: (t) => (t === 'numbers' ? now.role !== 'sales' : t === 'rules' ? now.role === 'owner' : true) };
    const calm = (d) => now.rules.quiet && d.step < LAST && d.quiet >= QUIET && d.due === null;
    const due = () => (may.change() ? seen().filter((d) => d.step < LAST && ((d.due !== null && d.due <= 0) || calm(d))) : []);
    const when = (n) => (n <= 0 ? 'Today' : n === 1 ? 'Tomorrow' : `In ${n} days`);
    const ago = (n) => (n === 0 ? 'Today' : n === 1 ? 'Yesterday' : `${n} days ago`);

    let timer;
    const say = (...lines) => {
        toast.replaceChildren(...lines.map(([icon, text]) => h('p', {}, ico(icon), text)));
        toast.classList.add('on'); clearTimeout(timer); timer = setTimeout(() => toast.classList.remove('on'), 5200);
    };
    const note = (d, text, rule = false) => { d?.log.unshift({ text, rule }); now.feed.unshift({ text: d ? `${d.who}: ${text}` : text, rule }); now.feed.length = Math.min(now.feed.length, 12); };
    const did = (key) => {
        const row = $(`[data-try] [data-t="${key}"]`);
        if (row.classList.contains('ok')) return;
        row.classList.add('ok');
        if ($$('[data-try] .ok').length === $$('[data-try] li').length) $('[data-done]').hidden = false;
    };

    /* ── What happens ── */
    const move = (d, step) => {
        if (!may.change() || step === d.step || step < 0 || step > LAST) return;
        d.step = step; d.quiet = 0;
        const name = words().steps[step], lines = [['tick', `${d.who} moved to ${name}`]];
        note(d, `Moved to ${name}`);
        if (step === 2 && now.rules.offer) { d.due = 3; note(d, 'Reminder set for in 3 days', true); lines.push(['clock', 'Rule: reminder in 3 days']); }
        if (step === LAST) {
            d.due = null; did('won');
            if (now.rules.won) { note(d, `Invoice prepared for ${usd(d.sum)}`, true); note(d, 'The owner was told', true); lines.push(['bill', `Rule: invoice for ${usd(d.sum)} prepared`], ['bell', 'Rule: the owner was told']); }
        }
        draw(); say(...lines);
    };
    const talked = (d) => { d.quiet = 0; d.due = 3; note(d, 'Contacted, next time in 3 days'); draw(); say(['tick', `Done. ${d.who} comes back in 3 days`]); };

    /* ── The screens ── */
    const head = (title, ...right) => h('div', { class: 'dm-h' }, h('h2', {}, title), ...right);
    const big = (text) => text[0].toUpperCase() + text.slice(1);
    const addButton = () => may.change() && h('button', { type: 'button', class: 'dm-btn', 'data-k': 'add', onclick: ask }, `Add a ${words().one}`);
    const empty = (text) => h('p', { class: 'dm-empty' }, text);

    const card = (d) => h('article', { class: `dm-card${calm(d) ? ' quiet' : ''}`, draggable: may.change() ? 'true' : null, ondragstart: (e) => { e.dataTransfer.setData('text/plain', d.id); e.dataTransfer.effectAllowed = 'move'; e.currentTarget.classList.add('drag'); }, ondragend: (e) => e.currentTarget.classList.remove('drag') },
        h('button', { type: 'button', class: 'dm-open', 'data-k': `o${d.id}`, onclick: () => open(d) }, what(d)),
        h('span', {}, d.who),
        h('p', {}, h('strong', {}, usd(d.sum)), h('small', {}, d.step === LAST ? '' : calm(d) ? `Quiet ${d.quiet} days` : d.due !== null ? when(d.due) : ''),
            may.change() && d.step < LAST && h('button', { type: 'button', class: 'dm-next', 'data-k': `n${d.id}`, title: `Move to ${words().steps[d.step + 1]}`, 'aria-label': `Move ${d.who} to ${words().steps[d.step + 1]}`, onclick: () => move(d, d.step + 1) }, ico('right'))));

    const screens = {
        today() {
            const mine = seen(), open_ = mine.filter((d) => d.step < LAST), won = mine.filter((d) => d.step === LAST), list = due();
            const sum = (l) => usd(l.reduce((n, d) => n + d.sum, 0));
            return [head('Today', addButton()),
                h('dl', { class: 'dm-facts' }, [
                    now.role !== 'books' && ['Open now', sum(open_), `${open_.length} ${words().many}`],
                    now.role !== 'books' && ['To do today', String(list.length), list.length ? 'People to write to' : 'All done'],
                    [`${done()} this month`, sum(won), `${won.length} ${words().many}`],
                ].filter(Boolean).map(([t, n, s]) => h('div', {}, h('dt', {}, t), h('dd', {}, n), h('dd', { class: 's' }, s)))),
                h('div', { class: 'dm-two' },
                    h('section', {}, h('h3', {}, 'Follow up today'), list.length ? h('ul', { class: 'dm-todo' }, list.map((d) => h('li', {},
                        h('button', { type: 'button', class: 'dm-check', 'data-k': `t${d.id}`, 'aria-label': `${d.who} is done`, onclick: () => talked(d) }, ico('tick')),
                        h('button', { type: 'button', class: 'dm-open', 'data-k': `p${d.id}`, onclick: () => open(d) }, d.who), h('small', {}, calm(d) ? `Quiet ${d.quiet} days` : what(d)))))
                        : empty(may.change() ? 'Nothing is waiting. Nice.' : 'The bookkeeper has no follow-ups.')),
                    h('section', {}, h('h3', {}, 'What happened'), now.role !== 'owner' ? empty('Only the owner sees the full list.') : now.feed.length ? h('ul', { class: 'dm-feed' }, now.feed.map((f) => h('li', { class: f.rule ? 'rule' : null }, ico(f.rule ? 'bolt' : 'tick'), f.text))) : empty('Move a card in the pipeline, and it appears here.')))];
        },
        board() {
            const list = seen();
            return [head('Pipeline', addButton()),
                h('div', { class: 'dm-board', tabindex: 0, role: 'region', 'aria-label': 'Pipeline' }, words().steps.map((step, s) => {
                    const here = list.filter((d) => d.step === s), col = h('section', { class: `dm-col${s === LAST ? ' won' : ''}`,
                        ondragover: (e) => { if (may.change()) { e.preventDefault(); col.classList.add('over'); } }, ondragleave: (e) => { if (!col.contains(e.relatedTarget)) col.classList.remove('over'); },
                        ondrop: (e) => { e.preventDefault(); col.classList.remove('over'); const d = now.deals.find((x) => String(x.id) === e.dataTransfer.getData('text/plain')); if (d) move(d, s); } },
                    h('h3', {}, step, h('small', {}, here.length ? usd(here.reduce((n, d) => n + d.sum, 0)) : '')), here.map(card), !here.length && empty(now.role === 'books' ? 'Hidden for you' : 'Empty'));
                    return col;
                }))];
        },
        people() {
            const rows = h('tbody'), list = () => {
                const q = now.find.trim().toLowerCase(), found = seen().filter((d) => [d.who, what(d), d.from, words().steps[d.step]].join(' ').toLowerCase().includes(q));
                rows.replaceChildren(...found.map((d) => h('tr', {}, h('th', { scope: 'row' }, h('button', { type: 'button', class: 'dm-open', 'data-k': `r${d.id}`, onclick: () => open(d) }, d.who), h('small', {}, mail(d))), h('td', {}, what(d)), h('td', {}, words().steps[d.step]), h('td', { class: 'n' }, usd(d.sum)), h('td', {}, ago(d.quiet)))));
                if (!found.length) rows.append(h('tr', {}, h('td', { colspan: 5 }, empty('Nobody found.'))));
            };
            list();
            return [head('Contacts', h('label', { class: 'dm-find' }, ico('search'), h('input', { type: 'search', placeholder: 'Search', 'aria-label': 'Search contacts', value: now.find, 'data-k': 'find', oninput: (e) => { now.find = e.target.value; list(); } })),
                now.role === 'owner' && h('button', { type: 'button', class: 'dm-btn line', 'data-k': 'csv', onclick: save }, 'Export'), addButton()),
                h('div', { class: 'dm-table', tabindex: 0, role: 'region', 'aria-label': 'Contacts' }, h('table', {}, h('thead', {}, h('tr', {}, ['Name', big(words().one), 'Step', 'Value', 'Last contact'].map((t) => h('th', { scope: 'col', class: t === 'Value' ? 'n' : null }, t)))), rows))];
        },
        numbers() {
            const list = now.deals, won = list.filter((d) => d.step === LAST), add = (l) => l.reduce((n, d) => n + d.sum, 0);
            const today = new Date(), month = (back) => new Date(today.getFullYear(), today.getMonth() - back, 1).toLocaleDateString('en-US', { month: 'short' });
            const months = [...data.before.map((v, i) => [month(5 - i), v]), [month(0), add(won)]], top = Math.max(...months.map((m) => m[1]));
            const bars = (rows) => { const most = Math.max(1, ...rows.map((r) => r[1])); return h('ul', { class: 'dm-bars' }, rows.map(([name, v]) => h('li', {}, h('span', {}, name), h('i', {}, h('u', { style: `width:${v / most * 100}%` })), h('b', {}, usd(v))))); };
            return [head('Reports', h('small', { class: 'dm-hint' }, 'They change when you move a card')),
                h('div', { class: 'dm-two' },
                    h('section', {}, h('h3', {}, `${done()} by month`), h('div', { class: 'dm-cols' }, months.map(([m, v], i) => h('div', { class: i === 5 ? 'now' : null }, h('b', {}, `$${(v / 1000).toFixed(1)}k`), h('i', { style: `--v:${v / top}` }), h('span', {}, m))))),
                    h('section', {}, h('h3', {}, 'Value in each step'), bars(words().steps.slice(0, LAST).map((s, i) => [s, add(list.filter((d) => d.step === i))])),
                        h('h3', {}, 'Where the won ones came from'), bars(['Website', 'Google', 'Referral'].map((f) => [f, add(won.filter((d) => d.from === f))]))))];
        },
        rules() {
            return [head('Rules', h('small', { class: 'dm-hint' }, 'Work that happens by itself')),
                h('ul', { class: 'dm-rules' }, Object.entries(data.rules).map(([key, [if_, then]]) => h('li', {}, h('p', {}, h('small', {}, 'When'), h('b', {}, if_)), h('p', {}, h('small', {}, 'Then'), h('b', {}, then)),
                    h('button', { type: 'button', role: 'switch', 'aria-checked': String(now.rules[key]), 'aria-label': `${if_}: ${then}`, 'data-k': `s${key}`, onclick: () => { now.rules[key] = !now.rules[key]; draw(); } }, h('i'))))),
                h('p', { class: 'dm-tip' }, 'Turn one off, then move a card and see the difference.')];
        },
    };

    const draw = () => {
        const key = document.activeElement?.dataset?.k, board = $('.dm-board', view), left = board?.scrollLeft ?? 0;
        if (!may.tab(now.tab)) now.tab = 'board';
        view.replaceChildren(...screens[now.tab]().filter(Boolean));
        if (left && $('.dm-board', view)) $('.dm-board', view).scrollLeft = left;
        if (key) (view.querySelector(`[data-k="${key}"]`) ?? null)?.focus({ preventScroll: true });
        $$('[data-tab]', app).forEach((b) => {
            const name = b.dataset.tab, open_ = may.tab(name), count = name === 'today' ? due().length : 0, badge = $('em', b);
            b.toggleAttribute('aria-current', name === now.tab); if (name === now.tab) b.setAttribute('aria-current', 'true');
            b.setAttribute('aria-disabled', String(!open_)); b.classList.toggle('off', !open_);
            badge.hidden = open_ && !count; badge.replaceChildren(open_ ? String(count) : ico('lock'));
        });
        $$('[data-role]', app).forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.role === now.role)));
        const name = $('#dm-name').value.trim() || words().company;
        $('[data-company]', app).textContent = name; $('[data-letter]', app).textContent = [...name][0].toUpperCase(); $('#dm-name').placeholder = words().company;
    };

    /* ── One card, and a new one ── */
    const close = () => dlg.close();
    const shut = () => h('button', { type: 'button', class: 'dm-x', 'aria-label': 'Close', onclick: close }, '×');
    const show = (...kids) => { dlg.replaceChildren(h('div', { class: 'dm-in' }, ...kids)); if (!dlg.open) dlg.showModal(); };
    const open = (d) => {
        const edit = may.change(), field = h('input', { type: 'text', id: 'dm-note', maxlength: 120, placeholder: 'Called, wants to start in May', autocomplete: 'off' });
        const row = (t, v) => h('div', {}, h('dt', {}, t), h('dd', {}, v));
        show(shut(), h('small', { class: 'dm-over' }, what(d)), h('h2', {}, d.who),
            h('dl', { class: 'dm-info' }, row('Value', usd(d.sum)), row('Email', mail(d)), row('Works on it', data.team[d.by]), row('Came from', d.from), row('Last contact', ago(d.quiet)), d.due !== null && row('Next contact', when(d.due))),
            h('label', { for: 'dm-step' }, 'Step'), h('select', { id: 'dm-step', disabled: !edit, onchange: (e) => { move(d, +e.target.value); open(d); $('#dm-step', dlg).focus(); } }, words().steps.map((s, i) => h('option', { value: i, selected: i === d.step }, s))),
            edit ? h('form', { onsubmit: (e) => { e.preventDefault(); const t = field.value.trim(); if (!t) return field.focus(); note(d, t); d.quiet = 0; draw(); open(d); $('#dm-note', dlg).focus(); } }, h('label', { for: 'dm-note' }, 'New note'), h('div', {}, field, h('button', { class: 'dm-btn' }, 'Save'))) : h('p', { class: 'dm-tip' }, 'The bookkeeper can read this, but not change it.'),
            h('h3', {}, 'History'), h('ul', { class: 'dm-feed' }, [...d.log.map((l) => h('li', { class: l.rule ? 'rule' : null }, ico(l.rule ? 'bolt' : 'tick'), l.text)), h('li', {}, ico('user'), `Came in through ${d.from}`)]));
    };
    const ask = () => {
        const one = words().one, line = (id, label, at) => [h('label', { for: id }, label), h('input', { id, required: true, autocomplete: 'off', ...at })];
        show(shut(), h('h2', {}, `Add a ${one}`), h('form', { class: 'dm-new', onsubmit: (e) => {
            e.preventDefault();
            const get = (id) => $(id, dlg).value.trim();
            const d = { id: now.next++, who: get('#dm-n1'), what: get('#dm-n2'), sum: Math.max(0, Math.round(+get('#dm-n3')) || 0), step: 0, by: 'jake', from: $('#dm-n4', dlg).value, quiet: 0, due: null, log: [] };
            if (!d.who || !d.what) return;
            now.deals.unshift(d); note(d, 'Added'); did('lead');
            const lines = [['tick', `${d.who} is in the CRM`]];
            if (now.rules.lead) { d.due = 1; note(d, 'Welcome email prepared', true); note(d, 'Reminder for tomorrow', true); lines.push(['mail', 'Rule: welcome email prepared'], ['clock', 'Rule: reminder for tomorrow']); }
            now.tab = 'board'; now.find = ''; close(); draw(); $('.dm-board', view).scrollLeft = 0; say(...lines);
        } }, line('dm-n1', 'Name', { type: 'text', maxlength: 40, placeholder: 'Sam Miller' }), line('dm-n2', 'What do they want?', { type: 'text', maxlength: 40, placeholder: words().what[0] }), line('dm-n3', 'Value in dollars', { type: 'number', min: 0, max: 9999999, inputmode: 'numeric', placeholder: '5000' }),
        h('label', { for: 'dm-n4' }, 'Where from?'), h('select', { id: 'dm-n4' }, ['Website', 'Google', 'Referral'].map((f) => h('option', {}, f))),
        h('button', { class: 'dm-btn' }, `Add this ${one}`), h('p', { class: 'dm-tip' }, 'It stays in your browser. Loading the page again removes it.')));
        $('#dm-n1', dlg).focus();
    };
    dlg.addEventListener('click', (e) => { if (e.target === dlg) close(); });

    /* The contacts as a file. A name that begins like a formula gets a ' in front, so Excel does not run it. */
    const save = () => {
        const cell = (v) => `"${String(v).replace(/^[=+\-@\t]/, "'$&").replace(/"/g, '""')}"`;
        const rows = [['Name', 'Email', big(words().one), 'Step', 'Value', 'Source'], ...seen().map((d) => [d.who, mail(d), what(d), words().steps[d.step], d.sum, d.from])];
        const url = URL.createObjectURL(new Blob([rows.map((r) => r.map(cell).join(',')).join('\r\n')], { type: 'text/csv' }));
        h('a', { href: url, download: 'demo-contacts.csv' }).click(); setTimeout(() => URL.revokeObjectURL(url), 1000);
        say(['down', 'demo-contacts.csv saved. Your data is never locked in']);
    };

    /* ── Around it ── */
    app.addEventListener('click', (e) => {
        const tab = e.target.closest('[data-tab]'), role = e.target.closest('[data-role]');
        if (tab) { if (may.tab(tab.dataset.tab)) { now.tab = tab.dataset.tab; draw(); } else say(['lock', `${data.roles[now.role][0]} cannot open this`]); }
        if (role) { now.role = role.dataset.role; now.find = ''; if (now.role === 'sales') did('role'); draw(); say(['user', data.roles[now.role][1]]); }
        if (e.target.closest('[data-reset]')) { now = fresh(now.kind); draw(); say(['tick', 'Everything is as in the beginning']); }
    });
    $$('[name=kind]').forEach((r) => r.addEventListener('change', () => { now = fresh(r.value); draw(); say(['tick', `Now with the steps of: ${words().name}`]); }));
    $('#dm-name').addEventListener('input', draw);

    /* A link can open the demo on one screen: /crm-demo?kind=builder&tab=numbers&role=books */
    const link = new URLSearchParams(location.search), start = link.get('kind');
    if (Object.hasOwn(data.kinds, start)) $(`[name=kind][value="${start}"]`).checked = true;
    now = fresh($('[name=kind]:checked').value);
    if (Object.hasOwn(data.roles, link.get('role'))) now.role = link.get('role');
    if (Object.hasOwn(screens, link.get('tab')) && may.tab(link.get('tab'))) now.tab = link.get('tab');
    draw();
})();
