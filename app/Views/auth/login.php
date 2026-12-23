<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= esc($judul ?? 'Login Aplikasi') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <style>
    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #e9f1ff, #f7f9fc);
        padding: 20px
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        border: 0;
        border-radius: 18px;
        box-shadow: 0 15px 45px rgba(35, 60, 100, .14);
        overflow: hidden
    }

    .login-header {
        padding: 32px 28px 15px;
        text-align: center
    }

    .login-header img {
        max-width: 150px;
        height: auto;
        margin-bottom: 15px
    }

    .login-header h4 {
        font-weight: 700;
        color: #263a5b
    }

    .login-body {
        padding: 20px 30px 30px
    }

    .form-control {
        min-height: 48px;
        border-radius: 10px
    }

    .btn-login {
        min-height: 48px;
        border-radius: 10px;
        font-weight: 600
    }

    .login-footer {
        text-align: center;
        color: #8492a6;
        font-size: 12px;
        padding: 15px
    }

    #loginMessage {
        display: none
    }

    @media(max-width:480px) {
        .login-body {
            padding: 18px 22px 25px
        }

        .login-header {
            padding: 25px 20px 10px
        }
    }
    </style>
</head>

<body>
    <div class="card login-card">
        <div class="login-header">
            <img src="<?= base_url('themes/kassandra-wifi/img/img/komp.png') ?>" alt="Logo Aplikasi">
            <h4>APLIKASI TAGIHAN INTERNET</h4>
            <p class="text-muted mb-0">KASSANDRA WIFI</p>
        </div>
        <div class="login-body">
            <div id="loginMessage" class="alert alert-danger" role="alert"></div>
            <form id="loginForm" method="post" autocomplete="off">
                <div class="mb-3">
                    <label for="username" class="form-label">Email / Username / Nama / No HP</label>
                    <input type="text" class="form-control" id="username" name="username" required
                        autocomplete="username">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required
                        autocomplete="current-password">
                </div>
                <button type="submit" id="btnLogin" class="btn btn-primary btn-login w-100">
                    <span id="btnLoginText">Login</span>
                </button>
                <div class="text-center mt-3">
                    <a href="<?= base_url('reset_password') ?>">Lupa password?</a>
                </div>
            </form>
        </div>
        <div class="login-footer">
            &copy; <?= date('Y') ?> KassandraWifi. All rights reserved.
        </div>
    </div>
    <script>
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnLogin');
        const btnText = document.getElementById('btnLoginText');
        const message = document.getElementById('loginMessage');
        message.style.display = 'none';
        btn.disabled = true;
        btnText.textContent = 'Memproses...';
        try {
            const response = await fetch('<?= base_url('auth/login') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams(new FormData(this)),
                credentials: 'same-origin'
            });
            const data = await response.json();
            if (data.status === 'success') {
                window.location.href = data.redirect;
                return;
            }
            message.textContent = data.message || 'Login gagal.';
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
</body>

</html>