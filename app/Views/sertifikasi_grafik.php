<?= $this->include('partials/main') ?>

<head>

    <?php echo view('partials/title-meta', array('title' => 'Grafik Sertifikasi')); ?>
    <?= $this->include('partials/head-css') ?>

</head>

<body>

    <div id="layout-wrapper">

        <?= $this->include('partials/menu') ?>

        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">

                    <?php echo view('partials/page-title', array('pagetitle' => 'Dashboard', 'title' => 'Grafik Sertifikasi')); ?>

                    <!-- Filter untuk jenis kelamin Grafik Utama -->
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="jenis_kelamin_filter">Filter Jenis Kelamin</label>
                                <select id="jenis_kelamin_filter" class="form-control">
                                    <option value="all">Semua Jenis Kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <!-- Kolom untuk Tren Persentase Naik/Turun -->
                        <div class="col-lg-9 d-flex align-items-center justify-content-end">
                            <div id="tren-mahasiswa" class="alert alert-info mb-0" role="alert">
                                <!-- Tempat Tren Persentase Akan Ditampilkan -->
                            </div>
                        </div>
                    </div>

                    <!-- Grafik Utama: Grafik Mahasiswa Aktif Universitas -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Grafik Sertifikasi Mahasiswa</h4>
                                </div>
                                <div class="card-body">
                                    <div id="chart-bar-line-combined" style="width: 100%; height: 400px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Fakultas, Tahun, dan Jenis Kelamin untuk Prodi -->
                    <div class="row mb-3">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="fakultas_filter">Filter Fakultas</label>
                                <select id="fakultas_filter" class="form-control">
                                    <option value="all">Pilih Fakultas</option>
                                    <!-- Options fakultas akan diisi melalui JS -->
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="tahun_prodi_filter">Filter Tahun</label>
                                <select id="tahun_prodi_filter" class="form-control">
                                    <option value="all">Semua Tahun</option>
                                    <!-- Options akan diisi melalui JS -->
                                </select>
                            </div>
                        </div>

                        <!-- Tambahkan Filter Jenis Kelamin untuk Prodi -->
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="jenis_kelamin_prodi_filter">Filter Jenis Kelamin</label>
                                <select id="jenis_kelamin_prodi_filter" class="form-control">
                                    <option value="all">Semua Jenis Kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-3 d-flex align-items-center justify-content-end">
                            <a href="/mahasiswa_grafik" class="btn btn-primary"><i class="bx bx-refresh"></i>
                                Refresh</a>
                        </div>

                    </div>

                    <!-- Grafik Berdasarkan Prodi -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Grafik Sertifikasi Mahasiswa Berdasarkan Prodi</h4>
                                </div>
                                <div class="card-body">
                                    <div id="chart-bar-prodi" style="width: 100%; height: 400px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Mapping kode fakultas ke nama fakultas
                        const fakultasMapping = {
                            1: 'Fakultas Agama Islam',
                            2: 'Fakultas Ilmu Sosial dan Ilmu Politik',
                            3: 'Fakultas Keguruan dan Ilmu Pendidikan',
                            4: 'Fakultas Ekonomi',
                            5: 'Fakultas Teknik',
                            6: 'Fakultas Ilmu Kesehatan',
                            7: 'Fakultas Hukum'
                        };

                        // Mapping kode prodi ke nama prodi dengan fakultas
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

                        function getNamaFakultas(kodeFakultas) {
                            return fakultasMapping[kodeFakultas] || 'Fakultas tidak diketahui';
                        }

                        function getNamaProdi(kodeFakultas, kodeProdi) {
                            const key = `${kodeFakultas}-${kodeProdi}`;
                            return prodiMapping[key] || 'Prodi tidak diketahui';
                        }

                        let prodiByFakultas = {};
                        let dataByYear = {};
                        let filteredProdiData = {};
                        let totalMahasiswa = 0;

                        // Fungsi untuk memproses data dari API
                        function processData(apiData) {
                            let dataByYear = {};
                            let dataByFakultas = {};
                            let prodiByFakultas = {};
                            totalMahasiswa = 0;

                            apiData.forEach(student => {
                                let year = student.angkatan.split('/')[0];
                                let fakultas = student.kodeFakultas;
                                let prodi = student.kodeJurusan;
                                let jenisKelamin = student.sex;

                                let namaFakultas = getNamaFakultas(fakultas);
                                let namaProdi = getNamaProdi(fakultas, prodi);

                                // Data untuk Grafik Utama
                                if (!dataByYear[year]) {
                                    dataByYear[year] = {
                                        'Laki-laki': 0,
                                        'Perempuan': 0
                                    };
                                }
                                dataByYear[year][jenisKelamin]++;

                                // Data untuk Grafik Prodi
                                if (!dataByFakultas[namaFakultas]) {
                                    dataByFakultas[namaFakultas] = 0;
                                }
                                if (!prodiByFakultas[namaFakultas]) {
                                    prodiByFakultas[namaFakultas] = {};
                                }
                                if (!prodiByFakultas[namaFakultas][namaProdi]) {
                                    prodiByFakultas[namaFakultas][namaProdi] = {};
                                }

                                if (!prodiByFakultas[namaFakultas][namaProdi][year]) {
                                    prodiByFakultas[namaFakultas][namaProdi][year] = {
                                        'Laki-laki': 0,
                                        'Perempuan': 0
                                    };
                                }

                                prodiByFakultas[namaFakultas][namaProdi][year][jenisKelamin]++;
                                totalMahasiswa++;
                            });

                            return {
                                dataByYear,
                                dataByFakultas,
                                prodiByFakultas
                            };
                        }

                        // Fungsi untuk menampilkan tren mahasiswa
                        function tampilkanTrenMahasiswa(dataByYear) {
                            const currentYear = new Date().getFullYear();
                            const lastYear = currentYear - 1;
                            const totalThisYear = dataByYear[currentYear] ? dataByYear[currentYear][
                                'Laki-laki'
                            ] + dataByYear[currentYear]['Perempuan'] : 0;
                            const totalLastYear = dataByYear[lastYear] ? dataByYear[lastYear]['Laki-laki'] +
                                dataByYear[lastYear]['Perempuan'] : 0;

                            let trenHTML = '';
                            if (totalThisYear > totalLastYear) {
                                const percentageIncrease = ((totalThisYear - totalLastYear) / totalLastYear *
                                    100).toFixed(2);
                                trenHTML = `<h5 class="text-success fs-14 mb-0"> 
                                                <i class="ri-arrow-right-up-line fs-13 align-middle"></i>
                                                Naik ${percentageIncrease} % dibandingkan tahun lalu
                                            </h5>`;
                            } else if (totalThisYear < totalLastYear) {
                                const percentageDecrease = ((totalLastYear - totalThisYear) / totalLastYear *
                                    100).toFixed(2);
                                trenHTML = `<h5 class="text-danger fs-14 mb-0">
                                                <i class="ri-arrow-right-down-line fs-13 align-middle"></i>
                                                Turun ${percentageDecrease} % dibandingkan tahun lalu
                                            </h5>`;
                            } else {
                                trenHTML =
                                    '<h5 class="text-muted fs-14 mb-0">Tidak ada perubahan dibandingkan tahun lalu</h5>';
                            }

                            document.getElementById('tren-mahasiswa').innerHTML = trenHTML;
                        }

                        // Fetch data dari API
                        fetch('http://simft.umpo.ac.id/lpsiapi-v1/api/mahasiswas/find-all')
                            .then(response => response.json())
                            .then(response => {
                                const apiData = response.data;

                                if (!apiData || apiData.length === 0) {
                                    console.error('Data mahasiswa kosong atau tidak ditemukan');
                                    return;
                                }

                                const {
                                    dataByYear,
                                    dataByFakultas,
                                    prodiByFakultas
                                } = processData(apiData);

                                // Tampilkan tren mahasiswa
                                tampilkanTrenMahasiswa(dataByYear);

                                // Filter hanya 5 tahun terakhir dari yang terlama ke terbaru untuk grafik utama
                                const currentYear = new Date().getFullYear();
                                const lastFiveYears = [];
                                for (let year = currentYear - 4; year <= currentYear; year++) {
                                    lastFiveYears.push(year.toString());
                                }

                                // Filter dari terbaru ke terlama untuk grafik prodi
                                const reversedYears = [...lastFiveYears].reverse();

                                // Tampilkan data grafik utama
                                updateChart(dataByYear, lastFiveYears);

                                // Isi dropdown filter fakultas
                                const fakultasFilter = document.getElementById("fakultas_filter");
                                Object.keys(dataByFakultas).forEach(namaFakultas => {
                                    const option = document.createElement("option");
                                    option.value = namaFakultas;
                                    option.text = namaFakultas;
                                    fakultasFilter.add(option);
                                });

                                const tahunProdiFilter = document.getElementById("tahun_prodi_filter");
                                reversedYears.forEach(year => {
                                    const option = document.createElement("option");
                                    option.value = year;
                                    option.text = year;
                                    tahunProdiFilter.add(option);
                                });

                                // Event listener untuk filter jenis kelamin pada grafik utama
                                const jenisKelaminFilterUtama = document.getElementById(
                                    "jenis_kelamin_filter");
                                jenisKelaminFilterUtama.addEventListener("change", function() {
                                    const selectedSex = this.value;
                                    updateChart(dataByYear, lastFiveYears, selectedSex);
                                });

                                // Event listener untuk filter jenis kelamin, fakultas, dan tahun pada grafik prodi
                                const jenisKelaminFilterProdi = document.getElementById(
                                    "jenis_kelamin_prodi_filter");
                                fakultasFilter.addEventListener("change", function() {
                                    const selectedFakultas = this.value;
                                    const selectedYear = tahunProdiFilter.value;
                                    const selectedSex = jenisKelaminFilterProdi.value;
                                    updateProdiChart(prodiByFakultas, selectedYear,
                                        selectedFakultas, selectedSex);
                                });

                                tahunProdiFilter.addEventListener("change", function() {
                                    const selectedYear = this.value;
                                    const selectedFakultas = fakultasFilter.value;
                                    const selectedSex = jenisKelaminFilterProdi.value;
                                    updateProdiChart(prodiByFakultas, selectedYear,
                                        selectedFakultas, selectedSex);
                                });

                                jenisKelaminFilterProdi.addEventListener("change", function() {
                                    const selectedSex = this.value;
                                    const selectedFakultas = fakultasFilter.value;
                                    const selectedYear = tahunProdiFilter.value;
                                    updateProdiChart(prodiByFakultas, selectedYear,
                                        selectedFakultas, selectedSex);
                                });
                            })
                            .catch(error => console.error('Error fetching data:', error));

                        // Fungsi untuk memperbarui chart utama dengan grafik garis dan bar
                        function updateChart(dataByYear, lastFiveYears, selectedSex = 'all') {
                            const years = lastFiveYears;
                            let counts = [];
                            let totalMahasiswaSeluruhTahun = 0;
                            let totalCounts = [];
                            let percentages = [];

                            years.forEach(year => {
                                if (dataByYear[year]) {
                                    const totalLaki = dataByYear[year]['Laki-laki'] || 0;
                                    const totalPerempuan = dataByYear[year]['Perempuan'] || 0;
                                    let totalMahasiswa = 0;

                                    // Filter sesuai jenis kelamin yang dipilih
                                    if (selectedSex === 'Laki-laki') {
                                        totalMahasiswa = totalLaki;
                                    } else if (selectedSex === 'Perempuan') {
                                        totalMahasiswa = totalPerempuan;
                                    } else {
                                        totalMahasiswa = totalLaki +
                                            totalPerempuan; // Semua jenis kelamin
                                    }

                                    counts.push(totalMahasiswa);
                                    totalMahasiswaSeluruhTahun += totalMahasiswa;
                                    totalCounts.push(totalMahasiswa);
                                } else {
                                    counts.push(0);
                                    totalCounts.push(0);
                                }
                            });

                            // Hitung persentase berdasarkan total mahasiswa untuk jenis kelamin yang dipilih
                            percentages = totalCounts.map(count => ((count / totalMahasiswaSeluruhTahun) * 100)
                                .toFixed(2));

                            const optionBarLineCombined = {
                                color: ['#34c38f', '#556ee6'],
                                tooltip: {
                                    trigger: 'axis',
                                    axisPointer: {
                                        type: 'cross'
                                    }
                                },
                                grid: {
                                    left: '3%',
                                    right: '4%',
                                    bottom: '3%',
                                    containLabel: true
                                },
                                xAxis: [{
                                    type: 'category',
                                    data: years,
                                    axisTick: {
                                        alignWithLabel: true
                                    }
                                }],
                                yAxis: [{
                                    type: 'value',
                                    name: 'Jumlah Mahasiswa',
                                    position: 'left',
                                }, {
                                    type: 'value',
                                    name: 'Percentage',
                                    position: 'right',
                                    axisLabel: {
                                        formatter: '{value} %'
                                    }
                                }],
                                series: [{
                                    name: 'Jumlah Mahasiswa',
                                    type: 'bar',
                                    barWidth: '40%',
                                    data: counts,
                                }, {
                                    name: 'Percentage',
                                    type: 'line',
                                    yAxisIndex: 1,
                                    smooth: true,
                                    data: percentages
                                }]
                            };

                            var chartBarLineCombined = echarts.init(document.getElementById(
                                'chart-bar-line-combined'));
                            chartBarLineCombined.setOption(optionBarLineCombined);
                        }

                        // Fungsi untuk memperbarui chart prodi dengan filter jenis kelamin
                        function updateProdiChart(prodiByFakultas, selectedYear = 'all', selectedFakultas =
                            'all', selectedSex = 'all') {
                            let prodiData = {};
                            const fakultasList = Object.keys(prodiByFakultas);

                            if (selectedFakultas !== 'all' && fakultasList.includes(selectedFakultas)) {
                                const prodiInFakultas = prodiByFakultas[selectedFakultas];
                                let totalMahasiswaInFakultas = 0;

                                Object.keys(prodiInFakultas).forEach(prodi => {
                                    if (selectedYear === 'all') {
                                        totalMahasiswaInFakultas += Object.values(prodiInFakultas[
                                            prodi]).reduce((acc, counts) => {
                                            if (selectedSex === 'all') {
                                                return acc + counts['Laki-laki'] + counts[
                                                    'Perempuan'];
                                            }
                                            return acc + counts[selectedSex];
                                        }, 0);
                                    } else {
                                        const counts = prodiInFakultas[prodi][selectedYear] || {
                                            'Laki-laki': 0,
                                            'Perempuan': 0
                                        };
                                        totalMahasiswaInFakultas += selectedSex === 'all' ?
                                            counts['Laki-laki'] + counts['Perempuan'] :
                                            counts[selectedSex];
                                    }
                                });

                                Object.keys(prodiInFakultas).forEach(prodi => {
                                    if (selectedYear === 'all') {
                                        prodiData[prodi] = Object.values(prodiInFakultas[prodi]).reduce(
                                            (acc, counts) => {
                                                if (selectedSex === 'all') {
                                                    return acc + counts['Laki-laki'] + counts[
                                                        'Perempuan'];
                                                }
                                                return acc + counts[selectedSex];
                                            }, 0);
                                    } else {
                                        const counts = prodiInFakultas[prodi][selectedYear] || {
                                            'Laki-laki': 0,
                                            'Perempuan': 0
                                        };
                                        prodiData[prodi] = selectedSex === 'all' ?
                                            counts['Laki-laki'] + counts['Perempuan'] :
                                            counts[selectedSex];
                                    }
                                });

                                // Update chart jika ada data yang valid
                                if (Object.keys(prodiData).length > 0) {
                                    const prodi = Object.keys(prodiData);
                                    const counts = Object.values(prodiData);

                                    const optionBarProdi = {
                                        color: ['#34c38f', '#556ee6'],
                                        tooltip: {
                                            trigger: 'axis',
                                            axisPointer: {
                                                type: 'cross'
                                            }
                                        },
                                        grid: {
                                            left: '3%',
                                            right: '4%',
                                            bottom: '3%',
                                            containLabel: true
                                        },
                                        xAxis: [{
                                            type: 'category',
                                            data: prodi,
                                            axisTick: {
                                                alignWithLabel: true
                                            }
                                        }],
                                        yAxis: [{
                                            type: 'value',
                                            name: 'Jumlah Mahasiswa',
                                            position: 'left',
                                        }, {
                                            type: 'value',
                                            name: 'Percentage',
                                            position: 'right',
                                            axisLabel: {
                                                formatter: '{value} %'
                                            }
                                        }],
                                        series: [{
                                            name: 'Jumlah Mahasiswa',
                                            type: 'bar',
                                            barWidth: '40%',
                                            data: counts,
                                        }, {
                                            name: 'Percentage',
                                            type: 'line',
                                            smooth: true,
                                            yAxisIndex: 1,
                                            data: counts.map(c => ((c / totalMahasiswaInFakultas) *
                                                100).toFixed(2))
                                        }]
                                    };

                                    var chartBarProdi = echarts.init(document.getElementById(
                                        'chart-bar-prodi'));
                                    chartBarProdi.setOption(optionBarProdi);
                                } else {
                                    document.getElementById('chart-bar-prodi').style.display = 'none';
                                }
                            }
                        }

                    });
                    </script>

                </div>
            </div>

            <?= $this->include('partials/footer') ?>
        </div>
    </div>

    <?= $this->include('partials/customizer') ?>
    <?= $this->include('partials/vendor-scripts') ?>

    <!-- echarts js -->
    <script src="/assets/libs/echarts/echarts.min.js"></script>
    <script src="/assets/js/app.js"></script>
</body>

</html>