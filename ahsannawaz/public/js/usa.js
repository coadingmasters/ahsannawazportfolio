/* The page for US clients: the clocks of the board, the line of "now", and the board follows the mouse a little. */
(() => {
    const board = document.querySelector('[data-board]');
    if (!board) return;
    const show = new Map(), parts = new Map();
    const zone = (z) => {
        if (!show.has(z)) {
            show.set(z, new Intl.DateTimeFormat('en-US', { timeZone: z, hour: 'numeric', minute: '2-digit' }));
            parts.set(z, new Intl.DateTimeFormat('en-US', { timeZone: z, hour: 'numeric', minute: 'numeric', hourCycle: 'h23' }));
        }
        return z;
    };
    const tick = () => {
        const now = new Date();
        document.querySelectorAll('.us-stage time[data-zone]').forEach((el) => { el.textContent = show.get(zone(el.dataset.zone)).format(now); el.dateTime = now.toISOString(); });
        board.querySelectorAll('[data-now]').forEach((el) => {
            const at = Object.fromEntries(parts.get(zone(el.dataset.now)).formatToParts(now).map((p) => [p.type, +p.value]));
            el.style.left = `${(at.hour * 60 + at.minute) / 14.4}%`;
        });
        setTimeout(tick, 60000 - (now % 60000) + 50);
    };
    tick();
    board.classList.add('us-on');

    if (!matchMedia('(hover: hover) and (min-width: 861px)').matches || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const stage = board.parentNode;
    stage.addEventListener('pointermove', (e) => {
        const r = stage.getBoundingClientRect();
        board.style.setProperty('--ry', `${((e.clientX - r.left) / r.width - .5) * 9 - 6}deg`);
        board.style.setProperty('--rx', `${(.5 - (e.clientY - r.top) / r.height) * 7 + 3}deg`);
    });
    stage.addEventListener('pointerleave', () => { board.style.removeProperty('--ry'); board.style.removeProperty('--rx'); });
})();
