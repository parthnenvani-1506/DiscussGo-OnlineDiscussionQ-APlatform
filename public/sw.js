/**
 * DiscussHub - Progressive Web App Service Worker
 * Safe Shell & Static Asset Caching with Zero Sensitive Data Retention
 */

const CACHE_NAME = 'discusshub-pwa-v1.0.0';

const getBaseScope = () => {
    try {
        return new URL(self.registration.scope).pathname.replace(/\/$/, '');
    } catch (e) {
        return '';
    }
};

self.addEventListener('install', (event) => {
    const base = getBaseScope();
    const staticAssets = [
        `${base}/manifest.webmanifest`,
        `${base}/favicon.png`,
        `${base}/logo.png`,
        `${base}/images/icons/favicon-32x32.png`,
        `${base}/images/icons/icon-192.png`,
        `${base}/images/icons/icon-512.png`,
        `${base}/images/icons/apple-touch-icon.png`,
    ];

    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(staticAssets))
            .catch(() => {})
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            );
        }).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;

    const url = new URL(event.request.url);
    const base = getBaseScope();

    // Static CSS & JS: Network-First with Cache Fallback
    if (url.pathname.startsWith(`${base}/css/`) || url.pathname.startsWith(`${base}/js/`)) {
        event.respondWith(
            fetch(event.request).then((networkResponse) => {
                if (networkResponse && networkResponse.status === 200) {
                    const clone = networkResponse.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(event.request, clone));
                }
                return networkResponse;
            }).catch(() => caches.match(event.request))
        );
        return;
    }

    // Brand Icons & Fonts: Cache-First
    if (
        url.pathname.startsWith(`${base}/images/icons/`) ||
        url.pathname === `${base}/favicon.png` ||
        url.pathname === `${base}/logo.png` ||
        url.hostname.includes('fonts.gstatic.com') ||
        url.hostname.includes('fonts.googleapis.com')
    ) {
        event.respondWith(
            caches.match(event.request).then((cachedResponse) => {
                if (cachedResponse) return cachedResponse;
                return fetch(event.request).then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        const clone = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(event.request, clone));
                    }
                    return networkResponse;
                });
            })
        );
        return;
    }

    // Dynamic HTML routes: Network pass-through with safe offline fallback
    if (event.request.headers.get('accept')?.includes('text/html')) {
        event.respondWith(
            fetch(event.request).catch(() => {
                return new Response(
                    `<!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Offline • DiscussHub</title>
                    </head>
                    <body style="margin:0;display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f8fafc;color:#0f172a;font-family:Inter,-apple-system,sans-serif;text-align:center;padding:24px;">
                        <div style="max-width:400px;padding:32px;background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 12px 30px rgba(15,23,42,0.08);">
                            <img src="${base}/images/icons/icon-192.png" alt="DiscussHub" style="width:56px;height:56px;margin-bottom:14px;">
                            <h2 style="font-size:18px;margin:0 0 8px 0;">You are offline</h2>
                            <p style="font-size:13.5px;color:#64748b;margin:0 0 20px 0;line-height:1.5;">Please check your internet connection and try again.</p>
                            <button onclick="window.location.reload()" style="background:#2563eb;color:#ffffff;border:none;border-radius:9999px;padding:10px 22px;font-weight:600;font-size:13px;cursor:pointer;">Retry Connection</button>
                        </div>
                    </body>
                    </html>`,
                    { status: 503, headers: { 'Content-Type': 'text/html; charset=utf-8' } }
                );
            })
        );
    }
});
