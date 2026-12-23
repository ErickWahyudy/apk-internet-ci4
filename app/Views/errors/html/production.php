<html>

<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex">

    <title><?= lang('Errors.whoops') ?></title>

    <link href="/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/icons.min.css" rel="stylesheet">
    <link href="/assets/css/app.min.css" rel="stylesheet">
    <style>
    <?=preg_replace('#[\r\n\t ]+#', ' ', file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . 'debug.css')) ?>.sso-box-row {
        background: #fff;
        border-radius: 20px;
    }

    .btn-info {
        transition: all .3s ease;
    }

    .btn-info:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, .15);
    }

    .btn-light {
        transition: all .3s ease;
    }

    .btn-light:hover {
        transform: scale(1.05);
    }

    .error-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
    }

    .error-card .card-body {
        padding: 2rem;
    }
    </style>

</head>

<body>

    <div class="auth-page-wrapper pt-5">

        <!-- Background -->
        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>

            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                    viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z">
                    </path>
                </svg>
            </div>
        </div>

        <!-- Content -->
        <div class="auth-page-content">
            <div class="container">

                <!-- Logo -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center mt-sm-5 mb-4 text-white-50">
                            <a href="/" class="d-inline-block auth-logo">
                                <img src="/assets/images/sso-logo-white.png" alt="Single Sign-On"
                                    style="max-width:70%;">
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Error Card -->
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">

                        <div class="card error-card mt-4">
                            <div class="card-body text-center">

                                <lord-icon src="https://cdn.lordicon.com/akqsdstj.json" trigger="loop"
                                    colors="primary:#405189,secondary:#f06548" style="width:180px;height:180px"
                                    class="error-icon">
                                </lord-icon>

                                <div class="mt-3">

                                    <h2 class="text-danger fw-semibold">
                                        <?= lang('Errors.whoops') ?>
                                    </h2>

                                    <p class="text-muted mb-3">
                                        <?= lang('Errors.weHitASnag') ?>
                                    </p>

                                    <p class="text-muted">
                                        <span class="text-dark mb-2 mt-4 fw-semibold">
                                            Single Sign-On<br>
                                            Universitas Muhammadiyah Ponorogo
                                        </span>
                                    </p>

                                    <?php if (ENVIRONMENT !== 'production' && isset($exception)): ?>
                                    <div class="alert alert-danger text-start mt-4">
                                        <strong>Error Detail</strong>
                                        <hr class="my-2">
                                        <?= nl2br(esc($exception->getMessage())) ?>
                                    </div>
                                    <?php endif; ?>

                                    <div class="mt-4">

                                        <button type="button" onclick="window.location.reload();"
                                            class="btn btn-info w-100 mb-2">
                                            <i class="ri-refresh-line me-1"></i>
                                            Muat Ulang Halaman
                                        </button>

                                        <a href="/" class="btn btn-light w-100">
                                            <i class="ri-home-line me-1"></i>
                                            Kembali ke Beranda
                                        </a>

                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0">
                                &copy;
                                <script>
                                document.write(new Date().getFullYear())
                                </script>
                                |
                                <a href="https://lpsi.umpo.ac.id" target="_blank">
                                    LPSI - Universitas Muhammadiyah Ponorogo
                                </a>
                                | All rights reserved.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

    </div>

    <!-- Particles -->
    <script src="/assets/libs/particles.js/particles.js"></script>
    <script src="/assets/js/pages/particles.app.js"></script>

    <!-- Lord Icon -->
    <script src="/assets/js/pages/plugins/lord-icon-2.1.0.js"></script>

</body>

</html>