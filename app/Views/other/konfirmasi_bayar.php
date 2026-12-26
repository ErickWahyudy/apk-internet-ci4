<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', array('title' => 'Konfirmasi Pembayaran')); ?>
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

    .preview-bukti {
        max-width: 100%;
        max-height: 350px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        object-fit: contain;
    }

    .tagihan-total {
        background: #f3f2ff;
        font-size: 1.1rem;
        font-weight: 700;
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
                                <p class="fs-20 text-white-50">Unggah bukti pembayaran tagihan Anda</p>
                            </div>

                            <div class="row justify-content-center mb-5">
                                <div class="col-xl-6 col-lg-8">
                                    <div id="loadingTagihan" class="mb-4">
                                        <div class="spinner-border text-light" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                        <p class="mt-2">Memuat data tagihan...</p>
                                    </div>

                                    <div id="errorTagihan" class="card tagihan-card text-center d-none">
                                        <div class="card-body p-4">
                                            <div class="mb-3 text-danger">
                                                <i class="ri-error-warning-line" style="font-size: 48px;"></i>
                                            </div>
                                            <h5 id="judulErrorTagihan" class="card-title text-danger mb-2">Data tagihan
                                                tidak ditemukan</h5>
                                            <p id="pesanErrorTagihan" class="text-muted mb-4">Data tagihan tidak dapat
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
                                                            <td class="text-end">
                                                                <span class="tagihan-nominal" id="totalTagihan">Rp
                                                                    0</span>
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>

                                            <div id="pesanKonfirmasi" class="alert d-none mt-4" role="alert"></div>

                                            <div id="formKonfirmasi" class="mt-4">
                                                <form id="uploadForm" enctype="multipart/form-data">
                                                    <div class="mb-3">
                                                        <label for="bukti_bayar" class="form-label">Bukti
                                                            Pembayaran</label>
                                                        <input type="file" class="form-control" id="bukti_bayar"
                                                            name="bukti_bayar" accept="image/jpeg,image/png,image/jpg"
                                                            required>
                                                        <div class="form-text text-muted">
                                                            Format JPG, JPEG, atau PNG. Maksimal 10 MB.
                                                        </div>
                                                    </div>

                                                    <div id="previewContainer" class="mb-3 d-none">
                                                        <p class="fw-semibold">Preview Bukti Pembayaran</p>
                                                        <img id="previewBukti" class="preview-bukti" src="#"
                                                            alt="Preview bukti pembayaran">
                                                    </div>

                                                    <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                                                        <button type="submit" id="btnKirim" class="btn btn-success">
                                                            <i class="ri-upload-2-line me-1"></i>
                                                            Kirim Konfirmasi
                                                        </button>
                                                        <a id="btnKembali" href="#" class="btn btn-secondary">
                                                            <i class="ri-arrow-left-line me-1"></i>
                                                            Kembali ke Tagihan
                                                        </a>
                                                    </div>
                                                </form>
                                            </div>

                                            <div class="d-flex justify-content-center mt-4">
                                                <a id="btnKembaliKonfirmasi" href="#" class="btn btn-secondary d-none">
                                                    <i class="ri-arrow-left-line me-1"></i>
                                                    Kembali ke Tagihan
                                                </a>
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
        const apiKonfirmasiUrl = apiDetailUrl + '/konfirmasi';
        const apiUploadUrl = apiDetailUrl + '/konfirmasi';
        const tagihanUrl =
            <?= json_encode(site_url('other/tagihan/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?> +
            encodeURIComponent(uuid);

        const loading = document.getElementById('loadingTagihan');
        const errorBox = document.getElementById('errorTagihan');
        const errorMessage = document.getElementById('pesanErrorTagihan');
        const errorBackButton = document.getElementById('btnErrorKembali');
        const card = document.getElementById('cardTagihan');
        const formKonfirmasi = document.getElementById('formKonfirmasi');
        const form = document.getElementById('uploadForm');
        const inputBukti = document.getElementById('bukti_bayar');
        const btnKirim = document.getElementById('btnKirim');
        const pesanBox = document.getElementById('pesanKonfirmasi');
        const previewContainer = document.getElementById('previewContainer');
        const previewBukti = document.getElementById('previewBukti');
        const btnKembali = document.getElementById('btnKembali');
        const btnKembaliKonfirmasi = document.getElementById('btnKembaliKonfirmasi');
        const listTunggakan = document.getElementById('listTunggakan');

        errorBackButton.href = tagihanUrl;

        let adaTunggakan = false;
        let konfirmasiTerkirim = false;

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

        function tampilPesan(message, type) {
            pesanBox.className = 'alert alert-' + type + ' mt-4';
            pesanBox.textContent = message;
            pesanBox.classList.remove('d-none');
        }

        function sembunyikanFormKonfirmasi(message, type = 'info') {
            formKonfirmasi.classList.add('d-none');
            tampilPesan(message, type);
            btnKembaliKonfirmasi.href = tagihanUrl;
            btnKembaliKonfirmasi.classList.remove('d-none');
        }

        function renderTunggakan(data) {
            listTunggakan.replaceChildren();

            const bulanBelum = Array.isArray(data.bulan_belum) ? data.bulan_belum : [];
            adaTunggakan = bulanBelum.length > 0;

            if (!adaTunggakan) {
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

        async function cekRiwayatKonfirmasi() {
            const response = await fetch(apiKonfirmasiUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || result.status !== true) {
                throw new Error(result.message || 'Gagal memeriksa riwayat konfirmasi pembayaran.');
            }

            const riwayat = Array.isArray(result.data) ? result.data : [];
            return riwayat.length > 0;
        }

        try {
            if (!uuid) {
                throw new Error('ID Referensi tidak ditemukan pada URL.');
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

            const [resultDetail, resultTunggakan] = await Promise.all([
                responseDetail.json(),
                responseTunggakan.json()
            ]);

            if (!responseDetail.ok || resultDetail.status !== true || !resultDetail.data) {
                throw new Error(resultDetail.message || 'Data tagihan tidak ditemukan.');
            }

            if (!responseTunggakan.ok || resultTunggakan.status !== true || !resultTunggakan.data) {
                throw new Error(resultTunggakan.message || 'Data tunggakan tidak ditemukan.');
            }

            const detail = resultDetail.data;
            const tunggakan = resultTunggakan.data;

            setText('namaPelanggan', tunggakan.nama ?? detail.nama ?? detail.nama_pelanggan ?? '-');
            setText('idReferensi', tunggakan.id ?? detail.id ?? uuid ?? '-');

            renderTunggakan(tunggakan);

            const statusBox = document.getElementById('statusTagihan');

            if (!adaTunggakan) {
                statusBox.className = 'alert alert-success';
                statusBox.textContent = 'Semua tagihan telah dibayar. Terima kasih.';
                formKonfirmasi.classList.add('d-none');
                btnKembaliKonfirmasi.href = tagihanUrl;
                btnKembaliKonfirmasi.classList.remove('d-none');
            } else {
                statusBox.className = 'alert alert-warning';
                statusBox.textContent = 'Silakan unggah bukti pembayaran untuk konfirmasi tagihan Anda.';

                konfirmasiTerkirim = await cekRiwayatKonfirmasi();

                if (konfirmasiTerkirim) {
                    sembunyikanFormKonfirmasi(
                        'Konfirmasi pembayaran untuk tagihan ini sudah dikirim. Silakan menunggu verifikasi admin.',
                        'success'
                    );
                }
            }

            btnKembali.href = tagihanUrl;
            btnKembaliKonfirmasi.href = tagihanUrl;

            loading.classList.add('d-none');
            card.classList.remove('d-none');

        } catch (error) {
            loading.classList.add('d-none');
            card.classList.add('d-none');
            errorMessage.textContent = error.message || 'Terjadi kesalahan saat mengambil data tagihan.';
            errorBox.classList.remove('d-none');
        }

        inputBukti.addEventListener('change', function() {
            const file = this.files[0];
            previewContainer.classList.add('d-none');
            previewBukti.src = '#';

            if (!file) {
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/png'];

            if (!allowedTypes.includes(file.type)) {
                tampilPesan('Format file harus JPG, JPEG, atau PNG.', 'danger');
                this.value = '';
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                tampilPesan('Ukuran file maksimal 10 MB.', 'danger');
                this.value = '';
                return;
            }

            pesanBox.classList.add('d-none');
            previewBukti.src = URL.createObjectURL(file);
            previewContainer.classList.remove('d-none');
        });

        form.addEventListener('submit', async function(event) {
            event.preventDefault();

            if (!adaTunggakan) {
                tampilPesan('Tidak ada tagihan yang belum dibayar.', 'warning');
                return;
            }

            if (konfirmasiTerkirim) {
                sembunyikanFormKonfirmasi(
                    'Konfirmasi pembayaran sudah dikirim. Silakan menunggu verifikasi admin.',
                    'success'
                );
                return;
            }

            const file = inputBukti.files[0];

            if (!file) {
                tampilPesan('Silakan pilih file bukti pembayaran terlebih dahulu.', 'danger');
                return;
            }

            if (!['image/jpeg', 'image/png'].includes(file.type)) {
                tampilPesan('Format file harus JPG, JPEG, atau PNG.', 'danger');
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                tampilPesan('Ukuran file maksimal 10 MB.', 'danger');
                return;
            }

            const formData = new FormData();
            formData.append('bukti_bayar', file);

            btnKirim.disabled = true;
            btnKirim.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Mengirim...';
            pesanBox.classList.add('d-none');

            try {
                const response = await fetch(apiUploadUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();

                if (!response.ok || result.status !== true) {
                    throw new Error(result.message || 'Konfirmasi pembayaran gagal dikirim.');
                }

                konfirmasiTerkirim = true;
                previewContainer.classList.add('d-none');
                previewBukti.src = '#';

                sembunyikanFormKonfirmasi(
                    result.message ||
                    'Bukti pembayaran berhasil dikirim. Silakan menunggu verifikasi admin.',
                    'success'
                );

            } catch (error) {
                tampilPesan(error.message ||
                    'Terjadi kesalahan saat mengirim konfirmasi pembayaran.', 'danger');
            } finally {
                btnKirim.disabled = false;
                btnKirim.innerHTML = '<i class="ri-upload-2-line me-1"></i> Kirim Konfirmasi';
            }
        });
    });
    </script>
</body>

</html>