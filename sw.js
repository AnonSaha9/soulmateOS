/* SoulmateOS service worker — keeps the shell available offline. */
const CACHE = "soulmateos-v1";

const CORE = [
  "./",
  "./index.html",
  "./gifts.json",
  "./manifest.webmanifest",
  "./icons/icon.svg",
  "./icons/icon-192.png",
  "./icons/icon-512.png",
  "./icons/apple-touch-icon.png",
  "./assets/fonts/dm-sans.woff2",
  "./assets/fonts/dm-mono-400.woff2",
  "./assets/fonts/dm-mono-500.woff2",
  "./assets/fonts/instrument-serif.woff2",
  "./assets/fonts/instrument-serif-italic.woff2"
];

const CACHE_FIRST = [/\/assets\/fonts\//, /\/icons\//];

self.addEventListener("install", event => {
  event.waitUntil(
    caches.open(CACHE).then(cache => cache.addAll(CORE)).then(() => self.skipWaiting())
  );
});

self.addEventListener("activate", event => {
  event.waitUntil(
    caches.keys()
      .then(keys => Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

self.addEventListener("fetch", event => {
  const req = event.request;
  if (req.method !== "GET") return;

  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;

  if (req.mode === "navigate") {
    event.respondWith(
      fetch(req)
        .then(res => {
          const copy = res.clone();
          caches.open(CACHE).then(c => c.put("./index.html", copy)).catch(() => {});
          return res;
        })
        .catch(() => caches.match("./index.html").then(r => r || caches.match("./")))
    );
    return;
  }

  const path = url.pathname;
  const isCore = CORE.some(item => {
    const clean = item.replace(/^\.\//, "");
    return clean && (path.endsWith("/" + clean) || path.endsWith(clean));
  });
  if (!isCore) return;

  const cacheFirst = CACHE_FIRST.some(rx => rx.test(path));

  if (cacheFirst) {
    event.respondWith(
      caches.match(req).then(hit => hit || fetch(req).then(res => {
        const copy = res.clone();
        caches.open(CACHE).then(c => c.put(req, copy)).catch(() => {});
        return res;
      }))
    );
  } else {
    event.respondWith(
      fetch(req)
        .then(res => {
          const copy = res.clone();
          caches.open(CACHE).then(c => c.put(req, copy)).catch(() => {});
          return res;
        })
        .catch(() => caches.match(req))
    );
  }
});
