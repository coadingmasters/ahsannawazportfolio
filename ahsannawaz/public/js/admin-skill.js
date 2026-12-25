/* The Skills page of the admin area: icon picker, level, years, reorder switch. */
(() => {
    const $ = (s, root = document) => root.querySelector(s);
    const $$ = (s, root = document) => [...root.querySelectorAll(s)];
    const wide = matchMedia('(min-width: 1181px)');

    /* on a wide screen the form stands next to the list: stay where you are */
    if ('skillsAt' in sessionStorage) {
        const at = +sessionStorage.skillsAt;
        delete sessionStorage.skillsAt;
        requestAnimationFrame(() => scrollTo({ top: at, behavior: 'instant' }));
    }
    const keep = () => { if (wide.matches) sessionStorage.skillsAt = scrollY; };
    $$('a[data-stay]').forEach((a) => a.addEventListener('click', (e) => {
        if (!wide.matches || e.ctrlKey || e.metaKey || e.shiftKey) return;
        keep(); a.hash = '';
    }));
    $('#sk-save')?.addEventListener('submit', keep);

    /* the icon */
    const now = $('#sk-now'), file = $('#f-logo'), none = $('#sk-nologo'), pic = $('.sk-drop [data-pic]'), name = $('#f-name');
    if (now) {
        let own = $('.sk-pick input:checked') !== null || !pic.hidden;
        const show = (r) => {
            $('use', now).setAttribute('href', `${now.dataset.sprite}#${r.value}`);
            now.style.color = r.dataset.colour;
        };
        $$('.sk-pick input').forEach((r) => r.addEventListener('change', (e) => {
            show(r);
            if (!e.isTrusted) return;
            own = true; pic.hidden = true; file.value = ''; none.value = 1;
        }));
        file.addEventListener('change', () => { if (file.files[0]) { own = true; none.value = 0; } });
        /* a known name finds its icon by itself */
        name.addEventListener('input', () => {
            if (own) return;
            const word = name.value.trim().toLowerCase();
            const hit = word.length > 1 && $$('.sk-pick input').find((r) => word.startsWith(r.dataset.name.toLowerCase()));
            if (hit) { hit.checked = true; show(hit); }
        });
        const fresh = $('[data-new]');
        if (fresh) name.addEventListener('input', () => { fresh.hidden = false; }, { once: true });
        if ($('.sk-mini [data-show]:not([data-else])')) fresh?.remove();
    }

    /* a second click takes the level away again */
    $$('.sk-level input').forEach((r) => r.addEventListener('click', () => {
        const was = r.dataset.was === '1';
        $$('.sk-level input').forEach((o) => { o.dataset.was = ''; });
        if (was) { r.checked = false; r.dispatchEvent(new Event('change', { bubbles: true })); } else r.dataset.was = '1';
    }));
    $$('.sk-level input:checked').forEach((r) => { r.dataset.was = '1'; });

    $('.sk-years button')?.addEventListener('click', () => { const f = $('#f-years'); f.value = Math.min(60, (+f.value || 0) + 1); f.dispatchEvent(new Event('change', { bubbles: true })); });

    $('#sk-move')?.addEventListener('change', (e) => $('.sk-strip > ul').classList.toggle('move', e.target.checked));
})();
