/* The free email check. The server reads the DNS (app/Support/Mail) and sends back a finished piece of the page.
   The checked domain stands behind the # of the address: a link can be shared, and no server sees that part.
   The header of a real email is read here in the browser and goes nowhere. */
(() => {
    const $ = (s, el = document) => el.querySelector(s), $$ = (s, el = document) => [...el.querySelectorAll(s)];
    const form = $('[data-check]'), field = $('#mk-domain'), out = $('[data-out]'), hint = $('[data-hint]'), button = $('button b', form);
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches, first = hint.textContent;
    const say = (text, bad) => { hint.textContent = text; hint.classList.toggle('bad', !!bad); field.setAttribute('aria-invalid', bad ? 'true' : 'false'); };
    const go = (el) => window.pageLenis ? window.pageLenis.scrollTo(el, { offset: -96 }) : el.scrollIntoView({ behavior: calm ? 'auto' : 'smooth', block: 'start' });
    const copy = async (b, text, done = 'Copied') => {
        const t = $('span', b) || b, was = b.dataset.was ??= t.textContent;
        try { await navigator.clipboard.writeText(text); t.textContent = done; } catch { t.textContent = 'Please copy by hand'; }
        setTimeout(() => { t.textContent = was; }, 2200);
    };

    /* ── Ask ── */
    let run = 0;
    const check = async (domain, selector = '') => {
        const mine = ++run;
        if (!domain.trim()) { say('Please type a domain first, like example.com.', true); field.focus(); return; }
        form.classList.add('busy'); out.setAttribute('aria-busy', 'true'); button.textContent = 'Checking'; say('I am reading the DNS. This takes a few seconds.');
        const stop = new AbortController(), late = setTimeout(() => stop.abort(), 40000);
        let text = '';
        try {
            const r = await fetch(form.action, { method: 'POST', signal: stop.signal, headers: { 'Content-Type': 'application/json', Accept: 'text/html, application/json', 'X-CSRF-TOKEN': $('meta[name=csrf-token]').content }, body: JSON.stringify({ domain, selector }) });
            if (mine !== run) return;
            if (r.ok) {
                out.innerHTML = await r.text();
                history.replaceState(null, '', `#${encodeURIComponent(clean(domain))}`);
                say(first);
                const h = $('h2', out); h?.focus({ preventScroll: true });
                requestAnimationFrame(() => { out.classList.add('on'); go(out); });
            } else {
                text = r.status === 422 ? (await r.json()).message : r.status === 429 ? 'That was a lot of checks at once. Please wait a minute.' : r.status === 419 ? 'This page was open for a long time. Please load it again.' : 'Something went wrong on my server. Please try again in a minute.';
            }
        } catch { if (mine === run) text = 'I got no answer. Please look at your internet connection and try again.'; } finally {
            clearTimeout(late);
            if (mine === run) { form.classList.remove('busy'); out.removeAttribute('aria-busy'); button.textContent = 'Check It'; if (text) { say(text, true); field.focus(); } }
        }
    };
    const clean = (t) => t.trim().toLowerCase().replace(/^[a-z][a-z0-9+.-]*:\/\//, '').replace(/^mailto:/, '').replace(/[/?#].*$/s, '').replace(/^.*@/, '').replace(/^www\./, '');
    form.addEventListener('submit', (e) => { e.preventDefault(); check(field.value); });
    field.addEventListener('input', () => hint.classList.contains('bad') && say(first));

    // A shared link: the domain stands behind the #.
    const shared = () => { let name = ''; try { name = decodeURIComponent(location.hash.slice(1)); } catch { /* not one of ours */ } if (/^[^\s/@]+\.[^\s/@.]+$/.test(name) && name !== clean(field.value)) { field.value = name; check(name); } };
    addEventListener('hashchange', shared); shared();

    /* ── The floating WhatsApp button steps aside while the answer is on the screen ── */
    const watch = () => { const t = out.getBoundingClientRect(); document.body.classList.toggle('cc-near', out.classList.contains('on') && t.top < innerHeight * .6 && t.bottom > innerHeight * .5); };
    addEventListener('scroll', watch, { passive: true }); addEventListener('resize', watch);

    /* ── In the answer ── */
    out.addEventListener('click', (e) => {
        const b = e.target.closest('button, a[href^="#"]');
        if (!b) return;
        if (b.matches('a')) { e.preventDefault(); e.stopPropagation(); go($(b.getAttribute('href'))); }
        if (b.matches('[data-copy]')) copy(b, $('[data-value]', b.closest('[data-step]')).textContent);
        if (b.matches('[data-share]')) copy(b, location.href, 'Link copied');
        if (b.matches('[data-letter]')) copy(b, letter(b.dataset.letter), 'Message copied');
    });
    const letter = (zone) => [
        'Hello,', '', `please change the DNS of ${zone}, so nobody can send fake emails in our name.`, '',
        ...$$('[data-step]', out).flatMap((s, i) => {
            const value = $('[data-value]', s), link = $('[data-link]', s);
            return [`${i + 1}. ${$('h4', s).textContent}`, $('[data-why]', s).textContent, ...(value ? [`${$('.mk-line dt', s).textContent}: TXT`, `Name: ${$('[data-host]', s).textContent}`, `Value: ${value.textContent}`] : []), ...(link ? [`Guide: ${link.href}`] : []), ''];
        }), `The check: ${location.href}`, '', 'Thank you',
    ].join('\n');
    out.addEventListener('input', (e) => {
        const step = e.target.closest('[data-step]'), value = step && $('[data-value]', step);
        if (!value) return;
        if (e.target.closest('[data-build]')) value.textContent = ['v=spf1', ...$$(':checked', step).map((c) => c.value), '~all'].join(' ');
        if (e.target.matches('[data-rua]') && /^[^\s@,;!]+@[^\s@,;!]+\.[a-z]{2,}$/i.test(e.target.value.trim())) { value.textContent = value.textContent.replace(/(rua=mailto:)[^;,\s]+/, (m, a) => a + e.target.value.trim()); }
    });

    /* ── The header of a real email ── */
    const read = $('[data-read]'), area = $('#mk-header'), start = read.innerHTML;
    const el = (tag, text, cls) => { const x = document.createElement(tag); if (text) x.textContent = text; if (cls) x.className = cls; return x; };
    // Two names belong to one company when the end is the same. Endings like co.uk have one part more.
    const owner = (name) => { const p = name.split('.'); return p.slice(p.length > 2 && p.at(-1).length === 2 && p.at(-2).length <= 3 ? -3 : -2).join('.'); };
    const host = (t) => (t || '').replace(/^.*@/, '').replace(/[<>"';,)]+$/, '').toLowerCase();
    const parse = (raw) => {
        const head = raw.replace(/\r/g, '').replace(/^\s+/, '').split(/\n[ \t]*\n/)[0].replace(/\n[ \t]+/g, ' ').split('\n');
        const all = (name) => head.filter((l) => l.toLowerCase().startsWith(`${name}:`)).map((l) => l.slice(name.length + 1).trim());
        const from = all('from')[0] || '', mail = (from.match(/<([^<>]+@[^<>]+)>\s*$/) || from.match(/([^\s<>"]+@[^\s<>"]+)/) || [])[1];
        // Only the first result counts: it is from the service that got the email. Everything below could be written by a stranger.
        const result = all('authentication-results').find((l) => /\b(spf|dkim|dmarc)=/i.test(l)) || '';
        const parts = result.split(/;\s*/).map((p) => p.replace(/\([^()]*\)/g, ' '));
        const of = (key) => parts.map((p) => { const m = p.match(new RegExp(`(?:^|\\s)${key}=([a-z]+)`, 'i')); return m && { word: m[1].toLowerCase(), get: (k) => (p.match(new RegExp(`${k}=(\\S+)`, 'i')) || [])[1] }; }).filter(Boolean);
        return {
            by: result.split(/[;\s]/)[0], from: host(mail), result: !!result,
            spf: of('spf').map((s) => ({ word: s.word, name: host(s.get('smtp\\.mailfrom') || s.get('smtp\\.helo')) }))[0],
            dkim: of('dkim').map((k) => ({ word: k.word, name: host(k.get('header\\.d') || k.get('header\\.i')), key: (k.get('header\\.s') || '').replace(/[";]/g, '') })),
            dmarc: of('dmarc')[0]?.word,
            signs: all('dkim-signature').map((l) => ({ name: host((l.match(/(?:^|;)\s*d=([^;\s]+)/) || [])[1]), key: (l.match(/(?:^|;)\s*s=([^;\s]+)/) || [])[1] || '' })),
        };
    };
    const show = () => {
        const m = parse(area.value);
        read.replaceChildren();
        if (!m.from || !m.result) {
            read.append(el('h3', area.value.trim() ? 'I cannot read this' : 'Please paste a header first'), el('p', area.value.trim() ? (m.from ? 'There is no line "Authentication-Results" in it. Take an email that has arrived in another mailbox, not one from your "Sent" folder.' : 'There is no line "From:" with an address in it. Please copy the whole text, from the first line on.') : 'Copy the whole text, from the first line on, and put it into the field.'));
            const back = el('button', 'Show me where to find it', 'cc-link'); back.type = 'button'; back.onclick = () => { read.innerHTML = start; }; read.append(back);
            return;
        }
        const same = (name) => name && owner(name) === owner(m.from);
        const spf = m.spf?.word === 'pass', fits = spf && same(m.spf.name), signed = m.dkim.filter((k) => k.word === 'pass'), own = signed.find((k) => same(k.name));
        const ok = m.dmarc ? m.dmarc === 'pass' : fits || !!own;
        const rows = [
            [fits ? 'good' : spf ? 'better' : 'bad', 'SPF', !m.spf ? 'The service did not check it.' : spf ? (fits ? `Passed for ${m.spf.name}, and that is your name.` : `Passed, but for ${m.spf.name || 'another name'}. That is the name of the sending service, so it does not count for ${m.from}.`) : `Result: ${m.spf.word}. The server that sent this is not on the list of ${m.spf.name || m.from}.`],
            [own ? 'good' : signed.length ? 'better' : 'bad', 'DKIM', own ? `Signed by ${own.name}${own.key ? ` with the key "${own.key}"` : ''}.` : signed.length ? `Signed only by ${signed[0].name}, not by ${m.from}. Switch on DKIM for your own domain at your mail service.` : m.dkim.some((k) => k.word !== 'none') ? `Result: ${m.dkim[0].word}. The signature is not right.` : 'There is no signature on this email.'],
            [ok ? 'good' : 'bad', 'DMARC', m.dmarc ? (ok ? 'Passed.' : `Result: ${m.dmarc}. Neither SPF nor DKIM passed in the name of ${m.from}.`) : `${m.by || 'The service'} did not write a result. ${ok ? 'By the two lines above it would pass.' : 'By the two lines above it would fail.'}`],
        ];
        read.append(el('h3', ok ? (own ? 'This email is clearly from you' : 'It passes, but only on one leg') : 'This email does not prove that it is from you'));
        read.append(el('p', ok ? (own ? `${m.by || 'The mail service'} could check that it comes from ${m.from}.` : `It passes with SPF alone. When somebody forwards it, that can break. Switch DKIM on for ${m.from}.`) : `For ${m.by || 'the mail service'} it looks like a fake of ${m.from}. If it is really yours, set up SPF or DKIM at the service that sent it.`));
        const list = el('ul');
        rows.forEach(([state, name, text]) => { const li = el('li', '', `st-${state}`); li.append(el('b', name), el('span', { good: 'Fine', better: 'Can be better', bad: 'Not good' }[state], 's'), el('p', text)); list.append(li); });
        read.append(list);
        const key = own?.key || m.signs.find((s) => same(s.name))?.key || '', name = own?.name || m.from;
        const next = el('button', key ? `Check ${name} with this key` : `Check the DNS of ${m.from}`, 'mk-btn'); next.type = 'button';
        next.onclick = () => { field.value = key ? name : m.from; check(field.value, key); }; read.append(next);
        if (innerWidth < 861) go(read);
    };
    $('[data-head]').addEventListener('submit', show);
})();
