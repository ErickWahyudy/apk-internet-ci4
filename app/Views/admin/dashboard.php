<?= $this->include('/partials/main') ?>

<head>
    <?= view('/partials/title-meta', ['title' => $title]) ?>
    <?= $this->include('/partials/head-css') ?>
    <style>
    .internet-stat-card {
        border: 0;
        border-radius: 12px;
        transition: transform .2s ease, box-shadow .2s ease;
        height: 100%;
    }

    .internet-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
    }

    .internet-stat-icon {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 25px;
    }

    .internet-stat-value {
        font-size: clamp(22px, 2vw, 30px);
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .internet-stat-label {
        color: var(--vz-secondary-color);
        font-size: 14px;
    }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('/partials/menu') ?>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?= view('/partials/page-title', [
                    'pagetitle' => 'Internet',
                    'title' => 'Dashboard Administrator'
                ]) ?>
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <div>
                                            <h4 class="mb-1">Dashboard Administrator</h4>
                                            <p class="text-muted mb-0">Ringkasan data dan keuangan layanan Internet</p>
                                        </div>
                                        <span class="badge bg-primary-subtle text-primary fs-6">
                                            Tahun <?= esc($ringkasan['tahun']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card internet-stat-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="internet-stat-label">Data Paket</div>
                                            <div class="internet-stat-value">
                                                <?= number_format($ringkasan['count_paket'], 0, ',', '.') ?></div>
                                        </div>
                                        <div class="internet-stat-icon bg-success-subtle text-success">
                                            <i class="ri-router-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card internet-stat-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="internet-stat-label">Pelanggan Aktif</div>
                                            <div class="internet-stat-value">
                                                <?= number_format($ringkasan['count_plg'], 0, ',', '.') ?></div>
                                        </div>
                                        <div class="internet-stat-icon bg-info-subtle text-info">
                                            <i class="ri-user-3-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card internet-stat-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="internet-stat-label">Tagihan Belum Lunas</div>
                                            <div class="internet-stat-value">
                                                <?= number_format($ringkasan['count_tagihanBL'], 0, ',', '.') ?></div>
                                        </div>
                                        <div class="internet-stat-icon bg-danger-subtle text-danger">
                                            <i class="ri-file-list-3-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card internet-stat-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="internet-stat-label">Tagihan Lunas</div>
                                            <div class="internet-stat-value">
                                                <?= number_format($ringkasan['count_tagihanLS'], 0, ',', '.') ?></div>
                                        </div>
                                        <div class="internet-stat-icon bg-warning-subtle text-warning">
                                            <i class="ri-checkbox-circle-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card internet-stat-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="internet-stat-label">Pendapatan Bersih Tahun
                                                <?= esc($ringkasan['tahun']) ?></div>
                                            <div class="internet-stat-value text-success">
                                                Rp <?= number_format($ringkasan['total_pendapatan'], 0, ',', '.') ?>
                                            </div>
                                        </div>
                                        <div class="internet-stat-icon bg-success-subtle text-success">
                                            <i class="ri-money-dollar-circle-line"></i>
                                        </div>
                                    </div>
                                    <small class="text-muted">Pembayaran lunas dikurangi pengeluaran lunas</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6 mb-3">
                            <div class="card internet-stat-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="internet-stat-label">Total Pengeluaran Tahun
                                                <?= esc($ringkasan['tahun']) ?></div>
                                            <div class="internet-stat-value text-danger">
                                                Rp <?= number_format($ringkasan['pengeluaran'], 0, ',', '.') ?>
                                            </div>
                                        </div>
                                        <div class="internet-stat-icon bg-danger-subtle text-danger">
                                            <i class="ri-wallet-3-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?= $this->include('/partials/footer') ?>
        </div>
    </div>
    <?= $this->include('/partials/customizer') ?>
    <?= $this->include('/partials/vendor-scripts') ?>
    <script src="/assets/js/app.js"></script>
</body>

</html>