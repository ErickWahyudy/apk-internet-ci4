<?= $this->include('/partials/main') ?>

<head>
    <?php echo view('/partials/title-meta', ['title' => 'Data Informasi']); ?>
    <?= $this->include('/partials/head-css') ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.css') ?>">
    <style>
    .informasi-card {
        border: 0
    }

    .informasi-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px
    }

    .informasi-toolbar .toolbar-right {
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

    #tableInformasi {
        width: 100% !important
    }

    .preview-file {
        width: 100%;
        height: 180px;
        border: 1px solid #e9ebec;
        border-radius: 5px;
        background: #f8f9fa
    }

    .preview-empty {
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        background: #f8f9fa;
        border: 1px dashed #ced4da;
        border-radius: 5px;
        color: #878a99
    }

    .preview-empty i {
        font-size: 40px;
        margin-bottom: 8px
    }

    .file-name {
        max-width: 220px;
        overflow-wrap: anywhere
    }

    .swal2-container {
        z-index: 20000 !important
    }

    .modal .form-label {
        font-weight: 500
    }

    @media(max-width:768px) {
        .informasi-toolbar {
            align-items: stretch
        }

        .informasi-toolbar .toolbar-right {
            margin-left: 0;
            width: 100%
        }

        .informasi-toolbar .toolbar-right button {
            flex: 1
        }

        .preview-file,
        .preview-empty {
            height: 150px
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
                    <?php echo view('/partials/page-title', ['pagetitle' => 'Administrator', 'title' => 'Data Informasi']); ?>
                    <div class="card informasi-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Manajemen Informasi Internet</h5>
                        </div>
                        <div class="card-body">
                            <div class="informasi-toolbar">
                                <div class="toolbar-right">
                                    <button type="button" class="btn btn-success" id="btnTambahInformasi"><i
                                            class="ri-add-line me-1"></i>Tambah Informasi</button>
                                    <button type="button" class="btn btn-light" id="btnRefresh"><i
                                            class="ri-refresh-line me-1"></i>Refresh</button>
                                </div>
                            </div>
                            <div id="loading-spinner">
                                <div class="spinner-border text-primary" role="status"></div>
                                <div class="mt-2">Memuat data informasi...</div>
                            </div>
                            <div class="table-responsive mt-3">
                                <table id="tableInformasi"
                                    class="table table-bordered table-striped table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Jenis Informasi</th>
                                            <th>Tampilan File</th>
                                            <th>File</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyInformasi">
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

    <div class="modal fade" id="modalInformasi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formInformasi" autocomplete="off">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalInformasiLabel">Tambah Informasi</h5><button type="button"
                            class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id_informasi" name="id_informasi">
                        <div class="mb-3"><label for="informasi" class="form-label">Jenis Informasi</label><input
                                type="text" class="form-control" id="informasi" name="informasi" maxlength="255"
                                required></div>
                        <div class="alert alert-info mb-0"><i class="ri-information-line me-1"></i>Berkas dapat diunggah
                            setelah data informasi disimpan.</div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary"
                            id="btnSimpanInformasi"><i class="ri-save-line me-1"></i>Simpan</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUploadFile" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="formUploadFile" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Upload Berkas Informasi</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="upload_id_informasi" name="id_informasi">
                        <div class="mb-3"><label class="form-label">Jenis Informasi</label><input type="text"
                                class="form-control" id="upload_nama_informasi" readonly></div>
                        <div class="mb-3"><label for="berkas" class="form-label">Pilih Berkas</label><input type="file"
                                class="form-control" id="berkas" name="berkas" required
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.txt">
                            <div class="form-text">Format PDF, Word, Excel, PowerPoint, JPG, PNG, TXT. Maksimal 10 MB.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary"
                            id="btnUploadFile"><i class="ri-upload-2-line me-1"></i>Upload</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalPreviewFile" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPreviewFileLabel">Preview Berkas Informasi</h5><button
                        type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"><iframe id="previewFrame" class="preview-file" src="about:blank"
                        title="Preview Dokumen"></iframe></div>
                <div class="modal-footer"><a href="#" target="_blank" rel="noopener" class="btn btn-primary"
                        id="btnBukaFile"><i class="ri-external-link-line me-1"></i>Buka File</a><button type="button"
                        class="btn btn-light" data-bs-dismiss="modal">Tutup</button></div>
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
        const API = <?= json_encode(rtrim(base_url('home/api/v1/informasi'),'/')) ?>;
        const FILE_BASE = <?= json_encode(rtrim(base_url('themes/file_informasi'),'/')) ?>;
        const modalInfo = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalInformasi'));
        const modalUpload = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalUploadFile'));
        const modalPreview = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPreviewFile'));
        const formInfo = document.getElementById('formInformasi');
        const formUpload = document.getElementById('formUploadFile');
        const tbody = document.getElementById('tbodyInformasi');
        const loading = document.getElementById('loading-spinner');
        const btnSave = document.getElementById('btnSimpanInformasi');
        const btnUpload = document.getElementById('btnUploadFile');
        let rows = [];
        let dt = null;
        let mode = 'tambah';

        function toast(icon, title) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon,
                title,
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

        function esc(v) {
            return String(v ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [c]));
        }

        function getId(r) {
            return r.id_informasi ?? r.id ?? '';
        }

        function getRows(j) {
            if (Array.isArray(j.data)) return j.data;
            if (Array.isArray(j.data?.informasi)) return j.data.informasi;
            if (Array.isArray(j.data?.rows)) return j.data.rows;
            if (Array.isArray(j.informasi)) return j.informasi;
            return [];
        }
        async function api(url, method = 'GET', data = null) {
            const o = {
                method,
                headers: {
                    Accept: 'application/json'
                }
            };
            if (data) {
                o.headers['Content-Type'] = 'application/x-www-form-urlencoded;charset=UTF-8';
                o.body = new URLSearchParams(data);
            }
            const r = await fetch(url, o);
            const j = await r.json().catch(() => null);
            if (!r.ok || !j || j.status === false || j.status === 'error') throw new Error(j?.message ||
                'Request API gagal.');
            return j;
        }
        async function uploadApi(url, data) {
            const r = await fetch(url, {
                method: 'POST',
                headers: {
                    Accept: 'application/json'
                },
                body: data
            });
            const j = await r.json().catch(() => null);
            if (!r.ok || !j || j.status === false || j.status === 'error') throw new Error(j?.message ||
                'Upload gagal.');
            return j;
        }

        function fileUrl(name) {
            return FILE_BASE + '/' + encodeURIComponent(String(name || ''));
        }

        function preview(name) {
            if (!name)
                return '<div class="preview-empty"><i class="ri-file-forbid-line"></i><span>Belum ada berkas</span></div>';
            const ext = name.split('.').pop().toLowerCase();
            if (ext === 'pdf') return '<iframe class="preview-file" src="' + esc(fileUrl(name)) +
                '" title="Preview PDF"></iframe>';
            if (['jpg', 'jpeg', 'png'].includes(ext)) return '<a target="_blank" rel="noopener" href="' + esc(
                fileUrl(name)) + '"><img class="preview-file" style="object-fit:contain" src="' + esc(
                fileUrl(name)) + '" alt="Preview gambar"></a>';
            return '<a target="_blank" rel="noopener" href="' + esc(fileUrl(name)) +
                '" class="preview-empty text-decoration-none"><i class="ri-file-line"></i><span>Buka dokumen</span></a>';
        }

        function render() {
            if (dt) {
                dt.clear().destroy();
                dt = null;
            }
            tbody.innerHTML = '';
            if (!rows.length) {
                tbody.innerHTML =
                    '<tr><td colspan="5" class="text-center text-muted">Belum ada data informasi.</td></tr>';
                return;
            }
            rows.forEach((r, i) => {
                const id = esc(getId(r)),
                    name = esc(r.informasi || '-'),
                    file = String(r.berkas || '');
                const fileCell = file ? '<div class="file-name mb-2"><a href="' + esc(fileUrl(file)) +
                    '" target="_blank" rel="noopener">' + esc(file) +
                    '</a></div><button class="btn btn-danger btn-sm btnHapusFile" data-id="' + id +
                    '"><i class="ri-delete-bin-line me-1"></i>Hapus File</button>' :
                    '<span class="badge bg-warning-subtle text-warning">Belum ada file</span>';
                const tr = document.createElement('tr');
                tr.innerHTML = '<td>' + (i + 1) + '</td><td>' + name + '</td><td>' + preview(file) +
                    '</td><td>' + fileCell +
                    '<br><button class="btn btn-info btn-sm mt-2 btnUpload" data-id="' + id +
                    '"><i class="ri-upload-2-line me-1"></i>Upload</button></td><td class="text-nowrap"><button class="btn btn-warning btn-sm btn-aksi btnEdit" data-id="' +
                    id +
                    '"><i class="ri-edit-line"></i></button><button class="btn btn-danger btn-sm btn-aksi btnHapus" data-id="' +
                    id + '"><i class="ri-delete-bin-line"></i></button></td>';
                tbody.appendChild(tr);
            });
            dt = $('#tableInformasi').DataTable({
                destroy: true,
                responsive: true,
                autoWidth: false,
                pageLength: 25,
                lengthMenu: [
                    [25, 50, 100, 500, 1000],
                    [25, 50, 100, 500, 1000]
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
        async function load() {
            loading.style.display = 'block';
            try {
                rows = getRows(await api(API));
                render();
            } catch (e) {
                tbody.innerHTML =
                    '<tr><td colspan="5" class="text-center text-danger">Gagal memuat data informasi.</td></tr>';
                errorAlert(e.message);
            } finally {
                loading.style.display = 'none';
            }
        }

        function reset() {
            formInfo.reset();
            document.getElementById('id_informasi').value = '';
        }

        function add() {
            mode = 'tambah';
            reset();
            document.getElementById('modalInformasiLabel').textContent = 'Tambah Informasi';
            btnSave.innerHTML = '<i class="ri-save-line me-1"></i>Simpan';
            modalInfo.show();
        }

        function find(id) {
            return rows.find(r => String(getId(r)) === String(id));
        }

        function edit(id) {
            const r = find(id);
            if (!r) {
                errorAlert('Data informasi tidak ditemukan pada tabel. Refresh data lalu coba kembali.');
                return;
            }
            mode = 'edit';
            reset();
            document.getElementById('id_informasi').value = getId(r);
            document.getElementById('informasi').value = r.informasi || '';
            document.getElementById('modalInformasiLabel').textContent = 'Edit Informasi';
            btnSave.innerHTML = '<i class="ri-save-line me-1"></i>Simpan Perubahan';
            modalInfo.show();
        }

        function openUpload(id) {
            const r = find(id);
            if (!r) {
                errorAlert('Data informasi tidak ditemukan.');
                return;
            }
            formUpload.reset();
            document.getElementById('upload_id_informasi').value = getId(r);
            document.getElementById('upload_nama_informasi').value = r.informasi || '';
            modalUpload.show();
        }
        formInfo.addEventListener('submit', async e => {
            e.preventDefault();
            if (!formInfo.checkValidity()) {
                formInfo.reportValidity();
                return;
            }
            const id = document.getElementById('id_informasi').value;
            const data = {
                informasi: document.getElementById('informasi').value.trim()
            };
            const url = mode === 'edit' ? API + '/' + encodeURIComponent(id) : API;
            btnSave.disabled = true;
            try {
                const j = await api(url, mode === 'edit' ? 'PUT' : 'POST', data);
                modalInfo.hide();
                toast('success', j.message || (mode === 'edit' ? 'Informasi berhasil diperbarui.' :
                    'Informasi berhasil ditambahkan.'));
                await load();
            } catch (e) {
                errorAlert(e.message);
            } finally {
                btnSave.disabled = false;
            }
        });
        formUpload.addEventListener('submit', async e => {
            e.preventDefault();
            if (!formUpload.checkValidity()) {
                formUpload.reportValidity();
                return;
            }
            const id = document.getElementById('upload_id_informasi').value;
            const file = document.getElementById('berkas').files[0];
            if (!file) {
                errorAlert('Pilih berkas terlebih dahulu.');
                return;
            }
            if (file.size > 10 * 1024 * 1024) {
                errorAlert('Ukuran file maksimal 10 MB.');
                return;
            }
            btnUpload.disabled = true;
            try {
                const j = await uploadApi(API + '/' + encodeURIComponent(id) + '/upload',
                    new FormData(formUpload));
                modalUpload.hide();
                toast('success', j.message || 'Berkas berhasil diunggah.');
                await load();
            } catch (e) {
                errorAlert(e.message);
            } finally {
                btnUpload.disabled = false;
            }
        });
        tbody.addEventListener('click', async e => {
            const b = e.target.closest('button[data-id]');
            if (!b) return;
            const id = b.dataset.id;
            if (b.classList.contains('btnEdit')) {
                edit(id);
                return;
            }
            if (b.classList.contains('btnUpload')) {
                openUpload(id);
                return;
            }
            if (b.classList.contains('btnHapusFile')) {
                const c = await Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Berkas?',
                    text: 'Berkas informasi akan dihapus.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus File',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#f06548'
                });
                if (!c.isConfirmed) return;
                try {
                    const j = await api(API + '/' + encodeURIComponent(id) + '/file', 'DELETE');
                    toast('success', j.message || 'Berkas berhasil dihapus.');
                    await load();
                } catch (x) {
                    errorAlert(x.message);
                }
                return;
            }
            if (b.classList.contains('btnHapus')) {
                const c = await Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Informasi?',
                    text: 'Data informasi beserta berkasnya akan dihapus.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#f06548'
                });
                if (!c.isConfirmed) return;
                try {
                    const j = await api(API + '/' + encodeURIComponent(id), 'DELETE');
                    toast('success', j.message || 'Informasi berhasil dihapus.');
                    await load();
                } catch (x) {
                    errorAlert(x.message);
                }
            }
        });
        document.getElementById('btnTambahInformasi').addEventListener('click', add);
        document.getElementById('btnRefresh').addEventListener('click', load);
        document.getElementById('modalPreviewFile').addEventListener('hidden.bs.modal', () => document
            .getElementById('previewFrame').src = 'about:blank');
        load();
    });
    </script>
</body>

</html>