/* The Newsletter page: buttons of the form, the chosen article, and the sending step by step. */
(() => {
    const $ = (s, root = document) => root.querySelector(s);
    const $$ = (s, root = document) => [...root.querySelectorAll(s)];
    const token = $('meta[name="csrf-token"]').content;

    /* one form, several buttons */
    const form = $('#write'), date = $('#f-send_at');
    let sure = false;
    form.addEventListener('submit', (e) => {
        const button = e.submitter, go = button?.dataset.go ?? 'draft';
        form.elements.go.value = go;
        if (go === 'plan' && !date.value) { e.preventDefault(); Modal.error('Please choose a day and a time first.'); return; }
        if (go === 'send' && !sure) {
            e.preventDefault();
            e.stopImmediatePropagation();
            const n = +form.dataset.people;
            Modal.confirm(`Send “${$('#f-subject').value.trim()}” to <b>${n} ${n === 1 ? 'person' : 'people'}</b> now? An email cannot be taken back.`, () => { sure = true; form.requestSubmit(button); }, 'Yes, send it');
        }
    }, true);

    /* stop asks with its own words */
    $$('form[data-ask]').forEach((el) => el.addEventListener('submit', (e) => {
        e.preventDefault();
        Modal.confirm(el.dataset.ask, () => el.submit(), el.dataset.yes);
    }));

    /* the picture of the chosen article */
    const post = $('#f-post_id'), pic = $('#nw-pic');
    post?.addEventListener('change', () => { const src = post.selectedOptions[0].dataset.pic; pic.hidden = !src; if (src) pic.src = src; });

    /* article card and name go to the place of the caret */
    $$('[data-put]').forEach((b) => {
        b.addEventListener('mousedown', (e) => e.preventDefault());
        b.addEventListener('click', () => {
            const text = b.dataset.put;
            if (text === '[article]') {
                if (Editor.canvas.textContent.includes(text)) return Modal.error('The article card is in the text already.');
                if (post && !post.value && post.options.length > 1) { post.selectedIndex = 1; post.dispatchEvent(new Event('change', { bubbles: true })); }
                Editor.insert('<p>[article]</p><p><br></p>');
            } else Editor.insert(text);
        });
    });

    /* menus close with a click next to them */
    document.addEventListener('click', (e) => $$('.nw-menu[open]').forEach((m) => { if (!m.contains(e.target)) m.open = false; }));

    /* sending: while this page is open it asks for the next few emails */
    const busy = $('[data-work]');
    if (!busy) return;
    const all = +busy.dataset.all, bar = $('.ash-bar', busy), done = $('#nw-done'), say = $('#nw-say');
    let left = null, same = 0;
    const step = async () => {
        let wait = 1500;
        try {
            const r = await fetch(busy.dataset.work, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json' } });
            if (!r.ok) throw 0;
            const now = await r.json();
            if (now.left === 0) { location.href = location.pathname + '#campaigns'; location.reload(); return; }
            same = now.left === left ? same + 1 : 0;
            left = now.left;
            done.textContent = Math.max(+done.textContent, all - left);
            bar.style.setProperty('--w', (all - left) / all * 100 + '%');
            if (now.paused) { say.textContent = 'The mail server is busy, the next try is in some minutes.'; wait = 60000; }
            else if (same > 2) { say.textContent = 'The limit for this hour is reached. It goes on by itself.'; wait = 60000; }
        } catch { wait = 20000; }
        setTimeout(step, wait);
    };
    setTimeout(step, 700);
})();
