const CACHE_NAME = 'itb-tuban-pwa-v2';
const STATIC_ASSETS = [
  '/',
  '/statistik',
  '/icon-192.png',
  '/icon-512.png',
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(STATIC_ASSETS))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames
          .filter(name => name.startsWith('itb-tuban-pwa-') && name !== CACHE_NAME)
          .map(name => caches.delete(name))
      );
    }).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', event => {
  // 1. Explicitly bypass CDN/external resources to prevent CORS issues
  const isExternal = !event.request.url.startsWith(self.location.origin);
  const isCdn = event.request.url.includes('tailwindcss.com') || 
                event.request.url.includes('cloudflare.com') || 
                event.request.url.includes('jsdelivr.net') || 
                event.request.url.includes('googleapis.com') ||
                event.request.url.includes('gstatic.com') ||
                event.request.url.includes('ckeditor.com');

  if (isExternal || isCdn) return;

  // 2. Only handle same-origin GET requests
  if (event.request.method !== 'GET') return;

  event.respondWith(
    caches.match(event.request)
      .then(cachedResponse => {
        if (cachedResponse) return cachedResponse;
        
        return fetch(event.request)
          .then(response => {
            // Optional: Cache new requests
            if (response && response.status === 200 && response.type === 'basic') {
              const responseToCache = response.clone();
              caches.open(CACHE_NAME).then(cache => {
                cache.put(event.request, responseToCache);
              });
            }
            return response;
          })
          .catch(() => {
            // Offline fallback
            if (event.request.mode === 'navigate') {
              return caches.match('/');
            }
          });
      })
  );
});
