/* Meetings: the list of days off. The real value stays in a hidden field. */
(() => {
    const box = document.querySelector('[data-off]');
    if (!box) return;
    const [day, add, list, field] = [box.querySelector('[type=date]'), box.querySelector('button'), box.querySelector('ul'), box.querySelector('[type=hidden]')];
    let off = field.value.split(',').filter(Boolean);
    const show = () => {
        off = [...new Set(off)].sort();
        field.value = off.join(',');
        list.replaceChildren(...off.map((d) => {
            const li = document.createElement('li'), x = document.createElement('button');
            li.textContent = new Date(`${d}T12:00:00`).toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
            x.type = 'button'; x.textContent = '×'; x.setAttribute('aria-label', `Remove ${li.textContent}`);
            x.addEventListener('click', () => { off = off.filter((o) => o !== d); show(); });
            li.append(x);
            return li;
        }));
    };
    const put = () => { if (day.value) { off.push(day.value); day.value = ''; show(); } };
    add.addEventListener('click', put);
    // A day that was chosen but not added yet counts as well.
    box.closest('form').addEventListener('submit', put);
    show();
})();
