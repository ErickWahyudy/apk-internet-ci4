<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?= esc($judul ?? 'Login Aplikasi') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <meta name="theme-color" content="#0d6efd">
    <style>
    * {
        box-sizing: border-box;
    }

    body {
        min-height: 100vh;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        position: relative;
        overflow-x: hidden;
        background: linear-gradient(135deg, #101a3c 0%, #183c78 48%, #2467b7 100%);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        color: #172b4d;
    }

    body::before,
    body::after {
        content: "";
        position: fixed;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(2px);
        z-index: 0;
    }

    body::before {
        width: 520px;
        height: 520px;
        top: -190px;
        right: -140px;
        background: radial-gradient(circle, rgba(65, 155, 255, .34) 0%, rgba(65, 155, 255, 0) 70%);
    }

    body::after {
        width: 600px;
        height: 600px;
        bottom: -280px;
        left: -180px;
        background: radial-gradient(circle, rgba(91, 92, 230, .30) 0%, rgba(91, 92, 230, 0) 70%);
    }

    .background-grid {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        opacity: .12;
        background-image: linear-gradient(rgba(255, 255, 255, .18) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .18) 1px, transparent 1px);
        background-size: 42px 42px;
        mask-image: linear-gradient(to bottom, black, transparent 90%);
    }

    .login-wrapper {
        width: 100%;
        max-width: 430px;
        position: relative;
        z-index: 1;
    }

    .login-card {
        background: rgba(255, 255, 255, .98);
        border: 1px solid rgba(255, 255, 255, .65);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 25px 70px rgba(4, 15, 40, .32), 0 8px 24px rgba(7, 20, 50, .18);
        animation: loginAppear .55s ease both;
    }

    @keyframes loginAppear {
        from {
            opacity: 0;
            transform: translateY(18px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        padding: 34px 32px 25px;
        text-align: center;
        border-bottom: 1px solid #f0f2f6;
        background: linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
    }

    .login-header img {
        width: 125px;
        max-width: 100%;
        height: auto;
        object-fit: contain;
        margin-bottom: 20px;
        filter: drop-shadow(0 5px 10px rgba(30, 80, 150, .10));
    }

    .login-header h4 {
        font-size: 20px;
        font-weight: 700;
        color: #172b4d;
        margin: 0 0 7px;
        letter-spacing: -.4px;
    }

    .login-header p {
        font-size: 12px;
        font-weight: 600;
        color: #75849a;
        letter-spacing: 1.5px;
        margin: 0;
    }

    .login-body {
        padding: 30px 32px 32px;
    }

    .login-title {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #172b4d;
    }

    .login-description {
        color: #8290a5;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #344563;
        margin-bottom: 8px;
    }

    .form-control {
        height: 47px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        font-size: 14px;
        color: #172b4d;
        padding: 0 14px;
        background: #fff;
        transition: border-color .2s, box-shadow .2s;
    }

    .form-control:focus {
        border-color: #3577e5;
        box-shadow: 0 0 0 3px rgba(53, 119, 229, .10);
    }

    .form-control::placeholder {
        color: #a0acbd;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .form-control {
        padding-right: 48px;
    }

    .toggle-password {
        position: absolute;
        right: 0;
        top: 0;
        width: 46px;
        height: 47px;
        border: 0;
        background: transparent;
        color: #8492a6;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 600;
    }

    .toggle-password:hover {
        color: #3577e5;
    }

    .btn-login {
        height: 48px;
        border-radius: 9px;
        background: linear-gradient(110deg, #2463d4, #3185ee);
        border-color: #2463d4;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: .2px;
        transition: background .2s, box-shadow .2s;
    }

    .btn-login:hover {
        background: linear-gradient(110deg, #194fae, #2468c9);
        border-color: #194fae;
        box-shadow: 0 6px 16px rgba(36, 99, 212, .28);
        transform: translateY(-1px);
    }

    .btn-login:disabled {
        background: #829fce;
        border-color: #829fce;
        cursor: not-allowed;
    }

    .login-options {
        text-align: right;
        margin-top: 16px;
    }

    .login-options a {
        color: #3577e5;
        font-size: 13px;
        text-decoration: none;
    }

    .login-options a:hover {
        text-decoration: underline;
    }

    .login-footer {
        padding: 18px 25px;
        text-align: center;
        font-size: 11px;
        color: #8a98ab;
        background: #fafbfd;
        border-top: 1px solid #f0f2f6;
    }

    #loginMessage {
        display: none;
        font-size: 13px;
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 20px;
    }

    .login-footer strong {
        color: #65758b;
        font-weight: 600;
    }

    @media(max-width:480px) {
        body {
            padding: 16px;
            background: linear-gradient(145deg, #101a3c 0%, #183c78 55%, #2467b7 100%);
        }

        .login-header {
            padding: 28px 22px 22px;
        }

        .login-header h4 {
            font-size: 18px;
        }

        .login-body {
            padding: 25px 22px 28px;
        }

        .login-header img {
            width: 120px;
            margin-bottom: 18px;
        }
    }
    </style>
</head>

<body>
    <div class="background-grid" aria-hidden="true"></div>
    <div class="login-wrapper">
        <div class="card login-card">
            <div class="login-header">
                <img src="<?= base_url('themes/kassandra-wifi/img/img/komp.png') ?>" alt="Kassandra WiFi">
                <h4>APLIKASI TAGIHAN INTERNET</h4>
                <p>KASSANDRA WIFI</p>
            </div>
            <div class="login-body">
                <div class="login-title">Login ke akun Anda</div>
                <div class="login-description">Masukkan username dan password untuk melanjutkan.</div>
                <div id="loginMessage" class="alert alert-danger" role="alert"></div>
                <form id="loginForm" method="post" autocomplete="on">
                    <div class="mb-3">
                        <label for="username" class="form-label">Email / Username / Nama / No HP</label>
                        <input type="text" class="form-control" id="username" name="username"
                            placeholder="Masukkan username atau email" required autocomplete="username"
                            autocorrect="off" autocapitalize="none" spellcheck="false">
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="password-wrapper">
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Masukkan password" required autocomplete="current-password">
                            <button type="button" class="toggle-password" id="togglePassword"
                                aria-label="Tampilkan password">LIHAT</button>
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="rememberUsername">
                        <label class="form-check-label" for="rememberUsername" style="font-size:13px;color:#65758b;">
                            Ingat username di perangkat ini
                        </label>
                    </div>
                    <button type="submit" id="btnLogin" class="btn btn-primary btn-login w-100">
                        <span id="btnLoginText">Login</span>
                    </button>
                    <div class="login-options">
                        <a href="<?= base_url('reset_password') ?>">Lupa password?</a>
                    </div>
                </form>
            </div>
            <div class="login-footer">
                &copy; <?= date('Y') ?> <strong>Kassandra WiFi</strong>. All rights reserved.
            </div>
        </div>
    </div>
    <script>
    document.getElementById('togglePassword').addEventListener('click', function() {
        const password = document.getElementById('password');
        const visible = password.type === 'text';
        password.type = visible ? 'password' : 'text';
        this.textContent = visible ? 'LIHAT' : 'TUTUP';
        this.setAttribute('aria-label', visible ? 'Tampilkan password' : 'Sembunyikan password');
    });
    const usernameInput = document.getElementById('username');
    const rememberUsername = document.getElementById('rememberUsername');
    const savedUsernameKey = 'kassandra_wifi_saved_username';
    try {
        const savedUsername = localStorage.getItem(savedUsernameKey);
        if (savedUsername) {
            usernameInput.value = savedUsername;
            rememberUsername.checked = true;
        }
    } catch (error) {
        console.warn('Penyimpanan username lokal tidak tersedia:', error);
    }
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnLogin');
        const btnText = document.getElementById('btnLoginText');
        const message = document.getElementById('loginMessage');
        message.style.display = 'none';
        message.textContent = '';
        btn.disabled = true;
        btnText.textContent = 'Memproses...';
        try {
            if (rememberUsername.checked) {
                localStorage.setItem(savedUsernameKey, usernameInput.value.trim());
            } else {
                localStorage.removeItem(savedUsernameKey);
            }
        } catch (storageError) {
            console.warn('Username tidak dapat disimpan di perangkat:', storageError);
        }
        try {
            const formData = new FormData(this);
            const response = await fetch('<?= base_url('auth/login') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams(formData),
                credentials: 'same-origin'
            });
            const data = await response.json();
            if (data.status === 'success') {
                window.location.href = data.redirect;
                return;
            }
            message.textContent = data.message ||
                'Login gagal. Periksa kembali username dan password Anda.';
            message.style.display = 'block';
        } catch (error) {
            message.textContent =
                'Tidak dapat terhubung ke server. Periksa koneksi dan konfigurasi aplikasi.';
            message.style.display = 'block';
        } finally {
            btn.disabled = false;
            btnText.textContent = 'Login';
        }
    });
    </script>
    <button id="installApp" type="button"
        style="display:none;position:fixed;bottom:20px;right:20px;z-index:9999;border:0;border-radius:12px;padding:13px 20px;background:linear-gradient(135deg,#2463d4,#3185ee);color:#fff;font-size:14px;font-weight:600;box-shadow:0 6px 20px rgba(0,0,0,.25);cursor:pointer;">
        <i class="mdi mdi-download"></i> Install Kassandra WiFi
    </button>
    <script>
    'use strict';
    let deferredPrompt = null;
    const installButton = document.getElementById('installApp');

    function isAppInstalled() {
        return window.matchMedia('(display-mode: standalone)').matches ||
            window.matchMedia('(display-mode: fullscreen)').matches ||
            window.navigator.standalone === true;
    }

    function hideInstallButton() {
        installButton.style.display = 'none';
    }

    function showInstallButton() {
        if (!isAppInstalled()) {
            installButton.style.display = 'block';
        }
    }
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', async () => {
            try {
                await navigator.serviceWorker.register('<?= base_url('service-worker.js') ?>');
                console.log('Service Worker Kassandra WiFi aktif');
            } catch (error) {
                console.error('Service Worker gagal:', error);
            }
        });
    }
    if (isAppInstalled()) {
        hideInstallButton();
    }
    window.addEventListener('beforeinstallprompt', event => {
        event.preventDefault();
        if (isAppInstalled()) return;
        deferredPrompt = event;
        showInstallButton();
    });
    installButton.addEventListener('click', async () => {
        if (!deferredPrompt || isAppInstalled()) {
            hideInstallButton();
            return;
        }
        deferredPrompt.prompt();
        const result = await deferredPrompt.userChoice;
        deferredPrompt = null;
        hideInstallButton();
        console.log('Hasil install:', result.outcome);
    });
    window.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        hideInstallButton();
        console.log('Kassandra WiFi berhasil diinstall');
    });
    window.matchMedia('(display-mode: standalone)').addEventListener('change', event => {
        if (event.matches) hideInstallButton();
    });
    </script>
</body>

</html>