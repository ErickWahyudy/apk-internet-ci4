<script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging-compat.js"></script>

<script>
(function() {
    window.addEventListener('load', () => {
        initFCM().catch(() => {});
    });

    async function waitForFirebase(timeoutMs = 8000) {
        const start = Date.now();
        while (typeof window.firebase === 'undefined') {
            if (Date.now() - start > timeoutMs) {
                throw new Error('Firebase not available');
            }
            await new Promise(r => setTimeout(r, 50));
        }
    }

    const POLLING_INTERVAL_MS = 15000;
    const PUSH_TOKEN_ENDPOINT = '/home/api/v1/push-token';
    const VAPID_PUBLIC_KEY =
        'BJFis_JvkrvS-MSKM46ULgWDUWoEZnWpVt6qqOM6UC_B3QIfeMwYsHV6MQQl9HBW30BH8Kktjrk6iR8Vjn_XR6Q';
    const FIREBASE_CONFIG = {
        apiKey: "AIzaSyDKSPUNAEaLPX6QNnlfcfDq7h_L5XUKmbk",
        authDomain: "apps-umpo.firebaseapp.com",
        projectId: "apps-umpo",
        messagingSenderId: "1062112657620",
        appId: "1:1062112657620:web:197be2ce31395d68c0bb41"
    };

    async function startPolling() {
        if (window._notifPolling) return;
        window._notifPolling = true;
        async function pollOnce() {
            try {
                const res = await fetch(POLLING_ENDPOINT, {
                    credentials: 'same-origin'
                });
                if (!res.ok) return;
                const items = await res.json();
                if (!Array.isArray(items)) return;
                items.forEach(item => {
                    try {
                        const listEl = document.getElementById('notificationList');
                        if (!listEl || typeof NotifUI === 'undefined') return;
                        const wrapper = document.createElement('div');
                        wrapper.innerHTML = NotifUI.buildItem({
                            iconClass: item.iconClass || 'bx bx-bell',
                            title: item.title || item.subject || 'Notifikasi baru',
                            subtitle: item.body || '',
                            href: item.url || '#!'
                        });
                        listEl.insertAdjacentElement('afterbegin', wrapper.firstElementChild ||
                            wrapper);
                        NotifUI.addCount(1);
                        NotifUI.hideEmpty();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                toast: true,
                                position: 'bottom-end',
                                icon: 'info',
                                title: item.title || 'Notifikasi baru',
                                showConfirmButton: false,
                                timer: 4000
                            });
                        }
                    } catch (e) {}
                });
            } catch (e) {}
        }
        await pollOnce();
        window._notifPollingInterval = setInterval(pollOnce, POLLING_INTERVAL_MS);
    }

    function stopPolling() {
        if (window._notifPollingInterval) {
            clearInterval(window._notifPollingInterval);
            window._notifPollingInterval = null;
            window._notifPolling = false;
        }
    }

    function injectFCMNotification() {
        const listEl = document.getElementById("notificationList");
        if (!listEl || typeof NotifUI === 'undefined') return;
        if (Notification.permission === 'granted') {
            document.getElementById('fcmNotifItem')?.remove();
            return;
        }
        if (document.getElementById('fcmNotifItem')) return;
        listEl.insertAdjacentHTML('afterbegin', `
            <div id="fcmNotifItem">
                ${NotifUI.buildItem({
                    iconClass: "bx bx-bell",
                    title: "Aktifkan notifikasi",
                    subtitle: "Klik untuk menerima informasi terbaru",
                    href: "#!"
                })}
            </div>
        `);
        const item = document.querySelector('#fcmNotifItem .stretched-link');
        if (!item) return;
        item.addEventListener('click', async (e) => {
            e.preventDefault();
            try {
                const permission = await Notification.requestPermission();
                if (permission !== 'granted') {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'bottom-end',
                            icon: permission === 'denied' ? 'error' : 'warning',
                            title: permission === 'denied' ? 'Izin ditolak' :
                                'Izin belum diberikan',
                            showConfirmButton: false,
                            timer: 4000
                        });
                    }
                    return;
                }
                document.getElementById('fcmNotifItem')?.remove();
                NotifUI.setCount(Math.max(0, NotifUI.getCount() - 1));
                try {
                    await waitForFirebase();
                } catch (e) {}
                try {
                    await initFCM();
                } catch (e) {}
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'bottom-end',
                        icon: 'success',
                        title: 'Notifikasi berhasil diaktifkan',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            } catch (err) {
                console.error(err);
            }
        });
        NotifUI.addCount(1);
        NotifUI.hideEmpty();
    }

    async function initFCM() {
        if (!('serviceWorker' in navigator)) return;
        if (!('Notification' in window)) return;
        try {
            await waitForFirebase();
        } catch (e) {}
        if (!firebase.apps.length) {
            firebase.initializeApp(FIREBASE_CONFIG);
        }
        let swRegistration = null;
        try {
            swRegistration = await navigator.serviceWorker.register('/firebase-messaging-sw.js');
        } catch (e) {}
        const messaging = firebase.messaging();
        async function sendTokenToBackend(currentToken) {
            const lastToken = localStorage.getItem('fcm_token');
            if (lastToken === currentToken) return;
            const res = await fetch(PUSH_TOKEN_ENDPOINT, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    fcm_token: currentToken,
                    user_agent: navigator.userAgent
                })
            });
            if (!res.ok) {
                const text = await res.text().catch(() => '');
                throw new Error(text || ('HTTP ' + res.status));
            }
            localStorage.setItem('fcm_token', currentToken);
        }
        async function getAndSendToken() {
            const currentToken = await messaging.getToken({
                vapidKey: VAPID_PUBLIC_KEY,
                serviceWorkerRegistration: swRegistration
            });
            if (!currentToken) throw new Error('Empty FCM token');
            await sendTokenToBackend(currentToken);
        }

        function showActivationToast(firstNameText) {
            const firstName = firstNameText || 'Pengguna';
            if (typeof Swal === 'undefined') return;
            Swal.fire({
                toast: true,
                position: 'bottom-end',
                icon: 'info',
                title: `Halo ${firstName}!`,
                html: "Aktifkan notifikasi untuk menerima informasi terbaru dari aplikasi.<br>" +
                    "<small>Klik 'Aktifkan' lalu pilih 'Allow' pada prompt izin notifikasi.</small><br><br>" +
                    "<button id='btn-activate-notif' class='swal2-confirm swal2-styled' style='padding:6px 12px;'>Aktifkan</button>",
                showConfirmButton: false,
                showCloseButton: true,
                timer: 0,
                didOpen: (toastEl) => {
                    const btn = toastEl.querySelector('#btn-activate-notif');
                    if (!btn) return;
                    btn.addEventListener('click', async () => {
                        try {
                            const permission = await Notification.requestPermission();
                            Swal.close();
                            if (permission !== 'granted') {
                                Swal.fire({
                                    toast: true,
                                    position: 'bottom-end',
                                    icon: permission === 'denied' ? 'error' :
                                        'warning',
                                    title: permission === 'denied' ?
                                        'Izin ditolak' : 'Izin belum diberikan',
                                    showConfirmButton: false,
                                    timer: 5000
                                });
                                return;
                            }
                            try {
                                await getAndSendToken();
                            } catch (e) {
                                console.error(e);
                                Swal.fire({
                                    toast: true,
                                    position: 'bottom-end',
                                    icon: 'error',
                                    title: 'Gagal mengaktifkan notifikasi',
                                    text: String(e?.message || e),
                                    showConfirmButton: false,
                                    timer: 6000
                                });
                                return;
                            }
                            Swal.fire({
                                toast: true,
                                position: 'bottom-end',
                                icon: 'success',
                                title: 'Notifikasi berhasil diaktifkan',
                                showConfirmButton: false,
                                timer: 3000
                            });
                        } catch (e) {
                            console.error(e);
                        }
                    });
                }
            });
        }
        messaging.onMessage((payload) => {
            try {
                const notification = (payload && payload.notification) ? payload.notification : null;
                const data = payload && payload.data ? payload.data : null;
                const title = notification?.title || data?.title || 'Notifikasi';
                const body = notification?.body || data?.body || '';
                const url = data?.url || notification?.click_action || '#!';
                const listEl = document.getElementById('notificationList');
                if (listEl && typeof NotifUI !== 'undefined') {
                    const wrapper = document.createElement('div');
                    wrapper.innerHTML = NotifUI.buildItem({
                        iconClass: 'bx bx-bell',
                        title: title,
                        subtitle: body,
                        href: url
                    });
                    listEl.insertAdjacentElement('afterbegin', wrapper.firstElementChild || wrapper);
                    NotifUI.addCount(1);
                    NotifUI.hideEmpty();
                }
                if (typeof Notification !== 'undefined' && Notification.permission === 'granted') {
                    try {
                        new Notification(title, {
                            body,
                            icon: notification?.icon
                        });
                    } catch (e) {}
                }
            } catch (e) {}
        });
        if (Notification.permission === 'granted') {
            try {
                await getAndSendToken();
                stopPolling();
            } catch (e) {
                startPolling();
            }
        } else if (Notification.permission !== 'denied') {
            showActivationToast(<?= json_encode((string) session()->get('first_name')) ?>);
            startPolling();
            injectFCMNotification();
        } else {
            startPolling();
        }
    }
})();
</script>