/* The free consultation of every main page: the next free times in the visitor's own time zone,
   and a clock that shows the real time. */
(() => {
    'use strict';
    const box = document.querySelector('.fc');
    if (!box) return;
    const pick = box.querySelector('.fc-pick'), clock = box.querySelector('[data-clock]');
    const day = new Intl.DateTimeFormat('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
    const time = new Intl.DateTimeFormat('en-US', { hour: 'numeric', minute: '2-digit' });
    const now = Date.now(), name = (ms) => ms.toDateString();
    const today = name(new Date(now)), next = name(new Date(now + 864e5));

    let times = [];
    try { times = JSON.parse(pick.dataset.times).filter((t) => t * 1000 > now + 3e5).slice(0, 3); } catch (e) { /* the button still works */ }
    times.forEach((t, i) => {
        const at = new Date(t * 1000), a = document.createElement('a'), d = document.createElement('small'), b = document.createElement('b');
        a.href = `${pick.dataset.book}#t${t}`;
        a.style.setProperty('--n', i);
        d.textContent = name(at) === today ? 'Today' : name(at) === next ? 'Tomorrow' : day.format(at);
        b.textContent = time.format(at);
        a.append(d, ' ', b);
        pick.querySelector('.fc-times').append(a);
    });
    if (times.length) {
        const line = pick.querySelector('.fc-next');
        line.querySelector('small').textContent = 'in your time zone';
        line.hidden = false;
    }

    const hands = () => {
        const d = new Date(), m = d.getMinutes();
        clock.querySelector('.h').style.setProperty('--d', (d.getHours() % 12) * 30 + m / 2);
        clock.querySelector('.m').style.setProperty('--d', m * 6);
        clock.querySelector('.s').style.setProperty('--d', d.getSeconds() * 6);
    };
    hands();
    // Nothing moves while the section is out of sight.
    let beat = 0;
    new IntersectionObserver(([e]) => {
        box.classList.toggle('on', e.isIntersecting);
        clearInterval(beat);
        if (e.isIntersecting) { hands(); beat = setInterval(hands, 1000); }
    }).observe(box);
    new IntersectionObserver(([e]) => document.body.classList.toggle('at-call', e.isIntersecting), { rootMargin: '0px 0px -40px' }).observe(pick);
})();
