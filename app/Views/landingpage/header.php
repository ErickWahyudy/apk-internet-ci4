    <?php
$currentUri = trim(uri_string(), '/');
$currentSegment = explode('/', $currentUri)[0] ?? '';
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <title><?= $judul ?></title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta name="keywords"
            content="wifi kassandra my id, kassandra my id, kassandra wifi, kassandra, kassandra hd production, KASSANDRA, KASSANDRA HD PRODUCTION">
        <meta name="description"
            content="Layanan hotspot wifi unlimited 24 jam non stop tanpa lemot kecuali saat wifi down">
        <meta name="author" content="KASSANDRA, KASSANDRA HD PRODUCTION">
        <meta content='index,follow' name='robots' />

        <link rel="manifest" href="<?= base_url('static/manifest.json') ?>">

        <!-- Favicon -->
        <link href="<?= base_url('themes/kassandra-wifi') ?>/img/favicon.ico" rel="icon">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap"
            rel="stylesheet">

        <!-- Icon Font Stylesheet -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="<?= base_url('themes/kassandra-wifi') ?>/lib/animate/animate.min.css" rel="stylesheet">
        <link href="<?= base_url('themes/kassandra-wifi') ?>/lib/owlcarousel/assets/owl.carousel.min.css"
            rel="stylesheet">
        <link href="<?= base_url('themes/kassandra-wifi') ?>/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

        <!-- Customized Bootstrap Stylesheet -->
        <link href="<?= base_url('themes/kassandra-wifi') ?>/css/bootstrap.min.css" rel="stylesheet">

        <!--Stylesheet -->
        <link href="<?= base_url('themes/kassandra-wifi') ?>/css/style.css" rel="stylesheet">

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

        <!-- sweetalert -->
        <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.min.css'>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.all.min.js"></script>
    </head>

    <body>
        <!-- Spinner Start -->
        <!-- <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border position-relative text-primary" style="width: 6rem; height: 6rem;" role="status"></div>
            <i class="fa fa-wifi fa-2x text-primary position-absolute top-50 start-50 translate-middle"></i>
        </div> -->
        <!-- Spinner End -->


        <!-- Topbar Start -->
        <!-- <div class="container-fluid bg-light px-0 wow fadeIn" data-wow-delay="0.1s">
            <div class="row gx-0 align-items-center d-none d-lg-flex">
                <div class="col-lg-6 px-5 text-start">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a class="small text-secondary" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="small text-secondary" href="#">Career</a></li>
                        <li class="breadcrumb-item"><a class="small text-secondary" href="#">Terms</a></li>
                        <li class="breadcrumb-item"><a class="small text-secondary" href="#">Privacy</a></li>
                    </ol>
                </div>
                <div class="col-lg-6 px-5 text-end">
                    <small>Follow us:</small>
                    <div class="h-100 d-inline-flex align-items-center">
                        <a class="btn-square text-primary border-end rounded-0" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn-square text-primary border-end rounded-0" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn-square text-primary border-end rounded-0" href=""><i class="fab fa-linkedin-in"></i></a>
                        <a class="btn-square text-primary pe-0" href=""><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- Topbar End -->


        <!-- Brand & Contact Start -->
        <div class="container-fluid py-4 px-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="row align-items-center top-bar">
                <div class="col-lg-4 col-md-12 text-center text-lg-start">
                    <a href="" class="navbar-brand m-0 p-0">
                        <h1 class="fw-bold text-primary m-0"><i class="fa fa-wifi" aria-hidden="true"></i> KASSANDRAWIFI
                        </h1>
                        <!-- <img src="img/logo.png" alt="Logo"> -->
                    </a>
                </div>
                <div class="col-lg-8 col-md-7 d-none d-lg-block">
                    <div class="row">
                        <div class="col-4">
                            <div class="d-flex align-items-center justify-content-end">
                                <div class="flex-shrink-0 btn-lg-square border rounded-circle">
                                    <i class="far fa-clock text-primary"></i>
                                </div>
                                <div class="ps-3">
                                    <p class="mb-2">Jam layanan</p>
                                    <h6 class="mb-0">Senin - Jum'at, <br> 08:00 a.m - 16:00 p.m</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="d-flex align-items-center justify-content-end">
                                <div class="flex-shrink-0 btn-lg-square border rounded-circle">
                                    <i class="fa fa-phone text-primary"></i>
                                </div>
                                <div class="ps-3">
                                    <p class="mb-2">Call Us</p>
                                    <h6 class="mb-0"><a href="https://wa.me/6281456141227">0814 - 5614 - 1227</a></h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="d-flex align-items-center justify-content-end">
                                <div class="flex-shrink-0 btn-lg-square border rounded-circle">
                                    <i class="far fa-envelope text-primary"></i>
                                </div>
                                <div class="ps-3">
                                    <p class="mb-2">Email Us</p>
                                    <h6 class="mb-0"><a href="mailto:wifi@kassandra.my.id">wifi@kassandra.my.id</a></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Brand & Contact End -->


        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg bg-primary navbar-dark sticky-top py-lg-0 px-lg-5 wow fadeIn"
            data-wow-delay="0.1s">
            <a href="#" class="navbar-brand ms-3 d-lg-none">MENU</a>
            <button type="button" class="navbar-toggler me-3" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav me-auto p-3 p-lg-0">
                    <a href="landingpage" class="nav-item nav-link <?php if (service('uri')->getSegment(1) == "landingpage") {
                                                                        echo "active";
                                                                    } ?>">Home</a>
                    <a href="prices" class="nav-item nav-link <?php if (service('uri')->getSegment(1) == "prices") {
                                                                    echo "active";
                                                                } ?>">Paket Internet</a>
                    <a href="promo" class="nav-item nav-link <?php if (service('uri')->getSegment(1) == "promo") {
                                                                    echo "active";
                                                                } ?>">Promo</a>
                    <a href="about" class="nav-item nav-link <?php if (service('uri')->getSegment(1) == "about") {
                                                                    echo "active";
                                                                } ?>">About Us</a>
                    <!-- <a href="project" class="nav-item nav-link <?php if (service('uri')->getSegment(1) == "project") {
                                                                    echo "active";
                                                                } ?>">Projects</a> -->
                    <a href="speedtest" class="nav-item nav-link <?php if (service('uri')->getSegment(1) == "speedtest") {
                                                                        echo "active";
                                                                    } ?>">Speedtest</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu border-0 rounded-0 rounded-bottom m-0">
                            <!-- <a href="status_jaringan" class="dropdown-item <?php if (service('uri')->getSegment(1) == "status_jaringan") {
                                                                                echo "active";
                                                                            } ?>">Status
                                Jaringan</a> -->
                            <a href="feedback" class="dropdown-item <?php if (service('uri')->getSegment(1) == "feedback") {
                                                                        echo "active";
                                                                    } ?>">Feedback</a>
                            <a href="lapor" class="dropdown-item <?php if (service('uri')->getSegment(1) == "lapor") {
                                                                        echo "active";
                                                                    } ?>">Lapor ada
                                kendala</a>
                            <a href="feature" class="dropdown-item <?php if (service('uri')->getSegment(1) == "feature") {
                                                                        echo "active";
                                                                    } ?>">Features</a>
                            <a href="team" class="dropdown-item <?php if (service('uri')->getSegment(1) == "team") {
                                                                    echo "active";
                                                                } ?>">Our
                                Team</a>
                            <!-- <a href="testimonial" class="dropdown-item <?php if (service('uri')->getSegment(1) == "testimonial") {
                                                                            echo "active";
                                                                        } ?>">Testimonial</a> -->
                            <a href="404" class="dropdown-item <?php if (service('uri')->getSegment(1) == "404") {
                                                                    echo "active";
                                                                } ?>">404 Page</a>
                            <a href="pon" class="dropdown-item <?php if (service('uri')->getSegment(1) == "pon") {
                                                                    echo "active";
                                                                } ?>">Kalkulator PON</a>
                        </div>
                    </div>
                    <a href="contact" class="nav-item nav-link <?php if (service('uri')->getSegment(1) == "contact") {
                                                                    echo "active";
                                                                } ?>">Contact
                        Us</a>
                    <a href="login" class="nav-item nav-link <?php if (service('uri')->getSegment(1) == "login") {
                                                                    echo "active";
                                                                } ?>">Login App</a>
                </div>
                <!-- <a href="register" target="" class="btn btn-sm btn-light rounded-pill py-2 px-4">Daftar sekarang ?</a> -->
            </div>
        </nav>
        <!-- Navbar End -->