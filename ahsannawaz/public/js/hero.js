/* The page heroes: the wheel of screens (Projects, Services) and the small helpers of the Contact hero. */
(() => {
    const $ = (s, el = document) => [...el.querySelectorAll(s)];
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;

    $('[data-wheel]').forEach((wheel) => {
        const items = $('.hx-scr', wheel), picks = $('[data-to]', wheel), N = items.length;
        const live = wheel.closest('[data-live]');
        let at = 0, over = false;
        const show = (i) => {
            at = (i + N) % N;
            items.forEach((el, n) => {
                let d = (n - at + N) % N;
                if (d > N / 2) d -= N;
                el.dataset.pos = Math.abs(d) > 1 ? 'off' : d;
                el.toggleAttribute('inert', d !== 0);
            });
            picks.forEach((b) => b.setAttribute('aria-pressed', String(+b.dataset.to === at)));
        };
        show(0);
        if (N < 2) return;
        wheel.querySelector('.prev')?.addEventListener('click', () => show(at - 1));
        wheel.querySelector('.next')?.addEventListener('click', () => show(at + 1));
        picks.forEach((b) => b.addEventListener('click', () => show(+b.dataset.to)));
        items.forEach((el, n) => el.addEventListener('click', () => { if (n !== at) show(n); }));
        let x = null;
        wheel.addEventListener('pointerdown', (e) => { x = e.clientX; });
        wheel.addEventListener('pointerup', (e) => { if (x !== null && Math.abs(e.clientX - x) > 45) show(at + (e.clientX < x ? 1 : -1)); x = null; });
        wheel.addEventListener('pointerenter', () => { over = true; });
        wheel.addEventListener('pointerleave', () => { over = false; x = null; });
        if (!still) setInterval(() => { if (!over && !document.hidden && live.classList.contains('live') && !wheel.contains(document.activeElement)) show(at + 1); }, 5200);
    });

    /* Contact: what is chosen or written up here goes into the form below. */
    const form = document.getElementById('ask'), quick = document.getElementById('hx-ask');
    if (form && quick) {
        const go = (field) => {
            form.scrollIntoView({ behavior: still ? 'auto' : 'smooth', block: 'start' });
            setTimeout(() => field?.focus({ preventScroll: true }), still ? 0 : 900);
        };
        const kinds = $('[data-kind]');
        const mark = () => kinds.forEach((b) => b.setAttribute('aria-pressed', String(form.elements.project.value === b.dataset.kind)));
        kinds.forEach((b) => b.addEventListener('click', () => {
            form.elements.project.value = b.dataset.kind;
            form.dispatchEvent(new Event('change'));
            mark();
        }));
        form.addEventListener('change', mark);
        mark();
        quick.addEventListener('submit', (e) => {
            e.preventDefault();
            ['name', 'email', 'message'].forEach((n) => { if (quick.elements[n].value.trim()) form.elements[n].value = quick.elements[n].value; });
            form.dispatchEvent(new Event('input'));
            go(['name', 'email', 'message'].map((n) => form.elements[n]).find((f) => !f.value.trim() || !f.checkValidity()) || form.querySelector('.send'));
        });
        const copy = document.querySelector('[data-mail]');
        copy?.addEventListener('click', async () => {
            const old = copy.getAttribute('aria-label');
            try { await navigator.clipboard.writeText(copy.dataset.mail); copy.classList.add('ok'); copy.setAttribute('aria-label', 'Copied'); } catch { return; }
            setTimeout(() => { copy.classList.remove('ok'); copy.setAttribute('aria-label', old); }, 2000);
        });
    }
})();
