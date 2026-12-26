<?= $this->include('/partials/main') ?>

<head>
    <?php echo view('/partials/title-meta',['title'=>'Backup Database']); ?>
    <?= $this->include('/partials/head-css') ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.css') ?>">
    <style>
    .backup-database-card {
        border: 0;
    }

    .backup-database-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .backup-database-toolbar .toolbar-right {
        margin-left: auto;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-aksi {
        padding: 5px 9px;
        margin: 0 2px;
    }

    #loading-spinner {
        display: none;
        text-align: center;
        padding: 20px;
    }

    #tableBackup {
        width: 100% !important;
    }

    .backup-filename {
        font-weight: 500;
        word-break: break-word;
    }

    .backup-filesize {
        font-size: 12px;
        color: #878a99;
    }

    .swal2-container {
        z-index: 20000 !important;
    }

    @media(max-width:768px) {
        .backup-database-toolbar .toolbar-right {
            margin-left: 0;
            width: 100%;
        }

        .backup-database-toolbar .toolbar-right button {
            flex: 1;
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
                    <?php echo view('/partials/page-title',['pagetitle'=>'Administrator','title'=>'Backup Database']); ?>
                    <div class="card backup-database-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Manajemen Backup Database Internet</h5>
                        </div>
                        <div class="card-body">
                            <div class="backup-database-toolbar">
                                <div class="toolbar-right">
                                    <button type="button" class="btn btn-success" id="btnBackup">
                                        <i class="ri-database-2-line me-1"></i>Backup Sekarang
                                    </button>
                                    <button type="button" class="btn btn-light" id="btnRefresh">
                                        <i class="ri-refresh-line me-1"></i>Refresh
                                    </button>
                                </div>
                            </div>
                            <div id="loading-spinner">
                                <div class="spinner-border text-primary" role="status"></div>
                                <div class="mt-2">Memuat data backup database...</div>
                            </div>
                            <div class="table-responsive mt-3">
                                <table id="tableBackup"
                                    class="table table-bordered table-striped table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama File Backup</th>
                                            <th>Ukuran</th>
                                            <th>Tanggal Backup</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyBackup">
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Memuat data backup...</td>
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
        const API_LIST = <?= json_encode(rtrim(base_url('home/api/v1/backup-database'),'/')) ?>;
        const API_DOWNLOAD = <?= json_encode(rtrim(base_url('home/api/v1/backup-database/download'),'/')) ?>;
        const API_DELETE = API_LIST;
        const tbody = document.getElementById('tbodyBackup');
        const loading = document.getElementById('loading-spinner');
        const btnBackup = document.getElementById('btnBackup');
        let dataBackup = [];
        let dataTable = null;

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

        function renderTable(rows) {
            if (dataTable) {
                dataTable.clear().destroy();
                dataTable = null;
            }
            tbody.innerHTML = '';
            if (!rows.length) {
                tbody.innerHTML =
                    '<tr><td colspan="5" class="text-center text-muted">Belum ada data backup database.</td></tr>';
                return;
            }
            rows.forEach(function(item, index) {
                const filename = escapeHtml(item.nama_file || '');
                const ukuran = escapeHtml(item.ukuran_format || '-');
                const tanggal = escapeHtml(item.tanggal || '-');
                const tr = document.createElement('tr');
                tr.innerHTML = '<td>' + (index + 1) + '</td>' +
                    '<td><div class="backup-filename"><i class="ri-file-code-line text-primary me-1"></i>' +
                    filename + '</div><div class="backup-filesize">File SQL Database</div></td>' +
                    '<td>' + ukuran + '</td>' +
                    '<td>' + tanggal + '</td>' +
                    '<td class="text-nowrap">' +
                    '<a href="' + API_DOWNLOAD + '/' + encodeURIComponent(item.nama_file || '') +
                    '" class="btn btn-success btn-aksi btnUnduh" title="Unduh Backup"><i class="ri-download-2-line"></i></a>' +
                    '<button type="button" class="btn btn-danger btn-aksi btnHapus" data-file="' +
                    filename + '" title="Hapus Backup"><i class="ri-delete-bin-line"></i></button>' +
                    '</td>';
                tbody.appendChild(tr);
            });
            dataTable = $('#tableBackup').DataTable({
                destroy: true,
                responsive: true,
                autoWidth: false,
                pageLength: 25,
                lengthMenu: [
                    [25, 50, 100, 500, 1000],
                    [25, 50, 100, 500, 1000]
                ],
                order: [
                    [3, 'desc']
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
            showLoading(true);
            try {
                const json = await requestApi(API_LIST);
                dataBackup = Array.isArray(json.data) ? json.data : [];
                renderTable(dataBackup);
            } catch (error) {
                tbody.innerHTML =
                    '<tr><td colspan="5" class="text-center text-danger">Gagal memuat data backup database.</td></tr>';
                errorAlert(error.message);
            } finally {
                showLoading(false);
            }
        }

        btnBackup.addEventListener('click', async function() {
            const result = await Swal.fire({
                icon: 'question',
                title: 'Backup Database Sekarang?',
                text: 'Sistem akan membuat salinan database apk_internet.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Backup Sekarang',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#0ab39c',
                cancelButtonColor: '#74788d'
            });
            if (!result.isConfirmed) return;
            btnBackup.disabled = true;
            btnBackup.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span>Memproses Backup...';
            try {
                const json = await requestApi(API_LIST, 'POST');
                toast('success', json.message || 'Backup database berhasil dibuat.');
                await loadData();
            } catch (error) {
                errorAlert(error.message);
            } finally {
                btnBackup.disabled = false;
                btnBackup.innerHTML = '<i class="ri-database-2-line me-1"></i>Backup Sekarang';
            }
        });

        tbody.addEventListener('click', async function(event) {
            const button = event.target.closest('.btnHapus');
            if (!button) return;
            const filename = button.dataset.file;
            const result = await Swal.fire({
                icon: 'warning',
                title: 'Hapus File Backup?',
                text: filename,
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#f06548',
                cancelButtonColor: '#74788d'
            });
            if (!result.isConfirmed) return;
            try {
                const json = await requestApi(API_DELETE + '/' + encodeURIComponent(filename),
                    'DELETE');
                toast('success', json.message || 'File backup berhasil dihapus.');
                await loadData();
            } catch (error) {
                errorAlert(error.message);
            }
        });

        document.getElementById('btnRefresh').addEventListener('click', loadData);
        loadData();
    });
    </script>
</body>

</html>