<?= $this->include('partials/main') ?>

<!DOCTYPE html>
<html lang="id">

<head>
    <?php echo view('partials/title-meta', array('title' => 'Data Keuangan')); ?>

    <?= $this->include('partials/head-css') ?>

    <!-- Sweet Alert CSS -->
    <link href="/assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('partials/menu') ?>

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?php echo view('partials/page-title', ['pagetitle' => 'Dashboard', 'title' => 'Data Keuangan (DUMMY)']); ?>

                    <!-- Kartu Keuangan -->
                    <div class="row">
                        <!-- Total Aset -->
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <p class="text-uppercase fw-semibold text-muted mb-0">Total Aset</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h5 class="text-success fs-14 mb-0">
                                                <i class="ri-arrow-right-up-line fs-13 align-middle"></i> <span
                                                    id="aset_tren">+12.5%</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-bold ff-secondary mb-4">Rp<span id="total_aset">0</span>
                                            </h4> <span class="text-muted">Total aset universitas</span>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light rounded fs-3">
                                                <i data-feather="book" class="text-info icon-dual-info"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                        <!-- Pemasukan -->
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <p class="text-uppercase fw-semibold text-muted mb-0">Pemasukan</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h5 class="text-success fs-14 mb-0">
                                                <i class="ri-arrow-right-up-line fs-13 align-middle"></i> <span
                                                    id="pemasukan_tren">+8.09%</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-bold ff-secondary mb-4">Rp<span
                                                    id="total_pemasukan">0</span></h4> <span class="text-muted">Total
                                                pemasukan</span>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light rounded fs-3">
                                                <i data-feather="dollar-sign" class="text-primary"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                        <!-- Pengeluaran -->
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <p class="text-uppercase fw-semibold text-muted mb-0">Pengeluaran</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h5 class="text-danger fs-14 mb-0">
                                                <i class="ri-arrow-right-down-line fs-13 align-middle"></i>
                                                <span id="pengeluaran_tren">-5.75%</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-bold ff-secondary mb-4">Rp<span
                                                    id="total_pengeluaran">0</span></h4>
                                            <span class="text-muted">Total pengeluaran</span>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light rounded fs-3">
                                                <i data-feather="check-square" class="text-danger"></i>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->

                        <!-- Sisa Saldo -->
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <p class="text-uppercase fw-semibold text-muted mb-0">Sisa Saldo</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <h5 class="text-success fs-14 mb-0">
                                                <i class="ri-arrow-right-up-line fs-13 align-middle"></i> <span
                                                    id="saldo_tren">+3.45%</span>
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-bold ff-secondary mb-4">Rp<span id="sisa_saldo">0</span>
                                            </h4>
                                            <span class="text-muted">Saldo akhir</span>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-light rounded fs-3">
                                                <i data-feather="credit-card" class="text-success"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div><!-- end card body -->
                            </div><!-- end card -->
                        </div><!-- end col -->
                    </div> <!-- end row-->

                    <!-- Grafik Pendapatan dan Pengeluaran per Tahun -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Grafik Pendapatan dan Pengeluaran per Tahun</h4>
                                </div>
                                <div class="card-body">
                                    <div id="chart-bar-line-combined" style="width: 100%; height: 400px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter untuk Data Table -->
                    <div class="row mb-3">
                        <div class="col-lg-2">
                            <label for="filter_tahun" class="form-label">Filter Tahun</label>
                            <select id="filter_tahun" class="form-select">
                                <option value="">Semua Tahun</option>
                                <!-- Opsi tahun akan diisi melalui JS -->
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label for="filter_bulan" class="form-label">Filter Bulan</label>
                            <select id="filter_bulan" class="form-select">
                                <option value="">Semua Bulan</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label for="filter_kategori" class="form-label">Filter Kategori</label>
                            <select id="filter_kategori" class="form-select">
                                <option value="">Semua Kategori</option>
                                <option value="Pemasukan">Pemasukan</option>
                                <option value="Pengeluaran">Pengeluaran</option>
                                <option value="Aset">Aset</option>
                                <option value="Saldo">Saldo</option>
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label for="filter_jenis" class="form-label">Filter Jenis</label>
                            <select id="filter_jenis" class="form-select">
                                <option value="">Semua Jenis</option>
                                <option value="Sekali">Sekali</option>
                                <option value="Berulang">Berulang</option>
                            </select>
                        </div>
                        <div class="col-lg-4 d-flex align-items-end">
                            <button id="reset_filters" class="btn btn-secondary">Reset Filter</button>
                        </div>
                    </div>

                    <!-- Data Table Keuangan -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Data Keuangan</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="keuangan_table"
                                            class="table table-bordered table-striped align-middle" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>ID</th>
                                                    <th>Kategori</th>
                                                    <th>Deskripsi</th>
                                                    <th>Jumlah (Rp)</th>
                                                    <th>Bulan</th>
                                                    <th>Jenis</th>
                                                    <th>Tanggal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Data akan diisi oleh DataTables -->
                                            </tbody>
                                        </table>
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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <!-- ECharts JS -->
    <script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <!-- PDFMake for DataTables -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <!-- JSZip for DataTables -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <?= $this->include('partials/customizer') ?>

    <?= $this->include('partials/vendor-scripts') ?>
    <!-- App JS -->
    <script src="/assets/js/app.js"></script>

    <!-- Script Utama -->
    <script>
        $(document).ready(function() {
            console.log("Document is ready");

            // Data Dummy Keuangan
            const financialData = [{
                    id: 'F001',
                    category: 'Pemasukan',
                    description: 'Sumbangan Alumni',
                    amount: 5000000,
                    date: '2023-01-15',
                    type: 'Sekali'
                },
                {
                    id: 'F002',
                    category: 'Pengeluaran',
                    description: 'Pembelian Peralatan Lab',
                    amount: 2000000,
                    date: '2023-02-10',
                    type: 'Sekali'
                },
                {
                    id: 'F003',
                    category: 'Pemasukan',
                    description: 'Biaya Kuliah Semester',
                    amount: 15000000,
                    date: '2023-03-05',
                    type: 'Berulang'
                },
                {
                    id: 'F004',
                    category: 'Pengeluaran',
                    description: 'Gaji Karyawan',
                    amount: 8000000,
                    date: '2023-04-20',
                    type: 'Berulang'
                },
                {
                    id: 'F005',
                    category: 'Aset',
                    description: 'Pembelian Gedung Baru',
                    amount: 50000000,
                    date: '2023-05-12',
                    type: 'Sekali'
                },
                {
                    id: 'F006',
                    category: 'Saldo',
                    description: 'Saldo Awal Tahun',
                    amount: 30000000,
                    date: '2023-01-01',
                    type: 'Sekali'
                },
                {
                    id: 'F007',
                    category: 'Pemasukan',
                    description: 'Dana Penelitian',
                    amount: 7500000,
                    date: '2023-06-18',
                    type: 'Sekali'
                },
                {
                    id: 'F008',
                    category: 'Pengeluaran',
                    description: 'Renovasi Aula',
                    amount: 12000000,
                    date: '2023-07-22',
                    type: 'Sekali'
                },
                {
                    id: 'F009',
                    category: 'Pemasukan',
                    description: 'Beasiswa Mahasiswa',
                    amount: 10000000,
                    date: '2023-08-30',
                    type: 'Berulang'
                },
                {
                    id: 'F010',
                    category: 'Pengeluaran',
                    description: 'Pembelian Buku',
                    amount: 500000,
                    date: '2023-09-14',
                    type: 'Sekali'
                },
                {
                    id: 'F011',
                    category: 'Aset',
                    description: 'Kendaraan Operasional',
                    amount: 25000000,
                    date: '2023-10-05',
                    type: 'Sekali'
                },
                {
                    id: 'F012',
                    category: 'Saldo',
                    description: 'Saldo Akhir Semester',
                    amount: 35000000,
                    date: '2023-12-31',
                    type: 'Sekali'
                },
                {
                    id: 'F013',
                    category: 'Pemasukan',
                    description: 'Donasi Gedung',
                    amount: 4000000,
                    date: '2024-01-20',
                    type: 'Sekali'
                },
                {
                    id: 'F014',
                    category: 'Pengeluaran',
                    description: 'Biaya Listrik dan Air',
                    amount: 3000000,
                    date: '2024-02-15',
                    type: 'Berulang'
                },
                {
                    id: 'F015',
                    category: 'Pemasukan',
                    description: 'Kerjasama Industri',
                    amount: 9000000,
                    date: '2024-03-10',
                    type: 'Sekali'
                },
                {
                    id: 'F016',
                    category: 'Pengeluaran',
                    description: 'Pembayaran SPP Mahasiswa',
                    amount: 6000000,
                    date: '2024-04-25',
                    type: 'Berulang'
                },
                {
                    id: 'F017',
                    category: 'Aset',
                    description: 'Pembelian Komputer',
                    amount: 15000000,
                    date: '2024-05-18',
                    type: 'Sekali'
                },
                {
                    id: 'F018',
                    category: 'Saldo',
                    description: 'Saldo Tahunan',
                    amount: 40000000,
                    date: '2024-06-30',
                    type: 'Sekali'
                },
                {
                    id: 'F019',
                    category: 'Pemasukan',
                    description: 'Sponsorship Event',
                    amount: 7000000,
                    date: '2024-07-12',
                    type: 'Sekali'
                },
                {
                    id: 'F020',
                    category: 'Pengeluaran',
                    description: 'Pemeliharaan Infrastruktur',
                    amount: 10000000,
                    date: '2024-08-08',
                    type: 'Sekali'
                },
                {
                    id: 'F021',
                    category: 'Pemasukan',
                    description: 'Pendapatan Sewa Ruang',
                    amount: 5000000,
                    date: '2024-09-19',
                    type: 'Berulang'
                },
                {
                    id: 'F022',
                    category: 'Pengeluaran',
                    description: 'Biaya Marketing',
                    amount: 4500000,
                    date: '2024-10-23',
                    type: 'Sekali'
                },
                {
                    id: 'F023',
                    category: 'Aset',
                    description: 'Investasi Saham',
                    amount: 20000000,
                    date: '2024-11-11',
                    type: 'Sekali'
                },
                {
                    id: 'F024',
                    category: 'Saldo',
                    description: 'Saldo Bulanan',
                    amount: 45000000,
                    date: '2024-12-31',
                    type: 'Sekali'
                },
                {
                    id: 'F025',
                    category: 'Pemasukan',
                    description: 'Pendapatan Royalti',
                    amount: 8000000,
                    date: '2024-12-15',
                    type: 'Sekali'
                }
            ];

            console.log("Financial Data:", financialData);

            // Function to format number as currency
            function formatCurrency(num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            // Hitung Total Aset, Pemasukan, Pengeluaran, Sisa Saldo
            function calculateTotals(data) {
                console.log("Calculating totals");
                let totalAset = 0;
                let totalPemasukan = 0;
                let totalPengeluaran = 0;
                let totalSaldo = 0;

                data.forEach(entry => {
                    if (entry.category === 'Aset') {
                        totalAset += entry.amount;
                    } else if (entry.category === 'Pemasukan') {
                        totalPemasukan += entry.amount;
                    } else if (entry.category === 'Pengeluaran') {
                        totalPengeluaran += entry.amount;
                    } else if (entry.category === 'Saldo') {
                        totalSaldo += entry.amount;
                    }
                });

                $('#total_aset').text(formatCurrency(totalAset));
                $('#total_pemasukan').text(formatCurrency(totalPemasukan));
                $('#total_pengeluaran').text(formatCurrency(totalPengeluaran));
                $('#sisa_saldo').text(formatCurrency(totalSaldo));

                // Tentukan tren (naik/turun/tidak berubah)
                // Untuk demo, asumsikan tren tetap
                $('#aset_tren').text('+12.5%');
                $('#pemasukan_tren').text('+8.09%');
                $('#pengeluaran_tren').text('-5.75%');
                $('#saldo_tren').text('+3.45%');

                console.log("Totals Calculated:", {
                    totalAset,
                    totalPemasukan,
                    totalPengeluaran,
                    totalSaldo
                });
            }

            // Fungsi untuk mengelompokkan data berdasarkan tahun
            function groupByYear(data) {
                console.log("Grouping data by year");
                let grouped = {};
                data.forEach(entry => {
                    let year = new Date(entry.date).getFullYear();
                    if (!grouped[year]) {
                        grouped[year] = {
                            Pemasukan: 0,
                            Pengeluaran: 0
                        };
                    }
                    if (entry.category === 'Pemasukan') {
                        grouped[year].Pemasukan += entry.amount;
                    } else if (entry.category === 'Pengeluaran') {
                        grouped[year].Pengeluaran += entry.amount;
                    }
                });
                console.log("Grouped Data by Year:", grouped);
                return grouped;
            }

            // Render Grafik Pendapatan dan Pengeluaran per Tahun
            function renderChart(data) {
                console.log("Rendering chart");
                let groupedData = groupByYear(data);
                let years = Object.keys(groupedData).sort();
                let pemasukan = [];
                let pengeluaran = [];

                years.forEach(year => {
                    pemasukan.push(groupedData[year].Pemasukan);
                    pengeluaran.push(groupedData[year].Pengeluaran);
                });

                console.log("Chart Data:", {
                    years,
                    pemasukan,
                    pengeluaran
                });

                let chartDom = document.getElementById('chart-bar-line-combined');
                let myChart = echarts.init(chartDom);
                let option;

                option = {
                    tooltip: {
                        trigger: 'axis'
                    },
                    legend: {
                        data: ['Pemasukan', 'Pengeluaran']
                    },
                    toolbox: {
                        feature: {
                            saveAsImage: {
                                title: 'Simpan Gambar'
                            }
                        }
                    },
                    grid: {
                        left: '3%',
                        right: '4%',
                        bottom: '3%',
                        containLabel: true
                    },
                    xAxis: {
                        type: 'category',
                        boundaryGap: true,
                        data: years
                    },
                    yAxis: {
                        type: 'value'
                    },
                    series: [{
                            name: 'Pemasukan',
                            type: 'bar',
                            data: pemasukan,
                            itemStyle: {
                                color: '#34c38f'
                            },
                            label: {
                                show: true,
                                position: 'top',
                                formatter: function(params) {
                                    return 'Rp' + formatCurrency(params.value);
                                },
                                style: {
                                    color: '#34c38f',
                                    fontWeight: 'bold'
                                }
                            }
                        },
                        {
                            name: 'Pengeluaran',
                            type: 'bar',
                            data: pengeluaran,
                            itemStyle: {
                                color: '#f46a6a'
                            },
                            label: {
                                show: true,
                                position: 'top'
                            },
                            label: {
                                show: true,
                                position: 'top',
                                formatter: function(params) {
                                    return 'Rp' + formatCurrency(params.value);
                                },
                                style: {
                                    color: '#f46a6a',
                                    fontWeight: 'bold'
                                }
                            }
                        }
                    ]
                };

                option && myChart.setOption(option);
                console.log("Chart Rendered");
            }

            // Populate Filter Tahun
            function populateFilterTahun(data) {
                console.log("Populating filter tahun");
                let tahunSet = new Set();
                data.forEach(entry => {
                    let year = new Date(entry.date).getFullYear();
                    tahunSet.add(year);
                });
                let tahunList = Array.from(tahunSet).sort((a, b) => b - a);
                tahunList.forEach(year => {
                    $('#filter_tahun').append(`<option value="${year}">${year}</option>`);
                });
                console.log("Filter Tahun Populated:", tahunList);
            }

            // Render Data Table
            function renderTable(data) {
                console.log("Rendering table with data:", data);

                // Jika DataTable sudah diinisialisasi, clear dan update data
                if ($.fn.DataTable.isDataTable('#keuangan_table')) {
                    $('#keuangan_table').DataTable().clear().rows.add(data).draw();
                    return;
                }

                $('#keuangan_table').DataTable({
                    data: data,
                    responsive: true,
                    dom: 'Bfrtip',
                    buttons: ['copy', 'excel', 'pdf', 'print'],
                    columns: [{
                            data: null,
                            render: function(data, type, row, meta) {
                                return meta.row + 1;
                            }
                        },
                        {
                            data: 'id'
                        },
                        {
                            data: 'category'
                        },
                        {
                            data: 'description'
                        },
                        {
                            data: 'amount',
                            render: function(data, type, row) {
                                return 'Rp' + formatCurrency(data);
                            }
                        },
                        {
                            data: 'date',
                            render: function(data, type, row) {
                                return new Date(data).toLocaleString('id-ID', {
                                    month: 'long'
                                });
                            }
                        },
                        {
                            data: 'type'
                        },
                        {
                            data: 'date',
                            render: function(data, type, row) {
                                return new Date(data).toLocaleDateString('id-ID');
                            }
                        }
                    ],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
                    }
                });

                console.log("DataTable Initialized");
            }

            // Filter Functionality
            function applyFilters() {
                console.log("Applying filters");
                let tahun = $('#filter_tahun').val();
                let bulan = $('#filter_bulan').val();
                let kategori = $('#filter_kategori').val();
                let jenis = $('#filter_jenis').val();

                console.log("Filters applied:", {
                    tahun,
                    bulan,
                    kategori,
                    jenis
                });

                let filteredData = financialData.filter(entry => {
                    let entryYear = new Date(entry.date).getFullYear().toString();
                    let entryMonth = (new Date(entry.date).getMonth() + 1).toString();

                    let isMatch = true;

                    if (tahun && entryYear !== tahun) {
                        isMatch = false;
                    }
                    if (bulan && entryMonth !== bulan) {
                        isMatch = false;
                    }
                    if (kategori && entry.category !== kategori) {
                        isMatch = false;
                    }
                    if (jenis && entry.type !== jenis) {
                        isMatch = false;
                    }

                    return isMatch;
                });

                console.log("Filtered Data:", filteredData);

                // Update Totals
                calculateTotals(filteredData);

                // Update Chart
                renderChart(filteredData);

                // Update Table
                renderTable(filteredData);
            }

            // Inisialisasi Kartu Keuangan
            calculateTotals(financialData);

            // Inisialisasi Grafik
            renderChart(financialData);

            // Populate Filter Tahun
            populateFilterTahun(financialData);

            // Inisialisasi Data Table
            renderTable(financialData);

            // Event Listeners for Filters
            $('#filter_tahun, #filter_bulan, #filter_kategori, #filter_jenis').on('change', function() {
                console.log("Filter changed");
                applyFilters();
            });

            // Reset Filters
            $('#reset_filters').on('click', function() {
                console.log("Resetting filters");
                $('#filter_tahun').val('');
                $('#filter_bulan').val('');
                $('#filter_kategori').val('');
                $('#filter_jenis').val('');
                applyFilters();
            });
        });
    </script>

</body>

</html>