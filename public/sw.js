const CACHE_VERSION = 'yudindo-pwa-v1';
const PRECACHE_URLS = [
    '/manifest.webmanifest',
    '/images/favicon.png',
    '/images/icons/icon-192.png',
    '/images/icons/icon-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches
            .open(CACHE_VERSION)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter((key) => key !== CACHE_VERSION)
                        .map((key) => caches.delete(key)),
                ),
            )
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) {
        return;
    }

    // Never cache API, checkout, payment, auth, or dashboard responses.
    if (
        url.pathname.startsWith('/api/')
        || url.pathname.startsWith('/dashboard')
        || url.pathname.startsWith('/checkout')
        || url.pathname.startsWith('/pembayaran')
        || url.pathname.startsWith('/midtrans')
    ) {
        return;
    }

    // Static assets (build assets & images): stale-while-revalidate for fast repeat loads.
    if (url.pathname.startsWith('/build/assets/') || url.pathname.startsWith('/images/')) {
        event.respondWith(
            caches.open(CACHE_VERSION).then(async (cache) => {
                const cached = await cache.match(request);
                const networkPromise = fetch(request)
                    .then((response) => {
                        if (response && response.ok) {
                            cache.put(request, response.clone());
                        }
                        return response;
                    })
                    .catch(() => cached);

                return cached || networkPromise;
            }),
        );
    }
});
