<?= $this->include('/partials/main') ?>

<head>
    <?php echo view('/partials/title-meta', ['title' => 'Data Pelanggan']); ?>
    <?= $this->include('/partials/head-css') ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
    .pelanggan-action {
        display: flex;
        gap: 5px;
        justify-content: center;
        white-space: nowrap
    }

    .pelanggan-action .btn {
        padding: 4px 9px
    }

    #pelanggan_table {
        width: 100% !important
    }

    .pelanggan-detail-label {
        font-weight: 600;
        color: #495057;
        min-width: 145px
    }

    .status-badge {
        min-width: 65px;
        display: inline-block;
        text-align: center
    }

    .map-container {
        width: 100%;
        height: 350px;
        border: 1px solid #ced4da;
        border-radius: 8px;
        overflow: hidden
    }

    .map-search {
        margin-bottom: 10px
    }

    .map-coordinates {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 10px
    }

    .map-coordinates .form-control {
        background: #f8f9fa
    }

    .map-help {
        font-size: 12px;
        color: #6c757d;
        margin-top: 6px
    }

    .map-type-select {
        max-width: 180px
    }

    #loading-spinner {
        display: none;
        text-align: center;
        margin: 40px
    }

    @media(max-width:576px) {
        .pelanggan-action {
            flex-wrap: wrap
        }

        .pelanggan-detail-label {
            min-width: 110px
        }

        .map-container {
            height: 280px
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
                    <?php echo view('/partials/page-title', ['pagetitle' => 'Administrator', 'title' => 'Data Pelanggan']); ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card w-100">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Manajemen Pelanggan Internet</h4>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex flex-wrap gap-2 mb-4">
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#addModal"><i class="mdi mdi-plus me-1"></i> Tambah
                                            Pelanggan</button>
                                        <button class="btn btn-light btn-sm" id="btnReload"><i
                                                class="mdi mdi-refresh me-1"></i> Refresh</button>
                                        <a href="https://docs.google.com/spreadsheets/d/1y0-1HHY3ZVqvulj2Hgg42wN-VkUeCjygwx6EJvDQBFM"
                                            title="Tambah Data" class="btn btn-success" target="blank">
                                            <i class="glyphicon glyphicon"></i> DATA GOOGLESHEET</a>
                                    </div>
                                    <div id="loading-spinner">
                                        <div class="spinner-border text-primary" style="width:3rem;height:3rem"
                                            role="status"></div>
                                        <div class="mt-2">Memuat data pelanggan...</div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                                        <label for="filter_status_pelanggan" class="form-label mb-0">Filter
                                            Status:</label>
                                        <select id="filter_status_pelanggan" class="form-select form-select-sm"
                                            style="max-width:180px">
                                            <option value="Aktif" selected>Aktif</option>
                                            <option value="Disable">Disable</option>
                                            <option value="">Semua Status</option>
                                        </select>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="pelanggan_table"
                                            class="table table-bordered table-striped align-middle" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>ID Pelanggan</th>
                                                    <th>Nama Pelanggan</th>
                                                    <th>No. HP</th>
                                                    <th>Email</th>
                                                    <th>Paket</th>
                                                    <th>Tarif</th>
                                                    <th>Status</th>
                                                    <th>Terdaftar</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="pelanggan_tbody"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <form id="formAddPelanggan">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Tambah Pelanggan</h5><button type="button"
                                            class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3"><label class="form-label">Nama Pelanggan
                                                    *</label><input type="text" name="nama" class="form-control"
                                                    required maxlength="150"></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">No. HP *</label><input
                                                    type="text" name="no_hp" class="form-control" required
                                                    maxlength="30"></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Email</label><input
                                                    type="email" name="email" class="form-control" maxlength="150">
                                            </div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Paket Internet
                                                    *</label><select name="id_paket" id="add_id_paket"
                                                    class="form-select" required>
                                                    <option value="">Pilih Paket</option>
                                                </select></div>
                                            <div class="col-12 mb-3"><label class="form-label">Alamat *</label><textarea
                                                    name="alamat" id="add_alamat" class="form-control" rows="3"
                                                    required></textarea></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Tanggal
                                                    Terdaftar</label><input type="date" name="terdaftar_mulai"
                                                    class="form-control" value="<?= date('Y-m-d') ?>"></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Password
                                                    *</label><input type="password" name="password" class="form-control"
                                                    required minlength="6" autocomplete="new-password"></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Status</label><select
                                                    name="status_plg" class="form-select">
                                                    <option value="Aktif">Aktif</option>
                                                    <option value="Disable">Disable</option>
                                                </select></div>
                                            <div class="col-12">
                                                <hr>
                                                <h6 class="text-primary mb-3">Lokasi Pelanggan - Google Maps</h6>
                                                <input type="text" id="add_map_search" class="form-control map-search"
                                                    placeholder="Cari alamat pelanggan...">
                                                <div
                                                    class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                                    <small class="text-muted">Klik peta atau geser marker untuk
                                                        menentukan lokasi.</small><select id="add_map_type"
                                                        class="form-select form-select-sm map-type-select">
                                                        <option value="roadmap">Peta Jalan</option>
                                                        <option value="satellite">Satelit</option>
                                                        <option value="hybrid">Satelit + Label</option>
                                                        <option value="terrain">Terrain</option>
                                                    </select>
                                                </div>
                                                <div id="add_map" class="map-container"></div>
                                                <div class="map-coordinates">
                                                    <div class="flex-fill"><label
                                                            class="form-label">Latitude</label><input type="text"
                                                            name="latitude" id="add_latitude" class="form-control"
                                                            readonly></div>
                                                    <div class="flex-fill"><label
                                                            class="form-label">Longitude</label><input type="text"
                                                            name="longitude" id="add_longitude" class="form-control"
                                                            readonly></div>
                                                </div>
                                                <div class="map-help">Koordinat otomatis terisi saat memilih lokasi di
                                                    peta.</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer"><button type="submit" class="btn btn-primary"
                                            id="btnSavePelanggan"><i class="mdi mdi-content-save me-1"></i>
                                            Simpan</button><button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Batal</button></div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <form id="formEditPelanggan">
                                <input type="hidden" name="id_pelanggan" id="edit_id_pelanggan"><input type="hidden"
                                    name="id_maps" id="edit_id_maps">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Pelanggan</h5><button type="button"
                                            class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3"><label class="form-label">ID
                                                    Pelanggan</label><input type="text" id="edit_display_id"
                                                    class="form-control" readonly></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Nama Pelanggan
                                                    *</label><input type="text" name="nama" id="edit_nama"
                                                    class="form-control" required maxlength="150"></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">No. HP *</label><input
                                                    type="text" name="no_hp" id="edit_no_hp" class="form-control"
                                                    required maxlength="30"></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Email</label><input
                                                    type="email" name="email" id="edit_email" class="form-control"
                                                    maxlength="150"></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Paket Internet
                                                    *</label><select name="id_paket" id="edit_id_paket"
                                                    class="form-select" required>
                                                    <option value="">Pilih Paket</option>
                                                </select></div>
                                            <div class="col-12 mb-3"><label class="form-label">Alamat *</label><textarea
                                                    name="alamat" id="edit_alamat" class="form-control" rows="3"
                                                    required></textarea></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Tanggal
                                                    Terdaftar</label><input type="date" name="terdaftar_mulai"
                                                    id="edit_terdaftar_mulai" class="form-control"></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Password
                                                    Baru</label><input type="password" name="password"
                                                    id="edit_password" class="form-control" minlength="6"
                                                    autocomplete="new-password"><small class="text-muted">Kosongkan jika
                                                    password tidak diubah.</small></div>
                                            <div class="col-md-6 mb-3"><label class="form-label">Status</label><select
                                                    name="status_plg" id="edit_status_plg" class="form-select">
                                                    <option value="Aktif">Aktif</option>
                                                    <option value="Disable">Disable</option>
                                                </select></div>
                                            <div class="col-12">
                                                <hr>
                                                <h6 class="text-primary mb-3">Lokasi Pelanggan - Google Maps</h6>
                                                <input type="text" id="edit_map_search" class="form-control map-search"
                                                    placeholder="Cari alamat pelanggan...">
                                                <div
                                                    class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                                    <small class="text-muted">Klik peta atau geser marker untuk mengubah
                                                        lokasi.</small><select id="edit_map_type"
                                                        class="form-select form-select-sm map-type-select">
                                                        <option value="roadmap">Peta Jalan</option>
                                                        <option value="satellite">Satelit</option>
                                                        <option value="hybrid">Satelit + Label</option>
                                                        <option value="terrain">Terrain</option>
                                                    </select>
                                                </div>
                                                <div id="edit_map" class="map-container"></div>
                                                <div class="map-coordinates">
                                                    <div class="flex-fill"><label
                                                            class="form-label">Latitude</label><input type="text"
                                                            name="latitude" id="edit_latitude" class="form-control"
                                                            readonly></div>
                                                    <div class="flex-fill"><label
                                                            class="form-label">Longitude</label><input type="text"
                                                            name="longitude" id="edit_longitude" class="form-control"
                                                            readonly></div>
                                                </div>
                                                <div class="map-help">Koordinat otomatis terisi saat memilih lokasi di
                                                    peta.</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer"><button type="submit" class="btn btn-warning"
                                            id="btnUpdatePelanggan"><i class="mdi mdi-content-save me-1"></i>
                                            Update</button><button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Batal</button></div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detail Pelanggan</h5><button type="button" class="btn-close"
                                        data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div id="detailLoading" class="text-center py-4">
                                        <div class="spinner-border text-primary"></div>
                                        <div class="mt-2">Memuat detail...</div>
                                    </div>
                                    <div id="detailContent" style="display:none">
                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle">
                                                <tbody>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">ID Pelanggan</td>
                                                        <td id="detail_id"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">Nama</td>
                                                        <td id="detail_nama"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">Alamat</td>
                                                        <td id="detail_alamat"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">No. HP</td>
                                                        <td id="detail_no_hp"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">Email</td>
                                                        <td id="detail_email"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">Paket</td>
                                                        <td id="detail_paket"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">Tarif</td>
                                                        <td id="detail_tarif"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">Status</td>
                                                        <td id="detail_status"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">Terdaftar</td>
                                                        <td id="detail_tanggal"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">Catatan</td>
                                                        <td>
                                                            <div id="detail_catatan_view" class="mb-2"></div><textarea
                                                                id="detail_catatan_editor" class="form-control" rows="5"
                                                                style="display:none"></textarea>
                                                            <div class="d-flex gap-2 mt-2"><button type="button"
                                                                    class="btn btn-warning btn-sm"
                                                                    id="btnEditCatatan"><i
                                                                        class="mdi mdi-pencil me-1"></i>Edit
                                                                    Catatan</button><button type="button"
                                                                    class="btn btn-primary btn-sm" id="btnSimpanCatatan"
                                                                    style="display:none"><i
                                                                        class="mdi mdi-content-save me-1"></i>Simpan
                                                                    Catatan</button><button type="button"
                                                                    class="btn btn-secondary btn-sm"
                                                                    id="btnBatalCatatan"
                                                                    style="display:none">Batal</button></div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">Latitude</td>
                                                        <td id="detail_latitude"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="pelanggan-detail-label">Longitude</td>
                                                        <td id="detail_longitude"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <hr>
                                        <h6 class="text-primary mb-3">Lokasi Pelanggan</h6>
                                        <div id="detail_map" class="map-container"></div>
                                    </div>
                                </div>
                                <div class="modal-footer"><button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Tutup</button></div>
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
    <script src="/assets/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dompurify@3.2.6/dist/purify.min.js"></script>
    <script>
    let addMap = null,
        editMap = null,
        detailMap = null,
        addMarker = null,
        editMarker = null,
        detailMarker = null,
        googleMapsReady = false;

    function initGoogleMaps() {
        googleMapsReady = true;
        if (document.getElementById("addModal").classList.contains("show")) initCustomerMap("add");
        if (document.getElementById("editModal").classList.contains("show")) initCustomerMap("edit");
        if (document.getElementById("detailModal").classList.contains("show")) refreshDetailMap();
    }

    function initCustomerMap(type) {
        const el = document.getElementById(type + "_map");
        if (!el || !googleMapsReady || !window.google || !google.maps.Map) return;
        let map = type === "add" ? addMap : editMap,
            marker = type === "add" ? addMarker : editMarker;
        const lat = parseFloat(document.getElementById(type + "_latitude").value),
            lng = parseFloat(document.getElementById(type + "_longitude").value),
            center = Number.isFinite(lat) && Number.isFinite(lng) ? {
                lat,
                lng
            } : {
                lat: -7.865064,
                lng: 111.495392
            };
        if (!map) {
            map = new google.maps.Map(el, {
                center,
                zoom: 15,
                mapTypeId: "roadmap",
                streetViewControl: true,
                fullscreenControl: true,
                mapTypeControl: false,
                zoomControl: true
            });
            marker = new google.maps.Marker({
                position: center,
                map,
                draggable: true,
                title: "Lokasi Pelanggan"
            });
            map.addListener("click", e => {
                marker.setPosition(e.latLng);
                updateCoordinates(type, e.latLng);
            });
            marker.addListener("dragend", e => updateCoordinates(type, e.latLng));
            const select = document.getElementById(type + "_map_type");
            select.addEventListener("change", () => map.setMapTypeId(select.value));
            const autocomplete = new google.maps.places.Autocomplete(document.getElementById(type + "_map_search"), {
                fields: ["geometry", "formatted_address", "name"],
                componentRestrictions: {
                    country: "id"
                }
            });
            autocomplete.bindTo("bounds", map);
            autocomplete.addListener("place_changed", () => {
                const place = autocomplete.getPlace();
                if (!place.geometry?.location) {
                    Swal.fire("Lokasi Tidak Ditemukan", "Pilih alamat dari daftar Google Maps.", "warning");
                    return;
                }
                map.setCenter(place.geometry.location);
                map.setZoom(17);
                marker.setPosition(place.geometry.location);
                updateCoordinates(type, place.geometry.location);
                if (place.formatted_address) document.getElementById(type + "_alamat").value = place
                    .formatted_address;
            });
            if (type === "add") {
                addMap = map;
                addMarker = marker;
            } else {
                editMap = map;
                editMarker = marker;
            }
        }
        refreshCustomerMap(type);
    }

    function updateCoordinates(type, loc) {
        document.getElementById(type + "_latitude").value = loc.lat().toFixed(8);
        document.getElementById(type + "_longitude").value = loc.lng().toFixed(8);
    }

    function refreshCustomerMap(type) {
        const map = type === "add" ? addMap : editMap,
            marker = type === "add" ? addMarker : editMarker;
        if (!map || !marker || !window.google) return;
        const lat = parseFloat(document.getElementById(type + "_latitude").value),
            lng = parseFloat(document.getElementById(type + "_longitude").value);
        if (Number.isFinite(lat) && Number.isFinite(lng)) {
            const pos = {
                lat,
                lng
            };
            map.setCenter(pos);
            marker.setPosition(pos);
            map.setZoom(17);
        }
        google.maps.event.trigger(map, "resize");
    }

    function refreshDetailMap() {
        if (!window.google || !google.maps.Map) return;
        const lat = parseFloat(document.getElementById("detail_latitude").textContent),
            lng = parseFloat(document.getElementById("detail_longitude").textContent);
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
        const pos = {
            lat,
            lng
        };
        if (!detailMap) {
            detailMap = new google.maps.Map(document.getElementById("detail_map"), {
                center: pos,
                zoom: 17,
                mapTypeId: "roadmap",
                mapTypeControl: true,
                fullscreenControl: true
            });
            detailMarker = new google.maps.Marker({
                position: pos,
                map: detailMap
            });
        } else {
            detailMap.setCenter(pos);
            detailMarker.setPosition(pos);
        }
        google.maps.event.trigger(detailMap, "resize");
        detailMap.setCenter(pos);
    }
    document.addEventListener("DOMContentLoaded", function() {
        const API_LIST = "<?= rtrim(base_url('home/api/v1/pelanggan'), '/') ?>";
        const loading = document.getElementById("loading-spinner"),
            addModal = document.getElementById("addModal"),
            editModal = document.getElementById("editModal"),
            detailModal = document.getElementById("detailModal");
        let dt = null,
            paketData = [],
            detailCatatanEditor = null,
            detailPelangganId = null,
            detailCatatanOriginal = "";
        async function initDetailCatatanEditor() {
            if (!window.ClassicEditor) throw new Error("CKEditor belum berhasil dimuat.");
            if (!detailCatatanEditor) detailCatatanEditor = await ClassicEditor.create(document
                .getElementById("detail_catatan_editor"));
        }

        function setModeCatatan(editMode) {
            document.getElementById("detail_catatan_view").style.display = editMode ? "none" : "block";
            document.getElementById("detail_catatan_editor").style.display = editMode ? "block" : "none";
            document.getElementById("btnEditCatatan").style.display = editMode ? "none" : "inline-block";
            document.getElementById("btnSimpanCatatan").style.display = editMode ? "inline-block" : "none";
            document.getElementById("btnBatalCatatan").style.display = editMode ? "inline-block" : "none";
        }
        const showLoading = v => loading.style.display = v ? "block" : "none";
        const safeText = (v, f = "-") => v === null || v === undefined || v === "" ? f : String(v);
        const escapeHtml = v => String(v ?? "").replace(/[&<>"']/g, c => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        } [c]));
        const formatRupiah = v => "Rp " + Number(v || 0).toLocaleString("id-ID");
        const formatTanggal = v => {
            if (!v) return "-";
            const d = new Date(v);
            return isNaN(d.getTime()) ? v : d.toLocaleDateString("id-ID", {
                day: "2-digit",
                month: "short",
                year: "numeric"
            });
        };
        const toast = (icon, title) => Swal.fire({
            toast: true,
            position: "top-end",
            icon,
            title,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
        async function request(url, method = "GET", data = null) {
            const options = {
                method,
                headers: {
                    "Accept": "application/json"
                }
            };
            if (data !== null) {
                options.headers["Content-Type"] = "application/x-www-form-urlencoded;charset=UTF-8";
                options.body = new URLSearchParams(data);
            }
            const res = await fetch(url, options);
            const json = await res.json().catch(() => null);
            if (!res.ok || !json) throw new Error(json?.message || "Request gagal. Periksa log CI4.");
            return json;
        }

        function normalizeArray(v) {
            if (!v) return [];
            return Array.isArray(v) ? v : [v];
        }

        function renderPaketOptions(selected = "") {
            let html = '<option value="">Pilih Paket</option>';
            paketData.forEach(p => html +=
                `<option value="${escapeHtml(p.id_paket)}">${escapeHtml(p.paket)} - ${escapeHtml(formatRupiah(p.tarif))}</option>`
            );
            document.getElementById("add_id_paket").innerHTML = html;
            document.getElementById("edit_id_paket").innerHTML = html;
            document.getElementById("edit_id_paket").value = String(selected);
        }

        function renderTable(rows) {
            const html = rows.map((p, i) => {
                const id = safeText(p.id_pelanggan),
                    status = safeText(p.status_plg, "Disable"),
                    active = status.toLowerCase() === "aktif";
                return `<tr><td>${i+1}</td><td>${escapeHtml(id)}</td><td>${escapeHtml(safeText(p.nama))}</td><td>${escapeHtml(safeText(p.no_hp))}</td><td>${escapeHtml(safeText(p.email))}</td><td>${escapeHtml(safeText(p.paket))}</td><td>${escapeHtml(formatRupiah(p.tarif))}</td><td><span class="badge ${active?"bg-success":"bg-danger"} status-badge">${escapeHtml(status)}</span></td><td>${escapeHtml(formatTanggal(p.terdaftar_mulai))}</td><td><div class="pelanggan-action"><button class="btn btn-info btn-sm" onclick="detailPelanggan('${escapeHtml(id)}')" title="Detail"><i class="mdi mdi-eye"></i></button><button class="btn btn-warning btn-sm" onclick="editPelanggan('${escapeHtml(id)}')" title="Edit"><i class="mdi mdi-pencil"></i></button><button class="btn ${active?"btn-secondary":"btn-success"} btn-sm" onclick="ubahStatusPelanggan('${escapeHtml(id)}','${escapeHtml(status)}')" title="Ubah Status"><i class="mdi mdi-power"></i></button><button class="btn btn-danger btn-sm" onclick="hapusPelanggan('${escapeHtml(id)}')" title="Hapus"><i class="mdi mdi-trash-can"></i></button></div></td></tr>`;
            }).join("");
            if (dt) {
                dt.destroy();
                dt = null;
            }
            document.getElementById("pelanggan_tbody").innerHTML = html;
            dt = $("#pelanggan_table").DataTable({
                pageLength: 25,
                lengthMenu: [
                    [25, 50, 100, 500, 1000],
                    [25, 50, 100, 500, 1000]
                ],
                searching: true,
                ordering: true,
                info: true,
                responsive: true,
                autoWidth: false,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data",
                    zeroRecords: "Data tidak ditemukan",
                    emptyTable: "Belum ada data pelanggan",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "›",
                        previous: "‹"
                    }
                }
            });
            const filterStatus = document.getElementById("filter_status_pelanggan");
            if (filterStatus) {
                dt.column(7).search(filterStatus.value ? "^" + filterStatus.value + "$" : "", true, false)
                    .draw();
            }
        }
        async function loadTableData() {
            showLoading(true);
            try {
                const response = await request(API_LIST);
                if (response.status === false || response.status === "error") throw new Error(response
                    .message || "Gagal memuat data.");
                const data = response.data || {};
                const rows = normalizeArray(data.pelanggan ?? data.rows ?? data);
                rows.sort((a, b) => {
                    const statusA = String(a.status_plg ?? "Disable").trim().toLowerCase();
                    const statusB = String(b.status_plg ?? "Disable").trim().toLowerCase();
                    const aktifA = statusA === "aktif" ? 0 : 1;
                    const aktifB = statusB === "aktif" ? 0 : 1;
                    return aktifA - aktifB;
                });
                paketData = normalizeArray(data.paket);
                renderPaketOptions();
                renderTable(rows);
            } catch (e) {
                Swal.fire("Gagal Memuat Data", e.message || "Gagal memuat pelanggan.", "error");
            } finally {
                showLoading(false);
            }
        }

        function setVal(id, value) {
            const el = document.getElementById(id);
            if (el) el.value = value ?? "";
        }

        function dateValue(v) {
            return v ? String(v).substring(0, 10) : "";
        }
        window.detailPelanggan = async id => {
            document.getElementById("detailLoading").style.display = "block";
            document.getElementById("detailContent").style.display = "none";
            bootstrap.Modal.getOrCreateInstance(detailModal).show();
            try {
                const r = await request(API_LIST + "/" + encodeURIComponent(id));
                if (r.status === false) throw new Error(r.message || "Detail tidak ditemukan.");
                const p = r.data?.pelanggan ?? r.data;
                ["id", "nama", "alamat", "no_hp", "email", "paket", "tarif", "status", "tanggal",
                    "latitude", "longitude"
                ].forEach(k => document.getElementById("detail_" + k).textContent = "-");
                document.getElementById("detail_id").textContent = safeText(p.id_pelanggan);
                document.getElementById("detail_nama").textContent = safeText(p.nama);
                document.getElementById("detail_alamat").textContent = safeText(p.alamat);
                document.getElementById("detail_no_hp").textContent = safeText(p.no_hp);
                document.getElementById("detail_email").textContent = safeText(p.email);
                document.getElementById("detail_paket").textContent = safeText(p.paket);
                document.getElementById("detail_tarif").textContent = formatRupiah(p.tarif);
                document.getElementById("detail_status").textContent = safeText(p.status_plg);
                document.getElementById("detail_tanggal").textContent = formatTanggal(p
                    .terdaftar_mulai);
                detailPelangganId = p.id_pelanggan;
                detailCatatanOriginal = p.catatan || "";
                document.getElementById("detail_catatan_view").innerHTML = window.DOMPurify ? DOMPurify
                    .sanitize(detailCatatanOriginal) : escapeHtml(detailCatatanOriginal).replace(/\n/g,
                        "<br>");
                setModeCatatan(false);
                await initDetailCatatanEditor();
                detailCatatanEditor.setData(detailCatatanOriginal);
                document.getElementById("detail_latitude").textContent = safeText(p.latitude);
                document.getElementById("detail_longitude").textContent = safeText(p.longitude);
                document.getElementById("detailLoading").style.display = "none";
                document.getElementById("detailContent").style.display = "block";
                setTimeout(refreshDetailMap, 350);
            } catch (e) {
                bootstrap.Modal.getInstance(detailModal)?.hide();
                Swal.fire("Gagal", e.message, "error");
            }
        };
        window.editPelanggan = async id => {
            try {
                const r = await request(API_LIST + "/" + encodeURIComponent(id));
                if (r.status === false) throw new Error(r.message || "Data tidak ditemukan.");
                const p = r.data?.pelanggan ?? r.data;
                setVal("edit_id_pelanggan", p.id_pelanggan);
                setVal("edit_display_id", p.id_pelanggan);
                setVal("edit_id_maps", p.id_maps);
                setVal("edit_nama", p.nama);
                setVal("edit_no_hp", p.no_hp);
                setVal("edit_email", p.email);
                setVal("edit_alamat", p.alamat);
                setVal("edit_terdaftar_mulai", dateValue(p.terdaftar_mulai));
                setVal("edit_status_plg", p.status_plg);
                setVal("edit_latitude", p.latitude);
                setVal("edit_longitude", p.longitude);
                setVal("edit_password", "");
                renderPaketOptions(p.id_paket);
                bootstrap.Modal.getOrCreateInstance(editModal).show();
                setTimeout(() => refreshCustomerMap("edit"), 350);
            } catch (e) {
                Swal.fire("Gagal", e.message, "error");
            }
        };
        document.getElementById("formAddPelanggan").addEventListener("submit", async e => {
            e.preventDefault();
            const form = e.target,
                btn = document.getElementById("btnSavePelanggan");
            btn.disabled = true;
            try {
                const r = await request(API_LIST, "POST", Object.fromEntries(new FormData(form)));
                if (r.status === false || r.status === "error") throw new Error(r.message ||
                    "Gagal menyimpan pelanggan.");
                bootstrap.Modal.getInstance(addModal)?.hide();
                form.reset();
                await loadTableData();
                toast("success", r.message || "Pelanggan berhasil ditambahkan.");
            } catch (err) {
                Swal.fire("Gagal Menyimpan", err.message, "error");
            } finally {
                btn.disabled = false;
            }
        });
        document.getElementById("formEditPelanggan").addEventListener("submit", async e => {
            e.preventDefault();
            const form = e.target;
            const id = document.getElementById("edit_id_pelanggan").value;
            const btn = document.getElementById("btnUpdatePelanggan");
            const payload = Object.fromEntries(new FormData(form));
            const latitude = String(payload.latitude || "").trim();
            const longitude = String(payload.longitude || "").trim();
            btn.disabled = true;
            btn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span> Memperbarui...';
            try {
                // Simpan seluruh data pelanggan terlebih dahulu.
                const r = await request(API_LIST + "/" + encodeURIComponent(id), "PUT", payload);
                if (r.status === false || r.status === "error") {
                    throw new Error(r.message || "Gagal memperbarui pelanggan.");
                }

                // Panggil endpoint Maps khusus untuk memperoleh status pengiriman foto Telegram.
                const mapsUrl = API_LIST + "/" + encodeURIComponent(id) + "/maps";
                const mapsResponse = await request(mapsUrl, "POST", {
                    latitude: latitude,
                    longitude: longitude
                });
                if (mapsResponse.status === false || mapsResponse.status === "error") {
                    throw new Error(mapsResponse.message ||
                        "Data pelanggan tersimpan, tetapi update Maps gagal.");
                }

                const mapsData = mapsResponse.data || {};
                bootstrap.Modal.getInstance(editModal)?.hide();
                await loadTableData();
                if (mapsData.telegram_maps_terkirim === true) {
                    toast("success",
                        "Data pelanggan diperbarui dan gambar Maps berhasil dikirim ke Telegram."
                    );
                } else {
                    Swal.fire({
                        icon: "warning",
                        title: "Data Berhasil Diperbarui",
                        text: mapsResponse.message ||
                            "Data tersimpan, tetapi status pengiriman gambar Maps ke Telegram belum berhasil dikonfirmasi."
                    });
                }
            } catch (err) {
                Swal.fire("Update Pelanggan / Maps", err.message ||
                    "Terjadi kesalahan saat memperbarui pelanggan.", "error");
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="mdi mdi-content-save me-1"></i> Update';
            }
        });
        window.ubahStatusPelanggan = async (id, status) => {
            const baru = status.toLowerCase() === "aktif" ? "Disable" : "Aktif",
                confirm = await Swal.fire({
                    title: "Ubah Status Pelanggan?",
                    text: "Status akan diubah menjadi " + baru + ".",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Ya, ubah status",
                    cancelButtonText: "Batal"
                });
            if (!confirm.isConfirmed) return;
            try {
                const r = await request(API_LIST + "/" + encodeURIComponent(id) + "/status", "PATCH", {
                    status_plg: baru
                });
                if (r.status === false || r.status === "error") throw new Error(r.message ||
                    "Gagal mengubah status.");
                await loadTableData();
                toast("success", r.message || "Status pelanggan berhasil diperbarui.");
            } catch (e) {
                Swal.fire("Gagal", e.message, "error");
            }
        };
        window.hapusPelanggan = async id => {
            const confirm = await Swal.fire({
                title: "Hapus Pelanggan?",
                text: "Data " + id + " akan dihapus permanen.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, hapus",
                cancelButtonText: "Batal"
            });
            if (!confirm.isConfirmed) return;
            try {
                const r = await request(API_LIST + "/" + encodeURIComponent(id), "DELETE");
                if (r.status === false || r.status === "error") throw new Error(r.message ||
                    "Gagal menghapus pelanggan.");
                await loadTableData();
                toast("success", r.message || "Pelanggan berhasil dihapus.");
            } catch (e) {
                Swal.fire("Gagal Menghapus", e.message, "error");
            }
        };
        document.getElementById("btnEditCatatan").addEventListener("click", async () => {
            try {
                await initDetailCatatanEditor();
                detailCatatanEditor.setData(detailCatatanOriginal);
                setModeCatatan(true);
            } catch (e) {
                Swal.fire("Editor Catatan", e.message, "error");
            }
        });
        document.getElementById("btnBatalCatatan").addEventListener("click", () => {
            if (detailCatatanEditor) detailCatatanEditor.setData(detailCatatanOriginal);
            setModeCatatan(false);
        });
        document.getElementById("btnSimpanCatatan").addEventListener("click", async () => {
            if (!detailCatatanEditor || !detailPelangganId) return;
            const btn = document.getElementById("btnSimpanCatatan");
            btn.disabled = true;
            try {
                const catatan = detailCatatanEditor.getData();
                const r = await request(API_LIST + "/" + encodeURIComponent(detailPelangganId) +
                    "/catatan", "PATCH", {
                        catatan
                    });
                if (r.status === false || r.status === "error") throw new Error(r.message ||
                    "Gagal menyimpan catatan.");
                detailCatatanOriginal = catatan;
                document.getElementById("detail_catatan_view").innerHTML = window.DOMPurify ?
                    DOMPurify.sanitize(catatan) : escapeHtml(catatan).replace(/\n/g, "<br>");
                setModeCatatan(false);
                toast("success", r.message || "Catatan pelanggan berhasil disimpan.");
            } catch (e) {
                Swal.fire("Gagal Menyimpan Catatan", e.message ||
                    "Periksa endpoint API catatan pelanggan.", "error");
            } finally {
                btn.disabled = false;
            }
        });
        addModal.addEventListener("shown.bs.modal", () => setTimeout(() => initCustomerMap("add"), 300));
        editModal.addEventListener("shown.bs.modal", () => setTimeout(() => initCustomerMap("edit"), 300));
        detailModal.addEventListener("shown.bs.modal", () => setTimeout(refreshDetailMap, 300));
        document.getElementById("btnReload").addEventListener("click", loadTableData);
        document.getElementById("filter_status_pelanggan").addEventListener("change", function() {
            if (dt) dt.column(7).search(this.value ? "^" + this.value + "$" : "", true, false).draw();
        });
        loadTableData();
    });
    </script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAo1o7UQmN2dVZ718qNqruhTFqkpFPuIws&libraries=places&callback=initGoogleMaps">
    </script>
</body>

</html>