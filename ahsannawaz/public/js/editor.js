/* ============================================================
   Minimal rich-text editor for the article body.

   Deliberately dependency-free rather than a CDN drop-in: this site had a
   404 from an external font host once already, and an editor that fails to
   load would leave the admin with no way to write.

   The field stays a real <textarea> underneath, so the form submits and
   validates exactly as before and the page still works without JS. Output
   is sanitised server-side by App\Support\PostHtml regardless of what the
   browser puts in here.
============================================================ */
(function () {
    const area = document.getElementById('body');
    if (!area) return;

    const wrap = document.createElement('div');
    wrap.className = 'rte';

    const bar = document.createElement('div');
    bar.className = 'rte-bar';

    const canvas = document.createElement('div');
    canvas.className = 'rte-canvas input';
    canvas.contentEditable = 'true';
    canvas.spellcheck = true;
    canvas.setAttribute('role', 'textbox');
    canvas.setAttribute('aria-multiline', 'true');
    canvas.setAttribute('aria-label', area.getAttribute('aria-label') || 'Article body');
    canvas.innerHTML = area.value.trim() || '<p><br></p>';

    const icon = (n) => document.querySelector(`#editor-icons`)?.content.querySelector(`[data-n="${n}"]`)?.innerHTML ?? n;

    // Groups of [label, title, action, state the browser can tell us].
    const TOOLS = [
        [['<b>B</b>', 'Bold (Ctrl+B)', () => cmd('bold'), 'bold'], ['<i>I</i>', 'Italic (Ctrl+I)', () => cmd('italic'), 'italic'], ['<u>U</u>', 'Underline (Ctrl+U)', () => cmd('underline'), 'underline'], ['<s>S</s>', 'Strike', () => cmd('strikeThrough'), 'strikeThrough']],
        [[icon('chain'), 'Link (Ctrl+K)', link]],
        [[icon('quote'), 'Quote', () => block('blockquote')], [icon('list'), 'Bullet list', () => cmd('insertUnorderedList'), 'insertUnorderedList'], [icon('nums'), 'Numbered list', () => cmd('insertOrderedList'), 'insertOrderedList'], [icon('code'), 'Code block', () => block('pre')]],
        [[icon('pic'), 'Picture', () => picker.click()]],
        [['H2', 'Heading', () => block('h2')], ['H3', 'Sub-heading', () => block('h3')], ['Paragraph', 'Normal text', () => block('p')]],
        [['Clear', 'Strip formatting from the selection', () => { cmd('removeFormat'); cmd('unlink'); }]],
        [[icon('big'), 'Large editor', () => { wrap.classList.toggle('full'); document.body.classList.toggle('rte-open', wrap.classList.contains('full')); }]],
    ];
    const marks = [];

    const picker = Object.assign(document.createElement('input'), { type: 'file', accept: 'image/jpeg,image/png,image/webp', hidden: true });
    picker.addEventListener('change', async () => {
        const file = picker.files[0];
        picker.value = '';
        if (file) upload(file);
    });
    async function upload(file) {
        if (file.size > 4 * 1048576) return Modal.error('Please use a picture up to 4 MB.');
        const form = new FormData();
        form.append('picture', file);
        wrap.classList.add('busy');
        try {
            const r = await fetch(area.dataset.upload, { method: 'POST', body: form, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
            if (!r.ok) throw 0;
            const alt = prompt('Describe the picture in a few words (for Google and for people who cannot see it):', file.name.replace(/\.\w+$/, '').replace(/[-_]+/g, ' ')) || '';
            const img = Object.assign(document.createElement('img'), { src: (await r.json()).url, alt });
            const under = (prompt('Small text under the picture (leave it empty for none):', '') || '').trim();
            const cap = document.createElement('em');
            cap.textContent = under;
            // A picture in the middle of a heading would become a chapter without a name: it goes below.
            back();
            const at = getSelection().anchorNode, head = (at?.nodeType === 1 ? at : at?.parentElement)?.closest('h2, h3, h4');
            if (head && canvas.contains(head)) {
                const p = document.createElement('p');
                p.innerHTML = '<br>';
                head.after(p);
                place = document.createRange();
                place.selectNodeContents(p);
            }
            insert(img.outerHTML + (under ? '<p>' + cap.outerHTML + '</p>' : '') + '<p><br></p>');
        } catch { Modal.error('The picture could not be uploaded. JPG, PNG and WebP work.'); }
        wrap.classList.remove('busy');
    }

    // The caret is kept, so a click outside the text does not lose the place.
    let place = null;
    document.addEventListener('selectionchange', () => {
        const sel = getSelection();
        if (!sel.rangeCount || !canvas.contains(sel.anchorNode)) return;
        place = sel.getRangeAt(0).cloneRange();
        marks.forEach(([b, name]) => { try { b.classList.toggle('on', document.queryCommandState(name)); } catch { /* not known here */ } });
    });
    function back() {
        canvas.focus();
        const sel = getSelection();
        if (place) { sel.removeAllRanges(); sel.addRange(place); }
        else { sel.selectAllChildren(canvas); sel.collapseToEnd(); }
    }
    function insert(html) {
        back();
        document.execCommand('insertHTML', false, html);
        sync();
    }
    function cmd(name, value) {
        canvas.focus();
        document.execCommand(name, false, value ?? null);
        sync();
    }
    function block(tag) { cmd('formatBlock', '<' + tag + '>'); }

    function link() {
        const sel = window.getSelection();
        if (!sel || sel.isCollapsed) return Modal.error('Select the words you want to link first.');
        const url = prompt('Link to:', 'https://');
        if (url && url.trim() !== 'https://') cmd('createLink', url.trim());
    }
    // Used by the picker of internal links: links the selected words, or adds the title as a link.
    window.Editor = {
        canvas,
        insert,
        link(url, title) {
            back();
            if (!getSelection().isCollapsed) return cmd('createLink', url);
            const a = Object.assign(document.createElement('a'), { textContent: title });
            a.setAttribute('href', url);
            insert(a.outerHTML + '&nbsp;');
        },
    };

    TOOLS.forEach((group) => {
        const box = document.createElement('span');
        box.className = 'rte-group';
        group.forEach(([label, title, fn, state]) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'rte-btn';
            b.innerHTML = label;
            b.title = title;
            b.setAttribute('aria-label', title);
            b.addEventListener('mousedown', (e) => e.preventDefault());   // keep the selection
            b.addEventListener('click', fn);
            if (state) marks.push([b, state]);
            box.appendChild(b);
        });
        bar.appendChild(box);
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { wrap.classList.remove('full'); document.body.classList.remove('rte-open'); } });
    canvas.addEventListener('drop', (e) => { const f = e.dataTransfer?.files[0]; if (f?.type.startsWith('image/')) { e.preventDefault(); upload(f); } });

    const count = document.createElement('span');
    count.className = 'rte-count';

    // The textarea is the thing that submits; the canvas just edits it.
    function sync() {
        area.value = canvas.innerHTML.trim();
        const words = canvas.textContent.trim().split(/\s+/).filter(Boolean).length;
        count.textContent = words + (words === 1 ? ' word' : ' words')
            + ' • ' + Math.max(1, Math.round(words / 200)) + ' min read';
        document.dispatchEvent(new Event('editor:change'));
    }

    canvas.addEventListener('input', sync);
    canvas.addEventListener('blur', sync);

    // Paste as plain text: pasting from Word or a browser drags in a mountain
    // of markup the sanitiser would only strip again.
    canvas.addEventListener('paste', (e) => {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text/plain');
        document.execCommand('insertText', false, text);
    });

    document.execCommand('defaultParagraphSeparator', false, 'p');
    canvas.addEventListener('keydown', (e) => {
        // Enter at the end of a heading or quote goes on with normal text.
        if (e.key === 'Enter' && !e.shiftKey) {
            const sel = getSelection(), node = sel.anchorNode, head = (node?.nodeType === 1 ? node : node?.parentElement)?.closest('h2, h3, blockquote');
            if (head && canvas.contains(head) && sel.isCollapsed) {
                const rest = document.createRange();
                rest.selectNodeContents(head);
                rest.setStart(sel.anchorNode, sel.anchorOffset);
                if (!rest.toString().trim()) {
                    e.preventDefault();
                    const p = document.createElement('p');
                    p.innerHTML = '<br>';
                    head.after(p);
                    sel.collapse(p, 0);
                    sync();
                }
            }
        }
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); e.stopPropagation(); link(); }
    });

    // Keep the textarea current if the form is submitted by any route.
    area.form?.addEventListener('submit', sync);

    area.classList.add('rte-source');
    area.setAttribute('aria-hidden', 'true');
    area.tabIndex = -1;
    area.parentNode.insertBefore(wrap, area);
    wrap.appendChild(bar);
    wrap.appendChild(canvas);
    wrap.appendChild(count);
    wrap.appendChild(picker);
    wrap.appendChild(area);
    sync();
})();
