<?= $this->include('/partials/main') ?>

<head>

    <?php echo view('/partials/title-meta', array('title' => 'Data Sertifikasi Kewirausahaan')); ?>

    <!--datatable css-->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <!--datatable responsive css-->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />

    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">


    <?= $this->include('/partials/head-css') ?>

</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <?= $this->include('/partials/menu') ?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <?php echo view('/partials/page-title', array('pagetitle' => 'Tables', 'title' => 'Data Sertifikasi Kewirausahaan')); ?>

                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <label for="tahun_filter" class="form-label">Filter Tahun Masuk</label>
                            <select id="tahun_filter" class="form-select">
                                <option value="">Pilih Tahun</option>
                                <!-- Filter tahun akan diisi otomatis -->
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label for="fakultas_filter" class="form-label">Filter Fakultas</label>
                            <select id="fakultas_filter" class="form-select">
                                <option value="">Pilih Fakultas</option>
                                <!-- Filter fakultas akan diisi otomatis -->
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label for="prodi_filter" class="form-label">Filter Prodi</label>
                            <select id="prodi_filter" class="form-select" disabled>
                                <option value="">Semua Prodi</option>
                                <!-- Filter prodi akan diisi otomatis berdasarkan fakultas -->
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header"></div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <!-- Tabel data mahasiswa -->
                                        <table id="mahasiswa_table"
                                            class="display table table-bordered table-striped align-middle"
                                            style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama</th>
                                                    <th>Prodi</th>
                                                    <th>Tahun Masuk</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="mahasiswa_tbody">
                                                <!-- Data akan ditampilkan setelah memilih fakultas -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal lihat detail -->
                    <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog"
                        aria-labelledby="myLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title mt-0" id="myLargeModalLabel">Detail Mahasiswa Aktif</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <table
                                                    class="table table-borderless mb-0 text-muted table-nowrap mt-2 mb-0">
                                                    <tbody id="detail_mahasiswa">
                                                        <!-- Data detail mahasiswa akan dimasukkan di sini oleh JavaScript -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end modal lihat detail -->

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?= $this->include('/partials/footer') ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <?= $this->include('/partials/customizer') ?>

    <?= $this->include('/partials/vendor-scripts') ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <!--datatable js-->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script src="/assets/js/pages/datatables.init.js"></script>
    <!-- App js -->
    <script src="/assets/js/app.js"></script>

    <!-- Script utama -->
    <script>
    var dataTable; // Variabel global untuk menyimpan DataTable instance
    var mahasiswaList = []; // Array untuk menyimpan data mahasiswa

    // Mapping kode fakultas dan prodi
    const fakultasMapping = {
        1: 'Fakultas Agama Islam',
        2: 'Fakultas Ilmu Sosial dan Ilmu Politik',
        3: 'Fakultas Keguruan dan Ilmu Pendidikan',
        4: 'Fakultas Ekonomi',
        5: 'Fakultas Teknik',
        6: 'Fakultas Ilmu Kesehatan',
        7: 'Fakultas Hukum'
    };

    const prodiMapping = {
        '1-1': 'PAI',
        '1-2': 'PGTK',
        '1-3': 'AKTA IV',
        '1-5': 'PGMI S1',
        '1-6': 'PAI Pascasarjana (S2)',
        '1-7': 'Ekonomi Syariah',
        '1-8': 'Ilmu Pemerintahan dan Informasi Islam',
        '1-9': 'Psikologi Islam',
        '2-2': 'Ilmu Pemerintahan',
        '2-3': 'Ilmu Komunikasi - D3',
        '2-4': 'Ilmu Komunikasi - S1',
        '3-1': 'Pendidikan Kewarganegaraan',
        '3-2': 'Pendidikan Matematika',
        '3-3': 'Pendidikan Bahasa Inggris',
        '3-4': 'PG PAUD',
        '3-5': 'Pedagogi S2',
        '4-1': 'Manajemen',
        '4-2': 'Ekonomi Pembangunan',
        '4-3': 'Akuntansi - D3',
        '4-4': 'Akuntansi - S1',
        '4-5': 'Keuangan Perbankan',
        '4-6': 'Manajemen Pascasarjana (S2)',
        '5-1': 'Teknik Mesin',
        '5-2': 'Teknik Elektro',
        '5-3': 'Teknik Informatika',
        '6-1': 'Keperawatan - D3',
        '6-2': 'Kebidanan - D3',
        '6-3': 'Keperawatan - S1',
        '6-4': 'Kebidanan Khusus',
        '6-5': 'Profesi Ners',
        '6-6': 'Fisioterapi',
        '7-1': 'Ilmu Hukum'
    };

    // Fungsi untuk mendapatkan nama fakultas
    function getNamaFakultas(kodeFakultas) {
        return fakultasMapping[kodeFakultas] || 'Fakultas tidak diketahui';
    }

    // Fungsi untuk mendapatkan nama prodi
    function getNamaProdi(kodeFakultas, kodeProdi) {
        const key = `${kodeFakultas}-${kodeProdi}`;
        return prodiMapping[key] || 'Prodi tidak diketahui';
    }

    // Fungsi untuk memuat data mahasiswa dan mengisi tabel
    function loadMahasiswa(tahunFilter = null, fakultasFilter = null, prodiFilter = null) {
        if (dataTable) {
            dataTable.clear().destroy(); // Clear dan hancurkan DataTables sebelum reload
        }

        // Pastikan fakultas sudah dipilih sebelum memuat data
        if (!fakultasFilter) {
            $('#mahasiswa_tbody').html('<tr><td colspan="6">Silakan pilih Fakultas terlebih dahulu.</td></tr>');
            return;
        }

        $.ajax({
            url: 'http://simft.umpo.ac.id/lpsiapi-v1/api/mahasiswas/find-all', // API Endpoint
            method: 'GET',
            success: function(response) {
                mahasiswaList = response.data || []; // Pastikan data dalam array
                let tableBody = '';

                // Filter data mahasiswa berdasarkan tahun, fakultas, dan prodi
                if (tahunFilter) {
                    mahasiswaList = mahasiswaList.filter(mahasiswa => mahasiswa.angkatan === tahunFilter);
                }

                if (fakultasFilter) {
                    mahasiswaList = mahasiswaList.filter(mahasiswa => mahasiswa.kodeFakultas ==
                        fakultasFilter);
                }

                if (prodiFilter) {
                    mahasiswaList = mahasiswaList.filter(mahasiswa => mahasiswa.kodeJurusan == prodiFilter);
                }

                // Tampilkan data mahasiswa dalam tabel
                mahasiswaList.forEach((mahasiswa, index) => {
                    tableBody += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${mahasiswa.namaMhs}</td>
                                <td>${getNamaProdi(mahasiswa.kodeFakultas, mahasiswa.kodeJurusan)}</td>
                                <td>${mahasiswa.angkatan}</td>
                                <td><span class="badge bg-success">Aktif</span></td>
                                <td>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg" onclick="showDetail(${index})">
                                        <i class="mdi mdi-account-search"></i>
                                    </a>
                                </td>
                            </tr>
                        `;
                });

                // Masukkan data mahasiswa ke dalam tabel
                $('#mahasiswa_tbody').html(tableBody);

                // Inisialisasi ulang DataTables setelah data baru dimasukkan
                dataTable = $('#mahasiswa_table').DataTable({
                    responsive: true, // Memastikan DataTables responsif
                    lengthMenu: [10, 25, 50, 100], // Jumlah pilihan entries pada dropdown
                    buttons: ['copy', 'excel', 'pdf',
                        'print'
                    ] // Fitur button seperti export ke Excel, PDF
                });
            },
            error: function(error) {
                console.log("Error fetching data:", error); // Menangani jika ada error
            }
        });
    }

    // Fungsi untuk memuat filter tahun, fakultas, dan prodi secara otomatis
    function loadFilters() {
        $.ajax({
            url: 'http://simft.umpo.ac.id/lpsiapi-v1/api/mahasiswas/find-all',
            method: 'GET',
            success: function(response) {
                let mahasiswaList = response.data || [];
                let tahunMasukSet = new Set();
                let fakultasSet = new Set();

                // Dapatkan semua tahun dan fakultas dari data mahasiswa
                mahasiswaList.forEach(mahasiswa => {
                    tahunMasukSet.add(mahasiswa.angkatan);
                    fakultasSet.add(mahasiswa.kodeFakultas);
                });

                // Isi filter tahun
                let tahunMasukList = Array.from(tahunMasukSet).sort().reverse();
                let tahunFilterDropdown = $('#tahun_filter');
                tahunFilterDropdown.empty(); // Hapus opsi lama
                tahunMasukList.forEach(tahun => {
                    tahunFilterDropdown.append(`<option value="${tahun}">${tahun}</option>`);
                });

                // Isi filter fakultas
                let fakultasFilterDropdown = $('#fakultas_filter');
                fakultasFilterDropdown.empty(); // Hapus opsi lama
                fakultasFilterDropdown.append(`<option value="">Pilih Fakultas</option>`); // Default option
                fakultasSet.forEach(fakultas => {
                    fakultasFilterDropdown.append(
                        `<option value="${fakultas}">${getNamaFakultas(fakultas)}</option>`);
                });

                // Event listener untuk ketika filter diubah
                tahunFilterDropdown.on('change', function() {
                    let selectedTahun = this.value;
                    let selectedFakultas = $('#fakultas_filter').val();
                    let selectedProdi = $('#prodi_filter').val();
                    loadMahasiswa(selectedTahun, selectedFakultas, selectedProdi);
                });

                fakultasFilterDropdown.on('change', function() {
                    let selectedFakultas = this.value;
                    loadProdiOptions(selectedFakultas); // Load opsi prodi baru
                    $('#prodi_filter').prop('disabled', !
                        selectedFakultas); // Aktifkan atau nonaktifkan dropdown Prodi
                    let selectedTahun = $('#tahun_filter').val();
                    let selectedProdi = $('#prodi_filter').val();
                    loadMahasiswa(selectedTahun, selectedFakultas, selectedProdi);
                });

                $('#prodi_filter').on('change', function() {
                    let selectedTahun = $('#tahun_filter').val();
                    let selectedFakultas = $('#fakultas_filter').val();
                    let selectedProdi = this.value;
                    loadMahasiswa(selectedTahun, selectedFakultas, selectedProdi);
                });
            },
            error: function(error) {
                console.log("Error fetching data:", error); // Menangani jika ada error
            }
        });
    }

    // Fungsi untuk memuat opsi prodi berdasarkan fakultas yang dipilih
    function loadProdiOptions(fakultas) {
        let prodiFilterDropdown = $('#prodi_filter');
        prodiFilterDropdown.empty(); // Hapus opsi lama

        // Tambahkan semua prodi dari fakultas yang dipilih
        if (fakultas) {
            prodiFilterDropdown.append(`<option value="">Semua Prodi</option>`); // Default option
            for (let key in prodiMapping) {
                if (key.startsWith(`${fakultas}-`)) {
                    prodiFilterDropdown.append(`<option value="${key.split('-')[1]}">${prodiMapping[key]}</option>`);
                }
            }
        }
    }

    // Panggil fungsi untuk memuat filter tahun, fakultas, dan prodi saat halaman dimuat
    loadFilters();

    // Fungsi untuk menampilkan detail mahasiswa di modal
    function showDetail(index) {
        let mahasiswa = mahasiswaList[index]; // Ambil data mahasiswa berdasarkan index

        // Cek apakah data valid
        if (!mahasiswa) {
            console.error('Mahasiswa tidak ditemukan pada indeks ini:', index);
            return;
        }

        let detailTable = `
                <tr>
                    <td>Nama</td>
                    <td>${mahasiswa.namaMhs}</td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td>${mahasiswa.nim}</td>
                </tr>
                <tr>
                    <td>Prodi</td>
                    <td>${getNamaProdi(mahasiswa.kodeFakultas, mahasiswa.kodeJurusan)}</td>
                </tr>
                <tr>
                    <td>Angkatan</td>
                    <td>${mahasiswa.angkatan}</td>
                </tr>
                <tr>
                    <td>No HP</td>
                    <td>${mahasiswa.teleponMhs}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>${mahasiswa.email}</td>
                </tr>
                <tr>
                    <td>Tanggal Lahir</td>
                    <td>${mahasiswa.tanggalLahir}</td>
                </tr>
                <tr>
                    <td>Kota Lahir</td>
                    <td>${mahasiswa.kotaLahir}</td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>${mahasiswa.sex}</td>
                </tr>
                <tr>
                    <td>Semeseter</td>
                    <td>${mahasiswa.semester}</td>
                </tr>
                <tr>
                    <td>Jenis Kelas</td>
                    <td>${mahasiswa.jenis}</td>
                </tr>
                <tr>
                    <td>Kelas</td>
                    <td>${mahasiswa.kelas}</td>
                </tr>
                <tr>
                    <td>Gelombang</td>
                    <td>${mahasiswa.gelombang}</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><span class="badge bg-success">Aktif</span></td>
                </tr>
            `;

        // Masukkan data detail ke dalam modal
        $('#detail_mahasiswa').html(detailTable);
    }
    </script>

</body>

</html>