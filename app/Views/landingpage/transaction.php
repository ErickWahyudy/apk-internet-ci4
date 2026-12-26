<?= $this->include('landingpage/header') ?>

<!-- Page Header Start -->
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-4 text-white animated slideInDown mb-3">Transaction</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                <li class="breadcrumb-item text-primary active" aria-current="page">Transaction</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->


<!-- Transaction Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h6 class="section-title bg-white text-center text-primary px-3">Transaction</h6>
            <h1 class="display-6 mb-4">What Our transaction say</h1>
        </div>
        <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
            <div class="testimonial-item bg-light rounded p-4">
                <div class="d-flex align-items-center mb-4">
                    <img class="flex-shrink-0 rounded-square border p-1" style="width:50%"
                        src="../dist/img/transferbank.png" alt="">
                    <div class="ms-4">
                        <h5 class="mb-1">Transfer Antar Bank</h5>
                        <span>Payment</span>
                    </div>
                </div>

            </div>
            <div class="testimonial-item bg-light rounded p-4">
                <div class="d-flex align-items-center mb-4">
                    <img class="flex-shrink-0 rounded-square border p-1" style="width:50%" src="../dist/img/dana.png"
                        alt="">
                    <div class="ms-4">
                        <h5 class="mb-1">Dana</h5>
                        <span>Payment</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-item bg-light rounded p-4">
                <div class="d-flex align-items-center mb-4">
                    <img class="flex-shrink-0 rounded-square border p-1" style="width:50%" src="../dist/img/linkaja.png"
                        alt="">
                    <div class="ms-4">
                        <h5 class="mb-1">LinkAja</h5>
                        <span>Payment</span>
                    </div>
                </div>

            </div>
            <div class="testimonial-item bg-light rounded p-4">
                <div class="d-flex align-items-center mb-4">
                    <img class="flex-shrink-0 rounded-square border p-1" style="width:50%"
                        src="../dist/img/shopeepay.png" alt="">
                    <div class="ms-4">
                        <h5 class="mb-1">ShopeePay</h5>
                        <span>Payment</span>
                    </div>
                </div>

            </div>
            <div class="testimonial-item bg-light rounded p-4">
                <div class="d-flex align-items-center mb-4">
                    <img class="flex-shrink-0 rounded-square border p-1" style="width:50%"
                        src="../dist/img/alfamart.png" alt="">
                    <div class="ms-4">
                        <h5 class="mb-1">Alfamart</h5>
                        <span>Payment</span>
                    </div>
                </div>

            </div>
            <div class="testimonial-item bg-light rounded p-4">
                <div class="d-flex align-items-center mb-4">
                    <img class="flex-shrink-0 rounded-square border p-1" style="width:50%"
                        src="../dist/img/indomaret.png" alt="">
                    <div class="ms-4">
                        <h5 class="mb-1">Indomart</h5>
                        <span>Payment</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Transaction End -->

<?= $this->include('landingpage/footer') ?>