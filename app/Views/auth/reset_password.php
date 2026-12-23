<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'Reset Password']); ?>
    <?= $this->include('partials/head-css') ?>
    <link href="/assets/css/loginfrm.css" rel="stylesheet" type="text/css">
</head>

<body>

    <?php
    $email = session()->get('otp_email');
    ?>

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

                        <div class="reset-password-icon">
                            <i class="ri-lock-password-line"></i>
                        </div>

                    </div>

                    <h2>
                        Buat Password Baru
                    </h2>

                    <p class="sso-description">

                        Silakan masukkan password baru untuk akun Anda.

                        <br>

                        Pastikan password mudah diingat tetapi tetap aman.

                    </p>


                    <form autocomplete="off" id="resetPasswordForm" class="reset-password-form">


                        <div class="form-group">

                            <label for="emailInput" class="form-label">

                                Email

                            </label>

                            <input type="email" class="form-control" id="emailInput" name="emailInput"
                                value="<?= esc($email ?? '') ?>" placeholder="Email tidak tersedia" readonly required>

                        </div>


                        <div class="form-group">

                            <label for="newpasswordInput" class="form-label">

                                Password Baru

                            </label>

                            <div class="password-wrapper">

                                <input type="password" class="form-control" id="newpasswordInput"
                                    name="newpasswordInput" placeholder="Masukkan password baru"
                                    autocomplete="new-password" required>

                                <button type="button" class="password-toggle" id="toggle-password"
                                    aria-label="Tampilkan password">

                                    <i class="ri-eye-fill"></i>

                                </button>

                            </div>

                            <div class="password-rules">

                                Minimal 8 karakter dan harus mengandung
                                setidaknya satu huruf dan satu angka.

                            </div>

                        </div>


                        <div class="form-group">

                            <label for="confirmpasswordInput" class="form-label">

                                Konfirmasi Password Baru

                            </label>

                            <div class="password-wrapper">

                                <input type="password" class="form-control" id="confirmpasswordInput"
                                    name="confirmpasswordInput" placeholder="Konfirmasi password baru"
                                    autocomplete="new-password" required>

                                <button type="button" class="password-toggle" id="toggle-confirm-password"
                                    aria-label="Tampilkan konfirmasi password">

                                    <i class="ri-eye-fill"></i>

                                </button>

                            </div>

                        </div>


                        <button type="submit" class="btn btn-primary sso-button" id="resetPasswordButton">

                            <i class="ri-lock-password-line"></i>

                            <span>
                                Reset Password
                            </span>

                        </button>

                    </form>


                    <a href="<?= base_url('login') ?>" class="reset-back">

                        <i class="ri-arrow-left-line"></i>

                        Kembali ke Login

                    </a>

                </div>

            </div>

        </section>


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


    <?= $this->include('partials/translate') ?>
    <?= $this->include('partials/vendor-scripts') ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
    $(document).ready(function() {

        const $form = $('#resetPasswordForm');
        const $button = $('#resetPasswordButton');

        $('#toggle-password').on('click', function() {

            const $field = $('#newpasswordInput');
            const $icon = $(this).find('i');

            const type =
                $field.attr('type') === 'password' ?
                'text' :
                'password';

            $field.attr('type', type);

            $icon.toggleClass(
                'ri-eye-fill ri-eye-off-fill'
            );

            $(this).attr(
                'aria-label',
                type === 'password' ?
                'Tampilkan password' :
                'Sembunyikan password'
            );

        });


        $('#toggle-confirm-password').on('click', function() {

            const $field = $('#confirmpasswordInput');
            const $icon = $(this).find('i');

            const type =
                $field.attr('type') === 'password' ?
                'text' :
                'password';

            $field.attr('type', type);

            $icon.toggleClass(
                'ri-eye-fill ri-eye-off-fill'
            );

            $(this).attr(
                'aria-label',
                type === 'password' ?
                'Tampilkan konfirmasi password' :
                'Sembunyikan konfirmasi password'
            );

        });


        $form.on('submit', function(e) {

            e.preventDefault();

            const newPassword =
                $('#newpasswordInput').val();

            const confirmPassword =
                $('#confirmpasswordInput').val();


            if (newPassword !== confirmPassword) {

                Swal.fire({
                    icon: 'error',
                    title: 'Password Tidak Sama',
                    text: 'Password baru dan konfirmasi password tidak cocok.',
                    confirmButtonText: 'OK'
                });

                return;
            }


            if (newPassword.length < 8) {

                Swal.fire({
                    icon: 'error',
                    title: 'Password Terlalu Pendek',
                    text: 'Password harus minimal 8 karakter.',
                    confirmButtonText: 'OK'
                });

                return;
            }


            if (
                !/[A-Za-z]/.test(newPassword) ||
                !/[0-9]/.test(newPassword)
            ) {

                Swal.fire({
                    icon: 'error',
                    title: 'Password Tidak Valid',
                    text: 'Password harus mengandung minimal satu huruf dan satu angka. Contoh: abcd1234',
                    confirmButtonText: 'OK'
                });

                return;
            }


            Swal.fire({
                title: 'Yakin ingin mengubah password?',
                text: 'Pastikan password baru sudah benar.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3282f6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Reset Password!',
                cancelButtonText: 'Batal'
            }).then(function(result) {

                if (!result.isConfirmed) {
                    return;
                }


                $button.prop('disabled', true);

                $button.html(
                    '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                    'Menyimpan...'
                );


                $.ajax({

                    url: '<?= base_url('page/reset/update-password') ?>',

                    type: 'POST',

                    dataType: 'json',

                    data: {
                        new_password: newPassword,
                        confirm_password: confirmPassword
                    },


                    success: function(response) {

                        if (response.status === 'success') {

                            Swal.fire({
                                icon: 'success',
                                title: 'Password Berhasil Diperbarui',
                                text: 'Anda akan diarahkan ke halaman login.',
                                showConfirmButton: false,
                                timer: 1500
                            }).then(function() {

                                $form[0].reset();

                                window.location.href =
                                    '<?= base_url('login') ?>';

                            });

                            return;
                        }


                        resetButton();

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Reset Password',
                            text: response.message ||
                                'Terjadi kesalahan saat mereset password.',
                            confirmButtonText: 'OK'
                        });

                    },


                    error: function(xhr) {

                        resetButton();

                        let message =
                            'Terjadi kesalahan saat mereset password.';

                        if (
                            xhr.responseJSON &&
                            xhr.responseJSON.message
                        ) {
                            message =
                                xhr.responseJSON.message;
                        }


                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: message,
                            confirmButtonText: 'OK'
                        });

                    }

                });

            });

        });


        function resetButton() {

            $button.prop('disabled', false);

            $button.html(
                '<i class="ri-lock-password-line"></i>' +
                '<span>Reset Password</span>'
            );

        }

    });
    </script>

</body>

</html>