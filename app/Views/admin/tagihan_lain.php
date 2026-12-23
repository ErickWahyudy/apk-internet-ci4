<?= $this->include('/partials/main') ?>

<head>
    <?php echo view('/partials/title-meta', ['title' => 'Tagihan Lain']); ?>
    <?= $this->include('/partials/head-css') ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
    #tagihan_table {
        width: 100% !important
    }

    #tagihan_table th {
        white-space: nowrap
    }

    .tagihan-nama {
        font-weight: 500
    }

    .tagihan-id {
        font-size: 12px;
        color: #878a99
    }

    .tagihan-keterangan {
        min-width: 160px;
        max-width: 300px;
        white-space: normal;
        overflow-wrap: anywhere
    }

    .tagihan-status {
        min-width: 75px;
        display: inline-block;
        text-align: center
    }

    .tagihan-action {
        display: flex;
        justify-content: center;
        gap: 5px;
        white-space: nowrap
    }

    .tagihan-action .btn {
        padding: 4px 8px
    }

    .tagihan-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap
    }

    .tagihan-toolbar-left {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap
    }

    .tagihan-toolbar-right {
        display: flex;
        align-items: center;
        gap: 8px
    }

    .tagihan-toolbar .btn {
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 0 12px;
        font-size: 13px;
        font-weight: 500;
        border-radius: 4px
    }

    .tagihan-toolbar .btn i {
        font-size: 16px
    }

    .tagihan-filter {
        height: 34px;
        min-width: 115px;
        font-size: 13px
    }

    .tagihan-add-btn {
        background: #0ab39c;
        border-color: #0ab39c;
        color: #fff
    }

    .tagihan-add-btn:hover {
        background: #099885;
        border-color: #099885;
        color: #fff
    }

    .tagihan-refresh-btn {
        background: #fff;
        border: 1px solid #ced4da;
        color: #405189
    }

    .tagihan-refresh-btn:hover {
        background: #405189;
        border-color: #405189;
        color: #fff
    }

    #loading-spinner {
        display: none;
        text-align: center;
        padding: 35px
    }

    @media(max-width:767px) {
        .tagihan-toolbar {
            align-items: stretch
        }

        .tagihan-toolbar-left,
        .tagihan-toolbar-right {
            width: 100%
        }

        .tagihan-toolbar-right .btn {
            flex: 1
        }

        .tagihan-filter {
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
                    <?php echo view('/partials/page-title', ['pagetitle' => 'Administrator', 'title' => 'Tagihan Lain']); ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Data Tagihan Lain</h4>
                                </div>
                                <div class="card-body">
                                    <div class="tagihan-toolbar mb-4">
                                        <div class="tagihan-toolbar-left">
                                            <select class="form-select tagihan-filter" id="filterTahun">
                                                <?php
                                            $tahunSekarang = (int) date('Y');
                                            $tahunTerpilih = (int) ($tahun ?? $tahunSekarang);
                                            for ($t = $tahunSekarang; $t >= $tahunSekarang - 10; $t--):
                                            ?>
                                                <option value="<?= $t ?>"
                                                    <?= $t === $tahunTerpilih ? 'selected' : '' ?>>
                                                    <?= $t ?>
                                                </option>
                                                <?php endfor; ?>
                                            </select>
                                            <button type="button" class="btn btn-primary" id="btnCari">
                                                <i class="mdi mdi-magnify"></i> Tampilkan
                                            </button>
                                        </div>
                                        <div class="tagihan-toolbar-right">
                                            <button type="button" class="btn tagihan-add-btn" id="btnTambah">
                                                <i class="mdi mdi-plus-circle-outline"></i> Tambah Tagihan
                                            </button>
                                            <button type="button" class="btn tagihan-refresh-btn" id="btnReload">
                                                <i class="mdi mdi-refresh"></i> Refresh
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <span class="text-muted">Tahun Anggaran:</span>
                                        <span class="fw-semibold" id="labelTahun"><?= $tahunTerpilih ?></span>
                                    </div>
                                    <div id="loading-spinner">
                                        <div class="spinner-border text-primary" role="status"></div>
                                        <div class="mt-2">Memuat data tagihan...</div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="tagihan_table"
                                            class="table table-bordered table-striped table-hover align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Pelanggan</th>
                                                    <th>Total Biaya</th>
                                                    <th>Status</th>
                                                    <th>Tanggal Bayar</th>
                                                    <th>Keterangan</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tagihan_tbody"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal Tambah -->
                    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <form id="formAddTagihan">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="mdi mdi-receipt me-1"></i> Tambah Tagihan Lain
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Pelanggan <span
                                                        class="text-danger">*</span></label>
                                                <select name="id_pelanggan" id="add_id_pelanggan" class="form-select"
                                                    required>
                                                    <option value="">Pilih Pelanggan</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Total Biaya (Rp) <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" name="tagihan" class="form-control" min="0"
                                                    step="1" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Status <span
                                                        class="text-danger">*</span></label>
                                                <select name="status" class="form-select" required>
                                                    <option value="BL">Belum Lunas</option>
                                                    <option value="LS">Lunas</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Tanggal Bayar <span
                                                        class="text-danger">*</span></label>
                                                <input type="date" name="tgl_bayar" class="form-control"
                                                    value="<?= date('Y-m-d') ?>" required>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Keterangan <span
                                                        class="text-danger">*</span></label>
                                                <textarea name="keterangan" class="form-control" rows="3"
                                                    maxlength="255" required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary" id="btnSaveTagihan">
                                            <i class="mdi mdi-content-save me-1"></i> Simpan
                                        </button>
                                        <button type="button" class="btn btn-light"
                                            data-bs-dismiss="modal">Batal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- Modal Edit -->
                    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <form id="formEditTagihan">
                                <input type="hidden" name="id_tagihan_lain" id="edit_id_tagihan_lain">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><i class="mdi mdi-pencil me-1"></i> Edit Tagihan Lain
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">ID Tagihan</label>
                                                <input type="text" id="edit_display_id" class="form-control" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Pelanggan</label>
                                                <input type="text" id="edit_display_pelanggan" class="form-control"
                                                    readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Total Biaya (Rp) *</label>
                                                <input type="number" name="tagihan" id="edit_tagihan"
                                                    class="form-control" min="0" step="1" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Status *</label>
                                                <select name="status" id="edit_status" class="form-select" required>
                                                    <option value="BL">Belum Lunas</option>
                                                    <option value="LS">Lunas</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Tanggal Bayar *</label>
                                                <input type="date" name="tgl_bayar" id="edit_tgl_bayar"
                                                    class="form-control" required>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Keterangan *</label>
                                                <textarea name="keterangan" id="edit_keterangan" class="form-control"
                                                    rows="3" maxlength="255" required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-warning" id="btnUpdateTagihan">
                                            <i class="mdi mdi-content-save me-1"></i> Update
                                        </button>
                                        <button type="button" class="btn btn-light"
                                            data-bs-dismiss="modal">Batal</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?= $this->include('/partials/footer') ?>
        </div>
    </div>
    <?= $this->include('/partials/customizer') ?>
    <?= $this->include('/partials/vendor-scripts') ?>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const API_LIST = "<?= rtrim(site_url('home/api/v1/tagihan-lain'), '/') ?>";
        const API_PELANGGAN = API_LIST + "/pelanggan-aktif";
        const URL_CETAK = "<?= rtrim(site_url('struk/cetak_struk_tagihan_lain'), '/') ?>";
        const URL_HALAMAN = "<?= rtrim(site_url('internet/admin/tagihan-lain'), '/') ?>";
        let dt = null;
        let tagihanData = [];
        let pelangganData = [];
        const loading = document.getElementById("loading-spinner");
        const showLoading = value => loading.style.display = value ? "block" : "none";
        const esc = value => String(value ?? "").replace(/[&<>"']/g, c => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        } [c]));
        const rupiah = value => "Rp " + Number(value || 0).toLocaleString("id-ID");
        const toast = (icon, title) => Swal.fire({
            toast: true,
            position: "top-end",
            icon,
            title,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
        async function api(url, method = "GET", data = null) {
            const opt = {
                method,
                headers: {
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                }
            };
            if (data !== null) {
                opt.headers["Content-Type"] = "application/x-www-form-urlencoded;charset=UTF-8";
                opt.body = new URLSearchParams(data);
            }
            const res = await fetch(url, opt);
            const json = await res.json().catch(() => null);
            if (!res.ok || !json) throw new Error(json?.message || "HTTP " + res.status +
                " - Respons server tidak valid.");
            if (json.status === "error" || json.status === false) throw new Error(json.message ||
                "Permintaan gagal.");
            return json;
        }

        function rows(json) {
            // API Tagihan Lain mengembalikan data dalam bentuk data.tagihan.
            // Endpoint pelanggan dapat mengembalikan data.pelanggan atau data.rows.
            if (Array.isArray(json?.data)) return json.data;
            if (Array.isArray(json?.data?.tagihan)) return json.data.tagihan;
            if (Array.isArray(json?.data?.pelanggan)) return json.data.pelanggan;
            if (Array.isArray(json?.data?.rows)) return json.data.rows;
            if (Array.isArray(json?.data?.data)) return json.data.data;
            if (Array.isArray(json?.tagihan)) return json.tagihan;
            if (Array.isArray(json?.pelanggan)) return json.pelanggan;
            if (Array.isArray(json?.rows)) return json.rows;
            return [];
        }

        function tanggal(value) {
            if (!value) return "-";
            const p = String(value).substring(0, 10).split("-");
            return p.length === 3 ? p[2] + "-" + p[1] + "-" + p[0] : esc(value);
        }
        async function loadPelanggan() {
            const json = await api(API_PELANGGAN);
            pelangganData = rows(json);
            const select = document.getElementById("add_id_pelanggan");
            select.innerHTML = '<option value="">Pilih Pelanggan</option>';
            pelangganData.forEach(p => {
                select.add(new Option((p.nama || p.id_pelanggan) + " (" + p.id_pelanggan + ")", p
                    .id_pelanggan));
            });
        }

        function renderTable(data) {
            tagihanData = data;
            if (dt) {
                dt.destroy();
                dt = null;
            }
            document.getElementById("tagihan_tbody").innerHTML = data.map((p, i) => {
                const id = String(p.id_tagihan_lain || "");
                const lunas = p.status === "LS";
                return `<tr>
                <td>${i+1}</td>
                <td><div class="tagihan-nama">${esc(p.nama || p.nama_pelanggan || "-")}</div><div class="tagihan-id">${esc(p.id_pelanggan || "")}</div></td>
                <td class="text-end">${esc(rupiah(p.tagihan))}</td>
                <td class="text-center"><span class="badge ${lunas?"bg-success":"bg-danger"} tagihan-status">${lunas?"Lunas":"Belum Lunas"}</span></td>
                <td class="text-center">${tanggal(p.tgl_bayar)}</td>
                <td><div class="tagihan-keterangan">${esc(p.keterangan || "-")}</div></td>
                <td><div class="tagihan-action">
                    <button type="button" class="btn btn-warning btn-sm" onclick="editTagihan('${esc(id)}')" title="Edit"><i class="mdi mdi-pencil"></i></button>
                    <a class="btn btn-info btn-sm" href="${URL_CETAK}/${encodeURIComponent(id)}" target="_blank" title="Cetak"><i class="mdi mdi-printer"></i></a>
                    <button type="button" class="btn btn-success btn-sm" onclick="whatsappTagihan('${esc(id)}')" title="WhatsApp"><i class="mdi mdi-whatsapp"></i></button>
                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusTagihan('${esc(id)}')" title="Hapus"><i class="mdi mdi-trash-can"></i></button>
                </div></td>
            </tr>`;
            }).join("");
            dt = $("#tagihan_table").DataTable({
                pageLength: 25,
                lengthMenu: [
                    [25, 50, 100, 500, 1000],
                    [25, 50, 100, 500, 1000]
                ],
                responsive: true,
                autoWidth: false,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    zeroRecords: "Data tidak ditemukan",
                    emptyTable: "Belum ada data tagihan",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "›",
                        previous: "‹"
                    }
                }
            });
        }
        async function loadData() {
            showLoading(true);
            const btn = document.getElementById("btnReload");
            btn.disabled = true;
            btn.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Memuat';
            try {
                const tahun = document.getElementById("filterTahun").value;
                document.getElementById("labelTahun").textContent = tahun;
                const json = await api(API_LIST + "?tahun=" + encodeURIComponent(tahun));
                renderTable(rows(json));
            } catch (error) {
                Swal.fire("Gagal Memuat Data", error.message, "error");
            } finally {
                showLoading(false);
                btn.disabled = false;
                btn.innerHTML = '<i class="mdi mdi-refresh"></i> Refresh';
            }
        }
        document.getElementById("btnTambah").addEventListener("click", async function() {
            try {
                await loadPelanggan();
                document.getElementById("formAddTagihan").reset();
                document.querySelector('#formAddTagihan [name="tgl_bayar"]').value =
                    "<?= date('Y-m-d') ?>";
                bootstrap.Modal.getOrCreateInstance(document.getElementById("addModal")).show();
            } catch (error) {
                Swal.fire("Gagal Memuat Pelanggan", error.message, "error");
            }
        });
        window.editTagihan = function(id) {
            const p = tagihanData.find(x => String(x.id_tagihan_lain) === String(id));
            if (!p) return Swal.fire("Data Tidak Ditemukan", "Silakan refresh tabel.", "error");
            document.getElementById("edit_id_tagihan_lain").value = p.id_tagihan_lain;
            document.getElementById("edit_display_id").value = p.id_tagihan_lain;
            document.getElementById("edit_display_pelanggan").value = (p.nama || p.nama_pelanggan || "") +
                " (" + (p.id_pelanggan || "") + ")";
            document.getElementById("edit_tagihan").value = p.tagihan;
            document.getElementById("edit_status").value = p.status;
            document.getElementById("edit_tgl_bayar").value = String(p.tgl_bayar || "").substring(0, 10);
            document.getElementById("edit_keterangan").value = p.keterangan || "";
            bootstrap.Modal.getOrCreateInstance(document.getElementById("editModal")).show();
        };
        document.getElementById("formAddTagihan").addEventListener("submit", async function(e) {
            e.preventDefault();
            const btn = document.getElementById("btnSaveTagihan");
            btn.disabled = true;
            try {
                const json = await api(API_LIST, "POST", Object.fromEntries(new FormData(this)));
                bootstrap.Modal.getInstance(document.getElementById("addModal"))?.hide();
                await loadData();
                toast("success", json.message || "Tagihan berhasil ditambahkan.");
            } catch (error) {
                Swal.fire("Gagal Menyimpan", error.message, "error");
            } finally {
                btn.disabled = false;
            }
        });
        document.getElementById("formEditTagihan").addEventListener("submit", async function(e) {
            e.preventDefault();
            const id = document.getElementById("edit_id_tagihan_lain").value;
            const btn = document.getElementById("btnUpdateTagihan");
            btn.disabled = true;
            try {
                const data = Object.fromEntries(new FormData(this));
                delete data.id_tagihan_lain;
                const json = await api(API_LIST + "/" + encodeURIComponent(id), "PUT", data);
                bootstrap.Modal.getInstance(document.getElementById("editModal"))?.hide();
                await loadData();
                toast("success", json.message || "Tagihan berhasil diperbarui.");
            } catch (error) {
                Swal.fire("Gagal Update", error.message, "error");
            } finally {
                btn.disabled = false;
            }
        });
        window.hapusTagihan = async function(id) {
            const result = await Swal.fire({
                title: "Hapus Tagihan?",
                text: "Data akan dihapus permanen.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Hapus",
                cancelButtonText: "Batal",
                confirmButtonColor: "#f06548"
            });
            if (!result.isConfirmed) return;
            try {
                const json = await api(API_LIST + "/" + encodeURIComponent(id), "DELETE");
                await loadData();
                toast("success", json.message || "Tagihan berhasil dihapus.");
            } catch (error) {
                Swal.fire("Gagal Menghapus", error.message, "error");
            }
        };
        window.whatsappTagihan = function(id) {
            const p = tagihanData.find(x => String(x.id_tagihan_lain) === String(id));
            if (!p) return Swal.fire("Data Tidak Ditemukan", "", "error");
            let nomor = String(p.no_hp || p.no_wa || "").replace(/\D/g, "");
            if (!nomor) return Swal.fire("Nomor WhatsApp Tidak Ada", "Nomor HP pelanggan tidak tersedia.",
                "warning");
            if (nomor.startsWith("0")) nomor = "62" + nomor.substring(1);
            const pesan = "Yth. " + (p.nama || p.nama_pelanggan || "Pelanggan") +
                "\n\nTagihan Lain\nTotal: " + rupiah(p.tagihan) + "\nStatus: " + (p.status === "LS" ?
                    "Lunas" : "Belum Lunas") + "\nTanggal: " + (p.tgl_bayar || "-") + "\nKeterangan: " + (p
                    .keterangan || "-");
            window.open("https://wa.me/" + nomor + "?text=" + encodeURIComponent(pesan), "_blank");
        };
        document.getElementById("btnCari").addEventListener("click", function() {
            window.location.href = URL_HALAMAN + "?tahun=" + encodeURIComponent(document.getElementById(
                "filterTahun").value);
        });
        document.getElementById("btnReload").addEventListener("click", loadData);
        loadData();
    });
    </script>
</body>

</html>