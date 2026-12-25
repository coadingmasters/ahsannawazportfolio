/* The chat page: what is written in the message goes into both buttons.
   Everything stays in the browser. */
(() => {
    const page = document.querySelector('[data-chat]');
    const text = document.getElementById('wt-text');
    const help = page.querySelector('[data-help]');
    const adds = [...page.querySelectorAll('[data-say]')];
    const pc = document.documentElement.classList.contains('pc');
    const to = { app: pc ? 'whatsapp://send?phone=' : 'https://wa.me/', web: 'https://web.whatsapp.com/send?phone=' };

    const update = () => {
        const say = encodeURIComponent(text.value.trim());
        page.querySelectorAll('[data-open]').forEach((a) => {
            const app = a.dataset.open === 'app';
            a.href = to[a.dataset.open] + page.dataset.chat + (app && !pc ? '?' : '&') + 'text=' + say;
        });
        adds.forEach((b) => b.setAttribute('aria-pressed', text.value.includes(b.dataset.say)));
        text.style.height = 'auto';
        text.style.height = `${text.scrollHeight}px`;
    };
    text.addEventListener('input', update);
    addEventListener('resize', update);
    document.fonts?.ready.then(update);

    adds.forEach((b) => b.addEventListener('click', () => {
        const has = text.value.includes(b.dataset.say);
        text.value = (has ? text.value.replace(b.dataset.say, '') : `${text.value.trim()} ${b.dataset.say}`).replace(/ {2,}/g, ' ').trim();
        update();
    }));

    page.querySelector('[data-copy]').addEventListener('click', async (e) => {
        const b = e.currentTarget, word = b.querySelector('span');
        try { await navigator.clipboard.writeText(b.dataset.copy); word.textContent = 'Copied'; } catch { word.textContent = 'Not copied'; }
        setTimeout(() => { word.textContent = 'Copy'; }, 2200);
    });

    // WhatsApp Web is for computers. The app opens from a computer only when it is installed.
    if (!pc) page.querySelector('.cta [data-open="web"]').hidden = true;
    else page.querySelectorAll('[data-open="app"]').forEach((a) => a.addEventListener('click', () => setTimeout(() => {
        help.replaceChildren('WhatsApp did not open? ', Object.assign(page.querySelector('.cta [data-open="web"]').cloneNode(), { className: '', textContent: 'Use WhatsApp Web' }), ' instead.');
        help.classList.add('now');
        update();
    }, 1200)));
    update();
})();
