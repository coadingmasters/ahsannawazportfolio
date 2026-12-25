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
})();
