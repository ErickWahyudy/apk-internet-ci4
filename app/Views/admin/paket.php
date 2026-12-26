<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => 'Master Paket Internet']); ?>
    <?= $this->include('partials/head-css') ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
    #paket_table {
        width: 100% !important
    }

    .paket-action {
        display: flex;
        justify-content: center;
        gap: 5px;
        flex-wrap: wrap
    }

    .paket-action .btn {
        padding: 4px 9px
    }

    .qris-preview {
        width: 90px;
        height: 90px;
        object-fit: contain;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 4px;
        background: #fff
    }

    .qris-preview-large {
        max-width: 250px;
        max-height: 250px;
        object-fit: contain
    }

    #loading-spinner {
        display: none;
        text-align: center;
        padding: 30px
    }

    .modal-content {
        border-radius: 10px
    }

    .dataTables_length select {
        min-width: 70px
    }

    @media(max-width:576px) {
        .paket-action {
            flex-wrap: wrap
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
                    <?php echo view('partials/page-title', ['pagetitle' => 'Administrator', 'title' => 'Master Paket Internet']); ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Master Paket Internet</h4>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#addModal">
                                            <i class="mdi mdi-plus me-1"></i> Tambah Paket
                                        </button>
                                        <button type="button" class="btn btn-light btn-sm" id="btnReload">
                                            <i class="mdi mdi-refresh me-1"></i> Refresh
                                        </button>
                                    </div>
                                    <div id="loading-spinner">
                                        <div class="spinner-border text-primary" role="status"></div>
                                        <div class="mt-2">Memuat data paket...</div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="paket_table" class="table table-bordered table-striped align-middle">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>ID Paket</th>
                                                    <th>Nama Paket</th>
                                                    <th>Tarif</th>
                                                    <th>PPN (Rp)</th>
                                                    <th>QRIS</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="paket_tbody"></tbody>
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
    <?= $this->include('partials/customizer') ?>

    <!-- MODAL TAMBAH PAKET -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formAddPaket" class="w-100">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addModalLabel">Tambah Paket Internet</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="add_paket" class="form-label">Nama Paket <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="paket" id="add_paket" class="form-control" required
                                maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label for="add_tarif" class="form-label">Tarif <span class="text-danger">*</span></label>
                            <input type="number" name="tarif" id="add_tarif" class="form-control" required min="0"
                                step="1">
                        </div>
                        <div class="mb-3">
                            <label for="add_ppn" class="form-label">PPN (Rp)</label>
                            <input type="number" name="ppn" id="add_ppn" class="form-control" min="0" step="0.01"
                                value="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="btnSavePaket">
                            <i class="mdi mdi-content-save me-1"></i> Simpan
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PAKET -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formEditPaket" class="w-100">
                <input type="hidden" name="id_paket" id="edit_id_paket">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Paket Internet</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_display_id" class="form-label">ID Paket</label>
                            <input type="text" id="edit_display_id" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="edit_paket" class="form-label">Nama Paket <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="paket" id="edit_paket" class="form-control" required
                                maxlength="100">
                        </div>
                        <div class="mb-3">
                            <label for="edit_tarif" class="form-label">Tarif <span class="text-danger">*</span></label>
                            <input type="number" name="tarif" id="edit_tarif" class="form-control" required min="0"
                                step="1">
                        </div>
                        <div class="mb-3">
                            <label for="edit_ppn" class="form-label">PPN (Rp)</label>
                            <input type="number" name="ppn" id="edit_ppn" class="form-control" min="0" step="0.01"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning" id="btnUpdatePaket">
                            <i class="mdi mdi-content-save me-1"></i> Update
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL UPLOAD QRIS -->
    <div class="modal fade" id="qrisModal" tabindex="-1" aria-labelledby="qrisModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formQris" class="w-100" enctype="multipart/form-data">
                <input type="hidden" name="id_paket" id="qris_id_paket">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="qrisModalLabel">Upload QRIS Paket</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="qris_nama_paket" class="form-label">ID Paket</label>
                            <input type="text" id="qris_nama_paket" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="qris_file" class="form-label">File QRIS <span
                                    class="text-danger">*</span></label>
                            <input type="file" name="foto" id="qris_file" class="form-control"
                                accept="image/jpeg,image/png,image/gif,image/webp" required>
                            <small class="text-muted">Format JPG, PNG, GIF, atau WEBP. Maksimal 10 MB.</small>
                        </div>
                        <img id="qris_preview" class="qris-preview-large mt-2" style="display:none" alt="Preview QRIS">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="btnUploadQris">
                            <i class="mdi mdi-cloud-upload me-1"></i> Upload
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?= $this->include('partials/vendor-scripts') ?>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function() {
        const API_URL = <?= json_encode(rtrim(site_url('home/api/v1/paket'), '/')) ?>;
        const QRIS_URL = <?= json_encode(rtrim(base_url('themes/qris/'), '/') . '/') ?>;
        let dataTable = null;

        const toast = (icon, title) => Swal.fire({
            toast: true,
            position: 'top-end',
            icon: icon,
            title: title,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });

        const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [char];
        });

        const formatRupiah = value => 'Rp ' + Number(value || 0).toLocaleString('id-ID');

        async function apiRequest(url, method = 'GET', payload = null) {
            const options = {
                method: method,
                headers: {
                    'Accept': 'application/json'
                }
            };

            if (payload !== null) {
                options.headers['Content-Type'] = 'application/x-www-form-urlencoded;charset=UTF-8';
                options.body = new URLSearchParams(payload);
            }

            const response = await fetch(url, options);
            const json = await response.json().catch(() => null);

            if (!response.ok || !json) {
                throw new Error(json?.message || 'Request gagal. Periksa log aplikasi.');
            }

            if (json.status !== true) {
                throw new Error(json.message || 'Permintaan gagal diproses.');
            }

            return json;
        }

        function loadTable(rows) {
            if (dataTable) {
                dataTable.destroy();
                dataTable = null;
            }

            const tbody = document.getElementById('paket_tbody');
            tbody.innerHTML = '';

            rows.forEach(function(p, index) {
                const id = String(p.id_paket ?? '');
                const qris = String(p.qris ?? '');
                const qrisHtml = qris ?
                    `<a href="${QRIS_URL}${encodeURIComponent(qris)}" target="_blank" rel="noopener"><img src="${QRIS_URL}${encodeURIComponent(qris)}" class="qris-preview" alt="QRIS" onerror="this.style.display='none'"></a>` :
                    '<span class="badge bg-secondary">Belum ada QRIS</span>';

                tbody.insertAdjacentHTML('beforeend', `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(id)}</td>
                    <td>${escapeHtml(p.paket ?? '')}</td>
                    <td>${escapeHtml(formatRupiah(p.tarif))}</td>
                    <td>${escapeHtml(p.ppn ?? 0)} Rp</td>
                    <td class="text-center">${qrisHtml}</td>
                    <td>
                        <div class="paket-action">
                            <button type="button" class="btn btn-warning btn-sm btn-edit" data-id="${escapeHtml(id)}" title="Edit"><i class="mdi mdi-pencil"></i></button>
                            <button type="button" class="btn btn-info btn-sm btn-qris" data-id="${escapeHtml(id)}" title="Upload QRIS"><i class="mdi mdi-qrcode"></i></button>
                            ${qris ? `<button type="button" class="btn btn-secondary btn-sm btn-hapus-qris" data-id="${escapeHtml(id)}" title="Hapus QRIS"><i class="mdi mdi-image-remove"></i></button>` : ''}
                            <button type="button" class="btn btn-danger btn-sm btn-hapus" data-id="${escapeHtml(id)}" title="Hapus Paket"><i class="mdi mdi-trash-can"></i></button>
                        </div>
                    </td>
                </tr>
            `);
            });

            dataTable = $('#paket_table').DataTable({
                pageLength: 25,
                lengthMenu: [
                    [25, 50, 100, 500, 1000],
                    [25, 50, 100, 500, 1000]
                ],
                searching: true,
                ordering: true,
                responsive: true,
                autoWidth: false,
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data paket',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });
        }

        async function refreshData() {
            $('#loading-spinner').show();

            try {
                const response = await apiRequest(API_URL);
                const rows = response.data;

                if (!Array.isArray(rows)) {
                    throw new Error('Respons daftar paket tidak berbentuk array.');
                }

                loadTable(rows);
            } catch (error) {
                Swal.fire('Gagal Memuat Paket', error.message, 'error');
            } finally {
                $('#loading-spinner').hide();
            }
        }

        async function editPaket(id) {
            try {
                const response = await apiRequest(API_URL + '/' + encodeURIComponent(id));

                // Controller apiDetail mengembalikan data berupa satu row langsung.
                const p = response.data;

                if (!p || typeof p !== 'object' || Array.isArray(p) || !p.id_paket) {
                    throw new Error('Respons detail paket tidak sesuai dengan Controller apiDetail.');
                }

                $('#edit_id_paket').val(p.id_paket);
                $('#edit_display_id').val(p.id_paket);
                $('#edit_paket').val(p.paket ?? '');
                $('#edit_tarif').val(p.tarif ?? 0);
                $('#edit_ppn').val(p.ppn ?? 0);

                bootstrap.Modal.getOrCreateInstance(document.getElementById('editModal')).show();
            } catch (error) {
                Swal.fire('Gagal Memuat Paket', error.message, 'error');
            }
        }

        $('#paket_tbody').on('click', '.btn-edit', function() {
            editPaket($(this).data('id'));
        });

        $('#formAddPaket').on('submit', async function(event) {
            event.preventDefault();

            const button = $('#btnSavePaket');
            button.prop('disabled', true);

            try {
                const payload = Object.fromEntries(new FormData(this));
                const response = await apiRequest(API_URL, 'POST', payload);

                bootstrap.Modal.getOrCreateInstance(document.getElementById('addModal')).hide();
                this.reset();

                await refreshData();
                toast('success', response.message || 'Paket berhasil ditambahkan.');
            } catch (error) {
                Swal.fire('Gagal Menyimpan Paket', error.message, 'error');
            } finally {
                button.prop('disabled', false);
            }
        });

        $('#formEditPaket').on('submit', async function(event) {
            event.preventDefault();

            const id = $('#edit_id_paket').val();

            if (!id) {
                Swal.fire('ID Paket Kosong', 'ID paket tidak ditemukan.', 'warning');
                return;
            }

            const button = $('#btnUpdatePaket');
            button.prop('disabled', true);

            try {
                const payload = {
                    paket: $('#edit_paket').val(),
                    tarif: $('#edit_tarif').val(),
                    ppn: $('#edit_ppn').val()
                };

                const response = await apiRequest(API_URL + '/' + encodeURIComponent(id), 'PUT',
                    payload);

                bootstrap.Modal.getOrCreateInstance(document.getElementById('editModal')).hide();
                await refreshData();

                toast('success', response.message || 'Paket berhasil diperbarui.');
            } catch (error) {
                Swal.fire('Gagal Mengubah Paket', error.message, 'error');
            } finally {
                button.prop('disabled', false);
            }
        });

        $('#paket_tbody').on('click', '.btn-qris', function() {
            const id = $(this).data('id');
            $('#qris_id_paket').val(id);
            $('#qris_nama_paket').val(id);
            $('#qris_file').val('');
            $('#qris_preview').hide().attr('src', '');

            bootstrap.Modal.getOrCreateInstance(document.getElementById('qrisModal')).show();
        });

        $('#qris_file').on('change', function() {
            const file = this.files[0];
            const preview = document.getElementById('qris_preview');

            if (!file) {
                preview.style.display = 'none';
                return;
            }

            const allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

            if (!allowed.includes(file.type)) {
                Swal.fire('Format Tidak Valid', 'Pilih file JPG, PNG, GIF, atau WEBP.', 'warning');
                this.value = '';
                preview.style.display = 'none';
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        });

        $('#formQris').on('submit', async function(event) {
            event.preventDefault();

            const id = $('#qris_id_paket').val();
            const file = $('#qris_file')[0].files[0];

            if (!file) {
                Swal.fire('File Belum Dipilih', 'Pilih gambar QRIS terlebih dahulu.', 'warning');
                return;
            }

            const button = $('#btnUploadQris');
            button.prop('disabled', true);

            try {
                const response = await fetch(API_URL + '/' + encodeURIComponent(id) + '/qris', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: new FormData(this)
                });

                const json = await response.json().catch(() => null);

                if (!response.ok || !json || json.status !== true) {
                    throw new Error(json?.message || 'Upload QRIS gagal.');
                }

                bootstrap.Modal.getOrCreateInstance(document.getElementById('qrisModal')).hide();
                this.reset();

                await refreshData();
                toast('success', json.message || 'QRIS berhasil diupload.');
            } catch (error) {
                Swal.fire('Gagal Upload QRIS', error.message, 'error');
            } finally {
                button.prop('disabled', false);
            }
        });

        $('#paket_tbody').on('click', '.btn-hapus-qris', async function() {
            const id = $(this).data('id');

            const confirm = await Swal.fire({
                title: 'Hapus QRIS?',
                text: 'QRIS paket ' + id + ' akan dihapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            });

            if (!confirm.isConfirmed) return;

            try {
                const response = await apiRequest(API_URL + '/' + encodeURIComponent(id) + '/qris',
                    'DELETE');
                await refreshData();
                toast('success', response.message || 'QRIS berhasil dihapus.');
            } catch (error) {
                Swal.fire('Gagal Menghapus QRIS', error.message, 'error');
            }
        });

        $('#paket_tbody').on('click', '.btn-hapus', async function() {
            const id = $(this).data('id');

            const confirm = await Swal.fire({
                title: 'Hapus Paket?',
                text: 'Paket ' + id + ' akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus Paket',
                cancelButtonText: 'Batal'
            });

            if (!confirm.isConfirmed) return;

            try {
                const response = await apiRequest(API_URL + '/' + encodeURIComponent(id), 'DELETE');
                await refreshData();
                toast('success', response.message || 'Paket berhasil dihapus.');
            } catch (error) {
                Swal.fire('Gagal Menghapus Paket', error.message, 'error');
            }
        });

        $('#btnReload').on('click', refreshData);

        refreshData();
    });
    </script>
</body>

</html>