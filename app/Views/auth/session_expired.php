<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'Session Expired']); ?>
    <?= $this->include('partials/head-css') ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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

                        <lord-icon src="https://cdn.lordicon.com/hzomhqxz.json" trigger="loop"
                            colors="primary:#405189,secondary:#08a88a" style="width:180px;height:180px">
                        </lord-icon>

                    </div>

                    <h2>
                        Sesi Anda Telah Berakhir
                    </h2>

                    <p class="sso-description">

                        Anda telah keluar dari sistem karena
                        waktu sesi telah habis.

                        <br>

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
                        Silakan login kembali untuk melanjutkan
                        penggunaan sistem.
                    </div> <br>

                    <a href="/login" class="btn btn-primary sso-button">

                        <i class="ri-login-box-line"></i>

                        <span>
                            Login Kembali
                        </span>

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


    <div class="modal fade" id="secondmodal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Error Cookie
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                </div>

                <div class="modal-body">

                    Jika mengalami kendala login, silakan hapus
                    cookie browser Anda dan coba lagi.

                    <br><br>

                    <strong>
                        Langkah-langkah menghapus cookie:
                    </strong>

                    <ol>
                        <li>Buka pengaturan browser Anda.</li>
                        <li>Cari opsi "Privasi" atau "Keamanan".</li>
                        <li>Pilih "Hapus data penjelajahan" atau "Hapus cookie".</li>
                        <li>Pilih cookie dan data situs.</li>
                        <li>Konfirmasi tindakan tersebut.</li>
                    </ol>

                    <p>
                        Jika masih mengalami kendala,
                        <b>coba gunakan browser lain</b>
                        atau datang ke
                        <a href="https://lpsi.umpo.ac.id" target="_blank" rel="noopener noreferrer">
                            LPSI
                        </a>
                        untuk bantuan lebih lanjut.
                    </p>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        OK
                    </button>

                </div>

            </div>

        </div>

    </div>


    <?= $this->include('partials/vendor-scripts') ?>

    <script src="/assets/libs/particles.js/particles.js"></script>
    <script src="/assets/js/pages/particles.app.js"></script>

    <script>
    window.addEventListener('load', function() {

        const modalElement = document.getElementById('secondmodal');

        if (!modalElement) {
            return;
        }

        const modal = new bootstrap.Modal(modalElement);

        modal.show();

    });
    </script>

</body>

</html>