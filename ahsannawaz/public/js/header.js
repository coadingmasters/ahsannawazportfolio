/* The site header: a little lower after scrolling, and the reading line under it. */
(() => {
    const bar = document.getElementById('siteHeader');
    const line = document.getElementById('readLine');
    const root = document.documentElement;
    let busy = false;
    const paint = () => {
        busy = false;
        bar.classList.toggle('stuck', scrollY > 60);
        line.style.transform = `scaleX(${Math.min(1, scrollY / Math.max(1, root.scrollHeight - innerHeight))})`;
    };
    const ask = () => { if (!busy) { busy = true; requestAnimationFrame(paint); } };
    addEventListener('scroll', ask, { passive: true });
    addEventListener('resize', ask);
    paint();

    /* The list under "Packages": opens with the mouse, the keyboard, and the first tap on a big tablet. */
    const has = document.getElementById('hdMore');
    if (has) {
        const list = has.querySelector('.hd-sub');
        const top = has.querySelector('a');
        let wait;
        const open = (yes, ms = 0) => { clearTimeout(wait); wait = setTimeout(() => { list.hidden = false; void list.offsetWidth; has.classList.toggle('open', yes); }, ms); };
        has.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') open(true, 70); });
        has.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse') open(false, 180); });
        has.addEventListener('focusin', () => { if (has.querySelector(':focus-visible')) open(true); });
        has.addEventListener('focusout', (e) => { if (!has.contains(e.relatedTarget)) open(false); });
        has.addEventListener('keydown', (e) => { if (e.key === 'Escape') { top.focus(); open(false); } });
        let touch = false;
        top.addEventListener('pointerdown', (e) => { touch = e.pointerType !== 'mouse'; });
        top.addEventListener('click', (e) => { if (touch && !has.classList.contains('open')) { e.preventDefault(); open(true); } });
        document.addEventListener('pointerdown', (e) => { if (!has.contains(e.target)) open(false); });
    }

    /* On a computer the WhatsApp links open the chat page of this site first.
       On a phone they open WhatsApp at once. */
    const phone = /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent) || (/Mac/.test(navigator.platform) && navigator.maxTouchPoints > 1);
    root.classList.toggle('pc', !phone);
    if (!phone) document.querySelectorAll('a[data-talk]').forEach((a) => { a.href = a.dataset.talk; a.removeAttribute('target'); });
})();
