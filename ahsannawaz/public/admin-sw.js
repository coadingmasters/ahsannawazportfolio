/* Runs in the background of the owner's phone and shows the alerts of this site.
   It handles nothing else: no page is stored, no request is touched. */
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil(self.clients.claim()));

self.addEventListener('push', (e) => {
    let d = {};
    try { d = e.data.json(); } catch { /* an empty alert still says that something is new */ }
    e.waitUntil(self.registration.showNotification(d.title || 'Something new on your website', {
        body: d.text || 'Open your admin area to see it.',
        icon: '/images/brand/icon-192.png',
        badge: '/images/brand/badge-96.png',
        tag: d.tag || 'site',
        vibrate: [180, 80, 180],
        requireInteraction: true,
        data: { url: d.url },
    }));
});

self.addEventListener('notificationclick', (e) => {
    e.notification.close();
    // Only pages of the own admin area
    const url = new URL(String(e.notification.data?.url || '/admin/dashboard'), self.location.origin);
    const to = url.origin === self.location.origin && url.pathname.startsWith('/admin/') ? url.href : `${self.location.origin}/admin/dashboard`;
    e.waitUntil(self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((list) => {
        const open = list.find((c) => new URL(c.url).pathname.startsWith('/admin/') && 'navigate' in c);
        return open ? open.focus().then((c) => c.navigate(to)).catch(() => self.clients.openWindow(to)) : self.clients.openWindow(to);
    }));
});
