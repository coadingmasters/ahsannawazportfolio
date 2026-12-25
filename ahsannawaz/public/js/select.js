/* Drop-down lists in the style of the site. The real <select> stays in the page
   and keeps the value, so forms work as before; without scripts it simply shows. */
(() => {
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let count = 0, shut = null;

    document.querySelectorAll('select:not([multiple], [data-plain])').forEach((sel) => {
        const id = `dd-${++count}`;
        const wrap = document.createElement('span');
        const btn = document.createElement('button');
        const list = document.createElement('div');
        const label = sel.id && document.querySelector(`label[for="${sel.id}"]`);
        let at = -1, open = false, typed = '', timer = 0;

        wrap.className = 'dd';
        btn.type = 'button';
        btn.className = `dd-b ${sel.className}`.trim();
        btn.id = `${id}-b`;
        btn.innerHTML = '<span class="dd-t"></span><svg class="dd-c" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 9 7 7 7-7"/></svg>';
        btn.setAttribute('role', 'combobox');
        btn.setAttribute('aria-haspopup', 'listbox');
        btn.setAttribute('aria-expanded', 'false');
        btn.setAttribute('aria-controls', id);
        list.id = id;
        list.className = 'dd-l';
        list.hidden = true;
        list.setAttribute('role', 'listbox');
        if (label) {
            label.id ||= `${id}-n`;
            label.htmlFor = btn.id;
            btn.setAttribute('aria-labelledby', `${label.id} ${btn.id}`);
            list.setAttribute('aria-labelledby', label.id);
        }
        const rows = [...sel.options].map((o, i) => {
            const row = document.createElement('div');
            row.className = 'dd-o';
            row.id = `${id}-${i}`;
            row.style.setProperty('--n', i);
            row.setAttribute('role', 'option');
            row.innerHTML = '<span></span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.500 4.500 4.500L19 7.500"/></svg>';
            row.firstChild.textContent = o.textContent.trim();
            if (o.value === '') row.classList.add('none');
            if (o.disabled) row.setAttribute('aria-disabled', 'true');
            list.append(row);
            return row;
        });
        sel.before(wrap);
        wrap.append(sel, btn);
        sel.classList.add('dd-s');
        sel.tabIndex = -1;
        sel.setAttribute('aria-hidden', 'true');
        document.body.append(list);

        const show = () => {
            const i = sel.selectedIndex;
            btn.firstChild.textContent = rows[i]?.firstChild.textContent ?? '';
            btn.classList.toggle('has', sel.value !== '');
            rows.forEach((r, n) => r.setAttribute('aria-selected', String(n === i)));
        };
        const mark = (i) => {
            rows[at]?.classList.remove('at');
            at = Math.max(0, Math.min(rows.length - 1, i));
            rows[at].classList.add('at');
            btn.setAttribute('aria-activedescendant', rows[at].id);
            rows[at].scrollIntoView({ block: 'nearest' });
        };
        const place = () => {
            const b = btn.closest('.box, .dd').getBoundingClientRect();
            list.style.fontSize = getComputedStyle(btn).fontSize;
            list.style.width = `${b.width}px`;
            const up = b.bottom + list.offsetHeight + 12 > innerHeight && b.top > innerHeight - b.bottom;
            list.classList.toggle('up', up);
            list.style.left = `${b.left + scrollX}px`;
            list.style.top = `${(up ? b.top - list.offsetHeight - 8 : b.bottom + 8) + scrollY}px`;
        };
        const close = () => {
            if (!open) return;
            open = false;
            shut = null;
            btn.setAttribute('aria-expanded', 'false');
            btn.removeAttribute('aria-activedescendant');
            wrap.classList.remove('open');
            list.classList.remove('on');
            setTimeout(() => { if (!open) list.hidden = true; }, still ? 0 : 260);
        };
        const start = () => {
            if (open || sel.disabled) return;
            shut?.();
            open = true;
            shut = close;
            list.hidden = false;
            place();
            list.offsetWidth;                       // so the entrance plays
            list.classList.add('on');
            wrap.classList.add('open');
            btn.setAttribute('aria-expanded', 'true');
            mark(Math.max(0, sel.selectedIndex));
        };
        const take = (i) => {
            if (sel.options[i].disabled) return;
            const other = sel.selectedIndex !== i;
            sel.selectedIndex = i;
            show();
            if (other) ['input', 'change'].forEach((n) => sel.dispatchEvent(new Event(n, { bubbles: true })));
            close();
            btn.focus({ preventScroll: true });
        };

        btn.addEventListener('click', () => (open ? close() : start()));
        btn.addEventListener('keydown', (e) => {
            const move = { ArrowDown: 1, ArrowUp: -1, PageDown: 5, PageUp: -5 }[e.key];
            if (move) { e.preventDefault(); open ? mark(at + move) : start(); return; }
            if (e.key === 'Escape' && open) { e.preventDefault(); e.stopPropagation(); close(); return; }
            if (e.key === 'Tab') { close(); return; }
            if (open && (e.key === 'Home' || e.key === 'End')) { e.preventDefault(); mark(e.key === 'Home' ? 0 : rows.length - 1); return; }
            if (e.key === 'Enter' || (e.key === ' ' && !typed)) { e.preventDefault(); open ? take(at) : start(); return; }
            if (e.key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
                e.preventDefault();
                typed += e.key.toLowerCase();
                clearTimeout(timer);
                timer = setTimeout(() => { typed = ''; }, 700);
                const hit = rows.findIndex((r) => r.textContent.trim().toLowerCase().startsWith(typed));
                if (hit >= 0) { start(); mark(hit); }
            }
        });
        list.addEventListener('pointerdown', (e) => e.preventDefault());     // the button keeps the focus
        list.addEventListener('pointermove', (e) => { const r = e.target.closest('.dd-o'); if (r && e.pointerType === 'mouse' && rows[at] !== r) mark(rows.indexOf(r)); });
        list.addEventListener('click', (e) => { const r = e.target.closest('.dd-o'); if (r) take(rows.indexOf(r)); });
        document.addEventListener('pointerdown', (e) => { if (open && !wrap.contains(e.target) && !list.contains(e.target)) close(); });
        addEventListener('resize', close);
        sel.addEventListener('change', show);
        sel.form?.addEventListener('reset', () => setTimeout(show));
        addEventListener('pageshow', show);
        show();
    });
})();
