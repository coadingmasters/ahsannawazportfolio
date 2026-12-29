/* The work pages of the admin area (projects, articles, skills, newsletter):
   counters, tags, picture fields, drag to sort, live preview. */
(() => {
    const $ = (s, root = document) => root.querySelector(s);
    const $$ = (s, root = document) => [...root.querySelectorAll(s)];
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const token = $('meta[name="csrf-token"]').content;
    const make = (tag, props = {}, ...kids) => { const el = Object.assign(document.createElement(tag), props); el.append(...kids); return el; };
    const slug = (s) => s.toLowerCase().normalize('NFKD').replace(/[\u0300-\u036f]/g, '').replace(/\./g, ' ').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');

    /* filters send themselves */
    $$('form[data-auto]').forEach((form) => form.addEventListener('change', () => form.requestSubmit()));

    /* letter counters */
    $$('[data-best]').forEach((el) => {
        const out = $(`output[for="${el.id}"]`), best = +el.dataset.best;
        const count = () => { out.textContent = `${el.value.length} / ${best}`; out.classList.toggle('over', el.value.length > best); };
        el.addEventListener('input', count); count();
    });

    /* the address made from the title */
    $$('[data-slug]').forEach((el) => {
        const from = $(`[name="${el.dataset.slug}"]`, el.form), hint = () => { el.placeholder = slug(from.value) || 'made from the title'; };
        from.addEventListener('input', hint); hint();
        el.addEventListener('blur', () => { el.value = slug(el.value); });
    });

    /* tags: the real field keeps "one, two, three" */
    $$('[data-tags]').forEach((field) => {
        const box = make('div', { className: 'wk-tags ' + (field.dataset.tags || '') }), entry = make('input', { type: 'text', placeholder: field.placeholder, className: 'entry' });
        const label = $(`label[for="${field.id}"]`);
        entry.id = field.id + '-e'; if (label) label.htmlFor = entry.id;
        let tags = field.value.split(',').map((t) => t.trim()).filter(Boolean);
        const draw = () => {
            field.value = tags.join(', ');
            $$('.tag', box).forEach((t) => t.remove());
            entry.before(...tags.map((t, i) => {
                const x = make('button', { type: 'button', textContent: '×' });
                x.setAttribute('aria-label', `Remove ${t}`);
                x.onclick = () => { tags.splice(i, 1); draw(); entry.focus(); };
                return make('span', { className: 'tag' }, t, x);
            }));
            field.dispatchEvent(new Event('input', { bubbles: true }));
        };
        const add = () => {
            const fresh = entry.value.split(',').map((t) => t.trim()).filter((t) => t && !tags.some((o) => o.toLowerCase() === t.toLowerCase()));
            entry.value = '';
            if (fresh.length) { tags.push(...fresh); draw(); }
        };
        entry.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); add(); }
            if (e.key === 'Backspace' && !entry.value && tags.length) { tags.pop(); draw(); }
        });
        entry.addEventListener('blur', add);
        field.form.addEventListener('submit', add, true);
        field.type = 'hidden';
        box.append(entry); field.after(box);
        box.addEventListener('click', (e) => { if (e.target === box) entry.focus(); });
        field.addTag = (t) => { entry.value = t; add(); };
        draw();
    });

    /* lists with a title and a text each; the real field keeps one "Title | text" per line */
    $$('[data-rows]').forEach((field) => {
        const kind = field.dataset.rows, most = +field.dataset.most, box = make('div', { className: 'wk-rows' });
        const plus = make('button', { type: 'button', className: 'btn btn-ghost', textContent: `+ Add ${kind}` });
        const clean = (s) => s.replace(/\s*[\r\n|]\s*/g, ' ').trim();
        const save = () => {
            field.value = $$('.one', box).map((row) => { const [a, b] = $$('input', row).map((el) => clean(el.value)); return a ? (b ? `${a} | ${b}` : a) : (b ? `${b}` : ''); }).filter(Boolean).join('\n');
            plus.hidden = $$('.one', box).length >= most;
        };
        const add = (title = '', text = '') => {
            const x = make('button', { type: 'button', textContent: '×' }), n = $$('.one', box).length + 1;
            const a = make('input', { className: 'input', value: title, placeholder: field.dataset.one || 'Title' }), b = make('input', { className: 'input', value: text, placeholder: field.dataset.two || 'Text' });
            a.setAttribute('aria-label', `Title of ${kind} ${n}`); b.setAttribute('aria-label', `Text of ${kind} ${n}`); x.setAttribute('aria-label', `Remove ${kind} ${n}`);
            const row = make('div', { className: 'one' }, a, b, x);
            x.onclick = () => { row.remove(); save(); field.dispatchEvent(new Event('change', { bubbles: true })); plus.focus(); };
            row.addEventListener('input', save);
            plus.before(row);
            return a;
        };
        box.append(plus); field.after(box); field.hidden = true;
        field.value.split('\n').filter((l) => l.trim()).forEach((l) => { const [a, ...b] = l.split('|'); add(a.trim(), b.join('|').trim()); });
        if (!$('.one', box)) add();
        plus.onclick = () => { add().focus(); save(); };
        box.addEventListener('keydown', (e) => { if (e.key === 'Enter' && e.target.matches('input')) { e.preventDefault(); if (!plus.hidden) plus.click(); } });
        save();
    });

    /* picture fields: drop, check the size, show */
    const tooBig = (input, files, max = +input.dataset.max) => {
        const big = files.find((f) => f.size > max * 1048576);
        if (big) Modal.error(`"${big.name}" is ${(big.size / 1048576).toFixed(1)} MB. Please use a file up to ${max} MB.`);
        return !!big;
    };
    $$('[data-drop]').forEach((box) => {
        const input = $('input[type=file]', box), img = $('[data-pic]', box);
        ['dragenter', 'dragover'].forEach((n) => box.addEventListener(n, () => box.classList.add('over')));
        ['dragleave', 'drop'].forEach((n) => box.addEventListener(n, () => box.classList.remove('over')));
        input.addEventListener('change', () => {
            const file = input.files[0];
            if (!file) return;
            if (tooBig(input, [file])) { input.value = ''; return; }
            img.src = URL.createObjectURL(file); img.hidden = false;
            box.classList.add('has');
            document.dispatchEvent(new CustomEvent('work:picture', { detail: img.src }));
        });
    });
    /* one file: drop or pick it, see what it is, take it out again */
    $$('[data-up]').forEach((box) => {
        const input = $('input[type=file]', box), ask = $('.fup-ask', box), got = $('.fup-got', box), img = $('img', got);
        const send = $('[data-up-send]', input.form), kinds = input.accept.split(',');
        const show = () => {
            const file = input.files[0];
            URL.revokeObjectURL(img.src);
            ask.hidden = !!file; got.hidden = !file; box.classList.toggle('has', !!file);
            if (send) send.disabled = !file;
            if (!file) return;
            $('[data-up-name]', got).textContent = file.name;
            $('[data-up-size]', got).textContent = file.size < 1048576 ? `${Math.max(1, Math.round(file.size / 1024))} KB` : `${(file.size / 1048576).toFixed(1)} MB`;
            img.hidden = !file.type.startsWith('image/');
            if (!img.hidden) img.src = URL.createObjectURL(file);
        };
        ['dragenter', 'dragover'].forEach((n) => box.addEventListener(n, () => box.classList.add('over')));
        ['dragleave', 'drop'].forEach((n) => box.addEventListener(n, () => box.classList.remove('over')));
        input.addEventListener('change', () => {
            const file = input.files[0];
            // A dropped file can be of any kind, the browser only filters picked ones.
            const known = !file || kinds.some((k) => k === file.type || (k[0] === '.' && file.name.toLowerCase().endsWith(k)));
            if (!known) Modal.error(`"${file.name}" is not the right kind of file.`);
            if (!known || (file && tooBig(input, [file], +box.dataset.max))) input.value = '';
            show();
        });
        $('[data-up-out]', box).addEventListener('click', () => { input.value = ''; show(); input.focus(); });
        if (send) {
            const word = $('span', send), was = word.textContent;
            input.form.addEventListener('submit', () => { send.classList.add('fup-busy'); word.textContent = send.dataset.upSend; });
            addEventListener('pageshow', () => { send.classList.remove('fup-busy'); word.textContent = was; });
        }
        show();
    });
    $$('[data-shots]').forEach((input) => input.addEventListener('change', () => {
        const files = [...input.files], add = input.closest('.add');
        $$('.shot.new', add.parentNode).forEach((el) => el.remove());
        if (tooBig(input, files) || files.length > 8) { if (files.length > 8) Modal.error('Please pick up to 8 screenshots at a time.'); input.value = ''; return; }
        add.before(...files.map((f) => make('div', { className: 'shot new' }, make('img', { src: URL.createObjectURL(f), alt: '' }), make('em', { textContent: 'New' }))));
    }));

    /* the main button says what it does */
    $$('[data-publish]').forEach((box) => {
        const text = $('.wk-save [data-on]', box.form);
        const say = () => { text.textContent = box.checked ? text.dataset.on : text.dataset.off; };
        box.addEventListener('change', say); say();
    });

    /* leaving with changes that are not saved */
    $$('form[data-guard]').forEach((form) => {
        let dirty = false;
        form.addEventListener('change', (e) => { if (e.isTrusted) dirty = true; });
        form.addEventListener('submit', () => { dirty = false; });
        addEventListener('beforeunload', (e) => { if (dirty) e.preventDefault(); });
    });

    /* drag to sort, with the mouse, a finger or the arrow keys */
    $$('[data-sort]').forEach((list) => {
        const rows = () => [...list.children].filter((el) => el.dataset.id), across = list.dataset.dir === 'x';
        const move = (row, before) => {
            const old = new Map(rows().map((el) => [el, el.getBoundingClientRect()]));
            list.insertBefore(row, before);
            if (!calm) rows().forEach((el) => {
                if (el === row) return;
                const a = old.get(el), b = el.getBoundingClientRect(), x = a.left - b.left, y = a.top - b.top;
                if (x || y) el.animate([{ transform: `translate(${x}px, ${y}px)` }, { transform: 'none' }], { duration: 380, easing: 'cubic-bezier(.16,1,.3,1)' });
            });
        };
        const save = async () => {
            try {
                const r = await fetch(list.dataset.sort, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify({ ids: rows().map((el) => +el.dataset.id) }) });
                if (!r.ok) throw 0;
                list.classList.add('saved'); setTimeout(() => list.classList.remove('saved'), 900);
            } catch { Modal.error('The new order could not be saved. Please reload the page.'); }
        };
        list.addEventListener('pointerdown', (e) => {
            const grip = e.target.closest('.grip');
            if (!grip || e.button || grip.closest('[data-sort]') !== list) return;
            const row = grip.closest('[data-id]'), first = rows().map((el) => el.dataset.id).join();
            e.preventDefault(); row.classList.add('drag'); document.body.classList.add('dragging');
            const go = (ev) => {
                // The layout place, not the moving picture of it: rows slide while they change places.
                const home = (list.offsetParent === null || getComputedStyle(list).position !== 'static' ? list : list.offsetParent).getBoundingClientRect();
                const x = ev.clientX - home.left, y = ev.clientY - home.top;
                const at = rows().filter((el) => el !== row).find((el) => {
                    const { offsetLeft: l, offsetTop: t, offsetWidth: wide, offsetHeight: high } = el;
                    return across ? (y < t + high && x < l + wide / 2) || y < t : y < t + high / 2;
                });
                if ((at ?? null) !== row.nextElementSibling) move(row, at ?? null);
            };
            const end = () => {
                ['pointerup', 'pointercancel'].forEach((n) => removeEventListener(n, end));
                removeEventListener('pointermove', go); row.classList.remove('drag'); document.body.classList.remove('dragging');
                if (rows().map((el) => el.dataset.id).join() !== first) save();
            };
            // On the window: a row that changes its place loses the pointer.
            addEventListener('pointermove', go);
            ['pointerup', 'pointercancel'].forEach((n) => addEventListener(n, end));
        });
        let later;
        list.addEventListener('keydown', (e) => {
            const row = e.target.closest('.grip')?.closest('[data-id]'), d = { ArrowUp: -1, ArrowLeft: -1, ArrowDown: 1, ArrowRight: 1 }[e.key];
            if (!row || !d || e.target.closest('[data-sort]') !== list) return;
            e.preventDefault();
            const all = rows(), i = all.indexOf(row) + d;
            if (i < 0 || i >= all.length) return;
            move(row, d < 0 ? all[i] : all[i].nextElementSibling);
            e.target.focus(); clearTimeout(later); later = setTimeout(save, 600);
        });
    });

    /* live preview: [data-show="title"] follows the field "title" */
    $$('[data-show]').forEach((el) => {
        const field = $(`.wk-form [name="${el.dataset.show}"]`);
        if (!field || el.tagName === 'IMG') return;
        field.addEventListener('input', () => {
            const text = field.value.trim();
            el.textContent = text ? ('dots' in el.dataset ? text.split(',').map((t) => t.trim()).slice(0, 4).join(' • ') : text) : el.dataset.else ?? '';
        });
    });
    document.addEventListener('work:picture', (e) => $$('img[data-show="image"]').forEach((img) => { img.src = e.detail; img.hidden = false; img.classList.remove('logo'); }));
    /* a review: its stars, and the first letters of the name */
    $$('[data-stars]').forEach((box) => $$('.wk-form [name="rating"]').forEach((b) => b.addEventListener('change', () => [...box.children].forEach((el, i) => el.classList.toggle('off', i >= +b.value)))));
    $$('[data-first]').forEach((el) => {
        const field = $(`.wk-form [name="${el.dataset.first}"]`);
        field.addEventListener('input', () => { el.textContent = field.value.trim().split(/\s+/).slice(0, 2).map((w) => [...w][0] ?? '').join('').toUpperCase() || 'CN'; });
    });
    $$('[data-reel]').forEach((reel) => {
        const cards = $$('.reel > div > span', reel);
        let at = 0;
        $$('button', reel).forEach((b, i) => b.addEventListener('click', () => {
            cards[at]?.classList.remove('on');
            at = (at + (i ? 1 : -1) + cards.length) % cards.length;
            cards[at]?.classList.add('on');
        }));
    });
})();
