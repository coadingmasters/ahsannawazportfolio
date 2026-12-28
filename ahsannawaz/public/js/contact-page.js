/* Contact page: the three steps above the form and sending.
   Reveals and parallax come from premium.js. */
(() => {
    const $ = (s, el = document) => [...el.querySelectorAll(s)];

    const form = document.getElementById('ask');
    if (!form) return;

    // The message box grows with the text, and the ribbon and the balls below it move along.
    const note = form.querySelector('textarea'), desk = document.getElementById('contact');
    if (note && desk && 'ResizeObserver' in window) {
        new ResizeObserver(() => desk.style.setProperty('--more', `${Math.max(0, note.offsetHeight - parseFloat(getComputedStyle(note).minHeight))}px`)).observe(note);
    }

    /* ── Steps: a ring runs out from a step when its part is filled in ── */
    const steps = $('.st', form);
    const text = ['name', 'email', 'message'].map((n) => form.elements[n]);
    let touched = false;
    const sync = () => {
        const filled = text.every((f) => f.value.trim() !== '' && f.checkValidity());
        steps[0].classList.toggle('ok', touched);
        steps[1].classList.toggle('ok', filled);
        steps[2].classList.toggle('ok', filled);
    };
    form.addEventListener('input', () => { touched = true; sync(); });
    form.addEventListener('change', () => { touched = true; sync(); });

    const time = form.elements.timeline;
    time.addEventListener('change', () => time.classList.toggle('has', time.value !== ''));

    /* ── Sending: the plane leaves, and a second click sends nothing ── */
    const btn = form.querySelector('.send');
    const label = btn.querySelector('.send-t');
    form.addEventListener('submit', (e) => {
        if (btn.classList.contains('busy')) { e.preventDefault(); return; }
        btn.classList.add('busy');
        label.textContent = 'Sending…';
    });
    // Coming back with the browser's Back button must not leave it stuck.
    addEventListener('pageshow', () => {
        btn.classList.remove('busy');
        label.textContent = 'Send Message';
    });
})();
