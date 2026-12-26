<?= $this->include('/partials/main') ?>

<head>
    <?php echo view('/partials/title-meta', ['title' => 'Data Pengeluaran']); ?>
    <?= $this->include('/partials/head-css') ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.css') ?>">
    <style>
    .pengeluaran-card {
        border: 0
    }

    .pengeluaran-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        gap: 10px
    }

    .pengeluaran-toolbar .filter-tahun {
        min-width: 110px
    }

    .pengeluaran-toolbar .toolbar-right {
        margin-left: auto;
        display: flex;
        gap: 8px;
        flex-wrap: wrap
    }

    .total-pengeluaran {
        background: #eaf8fc;
        border: 1px solid #c8edf5;
        border-radius: 5px;
        padding: 14px 16px;
        margin: 15px 0
    }

    .total-pengeluaran h5 {
        margin-bottom: 8px
    }

    .total-pengeluaran h4 {
        margin: 0;
        font-weight: 600
    }

    .btn-aksi {
        padding: 5px 9px;
        margin: 0 2px
    }

    #loading-spinner {
        display: none;
        text-align: center;
        padding: 20px
    }

    .form-label {
        font-weight: 500
    }

    #tablePengeluaran {
        width: 100% !important
    }

    .swal2-container {
        z-index: 20000 !important
    }

    @media(max-width:768px) {
        .pengeluaran-toolbar {
            align-items: stretch
        }

        .pengeluaran-toolbar .toolbar-right {
            margin-left: 0;
            width: 100%
        }

        .pengeluaran-toolbar .toolbar-right button {
            flex: 1
        }
    }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('/partials/menu') ?>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?php echo view('/partials/page-title', ['pagetitle' => 'Administrator', 'title' => 'Data Pengeluaran']); ?>
                    <div class="card pengeluaran-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Manajemen Pengeluaran Internet</h5>
                        </div>
                        <div class="card-body">
                            <div class="pengeluaran-toolbar">
                                <div>
                                    <label for="filterTahun" class="form-label">Tahun</label>
                                    <select id="filterTahun" class="form-select filter-tahun">
                                        <?php
                                    $tahunSekarang = (int) date('Y');
                                    for ($tahun = $tahunSekarang; $tahun >= $tahunSekarang - 5; $tahun--):
                                    ?>
                                        <option value="<?= $tahun ?>"
                                            <?= $tahun === $tahunSekarang ? 'selected' : '' ?>>
                                            <?= $tahun ?>
                                        </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-primary" id="btnBukaData">
                                        <i class="ri-search-line me-1"></i> Buka Data
                                    </button>
                                </div>
                                <div class="toolbar-right">
                                    <button type="button" class="btn btn-success" id="btnTambahPengeluaran">
                                        <i class="ri-add-line me-1"></i> Tambah Pengeluaran
                                    </button>
                                    <button type="button" class="btn btn-light" id="btnRefresh">
                                        <i class="ri-refresh-line me-1"></i> Refresh
                                    </button>
                                </div>
                            </div>
                            <div class="total-pengeluaran">
                                <h5><i class="ri-information-line me-1"></i> Total Pengeluaran LUNAS Tahun <span
                                        id="labelTahun"><?= date('Y') ?></span></h5>
                                <h4 id="totalPengeluaran">Rp 0</h4>
                            </div>
                            <div id="loading-spinner">
                                <div class="spinner-border text-primary" role="status"></div>
                                <div class="mt-2">Memuat data pengeluaran...</div>
                            </div>
                            <div class="table-responsive">
                                <table id="tablePengeluaran"
                                    class="table table-bordered table-striped table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>ID Pengeluaran</th>
                                            <th>Jenis Pengeluaran</th>
                                            <th>Biaya</th>
                                            <th>Tanggal</th>
                                            <th>Keterangan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyPengeluaran">
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">Memuat data...</td>
                                        </tr>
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

    <div class="modal fade" id="modalPengeluaran" tabindex="-1" aria-labelledby="modalPengeluaranLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formPengeluaran" autocomplete="off">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalPengeluaranLabel">Tambah Pengeluaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id_pengeluaran" name="id_pengeluaran">
                        <div class="mb-3">
                            <label for="jenis_pengeluaran" class="form-label">Jenis Pengeluaran</label>
                            <input type="text" class="form-control" id="jenis_pengeluaran" name="jenis_pengeluaran"
                                required maxlength="255">
                        </div>
                        <div class="mb-3">
                            <label for="biaya_pengeluaran" class="form-label">Biaya</label>
                            <input type="number" class="form-control" id="biaya_pengeluaran" name="biaya_pengeluaran"
                                min="1" step="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <select class="form-select" id="keterangan" name="keterangan" required>
                                <option value="Belum Saya Bayar">Belum Saya Bayar</option>
                                <option value="LUNAS">LUNAS</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanPengeluaran">
                            <i class="ri-save-line me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetailPengeluaran" tabindex="-1" aria-labelledby="modalDetailLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailLabel">Detail Pengeluaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID Pengeluaran</th>
                            <td id="detailId"></td>
                        </tr>
                        <tr>
                            <th>Jenis Pengeluaran</th>
                            <td id="detailJenis"></td>
                        </tr>
                        <tr>
                            <th>Biaya</th>
                            <td id="detailBiaya"></td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td id="detailTanggal"></td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td id="detailKeterangan"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <?= $this->include('/partials/customizer') ?>
    <?= $this->include('/partials/vendor-scripts') ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script>
    'use strict';
    document.addEventListener('DOMContentLoaded', function() {
        const API_LIST = <?= json_encode(rtrim(base_url('home/api/v1/pengeluaran'), '/')) ?>;
        const modalPengeluaranElement = document.getElementById('modalPengeluaran');
        const modalDetailElement = document.getElementById('modalDetailPengeluaran');
        const modalPengeluaran = bootstrap.Modal.getOrCreateInstance(modalPengeluaranElement);
        const modalDetail = bootstrap.Modal.getOrCreateInstance(modalDetailElement);
        const tbody = document.getElementById('tbodyPengeluaran');
        const loading = document.getElementById('loading-spinner');
        const filterTahun = document.getElementById('filterTahun');
        const totalPengeluaran = document.getElementById('totalPengeluaran');
        const labelTahun = document.getElementById('labelTahun');
        const formPengeluaran = document.getElementById('formPengeluaran');
        const btnSimpan = document.getElementById('btnSimpanPengeluaran');
        let dataPengeluaran = [];
        let dataTable = null;
        let modeForm = 'tambah';
        let currentPage = 1;
        let pageSize = 25;
        let searchText = '';

        function toast(icon, title) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: icon,
                title: title,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }

        function errorAlert(message) {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: message || 'Permintaan gagal diproses.'
            });
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [character];
            });
        }

        function rupiah(value) {
            return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
        }

        function formatTanggal(value) {
            if (!value || value === '0000-00-00') return '-';
            const parts = String(value).split('-');
            if (parts.length !== 3) return escapeHtml(value);
            return parts[2] + '-' + parts[1] + '-' + parts[0];
        }

        function showLoading(show) {
            loading.style.display = show ? 'block' : 'none';
        }

        async function requestApi(url, method = 'GET', data = null) {
            const options = {
                method: method,
                headers: {
                    'Accept': 'application/json'
                }
            };
            if (data !== null) {
                options.headers['Content-Type'] = 'application/x-www-form-urlencoded;charset=UTF-8';
                options.body = new URLSearchParams(data);
            }
            const response = await fetch(url, options);
            const json = await response.json().catch(() => null);
            if (!response.ok || !json) {
                throw new Error(json?.message || 'Request gagal. Periksa response API atau log CI4.');
            }
            if (json.status === false || json.status === 'error') {
                throw new Error(json.message || 'Permintaan gagal diproses.');
            }
            return json;
        }

        function getId(item) {
            return item.id_pengeluaran ?? item.id ?? '';
        }

        function getArray(json) {
            if (Array.isArray(json.data)) return json.data;
            if (Array.isArray(json.data?.pengeluaran)) return json.data.pengeluaran;
            if (Array.isArray(json.pengeluaran)) return json.pengeluaran;
            if (Array.isArray(json.data?.rows)) return json.data.rows;
            return [];
        }

        function getTotal(json, rows) {
            const total = json.data?.total_lunas ??
                json.data?.total_pengeluaran ??
                json.data?.total ??
                json.total_lunas ??
                json.total_pengeluaran;
            if (total !== undefined && total !== null) return Number(total);
            return rows.reduce(function(sum, item) {
                return String(item.keterangan || '').toUpperCase() === 'LUNAS' ?
                    sum + Number(item.biaya_pengeluaran || 0) :
                    sum;
            }, 0);
        }

        function renderTable(rows) {
            if (dataTable) {
                dataTable.clear().destroy();
                dataTable = null;
            }
            tbody.innerHTML = '';
            if (!rows.length) {
                tbody.innerHTML =
                    '<tr><td colspan="7" class="text-center text-muted">Tidak ada data pengeluaran pada tahun ini.</td></tr>';
                return;
            }
            rows.forEach(function(item, index) {
                const id = escapeHtml(getId(item));
                const jenis = escapeHtml(item.jenis_pengeluaran || '-');
                const biaya = escapeHtml(rupiah(item.biaya_pengeluaran));
                const tanggal = escapeHtml(formatTanggal(item.tanggal));
                const status = String(item.keterangan || '');
                const badge = status.toUpperCase() === 'LUNAS' ?
                    '<span class="badge bg-success">LUNAS</span>' :
                    '<span class="badge bg-danger">Belum Saya Bayar</span>';
                const tr = document.createElement('tr');
                tr.innerHTML = '<td>' + (index + 1) + '</td>' +
                    '<td>' + id + '</td>' +
                    '<td>' + jenis + '</td>' +
                    '<td>' + biaya + '</td>' +
                    '<td>' + tanggal + '</td>' +
                    '<td>' + badge + '</td>' +
                    '<td class="text-nowrap">' +
                    '<button type="button" class="btn btn-info btn-aksi btnDetail" data-id="' + id +
                    '" title="Detail"><i class="ri-eye-line"></i></button>' +
                    '<button type="button" class="btn btn-warning btn-aksi btnEdit" data-id="' + id +
                    '" title="Edit"><i class="ri-edit-line"></i></button>' +
                    '<button type="button" class="btn btn-danger btn-aksi btnHapus" data-id="' + id +
                    '" title="Hapus"><i class="ri-delete-bin-line"></i></button>' +
                    '</td>';
                tbody.appendChild(tr);
            });
            dataTable = $('#tablePengeluaran').DataTable({
                destroy: true,
                responsive: true,
                autoWidth: false,
                pageLength: 25,
                lengthMenu: [
                    [25, 50, 100, 500, 1000],
                    [25, 50, 100, 500, 1000]
                ],
                order: [
                    [0, 'asc']
                ],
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
        }

        async function loadData() {
            const tahun = filterTahun.value;
            labelTahun.textContent = tahun;
            showLoading(true);
            try {
                const json = await requestApi(API_LIST + '?tahun=' + encodeURIComponent(tahun));
                dataPengeluaran = getArray(json);
                totalPengeluaran.textContent = rupiah(getTotal(json, dataPengeluaran));
                renderTable(dataPengeluaran);
            } catch (error) {
                tbody.innerHTML =
                    '<tr><td colspan="7" class="text-center text-danger">Gagal memuat data pengeluaran.</td></tr>';
                totalPengeluaran.textContent = rupiah(0);
                errorAlert(error.message);
            } finally {
                showLoading(false);
            }
        }

        function resetForm() {
            formPengeluaran.reset();
            document.getElementById('id_pengeluaran').value = '';
            document.getElementById('tanggal').value = new Date().toISOString().slice(0, 10);
            document.getElementById('keterangan').value = 'Belum Saya Bayar';
        }

        function openTambah() {
            modeForm = 'tambah';
            resetForm();
            document.getElementById('modalPengeluaranLabel').textContent = 'Tambah Pengeluaran';
            btnSimpan.innerHTML = '<i class="ri-save-line me-1"></i> Simpan';
            modalPengeluaran.show();
        }

        function findItem(id) {
            return dataPengeluaran.find(function(item) {
                return String(getId(item)) === String(id);
            });
        }

        async function openEdit(id) {
            try {
                const json = await requestApi(API_LIST + '/' + encodeURIComponent(id));
                const item = json.data?.pengeluaran ?? json.data?.row ?? json.data ?? findItem(id);
                if (!item) throw new Error('Data pengeluaran tidak ditemukan.');
                modeForm = 'edit';
                resetForm();
                document.getElementById('id_pengeluaran').value = getId(item);
                document.getElementById('jenis_pengeluaran').value = item.jenis_pengeluaran || '';
                document.getElementById('biaya_pengeluaran').value = item.biaya_pengeluaran || '';
                document.getElementById('tanggal').value = item.tanggal || '';
                document.getElementById('keterangan').value = item.keterangan || 'Belum Saya Bayar';
                document.getElementById('modalPengeluaranLabel').textContent = 'Edit Pengeluaran';
                btnSimpan.innerHTML = '<i class="ri-save-line me-1"></i> Simpan Perubahan';
                modalPengeluaran.show();
            } catch (error) {
                errorAlert(error.message);
            }
        }

        async function openDetail(id) {
            try {
                const json = await requestApi(API_LIST + '/' + encodeURIComponent(id));
                const item = json.data?.pengeluaran ?? json.data?.row ?? json.data ?? findItem(id);
                if (!item) throw new Error('Data pengeluaran tidak ditemukan.');
                document.getElementById('detailId').textContent = getId(item);
                document.getElementById('detailJenis').textContent = item.jenis_pengeluaran || '-';
                document.getElementById('detailBiaya').textContent = rupiah(item.biaya_pengeluaran);
                document.getElementById('detailTanggal').textContent = formatTanggal(item.tanggal);
                document.getElementById('detailKeterangan').textContent = item.keterangan || '-';
                modalDetail.show();
            } catch (error) {
                errorAlert(error.message);
            }
        }

        formPengeluaran.addEventListener('submit', async function(event) {
            event.preventDefault();
            if (!formPengeluaran.checkValidity()) {
                formPengeluaran.reportValidity();
                return;
            }
            const id = document.getElementById('id_pengeluaran').value;
            const formData = new FormData(formPengeluaran);
            const data = {};
            formData.forEach(function(value, key) {
                data[key] = value;
            });
            const url = modeForm === 'edit' ? API_LIST + '/' + encodeURIComponent(id) : API_LIST;
            const method = modeForm === 'edit' ? 'PUT' : 'POST';
            btnSimpan.disabled = true;
            try {
                const json = await requestApi(url, method, data);
                modalPengeluaran.hide();
                toast('success', json.message || (modeForm === 'edit' ?
                    'Pengeluaran berhasil diperbarui.' : 'Pengeluaran berhasil ditambahkan.'
                ));
                await loadData();
            } catch (error) {
                errorAlert(error.message);
            } finally {
                btnSimpan.disabled = false;
            }
        });

        tbody.addEventListener('click', async function(event) {
            const button = event.target.closest('button[data-id]');
            if (!button) return;
            const id = button.dataset.id;
            if (button.classList.contains('btnDetail')) {
                await openDetail(id);
            } else if (button.classList.contains('btnEdit')) {
                await openEdit(id);
            } else if (button.classList.contains('btnHapus')) {
                const result = await Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Pengeluaran?',
                    text: 'Data pengeluaran yang dihapus tidak dapat dikembalikan.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#f06548',
                    cancelButtonColor: '#74788d'
                });
                if (!result.isConfirmed) return;
                try {
                    const json = await requestApi(API_LIST + '/' + encodeURIComponent(id),
                        'DELETE');
                    toast('success', json.message || 'Pengeluaran berhasil dihapus.');
                    await loadData();
                } catch (error) {
                    errorAlert(error.message);
                }
            }
        });

        document.getElementById('btnTambahPengeluaran').addEventListener('click', openTambah);
        document.getElementById('btnBukaData').addEventListener('click', loadData);
        document.getElementById('btnRefresh').addEventListener('click', loadData);
        loadData();
    });
    </script>
</body>

</html>