<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'Forgot Password']); ?>
    <?= $this->include('partials/head-css') ?>
    <link href="/assets/css/loginfrm.css" rel="stylesheet" type="text/css">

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

                        <i class="ri-mail-send-line"></i>

                    </div>

                    <h2>
                        Lupa Password?
                    </h2>

                    <p class="sso-description">

                        Masukkan email yang terdaftar pada sistem SSO.
                        Kami akan mengirimkan kode OTP untuk proses
                        reset password Anda.

                    </p>

                    <div class="sso-message">

                        Pastikan email Anda sudah terdaftar di aplikasi
                        Single Sign-On.

                        Jika email belum terdaftar,
                        silakan hubungi administrator.

                    </div>

                    <form id="resetPasswordForm" method="POST" autocomplete="off" class="sso-form">

                        <div class="mb-3">

                            <label for="email" class="form-label">
                                Masukkan Email Anda
                            </label>

                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Masukkan email Anda" autocomplete="off" required>

                        </div>

                        <button type="submit" class="sso-button sso-button-primary">

                            <i class="ri-mail-send-line"></i>

                            <span>
                                Kirim Link Reset
                            </span>

                        </button>

                    </form>

                    <a href="<?= base_url('login') ?>" class="sso-back">

                        <i class="ri-arrow-left-line"></i>

                        Kembali ke Login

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


    <?= $this->include('partials/vendor-scripts') ?>


    <script src="/assets/libs/particles.js/particles.js"></script>
    <script src="/assets/js/pages/particles.app.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
    $(document).ready(function() {

        $('#resetPasswordForm').on('submit', function(e) {

            e.preventDefault();

            const $form = $(this);
            const $btn = $form.find('button[type="submit"]');

            $btn.prop('disabled', true);

            $btn.html(
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                '<span>Proses...</span>'
            );

            $.ajax({

                url: "<?= base_url('page/reset/send-otp') ?>",

                type: "POST",

                data: $form.serialize(),

                dataType: "json",


                success: function(response) {

                    if (response.status === 'success') {

                        Swal.fire({

                            title: "OTP Berhasil Dikirim",

                            text: "Silakan cek email Anda untuk melihat kode OTP.",

                            icon: "success",

                            confirmButtonText: "OK"

                        }).then(function() {

                            window.location.href =
                                "<?= base_url('verify-otp') ?>";

                        });

                        return;
                    }

                    resetButton();

                    Swal.fire({

                        title: "Gagal",

                        text: response.message ||
                            "Gagal mengirim OTP.",

                        icon: "error",

                        confirmButtonText: "OK"

                    });

                },

                error: function(xhr) {

                    resetButton();

                    let message =
                        "Terjadi kesalahan saat mengirim OTP.";

                    if (
                        xhr.responseJSON &&
                        xhr.responseJSON.message
                    ) {

                        message =
                            xhr.responseJSON.message;

                    }

                    Swal.fire({

                        title: "Gagal",

                        text: message,

                        icon: "error",

                        confirmButtonText: "OK"

                    });

                }

            });

            function resetButton() {

                $btn.prop('disabled', false);

                $btn.html(
                    '<i class="ri-mail-send-line"></i>' +
                    '<span>Kirim Link Reset</span>'
                );

            }

        });

    });
    </script>

</body>

</html>