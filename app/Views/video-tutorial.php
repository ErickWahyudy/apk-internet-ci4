<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'Tutorial']); ?>
    <?= $this->include('partials/head-css') ?>
</head>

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
                                        <div class="col-xxl-12 align-self-center">
                                            <div class="py-4">
                                                <h4 class="display-6 coming-soon-text">Video Tutorial SIPUSDA</h4>
                                                <p class="text-success fs-15 mt-3">
                                                    Berikut adalah penjelasan lengkap fitur-fitur aplikasi SIPUSDA yang
                                                    mencakup modul PMB, Akademik, LPPM, SDM, Sertifikasi, dan lainnya.
                                                </p>

                                                <!-- Tambahkan iframe video YouTube di sini -->
                                                <div class="col-lg-12">
                                                    <iframe width="100%" height="720"
                                                        src="https://www.youtube.com/embed/LXXhey1VChs"
                                                        title="YouTube video player" frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                        allowfullscreen>
                                                    </iframe>
                                                </div>
                                                <!-- End iframe video -->

                                                <div class="hstack flex-wrap gap-2">
                                                    <button type="button"
                                                        class="btn btn-primary btn-label rounded-pill">
                                                        <i
                                                            class="ri-mail-line label-icon align-middle rounded-pill fs-16 me-2"></i>
                                                        Hubungi Kami
                                                    </button>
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
                            <!-- ... (bagian lain tidak berubah) ... -->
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