/* Counts this visit for the owner of the site. No cookie, and nothing that
   tells who you are. See the privacy page. */
(() => {
    if (navigator.globalPrivacyControl || navigator.webdriver || !navigator.sendBeacon) return;

    const send = (still) => {
        const data = new FormData();
        data.append('path', location.pathname);
        if (still) data.append('still', '1');
        else {
            data.append('from', document.referrer);
            data.append('zone', Intl.DateTimeFormat().resolvedOptions().timeZone || '');
            data.append('load', Math.round(performance.getEntriesByType('navigation')[0]?.loadEventEnd || 0));
        }
        navigator.sendBeacon('/hit', data);
    };
    const first = () => setTimeout(() => send(false), 400);

    if (document.readyState === 'complete') first();
    else addEventListener('load', first);
    addEventListener('pageshow', (e) => { if (e.persisted) send(false); });
    setInterval(() => { if (!document.hidden) send(true); }, 60000);
})();
