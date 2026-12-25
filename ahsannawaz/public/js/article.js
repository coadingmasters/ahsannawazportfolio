/* Article: reading line, the marked chapter, copy buttons and coloured code. */
(() => {
    const $ = (s, el = document) => [...el.querySelectorAll(s)];
    const body = document.getElementById('ar-body');
    if (!body) return;

    /* ── How far, and which chapter ── */
    const bar = document.getElementById('ar-bar');
    const links = $('[data-toc]');
    const heads = links.map((a) => document.getElementById(decodeURIComponent(a.hash.slice(1))));
    let due = 0;
    const look = () => {
        due = 0;
        const box = body.getBoundingClientRect();
        bar.style.transform = `scaleX(${Math.min(1, Math.max(0, (innerHeight * .5 - box.top) / box.height))})`;
        const tops = heads.map((h) => (h ? h.getBoundingClientRect().top : Infinity));
        const at = Math.max(0, tops.filter((y) => y < innerHeight * .35).length - 1);
        links.forEach((a, i) => {
            if (a.classList.toggle('on', i === at)) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
        });
    };
    const ask = () => { due = due || requestAnimationFrame(look); };
    addEventListener('scroll', ask, { passive: true });
    addEventListener('resize', ask);
    look();

    // On a phone the list of contents starts closed, so the text comes first.
    if (matchMedia('(max-width: 860px)').matches) $('.ar-toc details').forEach((d) => { d.open = false; });

    /* ── Copy ── */
    const copy = async (text) => {
        try { await navigator.clipboard.writeText(text); return true; } catch {
            const t = Object.assign(document.createElement('textarea'), { value: text });
            t.style.cssText = 'position:fixed;opacity:0';
            document.body.append(t); t.select();
            const ok = document.execCommand('copy'); t.remove();
            return ok;
        }
    };
    const said = document.getElementById('ar-said');
    $('[data-copy]').forEach((b) => b.addEventListener('click', async () => {
        const ok = await copy(b.dataset.copy);
        b.classList.toggle('ok', ok);
        said.textContent = ok ? 'Link copied' : 'Please copy the address from your browser';
        setTimeout(() => { b.classList.remove('ok'); said.textContent = ''; }, 2600);
    }));

    /* ── Code windows ── */
    const RULE = /(\/\/[^\n]*|\/\*[\s\S]*?\*\/|<!--[\s\S]*?-->|(?:^|(?<=[\s;]))(?:#(?!\[)|--\s)[^\n]*)|('(?:\\.|[^'\\\n])*'|"(?:\\.|[^"\\\n])*")|(\$\w+)|\b(use|return|new|function|fn|class|public|protected|private|static|if|else|foreach|for|while|try|catch|throw|extends|implements|namespace|const|let|var|import|export|from|await|async|null|true|false|SELECT|FROM|WHERE|AND|OR|ORDER BY|GROUP BY|LIMIT|INSERT|UPDATE|DELETE|CREATE|INDEX|TABLE|ALTER|ADD|ON|JOIN|EXPLAIN|sudo|cd|php|composer|git|npm|ssh|chmod|ln|cp|mv)\b|\b(\d+(?:\.\d+)?)\b/gm;
    const KIND = ['note', 'text', 'name', 'word', 'digit'];
    $('pre', body).forEach((pre) => {
        const code = pre.querySelector('code') || pre;
        const text = code.textContent.replace(/\s+$/, '');
        const out = document.createDocumentFragment();
        let at = 0;
        for (const m of text.matchAll(RULE)) {
            out.append(text.slice(at, m.index));
            const s = document.createElement('span');
            s.className = `c-${KIND[m.slice(1).findIndex((g) => g !== undefined)]}`;
            s.textContent = m[0];
            out.append(s);
            at = m.index + m[0].length;
        }
        out.append(text.slice(at));
        code.replaceChildren(out);

        const win = document.createElement('div');
        win.className = 'ar-code';
        const top = document.createElement('p');
        top.innerHTML = '<i></i><i></i><i></i><span>Example</span><button type="button">Copy</button>';
        pre.replaceWith(win);
        win.append(top, pre);
        pre.tabIndex = 0;
        const b = top.querySelector('button');
        b.addEventListener('click', async () => { b.textContent = (await copy(text)) ? 'Copied' : 'Select it'; setTimeout(() => { b.textContent = 'Copy'; }, 2200); });
    });
})();
