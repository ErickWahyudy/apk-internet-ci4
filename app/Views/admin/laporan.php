<?= $this->include('/partials/main') ?>

<head>
    <?php echo view('/partials/title-meta', ['title' => 'Laporan Keuangan']); ?>
    <?= $this->include('/partials/head-css') ?>
    <link rel="stylesheet" href="<?= base_url('assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') ?>">
    <style>
    .laporan-info {
        border-left: 4px solid #0ab39c;
        background: #f3fbf9;
        padding: 15px;
        margin-bottom: 20px;
    }

    .laporan-tahun {
        background: #f3f6f9;
        font-weight: 600;
    }

    .laporan-nominal {
        text-align: right !important;
        white-space: nowrap;
    }

    .laporan-total {
        font-weight: 700;
        background: #e8f6f2;
    }

    #tableLaporan {
        width: 100% !important;
    }

    #tableLaporan thead th {
        text-align: center !important;
        vertical-align: middle !important;
    }

    #tableLaporan tbody td:first-child,
    #tableLaporan tbody td:nth-child(2) {
        text-align: center !important;
        vertical-align: middle !important;
    }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('/partials/menu') ?>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?php echo view('/partials/page-title', ['pagetitle' => 'Administrator', 'title' => 'Laporan Keuangan']); ?>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Laporan Pemasukan dan Pengeluaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="laporan-info">
                                <h5><i class="ri-information-line me-1"></i> Laporan Keuangan Tahunan</h5>
                                <p class="mb-0">
                                    Ringkasan pemasukan, pengeluaran, dan pendapatan bersih berdasarkan data transaksi
                                    setiap tahun.
                                </p>
                            </div>
                            <div class="table-responsive">
                                <table id="tableLaporan"
                                    class="table table-bordered table-striped table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:70px">No</th>
                                            <th>Tahun</th>
                                            <th>Pemasukan</th>
                                            <th>Pengeluaran</th>
                                            <th>Total Pendapatan Bersih</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; ?>
                                        <?php foreach ($years_range as $year): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td class="laporan-tahun">Laporan Tahun <?= esc($year) ?></td>
                                            <td class="laporan-nominal">
                                                <?= 'Rp ' . number_format((float) ($data[$year]['sum_tagihanLS'] ?? 0), 2, ',', '.') ?>
                                            </td>
                                            <td class="laporan-nominal">
                                                <?= 'Rp ' . number_format((float) ($data[$year]['pengeluaran'] ?? 0), 2, ',', '.') ?>
                                            </td>
                                            <td class="laporan-nominal laporan-total">
                                                <?= 'Rp ' . number_format((float) ($data[$year]['pendapatan_bersih'] ?? 0), 2, ',', '.') ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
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
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js') ?>"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof window.jQuery === 'undefined') {
            console.error('jQuery belum dimuat.');
            return;
        }
        if (typeof window.jQuery.fn.DataTable === 'undefined') {
            console.error('DataTables belum dimuat.');
            return;
        }
        window.jQuery('#tableLaporan').DataTable({
            pageLength: 25,
            lengthMenu: [
                [25, 50, 100, 500, 1000],
                [25, 50, 100, 500, 1000]
            ],
            ordering: true,
            searching: true,
            responsive: true,
            language: {
                lengthMenu: 'Tampilkan _MENU_ data',
                search: 'Cari:',
                zeroRecords: 'Data tidak ditemukan',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(difilter dari _MAX_ data)',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });
    });
    </script>
</body>

</html>