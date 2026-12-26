<?= $this->include('/partials/main') ?>

<head>
    <?php echo view('/partials/title-meta',['title'=>'Data Admin']); ?>
    <?= $this->include('/partials/head-css') ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.css') ?>">
    <style>
    .akun-admin-card {
        border: 0
    }

    .akun-admin-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px
    }

    .akun-admin-toolbar .toolbar-right {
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

    #tableAdmin {
        width: 100% !important
    }

    .form-label {
        font-weight: 500
    }

    .swal2-container {
        z-index: 20000 !important
    }

    @media(max-width:768px) {
        .akun-admin-toolbar .toolbar-right {
            margin-left: 0;
            width: 100%
        }

        .akun-admin-toolbar .toolbar-right button {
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
                    <?php echo view('/partials/page-title',['pagetitle'=>'Administrator','title'=>'Data Admin']); ?>
                    <div class="card akun-admin-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Manajemen Akun Admin Internet</h5>
                        </div>
                        <div class="card-body">
                            <div class="akun-admin-toolbar">
                                <div class="toolbar-right">
                                    <button type="button" class="btn btn-success" id="btnTambahAdmin">
                                        <i class="ri-add-line me-1"></i>Tambah Admin
                                    </button>
                                    <button type="button" class="btn btn-light" id="btnRefresh">
                                        <i class="ri-refresh-line me-1"></i>Refresh
                                    </button>
                                </div>
                            </div>
                            <div id="loading-spinner">
                                <div class="spinner-border text-primary" role="status"></div>
                                <div class="mt-2">Memuat data admin...</div>
                            </div>
                            <div class="table-responsive mt-3">
                                <table id="tableAdmin"
                                    class="table table-bordered table-striped table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Username</th>
                                            <th>Nama</th>
                                            <th>Hak Akses</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyAdmin">
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Memuat data...</td>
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
    <div class="modal fade" id="modalAdmin" tabindex="-1" aria-labelledby="modalAdminLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formAdmin" autocomplete="off">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAdminLabel">Tambah Admin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id_pengguna" name="id_pengguna">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" required maxlength="255">
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required
                                maxlength="100" pattern="[a-zA-Z0-9._-]+">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="8"
                                autocomplete="new-password">
                            <small class="text-muted" id="passwordHelp">Password wajib diisi, minimal 8
                                karakter.</small>
                        </div>
                        <div class="mb-3">
                            <label for="level" class="form-label">Hak Akses</label>
                            <select class="form-select" id="level" name="level" required>
                                <option value="">-- Pilih Hak Akses --</option>
                                <option value="Administrator">Administrator</option>
                                <option value="Teknisi">Teknisi</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanAdmin">
                            <i class="ri-save-line me-1"></i>Simpan
                        </button>
                    </div>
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
        const API_LIST = <?= json_encode(rtrim(base_url('home/api/v1/akun-admin'),'/')) ?>;
        const modalElement = document.getElementById('modalAdmin');
        const modalAdmin = bootstrap.Modal.getOrCreateInstance(modalElement);
        const tbody = document.getElementById('tbodyAdmin');
        const loading = document.getElementById('loading-spinner');
        const form = document.getElementById('formAdmin');
        const btnSimpan = document.getElementById('btnSimpanAdmin');
        const password = document.getElementById('password');
        const passwordHelp = document.getElementById('passwordHelp');
        let dataAdmin = [];
        let dataTable = null;
        let modeForm = 'tambah';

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
                    '<tr><td colspan="5" class="text-center text-muted">Belum ada data admin.</td></tr>';
                return;
            }
            rows.forEach(function(item, index) {
                const id = escapeHtml(item.id_pengguna);
                const username = escapeHtml(item.username || '-');
                const nama = escapeHtml(item.nama || '-');
                const level = escapeHtml(item.level || '-');
                const tr = document.createElement('tr');
                tr.innerHTML = '<td>' + (index + 1) + '</td>' +
                    '<td>' + username + '</td>' +
                    '<td>' + nama + '</td>' +
                    '<td><span class="badge ' + (level.toLowerCase() === 'administrator' ?
                        'bg-primary' : 'bg-info') + '">' + level + '</span></td>' +
                    '<td class="text-nowrap">' +
                    '<button type="button" class="btn btn-warning btn-aksi btnEdit" data-id="' + id +
                    '" title="Edit"><i class="ri-edit-line"></i></button>' +
                    '<button type="button" class="btn btn-danger btn-aksi btnHapus" data-id="' + id +
                    '" title="Hapus"><i class="ri-delete-bin-line"></i></button>' +
                    '</td>';
                tbody.appendChild(tr);
            });
            dataTable = $('#tableAdmin').DataTable({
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
            showLoading(true);
            try {
                const json = await requestApi(API_LIST);
                dataAdmin = Array.isArray(json.data?.admin) ? json.data.admin : [];
                renderTable(dataAdmin);
            } catch (error) {
                tbody.innerHTML =
                    '<tr><td colspan="5" class="text-center text-danger">Gagal memuat data admin.</td></tr>';
                errorAlert(error.message);
            } finally {
                showLoading(false);
            }
        }

        function resetForm() {
            form.reset();
            document.getElementById('id_pengguna').value = '';
            password.required = true;
            passwordHelp.textContent = 'Password wajib diisi, minimal 8 karakter.';
        }

        function openTambah() {
            modeForm = 'tambah';
            resetForm();
            document.getElementById('modalAdminLabel').textContent = 'Tambah Admin';
            btnSimpan.innerHTML = '<i class="ri-save-line me-1"></i>Simpan';
            modalAdmin.show();
        }
        async function openEdit(id) {
            try {
                const json = await requestApi(API_LIST + '/' + encodeURIComponent(id));
                const item = json.data?.admin;
                if (!item) throw new Error('Data admin tidak ditemukan.');
                modeForm = 'edit';
                resetForm();
                document.getElementById('id_pengguna').value = item.id_pengguna;
                document.getElementById('nama').value = item.nama || '';
                document.getElementById('username').value = item.username || '';
                document.getElementById('level').value = item.level || '';
                password.required = false;
                passwordHelp.textContent =
                    'Kosongkan password jika tidak ingin mengubahnya. Password baru minimal 8 karakter.';
                document.getElementById('modalAdminLabel').textContent = 'Edit Admin';
                btnSimpan.innerHTML = '<i class="ri-save-line me-1"></i>Simpan Perubahan';
                modalAdmin.show();
            } catch (error) {
                errorAlert(error.message);
            }
        }
        form.addEventListener('submit', async function(event) {
            event.preventDefault();
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            const id = document.getElementById('id_pengguna').value;
            const formData = new FormData(form);
            const data = {};
            formData.forEach(function(value, key) {
                data[key] = value;
            });
            const url = modeForm === 'edit' ? API_LIST + '/' + encodeURIComponent(id) : API_LIST;
            const method = modeForm === 'edit' ? 'PUT' : 'POST';
            btnSimpan.disabled = true;
            try {
                const json = await requestApi(url, method, data);
                modalAdmin.hide();
                toast('success', json.message || (modeForm === 'edit' ?
                    'Admin berhasil diperbarui.' : 'Admin berhasil ditambahkan.'));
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
            if (button.classList.contains('btnEdit')) {
                await openEdit(id);
            } else if (button.classList.contains('btnHapus')) {
                const result = await Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Akun Admin?',
                    text: 'Akun admin yang dihapus tidak dapat dikembalikan.',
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
                    toast('success', json.message || 'Akun admin berhasil dihapus.');
                    await loadData();
                } catch (error) {
                    errorAlert(error.message);
                }
            }
        });
        document.getElementById('btnTambahAdmin').addEventListener('click', openTambah);
        document.getElementById('btnRefresh').addEventListener('click', loadData);
        loadData();
    });
    </script>
</body>

</html>