/* Minimal PWA Service Worker enabling native Chrome Install (zero harmful warning) */
self.addEventListener("install", (event) => {
  self.skipWaiting();
});

self.addEventListener("activate", (event) => {
  event.waitUntil(self.clients.claim());
});

self.addEventListener("fetch", (event) => {
  // Network-first passthrough so live markets & wallet are always fresh
  event.respondWith(fetch(event.request));
});
