<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'Tagihan Bulanan']); ?>
    <?= $this->include('partials/head-css') ?>
    <!-- SweetAlert2 CSS diperlukan agar popup tampil sebagai overlay, bukan konten halaman -->
    <link rel="stylesheet" href="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.css') ?>">
    <style>
    #tableTagihan th,
    #tableTagihan td {
        vertical-align: middle;
    }

    #tableTagihan .btn {
        margin: 2px;
    }

    .bulan-tunggakan {
        white-space: normal;
        min-width: 220px;
        max-width: 350px;
    }

    .tagihan-detail-table th,
    .tagihan-detail-table td {
        vertical-align: middle;
        white-space: nowrap;
    }

    .tagihan-detail-table td:last-child {
        white-space: normal;
        min-width: 210px;
    }

    .swal2-container {
        z-index: 20000 !important;
    }

    .swal2-popup {
        max-width: 95vw;
        z-index: 20001 !important;
    }

    .summary-card {
        height: 100%;
    }

    .summary-card .card-body {
        padding: 18px;
    }

    .summary-card h4 {
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .bulan-tunggakan {
            min-width: 180px;
        }

        #tableTagihan td {
            font-size: 12px;
        }

        .summary-card h4 {
            font-size: 18px;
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
                    <?php echo view('partials/page-title', ['pagetitle' => 'Administrator', 'title' => 'Tagihan Bulanan']); ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex flex-wrap align-items-center gap-2">
                                    <div>
                                        <h4 class="card-title mb-1">Daftar Tunggakan Pelanggan</h4>
                                        <p class="text-muted mb-0">Tagihan pelanggan yang belum dibayar dikelompokkan
                                            berdasarkan pelanggan.</p>
                                    </div>
                                    <div class="ms-auto">
                                        <button type="button" class="btn btn-light" id="btnRefresh">
                                            <i class="ri-refresh-line me-1"></i> Refresh
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3 mb-3">
                                        <div class="col-xl-3 col-md-6">
                                            <div class="card border summary-card mb-0">
                                                <div class="card-body">
                                                    <p class="text-muted mb-1">Pelanggan Menunggak</p>
                                                    <h4 id="totalPelanggan" class="mb-0">0</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6">
                                            <div class="card border summary-card mb-0">
                                                <div class="card-body">
                                                    <p class="text-muted mb-1">Jumlah Bulan Tunggakan</p>
                                                    <h4 id="totalBulan" class="mb-0">0</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6">
                                            <div class="card border summary-card mb-0">
                                                <div class="card-body">
                                                    <p class="text-muted mb-1">Total Belum Bayar</p>
                                                    <h4 id="totalPiutang" class="mb-0 text-danger">Rp 0</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6">
                                            <div class="card border summary-card mb-0">
                                                <div class="card-body">
                                                    <p class="text-muted mb-1">Status Tagihan</p>
                                                    <h4 class="mb-0">
                                                        <span class="badge bg-danger">Belum Bayar</span>
                                                    </h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="tableTagihan"
                                            class="table table-bordered table-striped table-hover align-middle w-100">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>ID Pelanggan</th>
                                                    <th>Nama Pelanggan</th>
                                                    <th>No. HP</th>
                                                    <th>Paket</th>
                                                    <th>Bulan Belum Bayar</th>
                                                    <th>Jumlah Bulan</th>
                                                    <th>Total Tagihan</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="10" class="text-center">Memuat data...</td>
                                                </tr>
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

    <!-- Modal Detail Tunggakan Bootstrap / Velzon -->
    <div class="modal fade" id="modalDetailTagihan" tabindex="-1" aria-labelledby="modalDetailTagihanLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="modalDetailTagihanLabel">Detail Tunggakan</h5>
                        <small class="text-muted" id="detailInfoPelanggan"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover tagihan-detail-table w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>Bulan/Tahun</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="detailTagihanBody">
                                <tr>
                                    <td colspan="4" class="text-center">Memuat detail...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mt-3">
                        <h5 class="text-danger mb-0" id="detailTotalTagihan">Total Tunggakan: Rp 0</h5>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditTagihan" tabindex="-1" aria-labelledby="modalEditTagihanLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formEditTagihan">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditTagihanLabel">Edit Tagihan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editIdTagihan">
                        <div class="mb-3">
                            <label for="editNama" class="form-label">Nama Pelanggan</label>
                            <input type="text" id="editNama" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="editBulan" class="form-label">Bulan / Tahun</label>
                            <input type="text" id="editBulan" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="editNominal" class="form-label">Nominal Tagihan</label>
                            <input type="number" id="editNominal" class="form-control" min="0" step="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="editStatus" class="form-label">Status</label>
                            <select id="editStatus" class="form-select" required>
                                <option value="BL">Belum Bayar</option>
                                <option value="LS">Lunas</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanEdit">
                            <i class="ri-save-line me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?= $this->include('partials/vendor-scripts') ?>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
    <script>
    if (typeof window.Swal === 'undefined') {
        console.error('SweetAlert2 tidak termuat. Periksa assets/libs/sweetalert2/sweetalert2.min.js');
    }
    </script>
    <script>
    'use strict';
    const API_TAGIHAN = <?= json_encode(base_url('home/api/v1/tagihan-bulanan')) ?>;
    //const QRIS_BASE_URL = <?= json_encode(base_url('other/qris/')) ?>;
    let dataTagihan = [];
    let editModalInstance = null;

    function requireSweetAlert() {
        if (typeof window.Swal === 'undefined') {
            window.alert(
                'SweetAlert2 belum berhasil dimuat. Pastikan file assets/libs/sweetalert2/sweetalert2.min.js tersedia.'
            );
            return false;
        }
        return true;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(m) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [m];
        });
    }

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function normalizePhone(phone) {
        let number = String(phone || '').replace(/\D/g, '');
        if (number.startsWith('0')) {
            number = '62' + number.substring(1);
        } else if (number.startsWith('8')) {
            number = '62' + number;
        }
        return number;
    }

    function toastSuccess(message) {
        if (!requireSweetAlert()) return;
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: message,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
    }

    function toastError(message) {
        if (!requireSweetAlert()) return;
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: message,
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true
        });
    }

    function toastInfo(message) {
        if (!requireSweetAlert()) return;
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'info',
            title: message,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
    }

    function getPelanggan(idPelanggan) {
        return dataTagihan.find(function(item) {
            return String(item.id_pelanggan) === String(idPelanggan);
        });
    }

    function renderTable(data) {
        const tbody = document.querySelector('#tableTagihan tbody');
        if (!Array.isArray(data) || data.length === 0) {
            tbody.innerHTML =
                '<tr><td colspan="10" class="text-center text-muted">Tidak ada tagihan yang belum dibayar.</td></tr>';
            return;
        }
        tbody.innerHTML = data.map(function(item, index) {
            const bulan = Array.isArray(item.bulan_belum) ?
                item.bulan_belum.map(function(b) {
                    return escapeHtml(b.label);
                }).join(', ') :
                '-';
            return `
            <tr>
                <td>${index + 1}</td>
                <td>${escapeHtml(item.id_pelanggan)}</td>
                <td>
                    <strong>${escapeHtml(item.nama)}</strong>
                    <br>
                    <small class="text-muted">${escapeHtml(item.alamat || '')}</small>
                </td>
                <td>${escapeHtml(item.no_hp || '')}</td>
                <td>${escapeHtml(item.paket || '-')}</td>
                <td class="bulan-tunggakan">${bulan}</td>
                <td class="text-center">${Number(item.jumlah_bulan || 0)}</td>
                <td class="text-end text-danger fw-bold">${formatRupiah(item.total_tagihan)}</td>
                <td><span class="badge bg-danger">Belum Bayar</span></td>
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        <button type="button" class="btn btn-sm btn-info btn-detail-tagihan" data-pelanggan="${escapeHtml(item.id_pelanggan)}" title="Detail Tunggakan">
                            <i class="ri-eye-line"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-success btn-whatsapp-tagihan" data-pelanggan="${escapeHtml(item.id_pelanggan)}" title="Kirim WhatsApp">
                            <i class="ri-whatsapp-line"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-primary btn-email-tagihan" data-pelanggan="${escapeHtml(item.id_pelanggan)}" title="Kirim Email">
                            <i class="ri-mail-line"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-primary btn-bayar-semua" data-pelanggan="${escapeHtml(item.id_pelanggan)}" title="Konfirmasi Semua Tagihan">
                            <i class="ri-check-double-line"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
        }).join('');
    }
    async function loadTagihan() {
        const tbody = document.querySelector('#tableTagihan tbody');
        tbody.innerHTML =
            '<tr><td colspan="10" class="text-center"><span class="spinner-border spinner-border-sm me-2"></span>Memuat data...</td></tr>';
        try {
            const response = await fetch(API_TAGIHAN, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') {
                throw new Error(result.message || 'Gagal memuat data tagihan.');
            }
            dataTagihan = Array.isArray(result.data) ? result.data : [];
            document.getElementById('totalPelanggan').textContent = dataTagihan.length.toLocaleString('id-ID');
            document.getElementById('totalBulan').textContent = dataTagihan.reduce(function(sum, item) {
                return sum + Number(item.jumlah_bulan || 0);
            }, 0).toLocaleString('id-ID');
            document.getElementById('totalPiutang').textContent = formatRupiah(dataTagihan.reduce(function(sum,
                item) {
                return sum + Number(item.total_tagihan || 0);
            }, 0));
            renderTable(dataTagihan);
        } catch (error) {
            tbody.innerHTML =
                '<tr><td colspan="10" class="text-center text-danger">Gagal memuat data tagihan.</td></tr>';
            toastError(error.message);
        }
    }

    function detailTagihan(idPelanggan) {
        const item = getPelanggan(idPelanggan);
        if (!item) {
            toastError('Data tunggakan pelanggan tidak ditemukan.');
            return;
        }
        const detail = Array.isArray(item.detail_tagihan) ? item.detail_tagihan : [];
        if (detail.length === 0) {
            toastInfo('Detail tagihan tidak tersedia.');
            return;
        }
        document.getElementById('modalDetailTagihanLabel').textContent = 'Detail Tunggakan - ' + (item.nama ||
            'Pelanggan');
        document.getElementById('detailInfoPelanggan').textContent = 'ID Pelanggan: ' + (item.id_pelanggan || '-') +
            ' | No. HP: ' + (item.no_hp || '-');
        document.getElementById('detailTotalTagihan').textContent = 'Total Tunggakan: ' + formatRupiah(item
            .total_tagihan);
        document.getElementById('detailTagihanBody').innerHTML = detail.map(function(row) {
            return `<tr>
                <td>${escapeHtml(row.bulan)}/${escapeHtml(row.tahun)}</td>
                <td class="text-end">${formatRupiah(row.tagihan)}</td>
                <td><span class="badge bg-danger">Belum Bayar</span></td>
                <td class="text-nowrap">
                    <button type="button" class="btn btn-sm btn-warning btn-edit-tagihan" data-id="${Number(row.id_tagihan)}"><i class="ri-edit-line"></i> Edit</button>
                    <button type="button" class="btn btn-sm btn-danger btn-hapus-tagihan" data-id="${Number(row.id_tagihan)}"><i class="ri-delete-bin-line"></i> Hapus</button>
                    <button type="button" class="btn btn-sm btn-success btn-konfirmasi-tagihan" data-id="${Number(row.id_tagihan)}"><i class="ri-check-line"></i> Konfirmasi Bayar</button>
                </td>
            </tr>`;
        }).join('');
        const modalElement = document.getElementById('modalDetailTagihan');
        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    }

    function pesanWhatsApp(idPelanggan) {
        const item = getPelanggan(idPelanggan);
        if (!item) {
            toastError('Data pelanggan tidak ditemukan.');
            return;
        }

        const bulanText = Array.isArray(item.bulan_belum) ?
            item.bulan_belum.map(function(b) {
                return b.label;
            }).join(', ') :
            '';

        const totalText = formatRupiah(item.total_tagihan);
        const tagihanLink = item.url_tagihan || '';
        const uuid = item.uuid_terlama || '';
        //const qrisLink = uuid ? QRIS_BASE_URL + encodeURIComponent(uuid) : '';

        const pesan =
            `Pelanggan Yth. Sdr/i ${item.nama},\n` +
            `Kami informasikan tagihan hotspot KassandraWiFi Anda:\n\n` +
            `Bulan: ${bulanText}\n` +
            `Total Biaya Tagihan: ${totalText}\n\n` +
            `Sudah dapat dibayarkan mulai hari ini. Mohon segera melakukan pembayaran demi kenyamanan layanan internet bersama.\n\n` +
            `Bayar lebih mudah dengan QRIS, langsung muncul sesuai nominal tagihan Anda.\n` +
            `Klik link berikut untuk melihat tagihan dan QRIS:\n` +
            `${tagihanLink ? tagihanLink + '\n\n' : ''}` +
            `Anda juga bisa janjian dengan admin kamis agar pembayaran dijemput langsung di lokasi Anda, atau datang ke kantor kami.\n\n` +
            `Abaikan pesan ini jika sudah melakukan pembayaran.\n` +
            `Terima kasih.\n\n` +
            `_Pesan ini dikirim otomatis oleh sistem aplikasi KassandraWiFi._\n` +
            `-wifi.kassandra.id-`;

        const phone = normalizePhone(item.no_hp);
        if (!phone) {
            toastError('Nomor WhatsApp pelanggan belum tersedia.');
            return;
        }

        // if (!tagihanLink && !qrisLink) {
        //     toastError('Link tagihan tidak tersedia. Periksa UUID pelanggan dan konfigurasi TAGIHAN_JWT_SECRET.');
        //     return;
        // }

        window.open('https://wa.me/' + phone + '?text=' + encodeURIComponent(pesan), '_blank');
    }
    async function kirimEmailTagihan(idPelanggan) {
        if (!requireSweetAlert()) return;
        const item = getPelanggan(idPelanggan);
        if (!item) {
            toastError('Data tagihan pelanggan tidak ditemukan.');
            return;
        }
        const konfirmasi = await Swal.fire({
            title: 'Kirim Email Tagihan?',
            html: `<div class="text-start"><p>Pelanggan: <strong>${escapeHtml(item.nama || 'Pelanggan')}</strong></p><p>Total tagihan: <strong class="text-danger">${formatRupiah(item.total_tagihan)}</strong></p><p>Email tujuan: <strong>${escapeHtml(item.email || item.email_pelanggan || 'Email akan diperiksa server')}</strong></p></div>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Kirim Email',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#2563eb'
        });
        if (!konfirmasi.isConfirmed) return;
        Swal.fire({
            title: 'Mengirim Email',
            text: 'Mohon tunggu...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: function() {
                Swal.showLoading();
            }
        });
        try {
            const response = await fetch(`${API_TAGIHAN}/${encodeURIComponent(idPelanggan)}/email`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') throw new Error(result.message ||
                'Email gagal dikirim.');
            toastSuccess(result.message || 'Email tagihan berhasil dikirim.');
        } catch (error) {
            toastError(error.message);
        }
    }

    async function bayarTagihan(id) {
        if (!requireSweetAlert()) return;
        const konfirmasi = await Swal.fire({
            title: 'Konfirmasi Pembayaran',
            html: 'Apakah tagihan ini sudah dibayar dan akan ditandai lunas?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Konfirmasi Lunas',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#198754'
        });
        if (!konfirmasi.isConfirmed) {
            return;
        }
        try {
            const response = await fetch(`${API_TAGIHAN}/${encodeURIComponent(id)}/bayar`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') {
                throw new Error(result.message || 'Pembayaran gagal diproses.');
            }
            const detailModalInstance = bootstrap.Modal.getInstance(document.getElementById('modalDetailTagihan'));
            if (detailModalInstance) detailModalInstance.hide();
            toastSuccess(result.message || 'Tagihan berhasil ditandai lunas.');
            await loadTagihan();
        } catch (error) {
            toastError(error.message);
        }
    }
    async function bayarSemua(idPelanggan) {
        if (!requireSweetAlert()) return;
        const item = getPelanggan(idPelanggan);
        if (!item) {
            toastError('Data tagihan pelanggan tidak ditemukan.');
            return;
        }
        const detail = Array.isArray(item.detail_tagihan) ? item.detail_tagihan : [];
        if (detail.length === 0) {
            toastInfo('Tidak ada tagihan yang perlu dikonfirmasi.');
            return;
        }
        const konfirmasi = await Swal.fire({
            title: 'Konfirmasi Semua Tunggakan?',
            html: `
            <div class="text-start">
                <p>Pelanggan: <strong>${escapeHtml(item.nama)}</strong></p>
                <p>Jumlah bulan: <strong>${Number(item.jumlah_bulan || 0)} bulan</strong></p>
                <p>Total tagihan: <strong class="text-danger">${formatRupiah(item.total_tagihan)}</strong></p>
                <p class="text-muted">Semua tagihan yang masih berstatus Belum Bayar akan ditandai Lunas.</p>
            </div>
        `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Konfirmasi Lunas',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#198754'
        });
        if (!konfirmasi.isConfirmed) {
            return;
        }
        Swal.fire({
            title: 'Memproses Pembayaran',
            text: 'Mohon tunggu...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: function() {
                Swal.showLoading();
            }
        });
        let berhasil = 0;
        let gagal = 0;
        for (const row of detail) {
            try {
                const response = await fetch(`${API_TAGIHAN}/${encodeURIComponent(row.id_tagihan)}/bayar`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });
                const result = await response.json();
                if (response.ok && result.status === 'success') {
                    berhasil++;
                } else {
                    gagal++;
                }
            } catch (error) {
                gagal++;
            }
        }
        await loadTagihan();
        if (gagal === 0) {
            toastSuccess(`${berhasil} tagihan berhasil dikonfirmasi lunas.`);
        } else {
            toastError(`${berhasil} tagihan berhasil, ${gagal} tagihan gagal diproses.`);
        }
    }
    async function editTagihan(id) {
        try {
            const response = await fetch(`${API_TAGIHAN}/${encodeURIComponent(id)}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') {
                throw new Error(result.message || 'Gagal mengambil data tagihan.');
            }
            const row = result.data;
            document.getElementById('editIdTagihan').value = row.id_tagihan;
            document.getElementById('editNama').value = row.nama || '';
            document.getElementById('editBulan').value = row.bulan + ' / ' + row.tahun;
            document.getElementById('editNominal').value = row.tagihan;
            document.getElementById('editStatus').value = row.status;
            const detailModalElement = document.getElementById('modalDetailTagihan');
            const detailModalInstance = bootstrap.Modal.getInstance(detailModalElement);
            if (detailModalInstance) detailModalInstance.hide();
            const modalElement = document.getElementById('modalEditTagihan');
            editModalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
            editModalInstance.show();
        } catch (error) {
            toastError(error.message);
        }
    }
    async function hapusTagihan(id) {
        if (!requireSweetAlert()) return;
        const konfirmasi = await Swal.fire({
            title: 'Hapus Tagihan?',
            text: 'Data tagihan ini akan dihapus secara permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545'
        });
        if (!konfirmasi.isConfirmed) {
            return;
        }
        try {
            const response = await fetch(`${API_TAGIHAN}/${encodeURIComponent(id)}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') {
                throw new Error(result.message || 'Gagal menghapus tagihan.');
            }
            const detailModalInstance = bootstrap.Modal.getInstance(document.getElementById('modalDetailTagihan'));
            if (detailModalInstance) detailModalInstance.hide();
            toastSuccess(result.message || 'Tagihan berhasil dihapus.');
            await loadTagihan();
        } catch (error) {
            toastError(error.message);
        }
    }
    document.addEventListener('click', function(event) {
        const detailButton = event.target.closest('.btn-detail-tagihan');
        if (detailButton) {
            detailTagihan(detailButton.dataset.pelanggan);
            return;
        }
        const whatsappButton = event.target.closest('.btn-whatsapp-tagihan');
        if (whatsappButton) {
            pesanWhatsApp(whatsappButton.dataset.pelanggan);
            return;
        }
        const emailButton = event.target.closest('.btn-email-tagihan');
        if (emailButton) {
            kirimEmailTagihan(emailButton.dataset.pelanggan);
            return;
        }
        const bayarSemuaButton = event.target.closest('.btn-bayar-semua');
        if (bayarSemuaButton) {
            bayarSemua(bayarSemuaButton.dataset.pelanggan);
            return;
        }
        const editButton = event.target.closest('.btn-edit-tagihan');
        if (editButton) {
            editTagihan(editButton.dataset.id);
            return;
        }
        const hapusButton = event.target.closest('.btn-hapus-tagihan');
        if (hapusButton) {
            hapusTagihan(hapusButton.dataset.id);
            return;
        }
        const bayarButton = event.target.closest('.btn-konfirmasi-tagihan');
        if (bayarButton) {
            bayarTagihan(bayarButton.dataset.id);
        }
    });
    document.getElementById('formEditTagihan').addEventListener('submit', async function(event) {
        event.preventDefault();
        const id = document.getElementById('editIdTagihan').value;
        const payload = {
            tagihan: document.getElementById('editNominal').value,
            status: document.getElementById('editStatus').value
        };
        const button = document.getElementById('btnSimpanEdit');
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';
        try {
            const response = await fetch(`${API_TAGIHAN}/${encodeURIComponent(id)}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (!response.ok || result.status !== 'success') {
                throw new Error(result.message || 'Gagal memperbarui tagihan.');
            }
            if (editModalInstance) {
                editModalInstance.hide();
            }
            toastSuccess(result.message || 'Tagihan berhasil diperbarui.');
            await loadTagihan();
        } catch (error) {
            toastError(error.message);
        } finally {
            button.disabled = false;
            button.innerHTML = '<i class="ri-save-line me-1"></i> Simpan Perubahan';
        }
    });
    document.getElementById('btnRefresh').addEventListener('click', loadTagihan);
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', loadTagihan, {
            once: true
        });
    } else {
        loadTagihan();
    }
    </script>
</body>

</html>