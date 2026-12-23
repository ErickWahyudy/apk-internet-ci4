<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'Verifikasi MFA']); ?>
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

                        <i class="ri-shield-keyhole-line"></i>

                    </div>


                    <h2>
                        Verifikasi Keamanan
                    </h2>


                    <p class="sso-description">

                        Kode OTP telah dikirimkan ke email Anda.

                        <br>

                        <span class="fw-semibold">
                            Masukkan kode OTP untuk menyelesaikan proses login.
                        </span>

                        <br><br>

                        <span class="fw-semibold">
                            Kode OTP berlaku selama 5 menit.
                        </span>

                    </p>


                    <div class="otp-info">

                        Jika email tidak ditemukan di kotak masuk,
                        silakan periksa folder <strong>Spam</strong>.

                        <br>

                        Jangan memberikan kode OTP kepada siapa pun.

                    </div>


                    <form autocomplete="off" id="otpForm" class="otp-form">

                        <div class="otp-input-row">

                            <input type="tel" maxlength="1" class="otp-input" id="digit1-input" autocomplete="off"
                                inputmode="numeric" pattern="[0-9]*">

                            <input type="tel" maxlength="1" class="otp-input" id="digit2-input" autocomplete="off"
                                inputmode="numeric" pattern="[0-9]*">

                            <input type="tel" maxlength="1" class="otp-input" id="digit3-input" autocomplete="off"
                                inputmode="numeric" pattern="[0-9]*">

                            <input type="tel" maxlength="1" class="otp-input" id="digit4-input" autocomplete="off"
                                inputmode="numeric" pattern="[0-9]*">

                            <input type="tel" maxlength="1" class="otp-input" id="digit5-input" autocomplete="off"
                                inputmode="numeric" pattern="[0-9]*">

                            <input type="tel" maxlength="1" class="otp-input" id="digit6-input" autocomplete="off"
                                inputmode="numeric" pattern="[0-9]*">

                        </div>


                        <button type="submit" class="otp-button" disabled>

                            <i class="ri-checkbox-circle-line"></i>

                            <span>
                                Verifikasi & Login
                            </span>

                        </button>


                        <button type="button" class="otp-resend" id="backToLogin">

                            <i class="ri-arrow-left-line"></i>

                            Kembali ke Login

                        </button>

                    </form>


                    <a href="<?= base_url('login') ?>" class="otp-back">

                        <i class="ri-login-box-line"></i>

                        Kembali ke Halaman Login

                    </a>

                </div>

            </div>

        </section>


        <?= $this->include('partials/translate') ?>
        <footer class="otp-footer">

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


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>


    <script>
    const otpInputs = document.querySelectorAll('.otp-input');


    otpInputs.forEach((input, idx, arr) => {

        input.addEventListener('input', function() {

            this.value = this.value
                .replace(/[^0-9]/g, '')
                .slice(0, 1);


            if (
                this.value &&
                idx < arr.length - 1
            ) {
                arr[idx + 1].focus();
            }


            checkOtpFilled();

        });


        input.addEventListener('keydown', function(e) {

            if (
                (e.key === 'Backspace' || e.key === 'Delete') &&
                !this.value &&
                idx > 0
            ) {
                arr[idx - 1].focus();
            }

        });


        input.addEventListener('paste', function(e) {

            e.preventDefault();


            let paste = (
                e.clipboardData ||
                window.clipboardData
            ).getData('text');


            paste = paste
                .replace(/\D/g, '')
                .slice(0, arr.length);


            for (
                let i = 0; i < paste.length; i++
            ) {
                arr[i].value = paste[i];
            }


            if (paste.length < arr.length) {

                arr[paste.length].focus();

            } else {

                arr[arr.length - 1].focus();

            }


            checkOtpFilled();

        });

    });


    function checkOtpFilled() {
        let otpComplete = true;


        for (
            let i = 1; i <= 6; i++
        ) {

            const input = document.getElementById(
                'digit' + i + '-input'
            );


            if (!input || input.value === '') {

                otpComplete = false;

                break;

            }

        }


        document.querySelector(
            '#otpForm button[type="submit"]'
        ).disabled = !otpComplete;

    }


    function getOtpValue() {
        let otp = '';


        for (
            let i = 1; i <= 6; i++
        ) {

            otp += document.getElementById(
                'digit' + i + '-input'
            ).value;

        }


        return otp;

    }


    function resetOtpForm() {
        otpInputs.forEach(function(input) {

            input.value = '';

        });


        checkOtpFilled();


        if (otpInputs.length > 0) {

            otpInputs[0].focus();

        }

    }


    document
        .getElementById('otpForm')
        .addEventListener(
            'submit',
            function(e) {

                e.preventDefault();


                const otp = getOtpValue();


                if (
                    !otp ||
                    otp.length !== 6
                ) {

                    Swal.fire({
                        title: 'OTP Belum Lengkap',
                        text: 'Masukkan 6 digit kode OTP.',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });

                    return;

                }


                const $btn = $(
                    '#otpForm button[type="submit"]'
                );


                const originalButtonHtml = $btn.html();


                $btn.prop(
                    'disabled',
                    true
                );


                $btn.html(
                    '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memverifikasi...'
                );


                $.ajax({

                    url: '<?= base_url('verify-mfa') ?>',

                    type: 'POST',

                    data: {
                        otp: otp
                    },

                    dataType: 'json',


                    success: function(response) {

                        if (response.status === 'success') {

                            window.location.href =
                                response.redirect ||
                                '<?= base_url('/') ?>';

                            return;
                        }


                        $btn.prop(
                            'disabled',
                            false
                        );


                        $btn.html(
                            originalButtonHtml
                        );


                        Swal.fire({

                            title: 'Verifikasi Gagal',

                            text: response.message ||
                                'Kode OTP tidak valid.',

                            icon: 'error',

                            confirmButtonText: 'OK'

                        }).then(function() {

                            resetOtpForm();

                        });

                    },


                    error: function(xhr) {

                        $btn.prop(
                            'disabled',
                            false
                        );


                        $btn.html(
                            originalButtonHtml
                        );


                        let message =
                            'Kode OTP tidak valid atau sudah kadaluwarsa. Silakan login kembali.';


                        if (
                            xhr.responseJSON &&
                            xhr.responseJSON.message
                        ) {

                            message =
                                xhr.responseJSON.message;

                        }


                        Swal.fire({

                            title: 'Verifikasi Gagal',

                            text: message,

                            icon: 'error',

                            confirmButtonText: 'Kembali ke Login',

                            allowOutsideClick: false,

                            allowEscapeKey: false

                        }).then(function() {

                            window.location.href =
                                '<?= base_url('login') ?>';

                        });

                    }

                });

            }
        );


    document
        .getElementById('backToLogin')
        .addEventListener(
            'click',
            function() {

                window.location.href =
                    '<?= base_url('login') ?>';

            }
        );


    document.addEventListener(
        'DOMContentLoaded',
        function() {

            checkOtpFilled();


            if (otpInputs.length > 0) {

                otpInputs[0].focus();

            }

        }
    );
    </script>

</body>

</html>