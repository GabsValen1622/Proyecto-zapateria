/* ============================================================
   Piso Firme · Service Worker
   ============================================================ */
'use strict';

const CACHE = 'piso-firme-v2';

const SHELL = [
    './',
    './index.html',
    './css/estilos.css',
    './js/app.js',
    './manifest.webmanifest',
    './img/logo-completo.png',
    './img/logo-marca.png',
    './iconos/icon-192.png',
    './iconos/icon-512.png',
    './iconos/maskable-512.png',
    './iconos/apple-touch-icon.png',
    './iconos/favicon-32.png'
];

self.addEventListener('install', (evento) => {
    evento.waitUntil(
        caches.open(CACHE)
            .then((cache) => cache.addAll(SHELL))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (evento) => {
    evento.waitUntil(
        caches.keys()
            .then((claves) => Promise.all(
                claves.filter((clave) => clave !== CACHE).map((clave) => caches.delete(clave))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (evento) => {
    const peticion = evento.request;

    if (peticion.method !== 'GET') return;

    const url = new URL(peticion.url);

    // Solo mismo origen y nunca la API (los datos deben ser frescos).
    if (url.origin !== self.location.origin) return;
    if (url.pathname.endsWith('/api.php')) return;

    // Navegación: red primero, respaldo en caché.
    if (peticion.mode === 'navigate') {
        evento.respondWith(
            fetch(peticion)
                .then((respuesta) => {
                    if (respuesta.ok) {
                        const copia = respuesta.clone();
                        caches.open(CACHE).then((cache) => cache.put('./index.html', copia));
                    }
                    return respuesta;
                })
                .catch(() => caches.match('./index.html'))
        );
        return;
    }

    // Recursos estáticos: caché primero con actualización en segundo plano.
    evento.respondWith(
        caches.match(peticion).then((enCache) => {
            const desdeRed = fetch(peticion)
                .then((respuesta) => {
                    if (respuesta.ok) {
                        const copia = respuesta.clone();
                        caches.open(CACHE).then((cache) => cache.put(peticion, copia));
                    }
                    return respuesta;
                })
                .catch(() => enCache);

            return enCache || desdeRed;
        })
    );
});
