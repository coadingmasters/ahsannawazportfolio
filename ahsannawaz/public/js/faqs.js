/* The questions of every page: one open at a time. */
(() => {
    const rows = [...document.querySelectorAll('.fx-qa')];
    rows.forEach((row) => row.querySelector('button').addEventListener('click', () => {
        const open = !row.classList.contains('open');
        rows.forEach((r) => {
            const on = r === row && open;
            r.classList.toggle('open', on);
            r.querySelector('button').setAttribute('aria-expanded', String(on));
        });
    }));
})();
