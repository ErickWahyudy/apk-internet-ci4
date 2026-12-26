<?= $this->include('partials/main') ?>

<head>
    <?= $this->include('partials/title-meta', ['title' => $title]) ?>
    <?= $this->include('partials/head-css') ?>
</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('partials/menu') ?>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?= $this->include('partials/page-title', ['pagetitle' => $pagetitle, 'title' => $title]) ?>
                    <?php if (session()->getFlashdata('pesan')): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <?= esc(session()->getFlashdata('pesan')) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-xl-6 col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <p class="text-uppercase fw-medium text-muted mb-0">Tagihan Bulanan</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-0">
                                                <?= esc($dashboard['count_tagihanBL'] ?? 0) ?>
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="<?= base_url('pelanggan/tagihan') ?>"
                                            class="btn btn-sm btn-primary">Lihat Tagihan <i
                                                class="ri-arrow-right-line align-middle"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <p class="text-uppercase fw-medium text-muted mb-0">Tagihan Lain</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-0">
                                                <?= esc($dashboard['count_tagihanBL_lain'] ?? 0) ?>
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a href="<?= base_url('pelanggan/tagihan-lain') ?>"
                                            class="btn btn-sm btn-primary">Lihat Tagihan <i
                                                class="ri-arrow-right-line align-middle"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Tagihan Terakhir</h4>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($dashboard['tagihan'])): ?>
                                    <?php $tagihan = $dashboard['tagihan']; ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>ID Paket</th>
                                                    <th>ID Tagihan</th>
                                                    <th>Keterangan</th>
                                                    <th>Tagihan</th>
                                                    <th>Status</th>
                                                    <th>Tanggal Bayar</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><?= esc($tagihan['id_paket'] ?? '-') ?></td>
                                                    <td><?= esc($tagihan['id_tagihan'] ?? '-') ?></td>
                                                    <td>Iuran Hotspot WiFi Bulan <?= esc($tagihan['bulan'] ?? '-') ?> /
                                                        <?= esc($tagihan['tahun'] ?? '-') ?></td>
                                                    <td>Rp
                                                        <?= number_format((float) ($tagihan['tagihan'] ?? 0), 2, ',', '.') ?>
                                                    </td>
                                                    <td>
                                                        <?php if (($tagihan['status'] ?? '') == 'BL'): ?>
                                                        <span class="badge bg-danger">Belum Bayar</span>
                                                        <?php elseif (($tagihan['status'] ?? '') == 'LS'): ?>
                                                        <span class="badge bg-success">Lunas</span>
                                                        <?php else: ?>
                                                        <span
                                                            class="badge bg-secondary"><?= esc($tagihan['status'] ?? '-') ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (($tagihan['tgl_bayar'] ?? '') == '0000-00-00' || empty($tagihan['tgl_bayar'])): ?>
                                                        <a href="<?= base_url('other/tagihan/' . ($tagihan['uuid'] ?? '')) ?>"
                                                            class="btn btn-sm btn-success">Bayar Sekarang</a>
                                                        <?php else: ?>
                                                        <?= esc(date('d-m-Y', strtotime($tagihan['tgl_bayar']))) ?>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php else: ?>
                                    <div class="alert alert-info mb-0">Belum ada data tagihan.</div>
                                    <?php endif; ?>
                                    <div class="mt-3">
                                        <a href="<?= base_url('pelanggan/tagihan') ?>" class="btn btn-primary">Lihat
                                            Semua Tagihan</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Informasi Pelanggan</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th width="60">No</th>
                                                    <th>Informasi</th>
                                                    <th>Berkas</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($dashboard['informasi'])): ?>
                                                <?php $no = 1; ?>
                                                <?php foreach ($dashboard['informasi'] as $info): ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= esc($info['informasi'] ?? '-') ?></td>
                                                    <td>
                                                        <?php if (!empty($info['berkas'])): ?>
                                                        <a href="<?= base_url('themes/file_informasi/' . $info['berkas']) ?>"
                                                            target="_blank" rel="noopener noreferrer"
                                                            class="btn btn-sm btn-primary">Lihat Berkas</a>
                                                        <?php else: ?>
                                                        -
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php else: ?>
                                                <tr>
                                                    <td colspan="3" class="text-center">Belum ada informasi.</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-3">
                                        <a href="<?= base_url('pelanggan/informasi') ?>" class="btn btn-primary">Help
                                            Desk</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?= $this->include('partials/footer') ?>
        </div>
    </div>
    <?= $this->include('partials/customizer') ?>
    <?= $this->include('partials/vendor-scripts') ?>
</body>

</html>