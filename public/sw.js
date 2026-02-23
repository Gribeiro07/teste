const CACHE_NAME = 'erp-gestao-v1';
const STATIC_ASSETS = [
    '/',
    '/manifest.json',
];

// Install: cache static assets
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_ASSETS))
    );
    self.skipWaiting();
});

// Activate: cleanup old caches
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

// Fetch strategy:
// - API calls: network-first (fallback to cache for offline reads)
// - Static assets: cache-first
// - PDV offline queue: store in IndexedDB
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // API requests: network-first
    if (url.pathname.startsWith('/api/')) {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    // Cache GET responses for offline fallback
                    if (request.method === 'GET' && response.ok) {
                        const clone = response.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(request, clone));
                    }
                    return response;
                })
                .catch(() => caches.match(request))
        );
        return;
    }

    // Static assets: cache-first
    event.respondWith(
        caches.match(request).then((cached) => {
            if (cached) return cached;
            return fetch(request).then((response) => {
                if (response.ok && request.method === 'GET') {
                    const clone = response.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(request, clone));
                }
                return response;
            });
        })
    );
});

// Listen for offline sale sync messages
self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SYNC_OFFLINE_SALES') {
        // Trigger background sync when back online
        self.registration.sync.register('sync-sales');
    }
});

// Background sync for offline sales
self.addEventListener('sync', (event) => {
    if (event.tag === 'sync-sales') {
        event.waitUntil(syncOfflineSales());
    }
});

async function syncOfflineSales() {
    // Read pending sales from IndexedDB and POST to API
    // Implementation depends on the IndexedDB structure
    // This is a placeholder for the offline sync logic
    console.log('[SW] Syncing offline sales...');
}
