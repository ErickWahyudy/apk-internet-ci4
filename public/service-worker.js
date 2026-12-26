'use strict';
const CACHE_NAME = 'kassandra-wifi-offline-v1';
const OFFLINE_URL = '/offline.html';
self.addEventListener('install', event => {
    event.waitUntil((async () => {
        const cache = await caches.open(CACHE_NAME);
        await cache.add(new Request(OFFLINE_URL, { cache: 'reload' }));
        await self.skipWaiting();
    })());
});
self.addEventListener('activate', event => {
    event.waitUntil((async () => {
        const keys = await caches.keys();
        await Promise.all(keys.filter(key => key.startsWith('kassandra-wifi-') && key !== CACHE_NAME).map(key => caches.delete(key)));
        await self.clients.claim();
    })());
});
self.addEventListener('fetch', event => {
    const request = event.request;
    if (request.method !== 'GET') return;
    const url = new URL(request.url);
    if (url.origin !== self.location.origin) return;
    if (url.pathname === OFFLINE_URL) {
        event.respondWith((async () => {
            return await caches.match(OFFLINE_URL) || fetch(new Request(request, { cache: 'no-store' }));
        })());
        return;
    }
    if (request.mode === 'navigate') {
        event.respondWith((async () => {
            try {
                return await fetch(new Request(request, { cache: 'no-store' }));
            } catch (error) {
                const offline = await caches.match(OFFLINE_URL);
                if (offline) return offline;
                return new Response('Koneksi internet diperlukan untuk menggunakan Kassandra WiFi.', {
                    status: 503,
                    headers: {
                        'Content-Type': 'text/plain; charset=utf-8',
                        'Cache-Control': 'no-store'
                    }
                });
            }
        })());
    }
});