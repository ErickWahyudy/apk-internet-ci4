<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', array('title' => 'QRIS Manual')); ?>
    <?= $this->include('partials/head-css') ?>
    <style>
    .qris-heading h1 {
        color: #ffffff !important;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
    }

    .qris-heading p {
        color: rgba(255, 255, 255, 0.85) !important;
        text-shadow: 0 1px 5px rgba(0, 0, 0, 0.3);
    }

    .qris-card {
        color: #212529;
    }

    .qris-card .table {
        margin-bottom: 0;
    }

    .qris-card .table th {
        width: 35%;
        color: #212529;
        font-weight: 600;
    }

    .qris-card .table td {
        color: #212529;
        word-break: break-word;
    }

    .qris-nominal {
        color: #6559d9;
        font-weight: 700;
    }

    #loadingTagihan {
        color: #ffffff;
    }

    .qris-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .qris-image {
        max-width: 420px;
        width: 100%;
        height: auto;
        border: 1px solid #e9ebec;
        border-radius: 8px;
        padding: 10px;
        background: #fff;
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
                        <div class="text-center mt-sm-5 pt-4 qris-heading">
                            <div class="mb-5">
                                <p class="fs-20 text-white-50">Pembayaran tagihan melalui QRIS manual</p>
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
                                            <p id="pesanErrorTagihan" class="text-muted mb-4">Data tagihan tidak dapat
                                                dimuat.</p>
                                            <a id="btnErrorKembali" href="#" class="btn btn-primary">
                                                <i class="ri-arrow-left-line me-1"></i> Kembali ke Tagihan
                                            </a>
                                        </div>
                                    </div>
                                    <div id="cardTagihan" class="card qris-card text-start d-none">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0">Pembayaran QRIS Manual</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="statusTagihan" class="alert" role="alert"></div>
                                            <!-- <div class="table-responsive mb-3">
                                                <table class="table table-bordered table-striped">
                                                    <tbody>
                                                        <tr>
                                                            <th>Nama Pelanggan</th>
                                                            <td id="namaPelanggan">-</td>
                                                        </tr>
                                                        <tr>
                                                            <th>ID Pelanggan</th>
                                                            <td id="idPelanggan">-</td>
                                                        </tr>
                                                        <tr>
                                                            <th>ID Referensi</th>
                                                            <td id="idReferensi">-</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Total Tagihan</th>
                                                            <td><span class="qris-nominal" id="nominalTagihan">-</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div> -->
                                            <div class="mb-3">
                                                <h6 class="fw-semibold">Rincian Tagihan</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>No.</th>
                                                                <th>Periode</th>
                                                                <th>Nominal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="rincianTunggakan">
                                                            <tr>
                                                                <td colspan="3" class="text-center">Memuat rincian...
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th colspan="2">Total Tagihan</th>
                                                                <th><span class="qris-nominal"
                                                                        id="nominalTagihan">-</span></th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                            <div id="areaQris" class="d-none">
                                                <div class="alert alert-warning">
                                                    <i class="ri-information-line me-1"></i>
                                                    Pastikan nominal pembayaran sesuai dengan total tagihan Anda.
                                                </div>
                                                <div class="qris-container">
                                                    <img id="gambarQris" src="#" alt="QRIS Pembayaran"
                                                        class="qris-image">
                                                    <div class="d-flex gap-2 flex-wrap justify-content-center mt-3">
                                                        <a id="btnPerbesar" href="#" target="_blank"
                                                            rel="noopener noreferrer" class="btn btn-light">
                                                            <i class="ri-zoom-in-line me-1"></i> Perbesar QRIS
                                                        </a>
                                                        <a id="btnDownload" href="#" download class="btn btn-primary">
                                                            <i class="ri-download-2-line me-1"></i> Download QRIS
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="alert alert-info mt-4">
                                                    <i class="ri-information-line me-1"></i>
                                                    Setelah pembayaran berhasil, pelanggan <strong>wajib melakukan
                                                        konfirmasi pembayaran</strong> dengan mengunggah bukti
                                                    pembayaran melalui tombol Konfirmasi Pembayaran <br>
                                                    atau melalui klik WhatsApp di bawah ini. khusus WA cukup klik tombol
                                                    WhatsApp maka chat otomatis terbuka dan tanpa mengirim screenshot
                                                    bukti pembayaran.
                                                </div>
                                            </div>
                                            <div id="qrisTidakAda" class="alert alert-danger d-none">
                                                QRIS belum tersedia untuk tagihan ini.
                                            </div>
                                            <div id="tagihanLunas" class="alert alert-success text-center d-none">
                                                <h5><i class="ri-checkbox-circle-line me-1"></i> Tagihan Sudah Lunas
                                                </h5>
                                                <p class="mb-0">Tagihan periode ini sudah dibayar. Terima kasih.</p>
                                            </div>
                                            <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                                                <a id="btnKonfirmasi" href="#" class="btn btn-success">
                                                    <i class="ri-upload-2-line me-1"></i> Konfirmasi Pembayaran
                                                </a>
                                                <a id="btnWhatsApp" href="https://wa.me/6281456141227" target="_blank"
                                                    rel="noopener noreferrer" class="btn btn-success">
                                                    <i class="ri-whatsapp-line me-1"></i> Konfirmasi via WhatsApp
                                                </a>
                                                <a id="btnKembali" href="#" class="btn btn-light">
                                                    <i class="ri-file-list-3-line me-1"></i> Kembali ke Tagihan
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
                                <a href="https://wifi.kassandra.my.id" target="_blank" rel="noopener noreferrer">
                                    KASSANDRAWIFI
                                </a>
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
        const apiUrl =
            <?= json_encode(site_url('other/api/tagihan/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?> +
            encodeURIComponent(uuid);
        const tagihanUrl =
            <?= json_encode(site_url('other/tagihan/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?> +
            encodeURIComponent(uuid);
        const tunggakanApiUrl =
            <?= json_encode(site_url('other/api/tunggakan/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?> +
            encodeURIComponent(uuid);
        const konfirmasiUrl =
            <?= json_encode(site_url('other/konfirmasi-bayar/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?> +
            encodeURIComponent(uuid);
        const qrisBaseUrl =
            <?= json_encode(base_url('themes/qris/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const loading = document.getElementById('loadingTagihan');
        const errorBox = document.getElementById('errorTagihan');
        const errorMessage = document.getElementById('pesanErrorTagihan');
        const errorBackButton = document.getElementById('btnErrorKembali');
        const card = document.getElementById('cardTagihan');
        errorBackButton.href = tagihanUrl;

        function setText(id, value) {
            document.getElementById(id).textContent = value ?? '-';
        }

        function formatRupiah(value) {
            const nominal = Number(value ?? 0);
            return 'Rp ' + nominal.toLocaleString('id-ID', {
                maximumFractionDigits: 0
            });
        }
        try {
            if (!uuid) {
                throw new Error('ID Referensi tidak ditemukan pada URL.');
            }
            const response = await fetch(apiUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });
            const result = await response.json();
            if (!response.ok || result.status !== true || !result.data) {
                throw new Error(result.message || 'Data tagihan tidak ditemukan.');
            }
            const data = result.data;
            const status = String(data.status ?? 'BL').toUpperCase();
            const statusLunas = status === 'LS';
            const nama = data.nama ?? data.nama_pelanggan ?? '-';
            const idPelanggan = data.id_pelanggan ?? '-';
            // setText('namaPelanggan', nama);
            // setText('idPelanggan', idPelanggan);
            // setText('idReferensi', data.id ?? uuid);

            const tunggakanResponse = await fetch(tunggakanApiUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });
            const tunggakanResult = await tunggakanResponse.json();
            if (!tunggakanResponse.ok || tunggakanResult.status !== true || !tunggakanResult.data) {
                throw new Error(tunggakanResult.message || 'Rincian tunggakan pelanggan tidak ditemukan.');
            }
            const tunggakan = tunggakanResult.data;
            const bulanBelum = Array.isArray(tunggakan.bulan_belum) ? tunggakan.bulan_belum : [];
            const tbodyTunggakan = document.getElementById('rincianTunggakan');
            tbodyTunggakan.innerHTML = '';
            let totalTunggakan = 0;
            if (bulanBelum.length > 0) {
                bulanBelum.forEach(function(item, index) {
                    const nominalBulan = Number(item.tagihan ?? 0);
                    totalTunggakan += nominalBulan;
                    const tr = document.createElement('tr');
                    const tdNo = document.createElement('td');
                    const tdPeriode = document.createElement('td');
                    const tdNominal = document.createElement('td');
                    tdNo.textContent = String(index + 1);
                    tdPeriode.textContent = item.label ?? ((item.bulan ?? '-') + ' ' + (item
                        .tahun ?? '-'));
                    tdNominal.textContent = formatRupiah(nominalBulan);
                    tr.appendChild(tdNo);
                    tr.appendChild(tdPeriode);
                    tr.appendChild(tdNominal);
                    tbodyTunggakan.appendChild(tr);
                });
            } else {
                const tr = document.createElement('tr');
                const td = document.createElement('td');
                td.colSpan = 3;
                td.className = 'text-center';
                td.textContent = 'Tidak ada Tagihan.';
                tr.appendChild(td);
                tbodyTunggakan.appendChild(tr);
            }
            const totalApi = Number(tunggakan.total_tagihan ?? totalTunggakan);
            const nominal = formatRupiah(totalApi);
            setText('nominalTagihan', nominal);
            document.getElementById('btnKembali').href = tagihanUrl;
            document.getElementById('btnKonfirmasi').href = konfirmasiUrl;
            const daftarPeriode = bulanBelum.map(function(item) {
                return '- ' + (item.label ?? ((item.bulan ?? '-') + ' ' + (item.tahun ?? '-'))) +
                    ': ' + formatRupiah(item.tagihan);
            }).join('\n');
            const pesanWhatsApp =
                'Halo Admin KassandraWifi, saya ingin konfirmasi pembayaran tagihan internet.\n\nNama Pelanggan: ' +
                nama + '\nID Pelanggan: ' + idPelanggan + '\nRincian Tagihan:\n' + daftarPeriode +
                '\nTotal Tagihan: ' + nominal + '\nID Referensi: ' + (data.id ?? uuid) +
                '\n\nSaya sudah melakukan pembayaran melalui QRIS. Berikut saya kirimkan bukti pembayaran. Terima kasih.';
            document.getElementById('btnWhatsApp').href = 'https://wa.me/6281456141227?text=' +
                encodeURIComponent(pesanWhatsApp);
            if (statusLunas) {
                document.getElementById('statusTagihan').className = 'alert alert-success';
                document.getElementById('statusTagihan').textContent = 'Tagihan telah lunas.';
                document.getElementById('tagihanLunas').classList.remove('d-none');
                document.getElementById('areaQris').classList.add('d-none');
                document.getElementById('qrisTidakAda').classList.add('d-none');
                document.getElementById('btnKonfirmasi').classList.add('d-none');
                document.getElementById('btnWhatsApp').classList.add('d-none');
            } else {
                document.getElementById('statusTagihan').className = 'alert alert-warning';
                document.getElementById('statusTagihan').textContent =
                    'Tagihan belum dibayar. Silakan lakukan pembayaran.';
                const namaQris = String(tunggakan.qris ?? '').trim();
                if (namaQris) {
                    const qrisUrl = qrisBaseUrl + encodeURIComponent(namaQris);
                    document.getElementById('gambarQris').src = qrisUrl;
                    document.getElementById('btnPerbesar').href = qrisUrl;
                    document.getElementById('btnDownload').href = qrisUrl;
                    document.getElementById('areaQris').classList.remove('d-none');
                } else {
                    document.getElementById('qrisTidakAda').classList.remove('d-none');
                }
            }
            loading.classList.add('d-none');
            card.classList.remove('d-none');
        } catch (error) {
            loading.classList.add('d-none');
            card.classList.add('d-none');
            errorMessage.textContent = error.message || 'Terjadi kesalahan saat mengambil data tagihan.';
            errorBox.classList.remove('d-none');
        }
    });
    </script>
</body>

</html>