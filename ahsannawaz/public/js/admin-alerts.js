/* "Phone Alerts" in the settings: signs this phone or computer up for the alerts of the site. */
(() => {
    const box = document.getElementById('alerts');
    if (!box || !box.dataset.key) return;
    const $ = (s) => box.querySelector(s);
    const say = (key) => box.querySelectorAll('[data-say]').forEach((el) => { el.hidden = el.dataset.say !== key; });
    const button = $('[data-turn-on]'), error = $('[data-wrong]');
    const apple = /iPhone|iPad|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const app = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;

    if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) return say(apple && !app ? 'apple' : 'cannot');

    const bytes = (text) => Uint8Array.from(atob((text + '='.repeat((4 - text.length % 4) % 4)).replace(/-/g, '+').replace(/_/g, '/')), (c) => c.charCodeAt(0));
    const key = bytes(box.dataset.key);
    const same = (a, b) => a && a.byteLength === b.byteLength && new Uint8Array(a).every((x, i) => x === b[i]);
    const hash = async (text) => [...new Uint8Array(await crypto.subtle.digest('SHA-256', new TextEncoder().encode(text)))].map((x) => x.toString(16).padStart(2, '0')).join('');
    const worker = () => navigator.serviceWorker.register(box.dataset.worker, { scope: '/admin/', updateViaCache: 'none' });

    const look = async () => {
        if (Notification.permission === 'denied') return say('blocked');
        const reg = await navigator.serviceWorker.getRegistration('/admin/');
        const sub = reg && await reg.pushManager.getSubscription();
        const row = sub && same(sub.options.applicationServerKey, key) && $(`[data-hash="${await hash(sub.endpoint)}"]`);
        if (row) row.classList.add('here');
        if (row) worker();
        say(row ? 'on' : 'off');
    };

    button.addEventListener('click', async () => {
        error.hidden = true; button.disabled = true;
        try {
            if (await Notification.requestPermission() !== 'granted') return look();
            await worker();
            const reg = await navigator.serviceWorker.ready;
            const old = await reg.pushManager.getSubscription();
            if (old && !same(old.options.applicationServerKey, key)) await old.unsubscribe();
            const sub = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: key });
            const { endpoint, keys } = sub.toJSON();
            const answer = await fetch(box.dataset.save, {
                method: 'POST', credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ endpoint, keys }),
            });
            if (!answer.ok) throw new Error((await answer.json().catch(() => ({}))).message || 'Please load the page again and try once more.');
            location.hash = 'alerts'; location.reload();
        } catch (e) {
            error.textContent = `That did not work. ${e.message || ''}`; error.hidden = false;
        } finally { button.disabled = false; }
    });

    look().catch(() => say('off'));
})();
