// In your service-worker.js
const CACHE_NAME = 'v1';
const urlsToCache = [
  '/',
  '/css/app.css',
  '/js/app_OWww/NB4.js',
  '/js/bootstrap.bundle.min.js',
  '/js/pay.js',
  // Add other critical resources
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});