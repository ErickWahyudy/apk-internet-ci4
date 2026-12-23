/* Firebase Messaging SW (Compat SDK) */
importScripts('https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging-compat.js');

firebase.initializeApp({
  apiKey: "AIzaSyAH1irm-TrtYfXaNwc-E1Gy__nyYSdW2wA",
  authDomain: "prima-umpo.firebaseapp.com",
  projectId: "prima-umpo",
  messagingSenderId: "215933727502",
  appId: "1:215933727502:web:ae4b98d668862f831bdd5f"
});

const messaging = firebase.messaging();

/**
 * Handler saat pesan diterima dalam keadaan background.
 * Gunakan payload.notification (title, body) + URL dari:
 * - payload.webpush.fcm_options.link (HTTP v1) ATAU
 * - payload.data.url (fallback / legacy / custom)
 */
messaging.onBackgroundMessage(function(payload) {
  const title = payload?.notification?.title || 'Notification';
  const body = payload?.notification?.body || '';
  const icon = '/assets/icon/prima-192.png';
  // Ambil link dari webpush.fcm_options.link (v1) atau fallback ke data.url
  const clickUrl =
    payload?.webpush?.fcm_options?.link ||
    payload?.data?.url ||
    '/';

  const options = {
    body,
    icon,
    badge: icon, // optional badge
    data: { url: clickUrl },
    // actions: [ { action: 'open', title: 'Open' } ], // optional actions
  };

  self.registration.showNotification(title, options);
});

/**
 * Handler klik notifikasi: buka tab/ window ke URL yang dikirim.
 */
self.addEventListener('notificationclick', function(e) {
  e.notification.close();
  const targetUrl = e.notification?.data?.url || '/';
  e.waitUntil(
    (async () => {
      const allClients = await clients.matchAll({ type: 'window', includeUncontrolled: true });
      // Fokuskan tab yang sudah terbuka bila ada yang match
      for (const client of allClients) {
        if (client.url === targetUrl && 'focus' in client) {
          return client.focus();
        }
      }
      // Otherwise buka window baru
      if (clients.openWindow) {
        return clients.openWindow(targetUrl);
      }
    })()
  );
});