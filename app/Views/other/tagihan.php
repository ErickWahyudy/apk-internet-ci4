<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', array('title' => 'Tagihan Pelanggan')); ?>
    <?= $this->include('partials/head-css') ?>
    <style>
    .tagihan-heading h1 {
        color: #ffffff !important;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
    }

    .tagihan-heading p {
        color: rgba(255, 255, 255, 0.85) !important;
        text-shadow: 0 1px 5px rgba(0, 0, 0, 0.3);
    }

    .tagihan-card {
        color: #212529;
    }

    .tagihan-card .table {
        margin-bottom: 0;
    }

    .tagihan-card .table th {
        width: 35%;
        color: #212529;
        font-weight: 600;
    }

    .tagihan-card .table td {
        color: #212529;
        word-break: break-word;
    }

    .tagihan-nominal {
        color: #6559d9;
        font-weight: 700;
    }

    #loadingTagihan {
        color: #ffffff;
    }

    .tagihan-total {
        background: #f3f2ff;
        font-size: 1.1rem;
        font-weight: 700;
    }

    .qris-card {
        color: #212529;
    }
    </style>
</head>

<body>
    <?php
        $uuid = trim((string) ($uuid ?? ''));
    ?>
    <div class="auth-page-wrapper pt-5">
        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>
            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                    viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                </svg>
            </div>
        </div>
        <div class="auth-page-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center mt-sm-5 pt-4 tagihan-heading">
                            <div class="mb-5">
                                <p class="fs-20 text-white-50">Informasi tagihan bulanan layanan internet Anda</p>
                            </div>
                            <div class="row justify-content-center mb-5">
                                <div class="col-xl-6 col-lg-8">
                                    <div id="loadingTagihan" class="mb-4">
                                        <div class="spinner-border text-light" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2">Memuat data tagihan...</p>
                                    </div>
                                    <div id="errorTagihan" class="card qris-card text-center d-none">
                                        <div class="card-body p-4">
                                            <div class="mb-3 text-danger">
                                                <i class="ri-error-warning-line" style="font-size: 48px;"></i>
                                            </div>
                                            <h5 id="judulErrorTagihan" class="card-title text-danger mb-2">Data tagihan
                                                tidak ditemukan</h5>
                                            <p id="pesanErrorTagihan" class="text-danger mb-2">
                                                Data tagihan tidak dapat
                                                dimuat.</p>
                                            <a id="btnErrorKembali" href="#" class="btn btn-primary">
                                                <i class="ri-arrow-left-line me-1"></i> Kembali ke Tagihan
                                            </a>
                                        </div>
                                    </div>
                                    <div id="cardTagihan" class="card tagihan-card text-start d-none">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Detail Tagihan</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="statusTagihan" class="alert" role="alert"></div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <tbody>
                                                        <tr>
                                                            <th>Nama Pelanggan</th>
                                                            <td id="namaPelanggan">-</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Paket Internet</th>
                                                            <td id="paketInternet">-</td>
                                                        </tr>
                                                        <tr>
                                                            <th>ID Referensi</th>
                                                            <td id="idReferensi">-</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <h6 class="mt-4 mb-3">Rincian Tagihan</h6>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Periode</th>
                                                            <th class="text-end">Nominal</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="listTunggakan">
                                                        <tr>
                                                            <td colspan="2" class="text-center">Memuat data...</td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="tagihan-total">
                                                            <th>Total Tagihan</th>
                                                            <td class="text-end"><span class="tagihan-nominal"
                                                                    id="totalTagihan">Rp 0</span></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <div id="aksiTagihan"
                                                class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                                                <a id="btnQrisManual" href="#" class="btn btn-primary">
                                                    <i class="ri-qr-code-line me-1"></i> QRIS Manual
                                                </a>
                                                <button id="btnQrisVa" type="button" class="btn btn-info"
                                                    data-bs-toggle="modal" data-bs-target="#modalQrisVa">
                                                    <i class="ri-bank-card-line me-1"></i> QRIS Virtual Account
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modalQrisVa" tabindex="-1" aria-labelledby="modalQrisVaLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalQrisVaLabel">QRIS Virtual Account</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div class="avatar-lg mx-auto mb-3">
                            <div class="avatar-title bg-info-subtle text-info rounded-circle fs-2">
                                <i class="ri-tools-line"></i>
                            </div>
                        </div>
                        <h5>Fitur Masih Dalam Pengembangan</h5>
                        <p class="text-muted mb-0">Pembayaran QRIS Virtual Account belum tersedia saat ini. Silakan
                            gunakan QRIS Manual terlebih dahulu.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0 text-muted">
                                &copy;
                                <script>
                                document.write(new Date().getFullYear())
                                </script>
                                <a href="https://wifi.kassandra.my.id" target="_blank"
                                    rel="noopener noreferrer">KASSANDRAWIFI</a>
                                All rights reserved.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <?= $this->include('partials/vendor-scripts') ?>
    <script src="<?= base_url('assets/libs/particles.js/particles.js') ?>"></script>
    <script src="<?= base_url('assets/js/pages/particles.app.js') ?>"></script>
    <script>
    document.addEventListener('DOMContentLoaded', async function() {
        const uuid = <?= json_encode($uuid, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const apiDetailUrl =
            <?= json_encode(site_url('other/api/tagihan/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?> +
            encodeURIComponent(uuid);
        const apiTunggakanUrl =
            <?= json_encode(site_url('other/api/tunggakan/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?> +
            encodeURIComponent(uuid);
        const loading = document.getElementById('loadingTagihan');
        const errorBox = document.getElementById('errorTagihan');
        const card = document.getElementById('cardTagihan');
        const listTunggakan = document.getElementById('listTunggakan');

        function setText(id, value) {
            document.getElementById(id).textContent = value ?? '-';
        }

        function formatRupiah(value) {
            const nominal = Number(value ?? 0);
            return 'Rp ' + nominal.toLocaleString('id-ID', {
                maximumFractionDigits: 0
            });
        }

        function formatPeriode(item) {
            const bulan = String(item.bulan ?? '');
            const tahun = String(item.tahun ?? '');
            const namaBulan = {
                '1': 'Januari',
                '2': 'Februari',
                '3': 'Maret',
                '4': 'April',
                '5': 'Mei',
                '6': 'Juni',
                '7': 'Juli',
                '8': 'Agustus',
                '9': 'September',
                '10': 'Oktober',
                '11': 'November',
                '12': 'Desember'
            };
            return namaBulan[bulan] ? namaBulan[bulan] + ' ' + tahun : (item.label ?? bulan + ' ' + tahun);
        }

        function renderTunggakan(data) {
            listTunggakan.replaceChildren();
            const bulanBelum = Array.isArray(data.bulan_belum) ? data.bulan_belum : [];
            if (bulanBelum.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 2;
                cell.className = 'text-center text-success';
                cell.textContent = 'Tidak ada tagihan yang belum dibayar.';
                row.appendChild(cell);
                listTunggakan.appendChild(row);
                setText('totalTagihan', formatRupiah(0));
                return;
            }
            bulanBelum.forEach(function(item) {
                const row = document.createElement('tr');
                const periode = document.createElement('td');
                const nominal = document.createElement('td');
                periode.textContent = formatPeriode(item);
                nominal.textContent = formatRupiah(item.tagihan);
                nominal.className = 'text-end tagihan-nominal';
                row.appendChild(periode);
                row.appendChild(nominal);
                listTunggakan.appendChild(row);
            });
            setText('totalTagihan', formatRupiah(data.total_tagihan));
        }
        try {
            if (!uuid) {
                throw new Error('ID Referensi tagihan tidak ditemukan pada URL.');
            }
            const [responseDetail, responseTunggakan] = await Promise.all([
                fetch(apiDetailUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                }),
                fetch(apiTunggakanUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                })
            ]);
            async function readApiResponse(response, fallbackMessage) {
                const responseText = await response.text();
                let result;
                try {
                    result = JSON.parse(responseText);
                } catch (parseError) {
                    const plainMessage = responseText.trim();
                    throw new Error(plainMessage || fallbackMessage);
                }
                if (!response.ok || result.status !== true || !result.data) {
                    throw new Error(result.message || fallbackMessage);
                }
                return result;
            }
            const [resultDetail, resultTunggakan] = await Promise.all([
                readApiResponse(responseDetail, 'Data tagihan tidak ditemukan.'),
                readApiResponse(responseTunggakan, 'Data tunggakan tidak ditemukan.')
            ]);
            const detail = resultDetail.data;
            const tunggakan = resultTunggakan.data;
            const bulanBelum = Array.isArray(tunggakan.bulan_belum) ? tunggakan.bulan_belum : [];
            setText('namaPelanggan', tunggakan.nama ?? detail.nama ?? detail.nama_pelanggan ?? '-');
            setText('paketInternet', detail.id_paket ?? '-');
            setText('idReferensi', tunggakan.id ?? detail.id ?? uuid ?? '-');
            renderTunggakan(tunggakan);
            document.title = 'Tagihan Pelanggan ' + formatRupiah(tunggakan.total_tagihan);
            const statusBox = document.getElementById('statusTagihan');
            const aksiTagihan = document.getElementById('aksiTagihan');
            if (bulanBelum.length === 0) {
                statusBox.className = 'alert alert-success';
                statusBox.textContent = 'Semua tagihan telah dibayar. Terima kasih.';
                aksiTagihan.classList.add('d-none');
            } else {
                statusBox.className = 'alert alert-warning';
                statusBox.textContent = 'Anda memiliki ' + bulanBelum.length +
                    ' bulan tagihan yang belum dibayar. Silakan lakukan pembayaran.';
                document.getElementById('btnQrisManual').href =
                    <?= json_encode(site_url('other/qris/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?> +
                    encodeURIComponent(uuid);
            }
            loading.classList.add('d-none');
            card.classList.remove('d-none');
        } catch (error) {
            loading.classList.add('d-none');
            card.classList.add('d-none');
            const pesanError = error && error.message ?
                error.message :
                'Terjadi kesalahan saat mengambil data tagihan.';
            const judulError = document.getElementById('judulErrorTagihan');
            const pesanErrorElement = document.getElementById('pesanErrorTagihan');
            if (pesanError.toLowerCase().includes('data tagihan tidak ditemukan')) {
                judulError.textContent = 'Data tagihan tidak ditemukan';
                pesanErrorElement.textContent =
                    'Data tagihan tidak tersedia atau ID referensi tidak valid.';
            } else {
                judulError.textContent = 'Tidak dapat memuat data tagihan';
                pesanErrorElement.textContent = pesanError;
            }
            errorBox.classList.remove('d-none');
        }
    });
    </script>
</body>

</html>