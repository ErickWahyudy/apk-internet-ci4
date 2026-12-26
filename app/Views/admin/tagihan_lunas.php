<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'Data Lunas Tagihan']); ?>
    <?= $this->include('partials/head-css') ?>
    <style>
    .tagihan-lunas-card {
        border: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .05)
    }

    .tagihan-lunas-table th,
    .tagihan-lunas-table td {
        vertical-align: middle
    }

    .tagihan-lunas-filter {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap
    }

    .tagihan-lunas-filter .filter-item {
        min-width: 160px
    }

    .tagihan-lunas-filter .btn {
        height: 38px
    }

    .tagihan-lunas-actions {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap
    }

    .tagihan-lunas-actions .btn {
        white-space: nowrap
    }

    .tagihan-lunas-modal .modal-content {
        background: #fff;
        border: 0;
        border-radius: 5px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .15)
    }

    .tagihan-lunas-modal .modal-header {
        background: #fff;
        color: inherit;
        border-bottom: 1px solid #e9ebec
    }

    .tagihan-lunas-modal .modal-header .btn-close {
        filter: none
    }

    .tagihan-lunas-modal .modal-title {
        color: #212529;
        font-weight: 600
    }

    .tagihan-lunas-modal .modal-body {
        background: #fff;
        padding: 20px
    }

    .tagihan-lunas-modal .modal-footer {
        background: #fff;
        border-top: 1px solid #e9ebec
    }

    .tagihan-lunas-modal .table th {
        background: #f3f6f9
    }

    .tagihan-lunas-modal .table td,
    .tagihan-lunas-modal .table th {
        vertical-align: middle
    }

    .tagihan-lunas-modal .detail-total {
        font-size: 18px;
        font-weight: 700;
        color: #f07b32
    }

    .tagihan-lunas-modal .detail-identitas {
        font-size: 12px;
        color: #878a99
    }

    .swal2-container {
        z-index: 20000 !important
    }

    @media(max-width:768px) {
        .tagihan-lunas-filter .filter-item {
            width: 100%
        }

        .tagihan-lunas-filter .btn {
            width: 100%
        }

        .tagihan-lunas-actions {
            min-width: 110px
        }

        .tagihan-lunas-modal .modal-body {
            padding: 12px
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
                    <?php echo view('partials/page-title', ['pagetitle' => 'Administrator', 'title' => 'Data Lunas Tagihan']); ?>
                    <div class="card tagihan-lunas-card">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h5 class="card-title mb-1">Data Lunas Tagihan</h5>
                                <p class="text-muted mb-0">Laporan pembayaran tagihan pelanggan berdasarkan tahun.</p>
                            </div>
                            <button type="button" class="btn btn-light" id="btnRefreshTagihanLunas">
                                <i class="ri-refresh-line me-1"></i> Refresh
                            </button>
                        </div>
                        <div class="card-body">
                            <form id="formFilterTagihanLunas" class="tagihan-lunas-filter mb-4">
                                <div class="filter-item">
                                    <label for="filterDari" class="form-label">Dari Tahun</label>
                                    <select id="filterDari" name="dari" class="form-select" required>
                                        <?php for($i=(int)date('Y');$i>=(int)date('Y')-10;$i--): ?>
                                        <option value="<?= $i ?>" <?= $i==(int)date('Y')?'selected':'' ?>><?= $i ?>
                                        </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="filter-item">
                                    <label for="filterSampai" class="form-label">Sampai Tahun</label>
                                    <select id="filterSampai" name="sampai" class="form-select" required>
                                        <?php for($i=(int)date('Y');$i>=(int)date('Y')-10;$i--): ?>
                                        <option value="<?= $i ?>" <?= $i==(int)date('Y')?'selected':'' ?>><?= $i ?>
                                        </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-search-line me-1"></i> Buka Laporan
                                </button>
                            </form>
                            <div class="alert alert-info d-none" id="infoLaporanTagihanLunas">
                                <div class="fw-semibold mb-1" id="judulPeriodeLaporan"></div>
                                <div class="fw-semibold" id="judulTotalPembayaranTerbaru">Total Pembayaran Pelanggan
                                    Bulan Terbaru: <span class="fw-bold" id="totalPembayaranLunas">Rp 0</span></div>
                            </div>
                            <div class="table-responsive">
                                <table id="tableTagihanLunas"
                                    class="table table-bordered table-striped table-hover tagihan-lunas-table w-100">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:60px">No</th>
                                            <th>Nama Pelanggan</th>
                                            <th>Bulan / Tahun</th>
                                            <th>Tagihan</th>
                                            <th>Status</th>
                                            <th>Tanggal Bayar</th>
                                            <th style="width:260px">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">Pilih tahun dan klik Buka
                                                Laporan.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?= $this->include('partials/footer') ?>
        </div>
    </div>

    <!-- MODAL DETAIL TAGIHAN LUNAS -->
    <div class="modal fade tagihan-lunas-modal" id="modalDetailTagihanLunas" tabindex="-1"
        aria-labelledby="modalDetailTagihanLunasLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="modalDetailTagihanLunasLabel">Detail Tagihan Lunas</h5>
                        <div class="detail-identitas mt-1" id="detailIdentitasLunas"></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width:60px">No</th>
                                    <th>Bulan / Tahun</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th>Tanggal Bayar</th>
                                    <th style="width:280px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyDetailTagihanLunas">
                                <tr>
                                    <td colspan="6" class="text-center">Memuat data...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <div class="detail-total" id="detailTotalTagihanLunas">Total: Rp 0</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT TAGIHAN LUNAS -->
    <div class="modal fade tagihan-lunas-modal" id="modalEditTagihanLunas" tabindex="-1"
        aria-labelledby="modalEditTagihanLunasLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <form id="formEditTagihanLunas">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditTagihanLunasLabel">Edit Data Tagihan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_tagihan" id="editIdTagihan">
                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" id="editNamaPelanggan" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bulan / Tahun</label>
                            <input type="text" id="editBulanTahun" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nominal Tagihan</label>
                            <input type="text" id="editNominalTagihan" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="editStatusTagihan" class="form-label">Status</label>
                            <select name="status" id="editStatusTagihan" class="form-select" required>
                                <option value="BL">Belum Bayar</option>
                                <option value="LS">Lunas</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editTanggalBayar" class="form-label">Tanggal Bayar</label>
                            <input type="date" name="tgl_bayar" id="editTanggalBayar" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="ri-arrow-left-line me-1"></i> Kembali
                        </button>
                        <button type="submit" class="btn btn-success" id="btnSimpanEditLunas">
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
    'use strict';

    const API_TAGIHAN_LUNAS = '<?= base_url('home/api/v1/tagihan-lunas') ?>';
    const URL_CETAK_STRUK_LUNAS = <?= json_encode(base_url('admin-struk')) ?>;
    const URL_TAGIHAN_LUNAS = <?= json_encode(base_url('other/tagihan/')) ?>;

    let dataTagihanLunas = [];
    let dataDetailTagihanLunas = [];
    let modalDetailLunas = null;
    let modalEditLunas = null;

    function formatRupiahLunas(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function escapeHtmlLunas(value) {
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

    function formatTanggalLunas(value) {
        if (!value || value === '0000-00-00') return '-';
        const p = String(value).split('-');
        if (p.length !== 3) return value;
        const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];
        return Number(p[2]) + ' ' + bulan[Number(p[1]) - 1] + ' ' + p[0];
    }

    function namaBulanLunas(value) {
        const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];
        const index = Number(value) - 1;
        return index >= 0 && index < 12 ? bulan[index] : value;
    }

    function toastLunas(icon, title) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: icon,
            title: title,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
    }

    function normalisasiNomorWA(nomor) {
        let no = String(nomor || '').replace(/\D/g, '');
        if (no.startsWith('0')) no = '62' + no.substring(1);
        if (no.startsWith('8')) no = '62' + no;
        return no;
    }

    function buatPesanWhatsAppLunas(item) {
        const nama = item.nama || item.nama_pelanggan || '';
        const bulan = namaBulanLunas(item.bulan);
        const tahun = item.tahun || '';
        const nominal = formatRupiahLunas(item.tagihan);
        const tanggalBayar = formatTanggalLunas(item.tgl_bayar);
        const linkTagihan = URL_TAGIHAN_LUNAS + encodeURIComponent(item.uuid || '');
        const linkStruk = URL_CETAK_STRUK_LUNAS + '?jenis=bulanan&id=' + encodeURIComponent(item.id_tagihan || '');
        return 'Terima kasih Sdr/i ' + nama + ',\\n' +
            'Sudah melakukan pembayaran Tagihan hotspot KassandraWiFi untuk Bulan ' + bulan + ' Tahun ' + tahun +
            '\\n' +
            'Sebesar ' + nominal + ' pada tanggal ' + tanggalBayar + '\\n\\n' +
            'Tetap nikmati layanan hotspot unlimited 24 jam non stop tanpa lemot kecuali saat wifi down dari KassandraWiFi.\\n\\n' +
            'Anda juga bisa mendownload ataupun melihat struk pembayaran lunas tagihan di aplikasi KassandraWiFi\\n' +
            linkTagihan + '\\n\\n' +
            '_Pesan ini dikirim otomatis oleh system aplikasi KassandraWifi._\\n' +
            '-wifi.kassandra.my.id-';
    }

    function kirimWhatsAppTagihanLunas(id) {
        const item = dataTagihanLunas.find(row => String(row.id_tagihan) === String(id)) ||
            dataDetailTagihanLunas.find(row => String(row.id_tagihan) === String(id));

        if (!item) {
            Swal.fire('Perhatian', 'Data tagihan tidak ditemukan.', 'warning');
            return;
        }

        const nomor = normalisasiNomorWA(item.no_hp || item.no_wa || item.telepon || item.telepon_pelanggan || '');

        if (!nomor) {
            Swal.fire('Nomor WhatsApp Tidak Ada', 'Nomor HP/WhatsApp pelanggan belum tersedia pada data tagihan.',
                'warning');
            return;
        }

        const pesan = buatPesanWhatsAppLunas(item);
        const url = 'https://wa.me/' + nomor + '?text=' + encodeURIComponent(pesan);
        window.open(url, '_blank');
    }

    function cetakStrukTagihanLunas(id) {
        const url = URL_CETAK_STRUK_LUNAS + '?jenis=bulanan&id=' + encodeURIComponent(id);
        window.open(url, '_blank');
    }

    async function loadTagihanLunas() {
        const dari = document.getElementById('filterDari').value;
        const sampai = document.getElementById('filterSampai').value;
        const tbody = document.querySelector('#tableTagihanLunas tbody');

        if (Number(dari) > Number(sampai)) {
            Swal.fire('Perhatian', 'Tahun Dari tidak boleh lebih besar daripada Tahun Sampai.', 'warning');
            return;
        }

        tbody.innerHTML =
            '<tr><td colspan="7" class="text-center"><span class="spinner-border spinner-border-sm me-2"></span>Memuat data...</td></tr>';

        try {
            const url = API_TAGIHAN_LUNAS + '?dari=' + encodeURIComponent(dari) + '&sampai=' + encodeURIComponent(
                sampai);
            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });
            const result = await response.json();

            if (!response.ok || !result.status) {
                throw new Error(result.message || 'Gagal memuat laporan tagihan lunas.');
            }

            dataTagihanLunas = result.data || [];
            document.getElementById('infoLaporanTagihanLunas').classList.remove('d-none');
            document.getElementById('judulPeriodeLaporan').textContent = 'Laporan Pembayaran Tahun ' + dari +
                ' sampai ' + sampai;
            const dataLunas = dataTagihanLunas.filter(row => String(row.status) === 'LS');
            let terbaru = null;
            dataLunas.forEach(row => {
                const kunci = Number(row.tahun || 0) * 100 + Number(row.bulan || 0);
                if (!terbaru || kunci > terbaru.kunci) terbaru = {
                    kunci: kunci,
                    bulan: row.bulan,
                    tahun: row.tahun
                };
            });
            let totalTerbaru = 0;
            if (terbaru) {
                totalTerbaru = dataLunas.filter(row =>
                    Number(row.bulan) === Number(terbaru.bulan) &&
                    Number(row.tahun) === Number(terbaru.tahun)
                ).reduce((sum, row) => sum + Number(row.tagihan || 0), 0);
                document.getElementById('judulTotalPembayaranTerbaru').innerHTML =
                    'Total Pembayaran Pelanggan Bulan ' + escapeHtmlLunas(namaBulanLunas(terbaru.bulan)) +
                    ' Tahun ' + escapeHtmlLunas(terbaru.tahun) +
                    ': <span class="fw-bold" id="totalPembayaranLunas">' +
                    escapeHtmlLunas(formatRupiahLunas(totalTerbaru)) + '</span>';
            } else {
                document.getElementById('judulTotalPembayaranTerbaru').textContent =
                    'Total Pembayaran Pelanggan Bulan Terbaru: Rp 0';
            }
            renderTagihanLunas();
        } catch (error) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">' + escapeHtmlLunas(error
                .message) + '</td></tr>';
            Swal.fire('Gagal', error.message, 'error');
        }
    }

    function renderTagihanLunas() {
        const tbody = document.querySelector('#tableTagihanLunas tbody');

        if (!dataTagihanLunas.length) {
            tbody.innerHTML =
                '<tr><td colspan="7" class="text-center text-muted">Tidak ada data tagihan lunas pada periode ini.</td></tr>';
            return;
        }

        tbody.innerHTML = dataTagihanLunas.map(function(item, index) {
            const badge = item.status === 'LS' ? 'bg-success' : 'bg-danger';
            const status = item.status === 'LS' ? 'Lunas' : 'Belum Bayar';

            return '<tr>' +
                '<td>' + (index + 1) + '</td>' +
                '<td>' + escapeHtmlLunas(item.nama || item.nama_pelanggan) + '</td>' +
                '<td>' + escapeHtmlLunas(namaBulanLunas(item.bulan) + ' / ' + item.tahun) + '</td>' +
                '<td class="text-end fw-semibold text-primary">' + formatRupiahLunas(item.tagihan) + '</td>' +
                '<td><span class="badge ' + badge + '">' + status + '</span></td>' +
                '<td>' + escapeHtmlLunas(formatTanggalLunas(item.tgl_bayar)) + '</td>' +
                '<td><div class="tagihan-lunas-actions">' +
                '<button type="button" class="btn btn-sm btn-info btn-detail-lunas" data-id="' + item
                .id_tagihan + '" title="Detail"><i class="ri-eye-line"></i></button>' +
                '<button type="button" class="btn btn-sm btn-warning btn-edit-lunas" data-id="' + item
                .id_tagihan + '" title="Edit"><i class="ri-edit-line"></i></button>' +
                '<button type="button" class="btn btn-sm btn-danger btn-hapus-lunas" data-id="' + item
                .id_tagihan + '" title="Hapus"><i class="ri-delete-bin-line"></i></button>' +
                '<button type="button" class="btn btn-sm btn-primary btn-cetak-struk-lunas" data-id="' + item
                .id_tagihan + '" title="Cetak Struk"><i class="ri-printer-line"></i></button>' +
                '<button type="button" class="btn btn-sm btn-success btn-wa-lunas" data-id="' + item
                .id_tagihan + '" title="Kirim WhatsApp"><i class="ri-whatsapp-line"></i></button>' +
                '</div></td>' +
                '</tr>';
        }).join('');
    }

    async function bukaDetailTagihanLunas(id) {
        const item = dataTagihanLunas.find(row => String(row.id_tagihan) === String(id));

        if (!item) {
            toastLunas('error', 'Data tagihan tidak ditemukan.');
            return;
        }

        document.getElementById('detailIdentitasLunas').textContent = 'Pelanggan: ' + (item.nama || item
            .nama_pelanggan || '-') + ' | ID Tagihan: ' + item.id_tagihan;
        document.getElementById('tbodyDetailTagihanLunas').innerHTML =
            '<tr><td colspan="6" class="text-center">Memuat data...</td></tr>';

        modalDetailLunas = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetailTagihanLunas'));
        modalDetailLunas.show();

        try {
            const response = await fetch(API_TAGIHAN_LUNAS + '/' + encodeURIComponent(id), {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });
            const result = await response.json();

            if (!response.ok || !result.status) {
                throw new Error(result.message || 'Gagal memuat detail tagihan.');
            }

            const detail = result.data || item;
            dataDetailTagihanLunas = Array.isArray(detail) ? detail : [detail];

            document.getElementById('tbodyDetailTagihanLunas').innerHTML = dataDetailTagihanLunas.map(function(row,
                index) {
                const status = row.status === 'LS' ? 'Lunas' : 'Belum Bayar';
                const badge = row.status === 'LS' ? 'bg-success' : 'bg-danger';

                return '<tr>' +
                    '<td>' + (index + 1) + '</td>' +
                    '<td>' + escapeHtmlLunas(namaBulanLunas(row.bulan) + ' / ' + row.tahun) + '</td>' +
                    '<td class="text-end">' + formatRupiahLunas(row.tagihan) + '</td>' +
                    '<td><span class="badge ' + badge + '">' + status + '</span></td>' +
                    '<td>' + escapeHtmlLunas(formatTanggalLunas(row.tgl_bayar)) + '</td>' +
                    '<td><div class="tagihan-lunas-actions">' +
                    '<button type="button" class="btn btn-sm btn-warning btn-edit-lunas" data-id="' + row
                    .id_tagihan + '"><i class="ri-edit-line me-1"></i>Edit</button>' +
                    '<button type="button" class="btn btn-sm btn-primary btn-cetak-struk-lunas" data-id="' +
                    row.id_tagihan + '"><i class="ri-printer-line me-1"></i>Cetak Struk</button>' +
                    '<button type="button" class="btn btn-sm btn-success btn-wa-lunas" data-id="' + row
                    .id_tagihan + '"><i class="ri-whatsapp-line me-1"></i>Kirim WA</button>' +
                    '</div></td>' +
                    '</tr>';
            }).join('');

            const total = dataDetailTagihanLunas.reduce((sum, row) => sum + Number(row.tagihan || 0), 0);
            document.getElementById('detailTotalTagihanLunas').textContent = 'Total: ' + formatRupiahLunas(total);
        } catch (error) {
            document.getElementById('tbodyDetailTagihanLunas').innerHTML =
                '<tr><td colspan="6" class="text-center text-danger">' + escapeHtmlLunas(error.message) +
                '</td></tr>';
            Swal.fire('Gagal', error.message, 'error');
        }
    }

    function bukaEditTagihanLunas(id) {
        const item = dataTagihanLunas.find(row => String(row.id_tagihan) === String(id)) ||
            dataDetailTagihanLunas.find(row => String(row.id_tagihan) === String(id));

        if (!item) {
            toastLunas('error', 'Data tagihan tidak ditemukan.');
            return;
        }

        document.getElementById('editIdTagihan').value = item.id_tagihan;
        document.getElementById('editNamaPelanggan').value = item.nama || item.nama_pelanggan || '';
        document.getElementById('editBulanTahun').value = namaBulanLunas(item.bulan) + ' / ' + item.tahun;
        document.getElementById('editNominalTagihan').value = formatRupiahLunas(item.tagihan);
        document.getElementById('editStatusTagihan').value = item.status || 'LS';
        document.getElementById('editTanggalBayar').value = item.tgl_bayar || '';

        modalEditLunas = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditTagihanLunas'));
        modalEditLunas.show();
    }

    document.getElementById('formFilterTagihanLunas').addEventListener('submit', function(e) {
        e.preventDefault();
        loadTagihanLunas();
    });

    document.getElementById('btnRefreshTagihanLunas').addEventListener('click', loadTagihanLunas);

    document.addEventListener('click', async function(e) {
        const detailBtn = e.target.closest('.btn-detail-lunas');
        if (detailBtn) {
            bukaDetailTagihanLunas(detailBtn.dataset.id);
            return;
        }

        const editBtn = e.target.closest('.btn-edit-lunas');
        if (editBtn) {
            bukaEditTagihanLunas(editBtn.dataset.id);
            return;
        }

        const cetakBtn = e.target.closest('.btn-cetak-struk-lunas');
        if (cetakBtn) {
            cetakStrukTagihanLunas(cetakBtn.dataset.id);
            return;
        }

        const waBtn = e.target.closest('.btn-wa-lunas');
        if (waBtn) {
            kirimWhatsAppTagihanLunas(waBtn.dataset.id);
            return;
        }

        const hapusBtn = e.target.closest('.btn-hapus-lunas');
        if (!hapusBtn) return;

        const id = hapusBtn.dataset.id;
        const confirm = await Swal.fire({
            title: 'Hapus Data Tagihan?',
            text: 'Data tagihan ini akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#d33'
        });

        if (!confirm.isConfirmed) return;

        try {
            const response = await fetch(API_TAGIHAN_LUNAS + '/' + encodeURIComponent(id), {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });
            const result = await response.json();

            if (!response.ok || !result.status) {
                throw new Error(result.message || 'Gagal menghapus tagihan.');
            }

            toastLunas('success', result.message || 'Tagihan berhasil dihapus.');
            await loadTagihanLunas();
        } catch (error) {
            Swal.fire('Gagal', error.message, 'error');
        }
    });

    document.getElementById('formEditTagihanLunas').addEventListener('submit', async function(e) {
        e.preventDefault();

        const id = document.getElementById('editIdTagihan').value;
        const payload = new URLSearchParams();
        payload.append('status', document.getElementById('editStatusTagihan').value);
        payload.append('tgl_bayar', document.getElementById('editTanggalBayar').value);

        try {
            const response = await fetch(API_TAGIHAN_LUNAS + '/' + encodeURIComponent(id), {
                method: 'PUT',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
                },
                body: payload.toString()
            });

            const result = await response.json();

            if (!response.ok || !result.status) {
                throw new Error(result.message || 'Gagal memperbarui tagihan.');
            }

            if (modalEditLunas) modalEditLunas.hide();
            toastLunas('success', result.message || 'Data tagihan berhasil diperbarui.');
            await loadTagihanLunas();
        } catch (error) {
            Swal.fire('Gagal', error.message, 'error');
        }
    });
    </script>
</body>

</html>