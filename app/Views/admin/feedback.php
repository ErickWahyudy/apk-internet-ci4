<?= $this->include('/partials/main') ?>

<head>
    <?php echo view('/partials/title-meta', ['title' => 'Data Feedback']); ?>
    <?= $this->include('/partials/head-css') ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.css') ?>">
    <style>
    .feedback-card {
        border: 0
    }

    .feedback-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px
    }

    .feedback-toolbar .toolbar-right {
        margin-left: auto;
        display: flex;
        gap: 8px;
        flex-wrap: wrap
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

    #tableFeedback {
        width: 100% !important
    }

    .feedback-text {
        min-width: 220px;
        max-width: 500px;
        white-space: normal;
        overflow-wrap: anywhere
    }

    .swal2-container {
        z-index: 20000 !important
    }

    .modal .form-label {
        font-weight: 500
    }

    @media(max-width:768px) {
        .feedback-toolbar {
            align-items: stretch
        }

        .feedback-toolbar .toolbar-right {
            margin-left: 0;
            width: 100%
        }

        .feedback-toolbar .toolbar-right button {
            flex: 1
        }

        .feedback-text {
            min-width: 150px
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
                    <?php echo view('/partials/page-title', ['pagetitle' => 'Administrator', 'title' => 'Data Feedback']); ?>
                    <div class="card feedback-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Manajemen Feedback Internet</h5>
                        </div>
                        <div class="card-body">
                            <div class="feedback-toolbar">
                                <div class="toolbar-right">
                                    <button type="button" class="btn btn-success" id="btnTambahFeedback"><i
                                            class="ri-add-line me-1"></i>Tambah Feedback</button>
                                    <button type="button" class="btn btn-light" id="btnRefresh"><i
                                            class="ri-refresh-line me-1"></i>Refresh</button>
                                </div>
                            </div>
                            <div id="loading-spinner">
                                <div class="spinner-border text-primary" role="status"></div>
                                <div class="mt-2">Memuat data feedback...</div>
                            </div>
                            <div class="table-responsive mt-3">
                                <table id="tableFeedback"
                                    class="table table-bordered table-striped table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>ID Feedback</th>
                                            <th>Nama</th>
                                            <th>No HP / Email</th>
                                            <th>Nilai</th>
                                            <th>Feedback</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyFeedback">
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">Memuat data...</td>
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

    <div class="modal fade" id="modalFeedback" tabindex="-1" aria-labelledby="modalFeedbackLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="formFeedback" autocomplete="off">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalFeedbackLabel">Tambah Feedback</h5><button type="button"
                            class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id_feedback" name="id_feedback">
                        <div class="row g-3">
                            <div class="col-md-6"><label for="nama" class="form-label">Nama</label><input type="text"
                                    class="form-control" id="nama" name="nama" maxlength="255" required></div>
                            <div class="col-md-6"><label for="no_hp" class="form-label">No HP / Email</label><input
                                    type="text" class="form-control" id="no_hp" name="no_hp" maxlength="100" required>
                            </div>
                            <div class="col-md-6"><label for="nilai" class="form-label">Nilai</label><input
                                    type="number" class="form-control" id="nilai" name="nilai" min="0" max="10" step="1"
                                    required></div>
                            <div class="col-md-6"><label for="tanggal" class="form-label">Tanggal</label><input
                                    type="date" class="form-control" id="tanggal" name="tanggal" required></div>
                            <div class="col-12"><label for="feedback" class="form-label">Feedback</label><textarea
                                    class="form-control" id="feedback" name="feedback" rows="4" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary"
                            id="btnSimpanFeedback"><i class="ri-save-line me-1"></i>Simpan</button></div>
                </form>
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
        const API = <?= json_encode(rtrim(base_url('home/api/v1/feedback'),'/')) ?>;
        const modalEl = document.getElementById('modalFeedback');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        const form = document.getElementById('formFeedback');
        const tbody = document.getElementById('tbodyFeedback');
        const loading = document.getElementById('loading-spinner');
        const btnSave = document.getElementById('btnSimpanFeedback');
        let rows = [];
        let dt = null;
        let mode = 'tambah';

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

        function esc(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(c) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [c];
            });
        }

        function getId(row) {
            return row.id_feedback ?? '';
        }

        function getArray(json) {
            if (Array.isArray(json.data)) return json.data;
            if (Array.isArray(json.data?.feedback)) return json.data.feedback;
            if (Array.isArray(json.data?.rows)) return json.data.rows;
            return [];
        }

        function tanggalFormat(value) {
            if (!value) return '-';
            const p = String(value).substring(0, 10).split('-');
            return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : esc(value);
        }
        async function requestApi(url, method = 'GET', data = null) {
            const options = {
                method: method,
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            };
            if (data !== null) {
                options.headers['Content-Type'] = 'application/x-www-form-urlencoded;charset=UTF-8';
                options.body = new URLSearchParams(data).toString();
            }
            const response = await fetch(url, options);
            const raw = await response.text();
            let json;
            try {
                json = JSON.parse(raw);
            } catch (error) {
                console.error('Respons API Feedback bukan JSON:', {
                    url: url,
                    method: method,
                    status: response.status,
                    response: raw
                });
                throw new Error('Respons server bukan JSON valid. HTTP ' + response.status +
                    '. Periksa log CI4.');
            }
            if (!response.ok || json.status === false || json.status === 'error') {
                let message = json.message || 'Permintaan gagal diproses.';
                if (json.data && typeof json.data === 'object' && !Array.isArray(json.data)) {
                    message += ' ' + Object.values(json.data).join(' ');
                }
                throw new Error(message);
            }
            return json;
        }

        function renderTable(data) {
            if (dt) {
                dt.clear().destroy();
                dt = null;
            }
            tbody.innerHTML = '';
            if (!data.length) {
                tbody.innerHTML =
                    '<tr><td colspan="8" class="text-center text-muted">Belum ada data feedback.</td></tr>';
                return;
            }
            data.forEach(function(row, index) {
                const id = esc(getId(row));
                const tr = document.createElement('tr');
                tr.innerHTML = '<td>' + (index + 1) + '</td>' +
                    '<td>' + id + '</td>' +
                    '<td>' + esc(row.nama || '-') + '</td>' +
                    '<td>' + esc(row.no_hp || '-') + '</td>' +
                    '<td>' + esc(row.nilai ?? '-') + '</td>' +
                    '<td><div class="feedback-text">' + esc(row.feedback || '-') + '</div></td>' +
                    '<td>' + tanggalFormat(row.tanggal) + '</td>' +
                    '<td class="text-nowrap"><button type="button" class="btn btn-warning btn-sm btn-aksi btnEdit" data-id="' +
                    id +
                    '"><i class="ri-edit-line me-1"></i>Edit</button><button type="button" class="btn btn-danger btn-sm btn-aksi btnHapus" data-id="' +
                    id + '"><i class="ri-delete-bin-line"></i></button></td>';
                tbody.appendChild(tr);
            });
            dt = $('#tableFeedback').DataTable({
                destroy: true,
                responsive: true,
                autoWidth: false,
                pageLength: 25,
                lengthMenu: [
                    [25, 50, 100, 500, 1000],
                    [25, 50, 100, 500, 1000]
                ],
                order: [
                    [6, 'desc']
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
            loading.style.display = 'block';
            try {
                const json = await requestApi(API);
                rows = getArray(json);
                renderTable(rows);
            } catch (error) {
                tbody.innerHTML =
                    '<tr><td colspan="8" class="text-center text-danger">Gagal memuat data feedback.</td></tr>';
                errorAlert(error.message);
            } finally {
                loading.style.display = 'none';
            }
        }

        function resetForm() {
            form.reset();
            document.getElementById('id_feedback').value = '';
        }

        function tambah() {
            mode = 'tambah';
            resetForm();
            document.getElementById('modalFeedbackLabel').textContent = 'Tambah Feedback';
            document.getElementById('nama').readOnly = false;
            document.getElementById('no_hp').readOnly = false;
            btnSave.innerHTML = '<i class="ri-save-line me-1"></i>Simpan';
            modal.show();
        }

        function edit(id) {
            const row = rows.find(function(item) {
                return String(getId(item)) === String(id);
            });
            if (!row) {
                errorAlert('Data feedback tidak ditemukan. Silakan tekan Refresh dan coba kembali.');
                return;
            }
            mode = 'edit';
            resetForm();
            document.getElementById('id_feedback').value = row.id_feedback;
            document.getElementById('nama').value = row.nama || '';
            document.getElementById('no_hp').value = row.no_hp || '';
            document.getElementById('nilai').value = row.nilai ?? '';
            document.getElementById('feedback').value = row.feedback || '';
            document.getElementById('tanggal').value = String(row.tanggal || '').substring(0, 10);
            document.getElementById('modalFeedbackLabel').textContent = 'Edit Feedback';
            document.getElementById('nama').readOnly = true;
            document.getElementById('no_hp').readOnly = true;
            btnSave.innerHTML = '<i class="ri-save-line me-1"></i>Simpan Perubahan';
            modal.show();
        }
        form.addEventListener('submit', async function(event) {
            event.preventDefault();
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            const id = document.getElementById('id_feedback').value;
            const data = {
                nama: document.getElementById('nama').value.trim(),
                no_hp: document.getElementById('no_hp').value.trim(),
                nilai: document.getElementById('nilai').value,
                feedback: document.getElementById('feedback').value.trim(),
                tanggal: document.getElementById('tanggal').value
            };
            const url = mode === 'edit' ? API + '/' + encodeURIComponent(id) : API;
            const method = mode === 'edit' ? 'PUT' : 'POST';
            btnSave.disabled = true;
            try {
                const json = await requestApi(url, method, data);
                modal.hide();
                toast('success', json.message || (mode === 'edit' ?
                    'Data feedback berhasil diperbarui.' :
                    'Data feedback berhasil ditambahkan.'));
                await loadData();
            } catch (error) {
                errorAlert(error.message);
            } finally {
                btnSave.disabled = false;
            }
        });
        tbody.addEventListener('click', async function(event) {
            const button = event.target.closest('button[data-id]');
            if (!button) return;
            const id = button.dataset.id;
            if (button.classList.contains('btnEdit')) {
                edit(id);
                return;
            }
            if (button.classList.contains('btnHapus')) {
                const confirm = await Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Feedback?',
                    text: 'Data feedback akan dihapus permanen.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#f06548',
                    cancelButtonColor: '#74788d'
                });
                if (!confirm.isConfirmed) return;
                button.disabled = true;
                try {
                    const json = await requestApi(API + '/' + encodeURIComponent(id), 'DELETE');
                    toast('success', json.message || 'Data feedback berhasil dihapus.');
                    await loadData();
                } catch (error) {
                    errorAlert(error.message);
                } finally {
                    button.disabled = false;
                }
            }
        });
        document.getElementById('btnTambahFeedback').addEventListener('click', tambah);
        document.getElementById('btnRefresh').addEventListener('click', loadData);
        loadData();
    });
    </script>
</body>

</html>