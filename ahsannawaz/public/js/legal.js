/* Privacy policy and terms: marks the section you read in the list, opens the list on phones, prints. */
(function () {
    const toc = document.querySelector('.lg-toc');
    const links = [...toc.querySelectorAll('ol a')];
    const parts = links.map((a) => document.getElementById(a.hash.slice(1)));
    const open = toc.querySelector('button');

    const show = (on) => { toc.classList.toggle('open', on); open.setAttribute('aria-expanded', on); };
    open.addEventListener('click', () => show(!toc.classList.contains('open')));
    links.forEach((a) => a.addEventListener('click', () => show(false)));

    const print = document.querySelector('.lg-print');
    print.hidden = false;
    print.addEventListener('click', () => window.print());

    let now = -1;
    const mark = () => {
        const line = innerHeight * 0.35;
        const end = scrollY + innerHeight >= document.querySelector('.lg-doc').getBoundingClientRect().bottom + scrollY;
        let at = 0;
        parts.forEach((p, i) => { if (p.getBoundingClientRect().top <= line) at = i; });
        // The last sections are short: near the end the one that was clicked counts.
        const hash = parts.findIndex((p) => '#' + p.id === location.hash);
        if (end && hash > at) at = hash;
        if (at === now) return;
        links[now]?.removeAttribute('aria-current');
        links[now = at].setAttribute('aria-current', 'true');
    };
    let wait = 0;
    addEventListener('scroll', () => { wait ||= requestAnimationFrame(() => { wait = 0; mark(); }); }, { passive: true });
    addEventListener('hashchange', mark);
    mark();
})();
