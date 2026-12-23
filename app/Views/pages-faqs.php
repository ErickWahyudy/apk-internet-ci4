<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'FAQs']); ?>
    <?= $this->include('partials/head-css') ?>
</head>

<?php
$roles = session()->get('roles');
?>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">

        <?= $this->include('partials/menu') ?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">

                    <!-- Introduction Section -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card rounded-0 bg-success-subtle mx-n4 mt-n4 border-top">
                                <div class="px-4">
                                    <div class="row">
                                        <div class="col-xxl-5 align-self-center">
                                            <div class="py-4">
                                                <h4 class="display-6 coming-soon-text">Frequently Asked Questions</h4>
                                                <p class="text-success fs-15 mt-3">
                                                    Berikut adalah penjelasan fitur-fitur utama aplikasi
                                                    <b>Single Sign-On (SSO) Universitas Muhammadiyah Ponorogo</b>.
                                                    Temukan jawaban atas pertanyaan umum terkait penggunaan aplikasi,
                                                    fitur-fitur utama, serta panduan untuk memaksimalkan pengalaman Anda
                                                    dalam mengakses layanan digital kampus. Jika Anda memiliki
                                                    pertanyaan lain atau membutuhkan bantuan lebih lanjut, jangan ragu
                                                    untuk menghubungi tim support kami melalui tombol di bawah ini.
                                                </p>
                                                <div class="hstack flex-wrap gap-2">
                                                    <a href="mailto:lpsi@umpo.ac.id">
                                                        <button type="button"
                                                            class="btn btn-primary btn-label rounded-pill">
                                                            <i
                                                                class="ri-mail-line label-icon align-middle rounded-pill fs-16 me-2"></i>
                                                            Hubungi Kami
                                                        </button>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xxl-3 ms-auto">
                                            <div class="mb-n5 pb-1 faq-img d-none d-xxl-block">
                                                <img src="/assets/images/faq-img.png" alt="" class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Sections -->
                            <div class="row justify-content-evenly mb-4">

                                <!-- Dashboard Section -->
                                <div class="col-lg-4">
                                    <div class="mt-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="flex-shrink-0 me-1">
                                                <i class="mdi mdi-home fs-24 align-middle text-info me-1"></i>
                                            </div>
                                            <h5 class="fs-16 mb-0 fw-semibold">Dashboard</h5>
                                        </div>
                                        <div class="accordion accordion-border-box" id="dashboard-accordion">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="dashboard-headingOne">
                                                    <button class="accordion-button" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#dashboard-collapseOne" aria-expanded="true"
                                                        aria-controls="dashboard-collapseOne">
                                                        Apa fitur Dashboard?
                                                    </button>
                                                </h2>
                                                <div id="dashboard-collapseOne" class="accordion-collapse collapse show"
                                                    data-bs-parent="#dashboard-accordion">
                                                    <div class="accordion-body">
                                                        Halaman Dashboard menampilkan menu utama yang dapat diakses oleh
                                                        pengguna sesuai dengan peran dan hak akses yang dimiliki.
                                                        Menu-menu ini mencakup berbagai layanan digital kampus yang
                                                        terintegrasi dengan sistem Single Sign-On (SSO) Universitas
                                                        Muhammadiyah Ponorogo.
                                                        Pengguna dapat dengan mudah mengakses layanan seperti portal
                                                        akademik,
                                                        sistem informasi kepegawaian, perpustakaan digital, dan layanan
                                                        lainnya melalui halaman Dashboard ini
                                                        tanpa perlu login ulang ke masing-masing layanan tersebut.

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php if (in_array('karyawan', $roles) || in_array('dosen', $roles) || in_array('/ketua', $roles) || in_array('/administrator', $roles)): ?>
                                <!-- Akun Profile -->
                                <div class="col-lg-4">
                                    <div class="mt-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="flex-shrink-0 me-1">
                                                <i
                                                    class="mdi mdi-account-cog-outline fs-24 align-middle text-info me-1"></i>
                                            </div>
                                            <h5 class="fs-16 mb-0 fw-semibold">Akun Profil</h5>
                                        </div>
                                        <div class="accordion accordion-border-box" id="akun-accordion">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="akun-headingOne">
                                                    <button class="accordion-button" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#akun-collapseOne"
                                                        aria-expanded="true" aria-controls="akun-collapseOne">
                                                        Bagaimana cara mengelola akun profil?
                                                    </button>
                                                </h2>
                                                <div id="akun-collapseOne" class="accordion-collapse collapse"
                                                    data-bs-parent="#akun-accordion">
                                                    <div class="accordion-body">
                                                        Menu Akun Profil digunakan untuk mengelola informasi akun
                                                        pengguna, seperti nama, email, no.telp, alamat, dan
                                                        lainnya. Pengguna dapat memperbarui informasi profil sesuai
                                                        kebutuhan. Pastikan untuk menyimpan perubahan setelah melakukan
                                                        pembaruan agar informasi profil Anda tetap terbaru.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="akun-headingTwo">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#akun-collapseTwo"
                                                        aria-expanded="false" aria-controls="akun-collapseTwo">
                                                        Bagaimana cara mengganti password?
                                                    </button>
                                                </h2>
                                                <div id="akun-collapseTwo" class="accordion-collapse collapse"
                                                    data-bs-parent="#akun-accordion">
                                                    <div class="accordion-body">
                                                        Untuk mengganti password, buka menu Akun Profil, lalu pilih opsi
                                                        "Ganti Password". Masukkan password baru dan konfirmasi password
                                                        baru tersebut. Pastikan password baru memenuhi kriteria keamanan
                                                        yang ditetapkan. Setelah itu, simpan perubahan untuk memperbarui
                                                        password Anda.
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="akun-headingFour">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#akun-collapseFour"
                                                        aria-expanded="false" aria-controls="akun-collapseFour">
                                                        Perekaman Wajah (Face Recognition)
                                                    </button>
                                                </h2>
                                                <div id="akun-collapseFour" class="accordion-collapse collapse"
                                                    data-bs-parent="#akun-accordion">
                                                    <div class="accordion-body">
                                                        Perekaman wajah (Face Recognition) digunakan untuk keperluan
                                                        verifikasi identitas saat login ke sistem. Informasi wajah Anda
                                                        akan disimpan secara aman dan hanya digunakan untuk tujuan
                                                        autentikasi. Serta digunakan tendik untuk presensi kegiatan di
                                                        lingkungan kampus. Pastikan untuk mengikuti petunjuk perekaman
                                                        wajah dengan benar agar proses verifikasi berjalan lancar.
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="akun-headingThree">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#akun-collapseThree"
                                                        aria-expanded="false" aria-controls="akun-collapseThree">
                                                        Bagaimana cara melakukan presensi harian berbasis Face ID?
                                                    </button>
                                                </h2>
                                                <div id="akun-collapseThree" class="accordion-collapse collapse"
                                                    data-bs-parent="#akun-accordion">
                                                    <div class="accordion-body">
                                                        Untuk melakukan presensi harian berbasis Face ID, buka menu
                                                        Presensi Harian, lalu ikuti petunjuk untuk melakukan perekaman
                                                        wajah. Pastikan pencahayaan kamera jelas dan background tidak
                                                        terlalu ramai. Ikuti instruksi setiap tahap perekaman agar
                                                        hasil verifikasi optimal.
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (in_array('mahasiswa', $roles) || in_array('/administrator', $roles)): ?>
                                <!-- Akun Profile -->
                                <div class="col-lg-4">
                                    <div class="mt-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="flex-shrink-0 me-1">
                                                <i
                                                    class="mdi mdi-account-cog-outline fs-24 align-middle text-info me-1"></i>
                                            </div>
                                            <h5 class="fs-16 mb-0 fw-semibold">Memperbarui Profil Mahasiswa</h5>
                                            <span class="badge bg-info-subtle text-info ms-2">Mahasiswa</span>
                                        </div>
                                        <div class="accordion accordion-border-box" id="akun-mhs-accordion">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="akun-mhs-headingOne">
                                                    <button class="accordion-button" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#akun-mhs-collapseOne"
                                                        aria-expanded="true" aria-controls="akun-mhs-collapseOne">
                                                        Bagaimana cara memperbarui profil mahasiswa?
                                                    </button>
                                                </h2>
                                                <div id="akun-mhs-collapseOne" class="accordion-collapse collapse"
                                                    data-bs-parent="#akun-mhs-accordion">
                                                    <div class="accordion-body">
                                                        Untuk memperbarui profil saat ini hanya dapat dilakukan pada
                                                        aplikasi Simtik. Pastikan untuk login
                                                        menggunakan akun SSO Anda, lalu navigasikan ke bagian profil
                                                        untuk melakukan pembaruan informasi seperti nama, email, nomor
                                                        telepon, dan lainnya. Setelah melakukan perubahan, pastikan
                                                        untuk menyimpan pembaruan agar informasi profil Anda tetap
                                                        terbaru.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="akun-mhs-headingThree">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#akun-mhs-collapseThree" aria-expanded="false"
                                                        aria-controls="akun-mhs-collapseThree">
                                                        Ganti password mahasiswa
                                                    </button>
                                                </h2>
                                                <div id="akun-mhs-collapseThree" class="accordion-collapse collapse"
                                                    data-bs-parent="#akun-mhs-accordion">
                                                    <div class="accordion-body">
                                                        Untuk mengganti password saat ini hanya dapat dilakukan pada
                                                        aplikasi Simtik. Pastikan untuk login
                                                        menggunakan akun SSO Anda, lalu navigasikan ke bagian pengaturan
                                                        akun untuk melakukan pembaruan password. Masukkan password baru
                                                        dan konfirmasi password baru tersebut. Pastikan password baru
                                                        memenuhi kriteria keamanan yang ditetapkan. Setelah itu, simpan
                                                        perubahan untuk memperbarui password Anda.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="akun-mhs-headingTwo">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#akun-mhs-collapseTwo"
                                                        aria-expanded="false" aria-controls="akun-mhs-collapseTwo">
                                                        Apakah pembaruan profil mahasiswa mempengaruhi layanan lain?
                                                    </button>
                                                </h2>
                                                <div id="akun-mhs-collapseTwo" class="accordion-collapse collapse"
                                                    data-bs-parent="#akun-mhs-accordion">
                                                    <div class="accordion-body">
                                                        Pembaruan profil mahasiswa akan mempengaruhi informasi yang
                                                        ditampilkan di berbagai layanan digital kampus yang terintegrasi
                                                        dengan sistem Single Sign-On (SSO). Pastikan untuk memperbarui
                                                        informasi profil Anda secara akurat agar dapat menikmati layanan
                                                        digital kampus dengan lancar dan sesuai dengan kebutuhan Anda.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="akun-mhs-headingFour">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#akun-mhs-collapseFour" aria-expanded="false"
                                                        aria-controls="akun-mhs-collapseFour">
                                                        Perekaman Wajah (Face Recognition)
                                                    </button>
                                                </h2>
                                                <div id="akun-mhs-collapseFour" class="accordion-collapse collapse"
                                                    data-bs-parent="#akun-mhs-accordion">
                                                    <div class="accordion-body">
                                                        Perekaman wajah (Face Recognition) digunakan untuk keperluan
                                                        verifikasi identitas saat login ke sistem. Informasi wajah Anda
                                                        akan disimpan secara aman dan hanya digunakan untuk tujuan
                                                        autentikasi. Pastikan untuk mengikuti petunjuk perekaman
                                                        wajah dengan benar agar proses verifikasi berjalan lancar.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                            </div>
                            <!-- End FAQ Sections -->
                        </div>
                    </div>
                </div>
            </div>
            <?= $this->include('partials/footer') ?>
        </div>
    </div>
    <?= $this->include('partials/customizer') ?>
    <?= $this->include('partials/vendor-scripts') ?>
    <script src="/assets/js/app.js"></script>
</body>

</html>