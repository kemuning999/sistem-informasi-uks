// Bersihkan Service Worker dan CacheStorage lama pada origin yang sama (mis. 127.0.0.1:8000 / localhost:8000).
self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => Promise.all(cacheNames.map((name) => caches.delete(name))))
            .then(() => self.registration.unregister())
    );
});
