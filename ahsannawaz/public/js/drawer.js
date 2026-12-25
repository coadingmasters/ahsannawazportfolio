/* Side menu: opens from the left, follows the finger when it is swiped shut,
   and keeps the keyboard inside while it is open. */
(function () {
    const box = document.getElementById('drawer');
    const panel = document.getElementById('drawerPanel');
    const burger = document.querySelector('[data-drawer-open]');
    if (!box || !burger) return;
    const list = panel.querySelector('.dw-scroll');
    let open = false;

    // Lay the menu out and decode its pictures while the page is idle, so the
    // first tap only has to slide it in.
    const ready = () => {
        if (!box.hidden) return;
        box.inert = true;
        box.hidden = false;
        box.querySelectorAll('img').forEach((i) => { i.loading = 'eager'; i.decode().catch(() => {}); });
    };
    const small = matchMedia('(max-width: 860px)');
    const soon = () => { if (small.matches) (window.requestIdleCallback || setTimeout)(ready, { timeout: 2500 }); };
    if (document.readyState === 'complete') soon(); else addEventListener('load', soon);
    small.addEventListener('change', soon);

    const set = (on) => {
        if (on === open) return;
        open = on;
        if (on) { ready(); box.offsetWidth; }
        box.inert = !on;
        box.classList.toggle('open', on);
        burger.setAttribute('aria-expanded', on);
        document.dispatchEvent(new CustomEvent('drawer', { detail: on }));
        // Focus moves after the first frame, so it never delays the slide.
        requestAnimationFrame(() => (open ? box.querySelector('.dw-x') : burger).focus({ preventScroll: true }));
    };

    burger.addEventListener('click', () => set(!open));
    box.addEventListener('click', (e) => { if (e.target.closest('[data-drawer-close], a')) set(false); });
    addEventListener('resize', () => { if (innerWidth > 860) set(false); });
    addEventListener('pageshow', (e) => { if (e.persisted) set(false); });
    document.addEventListener('keydown', (e) => {
        if (!open) return;
        if (e.key === 'Escape') set(false);
        if (e.key !== 'Tab') return;
        const all = [...box.querySelectorAll('a, button')];
        const edge = e.shiftKey ? all[0] : all[all.length - 1];
        if (document.activeElement === edge) { e.preventDefault(); (e.shiftKey ? all[all.length - 1] : all[0]).focus(); }
    });

    // The menu covers the whole screen, so the page behind stays put as long as
    // no movement gets past it. Locking the page itself would cost a new layout.
    const hold = (e) => {
        const inside = e.target.closest('.dw-scroll') && list.scrollHeight > list.clientHeight + 1;
        if (e.cancelable && (!inside || side)) e.preventDefault();
    };
    box.addEventListener('wheel', hold, { passive: false });
    let x0 = 0, y0 = 0, dx = 0, t0 = 0, side = null;
    box.addEventListener('touchstart', (e) => { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; dx = 0; side = null; t0 = e.timeStamp; }, { passive: true });
    box.addEventListener('touchmove', (e) => {
        dx = e.touches[0].clientX - x0;
        if (side === null && Math.hypot(dx, e.touches[0].clientY - y0) > 8) side = Math.abs(dx) > Math.abs(e.touches[0].clientY - y0);
        hold(e);
        if (!side) return;
        box.classList.add('dragging');
        panel.style.setProperty('--drag', `${Math.min(0, dx)}px`);
    }, { passive: false });
    const drop = (e) => {
        if (!side) return;
        side = null;
        box.classList.remove('dragging');
        if (dx < -panel.offsetWidth * 0.3 || dx / (e.timeStamp - t0) < -0.45) set(false);
        panel.style.removeProperty('--drag');
    };
    box.addEventListener('touchend', drop);
    box.addEventListener('touchcancel', drop);
})();
