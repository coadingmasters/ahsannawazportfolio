/* The cost tool. The numbers come from app/Support/Cost.php (#cc-data) and are added up here the same way.
   Nothing is sent: the plan stays in the address and goes along only when the visitor opens a call or a message. */
(() => {
    const root = document.querySelector('[data-cost]'), data = JSON.parse(document.getElementById('cc-data').textContent);
    const $ = (s, el = document) => el.querySelector(s), $$ = (s, el = document) => [...el.querySelectorAll(s)];
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const { kinds, parts } = data;
    const usd = (n) => `$${Math.round(n).toLocaleString('en-US')}`;
    const el = (tag, text, cls) => Object.assign(document.createElement(tag), { textContent: text ?? '', className: cls || '' });
    let kind, now = new Map(), later = new Map();
    // What was ticked in the other kinds stays there until the page is closed.
    const kept = {};

    /* ── Adding up, as in Cost::read() ── */
    const cost = (list) => [...list].reduce((sum, [k, n]) => sum + n * parts[k].price, 0);
    const days = (list) => [...list].reduce((sum, [k, n]) => sum + n * parts[k].days, 0);
    const total = () => kinds[kind].start + cost(now);
    const top = (sum) => Math.ceil(sum * data.spread / 50) * 50;
    const weeks = () => {
        const more = days(now) - days(kinds[kind].in.map((k) => [k, 1])), [a, b] = kinds[kind].weeks;
        return [Math.max(1, Math.round(a + more / 5)), Math.max(1, Math.ceil(b + more / 5 * 1.4))];
    };
    const time = ([a, b]) => (a === b ? `${a} ${a === 1 ? 'week' : 'weeks'}` : `${a} to ${b} weeks`);
    const label = (k, n) => parts[k].name + (n > 1 ? ` x${n}` : '');
    const sorted = (list) => new Map(kinds[kind].parts.filter((k) => list.has(k)).map((k) => [k, list.get(k)]));
    const code = () => {
        const words = (list) => [...list].map(([k, n]) => (n > 1 ? `${k}-${n}` : k)).join('.');
        return [kind, words(now)].filter(Boolean).join('.') + (later.size ? `~${words(later)}` : '');
    };
    const read = (text) => {
        const [a, b = ''] = text.split('~'), words = a.split('.'), k = words.shift();
        const list = (all) => new Map(all.map((w) => w.split('-')).filter(([p]) => kinds[k].parts.includes(p)).map(([p, n]) => [p, Math.min(parts[p].most, Math.max(1, +n || 1))]));
        kind = k; now = sorted(list(words)); later = sorted(list(b.split('.')));
        now.forEach((_, p) => later.delete(p));
    };

    /* ── The list of parts ── */
    const box = $('[data-parts]'), blank = $('#cc-part').content.firstElementChild;
    const rows = () => {
        const k = kinds[kind];
        $('[data-title]').textContent = k.title;
        $('[data-base]').textContent = k.base[0]; $('[data-base-text]').textContent = k.base[1]; $('[data-start]').textContent = usd(k.start);
        $$('[data-kind]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.kind === kind));
        box.replaceChildren(...k.parts.map((key, i) => {
            const li = blank.cloneNode(true), p = parts[key];
            li.dataset.part = key; li.style.setProperty('--n', Math.min(i, 12));
            $('b', li).textContent = p.name; $('small', li).textContent = p.text; $('em', li).textContent = usd(p.price);
            if (p.most > 1) {
                const step = el('span', '', 'cc-step'), less = el('button', '−'), more = el('button', '+');
                less.type = more.type = 'button'; less.dataset.step = -1; more.dataset.step = 1;
                less.setAttribute('aria-label', `One less: ${p.name}`); more.setAttribute('aria-label', `One more: ${p.name}`);
                step.append(less, el('b', '1'), more); li.append(step);
            }
            if (p.shot) {
                const b = el('button', '', 'cc-shot'), img = new Image(200, 113);
                b.type = 'button'; b.dataset.shot = p.shot; b.setAttribute('aria-label', `See a real screen: ${data.screens[p.shot].join(', ')}`);
                img.src = `${data.images}/${p.shot}-600.webp`; img.alt = ''; img.loading = 'lazy'; img.decoding = 'async';
                b.append(img, el('span', 'Real screen')); li.append(b);
            }
            return li;
        }));
    };

    /* ── The slip: a new line is printed, the price runs to its new number ── */
    const low = $('[data-low]'), high = $('[data-high]'), lines = $('[data-lines]');
    let shown = [0, 0], run = 0;
    const count = (to) => {
        const from = shown, begin = performance.now(), me = ++run;
        const put = (a, b) => { low.textContent = usd(a); high.textContent = usd(b); };
        shown = to;
        if (still || !from[0]) return put(...to);
        const tick = (t) => {
            if (me !== run) return;
            const p = Math.min(1, (t - begin) / 450), e = 1 - (1 - p) ** 3;
            put(from[0] + (to[0] - from[0]) * e, from[1] + (to[1] - from[1]) * e);
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };
    const line = (key, name, price) => { const li = el('li'); li.dataset.key = key; li.append(el('span', name), el('b', price)); return li; };
    const slip = (first) => {
        const had = new Set($$('li', lines).map((li) => li.dataset.key));
        lines.replaceChildren(line(`base-${kind}`, kinds[kind].base[0], usd(kinds[kind].start)), ...[...now].map(([k, n]) => line(k, label(k, n), usd(n * parts[k].price))));
        if (!first) $$('li', lines).filter((li) => !had.has(li.dataset.key)).forEach((li) => { li.classList.add('new'); });
        const fresh = first ? null : $('.new:last-child', lines);
        if (fresh) lines.scrollTop = lines.scrollHeight;
        $('[data-count]').textContent = `${now.size + 1} ${now.size ? 'parts' : 'part'}`;
        const late = $('[data-late]');
        late.hidden = !later.size;
        late.textContent = later.size ? `Later: ${[...later].map(([k, n]) => label(k, n)).join(', ')}` : '';
    };

    const links = () => {
        const c = code(), sum = total();
        $('[data-to="book"]').href = `${root.dataset.book}?plan=${c}`;
        $('[data-to="write"]').href = `${root.dataset.write}?plan=${c}#contact`;
        const chat = $('[data-to="chat"]');
        if (chat) {
            // A phone goes straight into WhatsApp, a computer sees the message first.
            const phone = matchMedia('(max-width: 860px)').matches && 'ontouchstart' in window;
            const text = [root.dataset.say, '', `My plan from the cost tool: ${kinds[kind].title}`, `First version: ${[kinds[kind].base[0], ...[...now].map(([k, n]) => label(k, n))].join(', ')}`,
                ...(later.size ? [`Later: ${[...later].map(([k, n]) => label(k, n)).join(', ')}`] : []), `Rough price: ${usd(sum)} to ${usd(top(sum))}, ${time(weeks())}`].join('\n');
            chat.href = phone ? `https://wa.me/${root.dataset.wa}?text=${encodeURIComponent(text)}` : `${root.dataset.chat}?plan=${c}`;
        }
    };

    const draw = (first = false) => {
        now = sorted(now); later = sorted(later);
        $$('[data-part]', box).forEach((li) => {
            const k = li.dataset.part, on = now.has(k);
            li.classList.toggle('on', on); li.classList.toggle('later', later.has(k));
            $('input', li).checked = on;
            const n = $('.cc-step b', li);
            if (n) { n.textContent = now.get(k) || later.get(k) || 1; $('em', li).textContent = usd(parts[k].price * (now.get(k) || 1)); }
        });
        slip(first);
        const sum = total();
        count([sum, top(sum)]);
        $('[data-weeks]').textContent = time(weeks());
        $('[data-strip-t]').textContent = kinds[kind].name;
        $('[data-strip-p]').textContent = `${usd(sum)} to ${usd(top(sum))}`;
        links(); fit(); own();
        if (!first) { try { history.replaceState(null, '', `${location.pathname}?plan=${code()}${location.hash}`); } catch { /* too many changes at once */ } }
    };

    box.addEventListener('change', (e) => {
        const k = e.target.closest('[data-part]')?.dataset.part;
        if (!k || e.target.type !== 'checkbox') return;
        if (e.target.checked) { now.set(k, later.get(k) || 1); later.delete(k); } else now.delete(k);
        draw();
    });
    box.addEventListener('click', (e) => {
        const step = e.target.closest('[data-step]'), shot = e.target.closest('[data-shot]');
        if (step) {
            const k = step.closest('[data-part]').dataset.part, n = (now.get(k) || 0) + +step.dataset.step;
            later.delete(k);
            n > 0 ? now.set(k, Math.min(n, parts[k].most)) : now.delete(k);
            draw();
        }
        if (shot) see(shot.dataset.shot);
    });
    const change = (k) => {
        kept[kind] = [now, later];
        kind = k;
        [now, later] = kept[k] || [new Map(kinds[k].in.map((p) => [p, 1])), new Map()];
        rows(); draw();
    };
    $$('[data-kind]').forEach((b) => b.addEventListener('click', () => { if (b.dataset.kind !== kind) change(b.dataset.kind); }));
    $('[data-usual]').addEventListener('click', () => { now = new Map(kinds[kind].in.map((p) => [p, 1])); later = new Map(); draw(); });
    $('[data-none]').addEventListener('click', () => { now = new Map(); later = new Map(); draw(); });

    /* ── The real screens ── */
    const dialog = $('[data-see]');
    const see = (key) => {
        const [project, shows] = data.screens[key], img = $('img', dialog);
        img.src = `${data.images}/${key}-1200.webp`; img.alt = `${project}, ${shows.toLowerCase()}, built by Ahsan Nawaz`;
        $('p', dialog).textContent = `Real screen: ${project}, ${shows}. Yours follows your own work.`;
        dialog.showModal();
        window.pageLenis?.stop();
    };
    dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
    dialog.addEventListener('close', () => window.pageLenis?.start());

    $('[data-copy]').addEventListener('click', async (e) => {
        const word = $('span', e.currentTarget);
        try { await navigator.clipboard.writeText(`${location.origin}${location.pathname}?plan=${code()}`); word.textContent = 'Copied'; } catch { word.textContent = 'Not copied'; }
        setTimeout(() => { word.textContent = 'Copy Link'; }, 2200);
    });

    /* ── Fit my budget: the parts come in the order of importance ── */
    const field = $('#cc-budget'), slide = $('[data-slide]');
    let budget = 3000, fits = null;
    function fit() {
        const start = kinds[kind].start, want = sorted(new Map([...now, ...later])), word = $('[data-word]');
        const first = new Map(), wait = new Map();
        let left = budget - start;
        for (const [k, n] of want) {
            const price = n * parts[k].price;
            if (left >= price) { first.set(k, n); left -= price; } else wait.set(k, n);
        }
        const enough = budget >= start, none = !want.size;
        fits = enough ? [first, wait] : null;
        const item = (name, price) => { const li = el('li'); li.append(el('span', name), el('b', usd(price))); return li; };
        $('[data-first]').replaceChildren(...(enough ? [item(kinds[kind].base[0], start), ...[...first].map(([k, n]) => item(label(k, n), n * parts[k].price))] : [el('li', 'Nothing fits yet')]));
        $('[data-wait]').replaceChildren(...(wait.size && enough ? [...wait].map(([k, n]) => item(label(k, n), n * parts[k].price)) : [el('li', enough ? 'Nothing has to wait' : 'The first version comes first')]));
        $('[data-now-sum]').textContent = enough ? usd(start + cost(first)) : '';
        $('[data-later-sum]').textContent = enough && wait.size ? usd(cost(wait)) : '';
        $('[data-use]').disabled = !enough;
        word.textContent = !enough ? `The smallest first version of this starts at ${usd(start)}. Write to me, maybe a smaller start is possible.`
            : none ? 'Tick some parts above, then I sort them for you.'
            : wait.size ? `${usd(budget)} is enough for a first version with ${first.size + 1} ${first.size ? 'parts' : 'part'}. ${wait.size} ${wait.size === 1 ? 'part waits' : 'parts wait'}.`
            : `Everything you ticked fits. ${usd(left)} ${left === 1 ? 'is' : 'are'} left for surprises.`;
        slide.style.setProperty('--at', `${(slide.value - slide.min) / (slide.max - slide.min) * 100}%`);
    }
    const spend = (n, from) => {
        budget = Math.max(0, Math.min(999999, n || 0));
        if (from !== slide) slide.value = budget;
        if (from !== field) field.value = budget.toLocaleString('en-US');
        fit();
    };
    slide.addEventListener('input', () => spend(+slide.value, slide));
    field.addEventListener('input', () => spend(+field.value.replace(/\D/g, ''), field));
    field.addEventListener('blur', () => { field.value = budget.toLocaleString('en-US'); });
    $('[data-use]').addEventListener('click', () => {
        if (!fits) return;
        [now, later] = fits;
        draw();
        const to = $('.cc-tool').getBoundingClientRect().top + scrollY - 120;
        window.pageLenis ? window.pageLenis.scrollTo(to, { duration: 1.1 }) : scrollTo({ top: to, behavior: still ? 'instant' : 'smooth' });
    });

    /* ── Rent or own ── */
    const people = $('#cc-people'), fee = $('#cc-fee'), care = $('#cc-run'), part = $('[data-own]');
    let years = 3;
    function own() {
        // Repair and websites have no rented tool to compare with.
        part.hidden = kind !== 'crm';
        const num = (f) => Math.max(0, +f.value || 0), month = num(people) * num(fee), mine = num(care), months = years * 12;
        const rent = month * months, all = total() + mine * months, most = Math.max(rent, all, 1), saves = rent - all;
        $('[data-rent]').textContent = usd(rent); $('[data-mine]').textContent = usd(all);
        $('[data-rent-bar]').style.width = `${rent / most * 100}%`; $('[data-mine-bar]').style.width = `${all / most * 100}%`;
        const even = month > mine ? Math.ceil(total() / (month - mine)) : 0, span = years === 1 ? 'one year' : `${years} years`;
        $('[data-truth]').textContent = saves > 0 ? `After ${span} your own system costs ${usd(saves)} less. It has paid for itself after ${even} months.`
            : `Renting is ${usd(-saves)} cheaper over ${span}. ${even && even <= 84 ? `Your own system pays off after ${even} months.` : 'If your tool does what you need, keep it.'}`;
    }
    [people, fee, care].forEach((f) => f.addEventListener('input', own));
    $$('[data-years]').forEach((b) => b.addEventListener('click', () => { years = +b.dataset.years; $$('[data-years]').forEach((x) => x.setAttribute('aria-pressed', x === b)); own(); }));

    /* ── Phones: the price stays on the screen while the list is long ── */
    const strip = $('[data-strip]'), side = $('.cc-side'), pick = $('.cc-pick');
    side.id = 'plan';
    const tool = $('.cc-tool');
    const watch = () => {
        // The plan has its own WhatsApp button, so the floating one steps aside next to it.
        const t = tool.getBoundingClientRect();
        document.body.classList.toggle('cc-near', t.top < innerHeight * 0.8 && t.bottom > innerHeight * 0.5);
        const a = pick.getBoundingClientRect(), b = side.getBoundingClientRect();
        strip.hidden = innerWidth > 860 || a.top > 120 || b.top < innerHeight * 0.75;
    };
    addEventListener('scroll', watch, { passive: true });
    addEventListener('resize', watch);

    read(data.plan);
    rows(); draw(true); watch();
})();
