/* Book a call: topic, day, time, details, and the ticket. The free starts come from the server
   as unix times, so every visitor sees them in the own time zone. Styles: css/premium-book.css */
(() => {
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const mouse = matchMedia('(hover: hover) and (pointer: fine)').matches;
    const $ = (s, el = document) => el.querySelector(s);
    const $$ = (s, el = document) => [...el.querySelectorAll(s)];

    /* ── The clocks: the hands always run forward to the new time ── */
    const clocks = $$('[data-clock]').map((el) => ({ el, h: $('.h', el), m: $('.m', el), at: 0 }));
    clocks.forEach((c) => c.el.style.setProperty('--now', `-${new Date().getSeconds()}s`));
    const turn = (hour, minute) => clocks.forEach((c) => {
        const to = (hour % 12) * 60 + minute;
        let step = to - (c.at % 720);
        if (step < 0) step += 720;
        c.at += step;
        c.h.style.setProperty('--d', c.at * 0.5);
        c.m.style.setProperty('--d', (c.at % 60 + Math.floor(c.at / 60) * 60 % 720) * 6 + Math.floor(c.at / 720) * 4320);
        if (step) { c.el.classList.remove('tick'); void c.el.offsetWidth; c.el.classList.add('tick'); }
    });

    /* ── The airport board: every letter is a small flap that falls to the next one ── */
    const DIGITS = '0123456789';
    const fall = async (cell, to) => {
        const [top, low] = cell.children;
        const drop = (cls, c, a, b) => { const u = document.createElement('u'); u.className = cls; u.dataset.c = c; cell.append(u); return u.animate([{ transform: `perspective(12rem) rotateX(${a}deg)` }, { transform: `perspective(12rem) rotateX(${b}deg)` }], { duration: 95, fill: 'both', easing: a ? 'ease-out' : 'ease-in' }).finished.then(() => u); };
        cell.want = to;
        if (cell.busy) return;
        cell.busy = true;
        while (top.dataset.c !== cell.want) {
            const now = top.dataset.c, i = DIGITS.indexOf(now), step = i >= 0 && DIGITS.includes(cell.want) ? DIGITS[(i + 1) % 10] : cell.want;
            top.dataset.c = step;
            const a = await drop('t', now, 0, -90); a.remove();
            const b = await drop('b', step, 90, 0); low.dataset.c = step; b.remove();
        }
        cell.busy = false;
    };
    const flap = window.flap = (el, text) => {
        const t = text.replace(/\s/g, ' ');
        el.setAttribute('aria-label', t);
        while (el.children.length > t.length) el.lastChild.remove();
        while (el.children.length < t.length) { const c = document.createElement('i'); c.innerHTML = '<u class="t" data-c=" "></u><u class="b" data-c=" "></u>'; el.append(c); }
        [...t].forEach((ch, i) => { const c = el.children[i]; c.className = ch === ' ' ? 'gap' : /[A-Z]/.test(ch) ? 'wide-l' : ''; if (still || document.hidden) { [...c.children].forEach((u) => { u.dataset.c = ch; }); } else setTimeout(() => fall(c, ch), i * 45); });
    };

    /* ── Gold sparks where something was chosen ── */
    const sparks = (el) => {
        if (still) return;
        const r = el.getBoundingClientRect(), x = r.left + r.width / 2, y = r.top + r.height / 2;
        for (let i = 0; i < 22; i++) {
            const s = document.createElement('i'), a = i / 22 * 6.283 + Math.random() * 0.3, d = 50 + Math.random() * 90;
            s.className = 'bk-spark'; s.style.cssText = `left:${x + Math.cos(a) * r.width * 0.4}px;top:${y + Math.sin(a) * r.height * 0.4}px;--z:${4 + Math.random() * 7}px;--c:${['#ffdf9f', '#e0a052', '#a5123a', '#fff3d6'][i % 4]}`;
            document.body.append(s);
            s.animate([{ transform: 'scale(1)', opacity: 1 }, { transform: `translate(${Math.cos(a) * d}px,${Math.sin(a) * d - 20}px) rotate(${Math.random() * 300}deg)`, opacity: 1, offset: 0.55 }, { transform: `translate(${Math.cos(a) * d * 1.15}px,${Math.sin(a) * d + 50}px) scale(0) rotate(400deg)`, opacity: 0 }], { duration: 750 + Math.random() * 450, easing: 'cubic-bezier(.2,.7,.4,1)' }).finished.then(() => s.remove());
        }
    };

    /* ── The things around the big clock travel on the gold ring, in front of it and behind it ── */
    const scene = $('.bk-scene'), moons = scene ? $$('.bk-o', scene) : [];
    if (scene && !still && innerWidth > 860) {
        scene.classList.add('round');
        const sec = scene.closest('section'), ph = [2.75, 5.35, 0.55, 4.15];
        let w = 0, a = 0, last = performance.now();
        const size = () => { w = scene.offsetWidth / 38.5; };
        size(); addEventListener('resize', size);
        const orbit = (t) => {
            requestAnimationFrame(orbit);
            const dt = Math.min(60, t - last); last = t;
            if (sec.classList.contains('nap') || document.hidden) return;
            a += dt / 5200;
            moons.forEach((m, i) => {
                const k = a + ph[i], x = Math.cos(k) * 18.4, y = Math.sin(k) * 7.05, d = Math.sin(k), s = 0.86 + 0.22 * d;
                const X = 19 + x * 0.985 + y * 0.174, Y = 11.4 - x * 0.174 + y * 0.985;
                m.style.transform = `translate(${(X * w - m.offsetWidth / 2).toFixed(1)}px,${(Y * w - m.offsetHeight / 2).toFixed(1)}px) scale(${s.toFixed(3)}) rotate(${(Math.sin(k * 2) * 7).toFixed(1)}deg)`;
                if (m.front !== d > 0) { m.front = d > 0; m.style.zIndex = m.front ? 4 : 0; }
            });
        };
        new IntersectionObserver(([e]) => sec.classList.toggle('nap', e.intersectionRatio < 0.15), { threshold: [0, 0.15, 0.2] }).observe(sec);
        requestAnimationFrame(orbit);
    }

    // The WhatsApp button and the rocket would lie on the desk or the ticket.
    const main = $('#book, [data-ticket]');
    const near = new Set(), aside = (el, rootMargin) => el && new IntersectionObserver(([e]) => { near[e.isIntersecting ? 'add' : 'delete'](el); document.body.classList.toggle('at-desk', near.size > 0); }, { rootMargin }).observe(el);
    aside(main, '-25% 0px -20%'); aside($('.gl-next'), '0px');

    /* ════════ The ticket ════════ */
    const ticket = $('[data-ticket]');
    if (ticket) {
        const time = /(\d+):(\d+)/.exec($('dd', ticket).textContent);
        setTimeout(() => turn(+time[1], +time[2]), ticket.classList.contains('fresh') ? 1900 : 300);
        const ask = $('[data-ask]'), sure = $('.tk-sure');
        ask?.addEventListener('click', () => { sure.hidden = false; $('button', sure).focus(); });
        $('[data-keep]')?.addEventListener('click', () => { sure.hidden = true; ask.focus(); });
        if (!ticket.classList.contains('fresh') || still) return;
        if (ticket.closest('main').querySelector('.is-off')) return;

        // The seal lands, then gold dust and small papers rain for some seconds.
        setTimeout(() => {
            ticket.classList.add('hit');
            const cv = $('.tk-dust'), g = cv.getContext('2d'), W = cv.clientWidth, H = cv.clientHeight, d = Math.min(devicePixelRatio || 1, 1.5);
            cv.width = W * d; cv.height = H * d; g.scale(d, d);
            const c = ['#ffdf9f', '#e0a052', '#b5762c', '#a5123a', '#6b0420', '#fff3d6'], seal = $('.tk-seal').getBoundingClientRect(), box = cv.getBoundingClientRect();
            const x0 = seal.left + seal.width / 2 - box.left, y0 = seal.top + seal.height / 2 - box.top;
            const bits = Array.from({ length: W < 600 ? 110 : 220 }, (_, i) => {
                const burst = i % 2, a = Math.random() * 6.283, f = 4 + Math.random() * 11;
                return { x: burst ? x0 : Math.random() * W, y: burst ? y0 : -20 - Math.random() * H * 0.7, vx: burst ? Math.cos(a) * f : (Math.random() - 0.5) * 1.2, vy: burst ? Math.sin(a) * f - 5 : 1.6 + Math.random() * 2, w: 3 + Math.random() * 7, r: Math.random() * 6.283, v: (Math.random() - 0.5) * 0.24, s: Math.random() * 6.283, c: c[i % 6], o: Math.random() < 0.35 };
            });
            const t0 = performance.now();
            let last = t0;
            const rain = (t) => {
                const k = Math.min(3, (t - last) / 16.7), age = t - t0; last = t;
                g.clearRect(0, 0, W, H);
                g.globalAlpha = Math.max(0, Math.min(1, (6200 - age) / 1500));
                for (const b of bits) {
                    b.vx *= 0.985; b.vy = Math.min(3.2, b.vy + 0.16 * k); b.x += (b.vx + Math.sin(t * 0.002 + b.s) * 0.7) * k; b.y += b.vy * k; b.r += b.v * k;
                    g.save(); g.translate(b.x, b.y); g.rotate(b.r); g.scale(1, b.o ? 1 : Math.cos(t * 0.006 + b.s)); g.fillStyle = b.c;
                    if (b.o) { g.beginPath(); g.arc(0, 0, b.w * 0.42, 0, 6.283); g.fill(); } else g.fillRect(-b.w / 2, -b.w * 0.3, b.w, b.w * 0.6);
                    g.restore();
                }
                if (age < 6200) requestAnimationFrame(rain); else g.clearRect(0, 0, W, H);
            };
            requestAnimationFrame(rain);
        }, 2550);
        return;
    }

    /* ════════ The booking desk ════════ */
    const form = $('#bookForm');
    const now = $('[data-now]');
    const own = Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC';
    let zone = form?.dataset.zone || own;
    const shape = (o) => new Intl.DateTimeFormat('en-US', { timeZone: zone, ...o });
    const place = (z) => z.split('/').pop().replace(/_/g, ' ');
    let fmt = {};
    const formats = () => { fmt = {
        key: shape({ year: 'numeric', month: '2-digit', day: '2-digit' }), time: shape({ hour: 'numeric', minute: '2-digit' }), long: shape({ weekday: 'long', month: 'long', day: 'numeric' }), hm: shape({ hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }),
    }; };
    const keyOf = (ts) => { const p = Object.fromEntries(fmt.key.formatToParts(ts * 1000).map((x) => [x.type, x.value])); return `${p.year}-${p.month}-${p.day}`; };
    const hands = (ts) => { const [h, m] = fmt.hm.format(ts * 1000).split(':').map(Number); turn(h, m); };
    formats();
    let start = null;
    const tell = () => {
        if (!now) return;
        $('[data-now-t]').textContent = start ? 'Your call starts at' : 'Your time now';
        flap(now, fmt.time.format(start ? start * 1000 : Date.now()));
    };
    tell(); setTimeout(() => { if (!start) hands(Date.now() / 1000); }, 500);
    setInterval(() => { if (!start) { tell(); hands(Date.now() / 1000); } }, 20000);
    if (!form) return;

    const mins = +form.dataset.minutes, faces = $$('[data-face]', form), steps = $$('.bk-steps li', form), stage = $('.bk-stage', form), desk = $('#book'), warn = $('.bk-alert', form);
    const days = $('.bk-pages', form), title = $('.bk-month b', form), list = $('.bk-list', form), move = 'move' in form.dataset, whenFace = move ? 0 : 1;
    const sunday = /^(en-US|en-CA|pt-BR|ja|he|ko)/.test(navigator.language);
    let times = JSON.parse($('#bookTimes').textContent), byDay = {}, month = '', day = '', at = 0, busy = false;

    /* ── Time zones: the own one first, then the usual ones ── */
    const zones = $('#bk-zone');
    const fill = () => {
        const all = [zone, own, 'America/New_York', 'America/Chicago', 'America/Denver', 'America/Los_Angeles', 'America/Toronto', 'America/Sao_Paulo', 'Europe/London', 'Europe/Paris', 'Europe/Berlin', 'Europe/Istanbul', 'Africa/Lagos', 'Africa/Johannesburg', 'Asia/Dubai', 'Asia/Riyadh', 'Asia/Karachi', 'Asia/Kolkata', 'Asia/Singapore', 'Asia/Tokyo', 'Australia/Sydney', 'Pacific/Auckland', 'UTC'];
        [...new Set(all)].forEach((z) => {
            try { zones.add(new Option(`${place(z)}, ${new Intl.DateTimeFormat('en-US', { timeZone: z, hour: 'numeric', minute: '2-digit' }).format()}`, z)); } catch { /* unknown to this browser */ }
        });
    };
    fill();
    zones.addEventListener('change', () => { zone = zones.value; formats(); const keep = start; sort(); start = keep; if (start) { month = keyOf(start).slice(0, 7); day = keyOf(start); } else pickFirst(); page(); hours(); tell(); hands(start || Date.now() / 1000); });

    /* ── The calendar ── */
    const sort = () => { byDay = {}; times.forEach((t) => (byDay[keyOf(t)] ||= []).push(t)); };
    const pickFirst = () => { day = Object.keys(byDay).sort()[0] || ''; month = day.slice(0, 7) || keyOf(Date.now() / 1000).slice(0, 7); };
    const cells = () => {
        const el = document.createElement('div'); el.className = 'bk-days';
        const [y, m] = month.split('-').map(Number), first = (new Date(Date.UTC(y, m - 1, 1)).getUTCDay() + (sunday ? 0 : 6)) % 7, count = new Date(Date.UTC(y, m, 0)).getUTCDate(), today = keyOf(Date.now() / 1000);
        for (let i = 0; i < first; i++) el.append(document.createElement('span'));
        for (let n = 1; n <= count; n++) {
            const key = `${month}-${String(n).padStart(2, '0')}`, free = byDay[key], c = document.createElement(free ? 'button' : 'span');
            c.textContent = n;
            if (free) {
                c.type = 'button'; c.dataset.day = key; c.setAttribute('aria-pressed', key === day);
                c.setAttribute('aria-label', `${new Intl.DateTimeFormat('en-US', { timeZone: 'UTC', weekday: 'long', month: 'long', day: 'numeric' }).format(Date.UTC(y, m - 1, n))}, ${free.length} free ${free.length > 1 ? 'times' : 'time'}`);
                if (key === today) c.classList.add('today');
            }
            el.append(c);
        }
        return el;
    };
    const page = (way = 0) => {
        const old = days.lastElementChild, fresh = cells();
        days.append(fresh);
        if (old && way && !still) {
            // The old page flips up over the rings, an earlier month falls back down.
            if (way > 0) { old.classList.add('go-n'); days.prepend(fresh); } else fresh.classList.add('come-p');
            old.inert = true;
            setTimeout(() => { old.remove(); fresh.classList.remove('come-p'); }, 740);
        } else old?.remove();
        const [y, m] = month.split('-').map(Number);
        title.textContent = new Intl.DateTimeFormat('en-US', { timeZone: 'UTC', month: 'long', year: 'numeric' }).format(Date.UTC(y, m - 1, 1));
        const have = Object.keys(byDay).map((k) => k.slice(0, 7)).sort();
        $('[data-turn="-1"]', form).disabled = !(have[0] < month);
        $('[data-turn="1"]', form).disabled = !(have.at(-1) > month);
    };
    let flip = 0;
    $$('[data-turn]', form).forEach((b) => b.addEventListener('click', () => {
        if (performance.now() - flip < 760 && !still) return;
        flip = performance.now();
        const way = +b.dataset.turn, d = new Date(`${month}-15T00:00:00Z`);
        d.setUTCMonth(d.getUTCMonth() + way); month = d.toISOString().slice(0, 7); page(way);
    }));
    days.addEventListener('click', (e) => {
        const b = e.target.closest('[data-day]');
        if (!b) return;
        day = b.dataset.day;
        $$('[data-day]', days).forEach((x) => x.setAttribute('aria-pressed', x === b));
        hours();
        if (innerWidth <= 860) glide($('.bk-hours', form));
    });
    days.addEventListener('keydown', (e) => {
        const by = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 }[e.key], all = $$('[data-day]', days), i = all.indexOf(e.target);
        if (!by || i < 0) return;
        e.preventDefault();
        const want = +e.target.textContent + by, next = by < 0 ? all.slice(0, i).reverse().find((x) => +x.textContent <= want) : all.slice(i + 1).find((x) => +x.textContent >= want);
        next?.focus();
    });

    /* ── The times of the day ── */
    const settle = () => {
        const to = list.querySelector('[aria-pressed=true]') || $$('.bk-part', list).find((p) => p.textContent !== 'Night');
        list.scrollTop = to ? to.offsetTop - list.firstElementChild.offsetTop + 6 : 0;
    };
    const hours = () => {
        const free = byDay[day] || [];
        $('[data-day]', $('.bk-day', form)).textContent = free.length ? fmt.long.format(free[0] * 1000) : 'Choose a day';
        $('[data-left]', form).textContent = free.length ? `${free.length} free ${free.length > 1 ? 'times' : 'time'}, ${mins} minutes each` : 'No free times here';
        // A long day gets names for its parts, and the list opens in the morning.
        const parts = [[6, 'Night'], [12, 'Morning'], [17, 'Afternoon'], [24, 'Evening']], long = free.length > 16;
        let part = '';
        list.replaceChildren(...free.flatMap((t, i) => {
            const b = document.createElement('button');
            b.type = 'button'; b.dataset.t = t; b.textContent = fmt.time.format(t * 1000); b.style.setProperty('--n', Math.min(i, 14)); b.setAttribute('aria-pressed', t === start);
            const hour = +new Intl.DateTimeFormat('en-US', { timeZone: zone, hour: 'numeric', hourCycle: 'h23' }).format(t * 1000), now = parts.find(([end]) => hour < end)[1];
            if (!long || now === part) return [b];
            part = now;
            const h = document.createElement('p');
            h.className = 'bk-part'; h.textContent = now;
            return [h, b];
        }));
        list.classList.toggle('long', long);
        settle();
    };
    // A list that is not on the screen yet cannot scroll, so it finds its place when it comes into view.
    new ResizeObserver(() => { if (list.clientHeight && !list.scrollTop) settle(); }).observe(list);
    list.addEventListener('pointerover', (e) => { const b = e.target.closest('[data-t]'); if (b && mouse) hands(+b.dataset.t); });
    list.addEventListener('pointerleave', () => hands(start || Date.now() / 1000));
    list.addEventListener('click', (e) => {
        const b = e.target.closest('[data-t]');
        if (!b) return;
        start = +b.dataset.t;
        $$('[data-t]', list).forEach((x) => x.setAttribute('aria-pressed', x === b));
        hands(start); tell(); say(''); sparks(b);
        if (move) { const s = $('[data-send]', form); s.disabled = false; if (innerWidth <= 860) glide(s); return; }
        picks(); send(b);
        setTimeout(() => go(2), still ? 0 : 620);
    });
    const picks = () => {
        $('[data-pick-day]', form).textContent = fmt.long.format(start * 1000);
        $('[data-pick-time]', form).textContent = `${fmt.time.format(start * 1000)} to ${fmt.time.format((start + mins * 60) * 1000)}, ${place(zone)} time`;
    };
    // The chosen time flies up to the last step.
    const send = (b) => {
        if (still) return;
        const f = b.getBoundingClientRect(), t = $('i', steps[2]).getBoundingClientRect(), c = b.cloneNode(true), dx = t.left + t.width / 2 - f.left - f.width / 2, dy = t.top + t.height / 2 - f.top - f.height / 2;
        const wrap = document.createElement('div'); wrap.className = 'bk-list bk-fly'; wrap.style.cssText = `left:${f.left}px;top:${f.top}px;width:${f.width}px`; wrap.append(c); wrap.setAttribute('aria-hidden', 'true'); wrap.inert = true; document.body.append(wrap);
        wrap.animate([{ transform: 'none' }, { transform: `translate(${dx * 0.4}px,${dy * 0.5 - 60}px) scale(1.15) rotate(-6deg)`, offset: 0.45 }, { transform: `translate(${dx}px,${dy}px) scale(.12) rotate(8deg)`, opacity: 0.6 }], { duration: 640, easing: 'cubic-bezier(.5,0,.3,1)' }).finished.then(() => { wrap.remove(); steps[2].classList.add('got'); setTimeout(() => steps[2].classList.remove('got'), 700); });
    };

    /* ── The cube: one side for each step ── */
    const glide = (el) => { const y = el.getBoundingClientRect().top + scrollY - 110; window.pageLenis ? window.pageLenis.scrollTo(y, { duration: 0.9 }) : scrollTo({ top: y, behavior: still ? 'instant' : 'smooth' }); };
    const go = (to) => {
        if (busy || to === at || !faces[to]) return;
        const from = faces[at], next = faces[to], back = to < at;
        busy = true; at = to;
        steps.forEach((li, i) => {
            li.classList.toggle('now', i === to); li.classList.toggle('done', i < to);
            i === to ? li.setAttribute('aria-current', 'step') : li.removeAttribute('aria-current');
            $('button', li).disabled = i > to && !(i === 1 && picked()) && !(i === 2 && start);
        });
        const end = () => { from.hidden = true; from.classList.remove('out'); stage.classList.remove('turn', 'back'); stage.style.height = ''; busy = false; (to === 2 && !('ontouchstart' in window) ? $('#bk-name') : $('input:checked, button:not(:disabled), input', next))?.focus({ preventScroll: true, focusVisible: to === 2 && mouse }); };
        const h0 = from.offsetHeight;
        next.hidden = false;
        const h1 = next.offsetHeight;
        if (desk.getBoundingClientRect().top < 0 || innerWidth <= 860) glide(desk);
        if (still) return end();
        from.hidden = false; from.classList.add('out');
        stage.style.height = `${h0}px`; stage.classList.toggle('back', back); stage.classList.add('turn');
        void stage.offsetWidth; stage.style.height = `${h1}px`;
        setTimeout(end, 860);
    };
    const picked = () => $('[name=topic]:checked', form);
    $$('[data-go]', form).forEach((b) => b.addEventListener('click', () => go(+b.dataset.go)));
    // A click on the chosen card goes on too, arrow keys only choose.
    $$('.bk-topics .card', form).forEach((c) => {
        c.addEventListener('click', () => { sparks($('img', c)); setTimeout(() => go(start ? 2 : 1), still ? 0 : 480); });
        if (!mouse || still) return;
        c.addEventListener('pointermove', (e) => { const r = c.getBoundingClientRect(); c.style.setProperty('--ry', `${((e.clientX - r.left) / r.width - 0.5) * 18}deg`); c.style.setProperty('--rx', `${(0.5 - (e.clientY - r.top) / r.height) * 18}deg`); });
        c.addEventListener('pointerleave', () => { c.style.removeProperty('--rx'); c.style.removeProperty('--ry'); });
    });
    $('.bk-topics', form)?.addEventListener('keydown', (e) => { if (e.key === 'Enter' && picked()) { e.preventDefault(); go(start ? 2 : 1); } });

    /* ── Send ── */
    const say = (text) => { warn.textContent = text; warn.classList.toggle('on', !!text); };
    const wrong = (name, text) => {
        const input = form.elements[name], fld = input?.closest?.('.fld');
        if (!fld) return false;
        fld.classList.toggle('bad', !!text); input.setAttribute('aria-invalid', !!text);
        const p = $('.oops', fld); if (p) p.textContent = text || '';
        return !!p;
    };
    ['name', 'email'].forEach((n) => form.elements[n]?.addEventListener('input', () => wrong(n, '')));
    const reload = async () => {
        try {
            const r = await fetch(form.dataset.times, { headers: { Accept: 'application/json' } });
            if (!r.ok) return;
            times = await r.json(); sort();
            if (start && !times.includes(start)) { start = null; const h = $('.bk-h', form); if (h) h.textContent = 'What is the call about?'; }
            if (!byDay[day]) pickFirst();
            page(); hours(); tell(); document.dispatchEvent(new Event('desk'));
        } catch { /* offline: the server checks the time again anyway */ }
    };
    // The tab was in the background for a while: somebody else may have booked.
    let left = 0;
    document.addEventListener('visibilitychange', () => { if (document.hidden) left = Date.now(); else if (Date.now() - left > 120000) reload(); });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const send = $('[data-send]', form);
        if (busy || send.classList.contains('wait')) return;
        if (!start) { say('Please choose a time first.'); return go(whenFace); }
        if (!move) {
            const name = form.elements.name.value.trim(), mail = form.elements.email;
            const a = wrong('name', name ? '' : 'Please tell me your name.'), b = wrong('email', mail.value.trim() && mail.validity.valid ? '' : 'Please check your email address.');
            const bad = $('.bad input', form);
            if (bad) return bad.focus();
        }
        say(''); send.classList.add('wait');
        const label = $('span', send), was = label.textContent;
        label.textContent = 'One Moment';
        const data = Object.fromEntries(new FormData(form));
        const stop = (text) => { send.classList.remove('wait'); label.textContent = was; say(text); };
        try {
            const r = await fetch(form.action, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': $('meta[name=csrf-token]').content }, body: JSON.stringify({ ...data, start, zone }) });
            const j = await r.json().catch(() => ({}));
            if (r.ok && j.url) { desk.classList.add('sent'); setTimeout(() => { location.href = j.url; }, still ? 0 : 950); return; }
            if (r.status === 419) return stop('This page was open for a long time. Please load it again and choose your time.');
            if (r.status === 409) { stop(j.message); start = null; await reload(); return go(whenFace); }
            let shown = false;
            Object.entries(j.errors || {}).forEach(([k, v]) => { if (wrong(k, v[0])) shown = true; });
            stop(shown ? '' : r.status === 429 ? j.message?.startsWith('You') ? j.message : 'Too many tries. Please wait a moment.' : j.message || 'That did not work. Please try again, or write to me.');
            $('.bad input', form)?.focus();
        } catch { stop('No connection. Please check your internet and try again.'); }
    });

    /* ── Start ── */
    $('.bk-week', form).innerHTML = (sunday ? ['Sun'] : []).concat(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'], sunday ? [] : ['Sun']).map((d) => `<span>${d}</span>`).join('');
    sort(); pickFirst(); page(); hours();

    /* ── For the globe below: the next free call, and taking it with one click ── */
    window.deskBook = {
        next: () => times.find((t) => t > Date.now() / 1000 + 300),
        name: (t) => { const k = keyOf(t), d = Date.now() / 1000; return `${k === keyOf(d) ? 'Today' : k === keyOf(d + 86400) ? 'Tomorrow' : fmt.long.format(t * 1000)}, ${fmt.time.format(t * 1000)}`; },
        take: (t) => {
            if (!t || busy) return;
            start = t; day = keyOf(t); month = day.slice(0, 7);
            page(); hours(); picks(); hands(t); tell(); say('');
            glide(desk);
            if (picked()) return go(2);
            $('.bk-h', form).textContent = `${window.deskBook.name(t)}. What is it about?`;
            go(0);
        },
    };
    document.dispatchEvent(new Event('desk'));
    // A free time chosen on another page: /book-a-call#t1798545600
    const wish = Number((location.hash.match(/^#t(\d{10})$/) || [])[1]);
    if (wish) {
        history.replaceState(history.state, '', location.pathname + location.search);
        if (times.includes(wish)) window.deskBook.take(wish);
    }
    // Back from the browser history: the desk has flown away, so bring it back.
    addEventListener('pageshow', (e) => { if (e.persisted) location.reload(); });
})();
