<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'Buat Tagihan Bulanan']); ?>
    <?= $this->include('partials/head-css') ?>
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <style>
    .tagihan-card {
        border-radius: 12px
    }

    .tagihan-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px
    }

    .tagihan-filter {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap
    }

    .tagihan-filter .form-select {
        min-width: 140px
    }

    .table-tagihan th {
        white-space: nowrap
    }

    .table-tagihan td {
        vertical-align: middle
    }

    .tarif-input {
        min-width: 120px;
        text-align: right
    }

    .status-aktif {
        background: #d1f2e5;
        color: #198754;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px
    }

    .tagihan-info {
        font-size: 13px;
        color: #878a99
    }

    .btn-buat-tagihan {
        min-width: 180px
    }

    @media(max-width:576px) {
        .tagihan-filter {
            width: 100%
        }

        .tagihan-filter .form-select {
            width: 100%
        }

        .btn-buat-tagihan {
            width: 100%
        }
    }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('partials/menu') ?>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0"><?= esc($judul ?? 'Buat Tagihan Bulanan') ?></h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a
                                                href="<?= site_url('internet/admin/paket') ?>">Administrator</a></li>
                                        <li class="breadcrumb-item">Tagihan Bulanan</li>
                                        <li class="breadcrumb-item active">Buat Tagihan</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card tagihan-card">
                                <div class="card-header">
                                    <div class="tagihan-header">
                                        <div>
                                            <h5 class="card-title mb-1">Buat Tagihan Bulanan</h5>
                                            <div class="tagihan-info">Pembuatan tagihan untuk seluruh pelanggan dengan
                                                status aktif.</div>
                                        </div>
                                        <button type="button" class="btn btn-light" id="btnRefresh">
                                            <i class="ri-refresh-line me-1"></i> Refresh Data
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <form id="formBuatTagihan">
                                        <?= csrf_field() ?>
                                        <div class="row g-3 mb-4">
                                            <div class="col-md-3">
                                                <label for="bulan" class="form-label">Bulan Tagihan</label>
                                                <select name="bulan" id="bulan" class="form-select" required>
                                                    <option value="">-- Pilih Bulan --</option>
                                                    <?php foreach (($bulan ?? []) as $bln): ?>
                                                    <option value="<?= esc($bln['id_bulan']) ?>"
                                                        <?= (string)$bln['id_bulan'] === (string)($bulan_sekarang ?? date('m')) ? 'selected' : '' ?>>
                                                        <?= esc(ucfirst($bln['bulan'])) ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="tahun" class="form-label">Tahun Tagihan</label>
                                                <select name="tahun" id="tahun" class="form-select" required>
                                                    <option value="">-- Pilih Tahun --</option>
                                                    <?php for ($y = (int)($tahun ?? date('Y')); $y >= 2020; $y--): ?>
                                                    <option value="<?= $y ?>"
                                                        <?= $y === (int)($tahun ?? date('Y')) ? 'selected' : '' ?>>
                                                        <?= $y ?>
                                                    </option>
                                                    <?php endfor; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-6 d-flex align-items-end">
                                                <div class="alert alert-info mb-0 w-100">
                                                    <i class="ri-information-line me-1"></i>
                                                    Tagihan dibuat berdasarkan tarif paket masing-masing pelanggan.
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                            <div>
                                                <h6 class="mb-1">Daftar Pelanggan Aktif</h6>
                                                <span class="tagihan-info">
                                                    Total pelanggan: <strong
                                                        id="totalPelanggan"><?= count($data ?? []) ?></strong>
                                                </span>
                                            </div>
                                            <button type="submit" class="btn btn-success btn-buat-tagihan"
                                                id="btnBuatTagihan">
                                                <i class="ri-file-add-line me-1"></i> Buat Tagihan
                                            </button>
                                        </div>

                                        <div class="table-responsive">
                                            <table id="tablePelanggan"
                                                class="table table-bordered table-striped table-hover table-tagihan align-middle w-100">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>No</th>
                                                        <th>ID Pelanggan</th>
                                                        <th>Nama Pelanggan</th>
                                                        <th>Email</th>
                                                        <th>Paket</th>
                                                        <th>Tarif Tagihan (Rp)</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($data)): ?>
                                                    <?php $no = 1; ?>
                                                    <?php foreach ($data as $pelanggan): ?>
                                                    <tr>
                                                        <td><?= $no++ ?></td>
                                                        <td>
                                                            <?= esc($pelanggan['id_pelanggan']) ?>
                                                            <input type="hidden" name="id_pelanggan[]"
                                                                value="<?= esc($pelanggan['id_pelanggan']) ?>">
                                                        </td>
                                                        <td><?= esc($pelanggan['nama'] ?? '') ?></td>
                                                        <td><?= esc($pelanggan['email'] ?? '') ?></td>
                                                        <td><?= esc($pelanggan['paket'] ?? '') ?></td>
                                                        <td>
                                                            <input type="hidden" name="tarif[]"
                                                                value="<?= esc($pelanggan['tarif'] ?? 0) ?>">
                                                            <span
                                                                class="tarif-display"><?= number_format((float)($pelanggan['tarif'] ?? 0), 0, ',', '.') ?></span>
                                                        </td>
                                                        <td><span
                                                                class="status-aktif"><?= esc($pelanggan['status_plg'] ?? 'Aktif') ?></span>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                    <?php else: ?>
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">
                                                            Tidak ada pelanggan aktif yang ditemukan.
                                                        </td>
                                                    </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="d-flex justify-content-end mt-3">
                                            <button type="submit" class="btn btn-success btn-buat-tagihan"
                                                id="btnBuatTagihanBawah">
                                                <i class="ri-file-add-line me-1"></i> Buat Tagihan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?= $this->include('partials/footer') ?>
        </div>
    </div>

    <button onclick="topFunction()" class="btn btn-danger btn-icon" id="back-to-top">
        <i class="ri-arrow-up-line"></i>
    </button>

    <?= $this->include('partials/vendor-scripts') ?>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    $(document).ready(function() {
        const apiBuatTagihan = "<?= site_url('home/api/v1/tagihan/buat') ?>";
        const urlHalaman = "<?= site_url('admin-tagihan-buat') ?>";


        const toast = (icon, title) => Swal.fire({
            toast: true,
            position: "top-end",
            icon: icon,
            title: title,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });

        $('#btnRefresh').on('click', function() {
            window.location.href = urlHalaman;
        });

        $('#formBuatTagihan').on('submit', function(e) {
            e.preventDefault();

            const bulan = $('#bulan').val();
            const tahun = $('#tahun').val();
            const totalPelanggan = $('input[name="id_pelanggan[]"]').length;

            if (!bulan || !tahun) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Silakan pilih bulan dan tahun tagihan.'
                });
                return;
            }

            if (totalPelanggan < 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Tidak ada pelanggan aktif yang dapat dibuatkan tagihan.'
                });
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Buat Tagihan',
                html: 'Buat tagihan untuk <strong>' + totalPelanggan +
                    '</strong> pelanggan aktif pada bulan yang dipilih?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Buat Tagihan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#198754'
            }).then(function(result) {
                if (!result.isConfirmed) {
                    return;
                }

                const form = document.getElementById('formBuatTagihan');
                const formData = new FormData(form);

                $('#btnBuatTagihan, #btnBuatTagihanBawah').prop('disabled', true);
                Swal.fire({
                    title: 'Memproses Tagihan',
                    text: 'Mohon tunggu, sistem sedang membuat tagihan bulanan.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading()
                });

                fetch(apiBuatTagihan, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(async function(response) {
                        const result = await response.json();

                        if (!response.ok || !result.status) {
                            throw new Error(result.message ||
                                'Gagal membuat tagihan bulanan.');
                        }

                        return result;
                    })
                    .then(function(result) {
                        const d = result.data || {};

                        Swal.fire({
                            icon: 'success',
                            title: 'Pembuatan Tagihan Selesai',
                            html: '<div class="text-start">' +
                                '<p>' + (result.message ||
                                    'Tagihan berhasil diproses.') + '</p>' +
                                '<hr>' +
                                '<p>Berhasil dibuat: <strong>' + (d.berhasil || 0) +
                                '</strong></p>' +
                                '<p>Tagihan sudah ada: <strong>' + (d.duplikat ||
                                    0) + '</strong></p>' +
                                '<p>Gagal: <strong>' + (d.gagal || 0) +
                                '</strong></p>' +
                                '</div>',
                            confirmButtonText: 'OK'
                        }).then(function() {
                            window.location.reload();
                        });
                    })
                    .catch(function(error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Membuat Tagihan',
                            text: error.message ||
                                'Terjadi kesalahan saat membuat tagihan.'
                        });
                    })
                    .finally(function() {
                        $('#btnBuatTagihan, #btnBuatTagihanBawah').prop('disabled', false);
                    });
            });
        });
    });
    </script>
</body>

</html>