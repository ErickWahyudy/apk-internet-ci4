<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'Log Out']); ?>
    <?= $this->include('partials/head-css') ?>
    <link href="/assets/css/loginfrm.css" rel="stylesheet" type="text/css" />

</head>

<body>
    <main class="sso-page">
        <section class="sso-container">

            <div class="sso-image-panel">
                <img src="/assets/images/login.jpg" alt="Universitas Muhammadiyah Ponorogo"
                    class="sso-background-image">
                <div class="sso-image-overlay"></div>
                <div class="sso-image-content">
                    <img src="/assets/images/sso-logo.png" alt="UMPO" class="sso-logo"
                        style="width: 30%; height: auto;">
                    <h1>
                        Satu Pintu untuk<br>
                        Berbagai Layanan
                    </h1>
                    <p>
                        Akses semua sistem informasi Universitas
                        Muhammadiyah Ponorogo melalui satu portal
                        terpadu yang modern dan mudah digunakan.
                    </p>
                </div>
            </div>

            <div class="sso-form-panel">
                <div class="sso-form-content">
                    <div class="sso-icon-wrapper">
                        <lord-icon src="https://cdn.lordicon.com/hzomhqxz.json" trigger="loop"
                            colors="primary:#405189,secondary:#08a88a" class="sso-lord-icon">
                        </lord-icon>
                    </div>
                    <h2>
                        Anda telah berhasil keluar
                    </h2>
                    <p class="sso-description">
                        Terima kasih telah menggunakan
                        <br>
                        <span class="fw-semibold">
                            Single Sign-On Universitas Muhammadiyah Ponorogo
                        </span>
                        <br>
                        <span class="fw-semibold">
                            SSO UMPO
                        </span>
                    </p>

                    <div class="sso-message">
                        Silakan klik tombol di bawah ini
                        untuk masuk kembali ke sistem.
                    </div>

                    <a href="/login" class="sso-button sso-button-primary">
                        <i class="ri-login-box-line"></i>
                        <span>Login Kembali</span>
                    </a>
                </div>
            </div>
        </section>

        <?= $this->include('partials/translate') ?>
        <footer class="sso-footer">
            &copy;
            <script>
            document.write(new Date().getFullYear());
            </script>
            |
            <a href="https://lpsi.umpo.ac.id" target="_blank" rel="noopener noreferrer">
                LPSI - Universitas Muhammadiyah Ponorogo
            </a>
            |
            All rights reserved.
        </footer>

    </main>

</body>

</html>