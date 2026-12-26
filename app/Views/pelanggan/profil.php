<?= $this->include('/partials/main') ?>
<?php echo view('/partials/title-meta', ['title' => 'Profil Pelanggan']); ?>
<?= $this->include('/partials/head-css') ?>
</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('/partials/menu') ?>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?php echo view('/partials/page-title', ['pagetitle' => 'Layanan Pelanggan', 'title' => 'Profil Pelanggan']); ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <h4 class="card-title mb-0">Informasi Profil Pelanggan</h4>
                                    <button type="button" class="btn btn-primary" id="btnEditProfil">
                                        <i class="ri-edit-line me-1"></i> Edit Profil
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div id="loadingProfil" class="text-center py-4">
                                        <div class="spinner-border text-primary" role="status"></div>
                                        <p class="mt-2 mb-0">Memuat data profil pelanggan...</p>
                                    </div>
                                    <div id="profilContent" style="display:none;">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-4">
                                                    <label class="form-label fw-semibold">Nama Pelanggan</label>
                                                    <div id="viewNama" class="text-muted">-</div>
                                                    <input type="text" class="form-control profil-input d-none"
                                                        id="nama" maxlength="100">
                                                </div>
                                                <div class="mb-4">
                                                    <label class="form-label fw-semibold">Alamat</label>
                                                    <div id="viewAlamat" class="text-muted">-</div>
                                                    <textarea class="form-control profil-input d-none" id="alamat"
                                                        rows="3" maxlength="255"></textarea>
                                                </div>
                                                <div class="mb-4">
                                                    <label class="form-label fw-semibold">No. HP</label>
                                                    <div id="viewNoHp" class="text-muted">-</div>
                                                    <input type="text" class="form-control profil-input d-none"
                                                        id="no_hp" maxlength="20">
                                                </div>
                                                <div class="mb-4">
                                                    <label class="form-label fw-semibold">Email</label>
                                                    <div id="viewEmail" class="text-muted">-</div>
                                                    <input type="email" class="form-control profil-input d-none"
                                                        id="email" maxlength="100">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-4">
                                                    <label class="form-label fw-semibold">Paket Internet</label>
                                                    <div id="viewPaket" class="text-muted">-</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label class="form-label fw-semibold">Tarif Paket</label>
                                                    <div id="viewTarif" class="text-muted">Rp 0</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label class="form-label fw-semibold">Status Pelanggan</label>
                                                    <div id="viewStatus" class="text-muted">-</div>
                                                </div>
                                                <div class="mb-4">
                                                    <label class="form-label fw-semibold">Tanggal Terdaftar</label>
                                                    <div id="viewTanggal" class="text-muted">-</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-none mt-3" id="profilAction">
                                            <button type="button" class="btn btn-success" id="btnSimpanProfil">
                                                <i class="ri-save-line me-1"></i> Simpan Perubahan
                                            </button>
                                            <button type="button" class="btn btn-light ms-2" id="btnBatalProfil">
                                                <i class="ri-close-line me-1"></i> Batal
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h4 class="card-title mb-0 text-primary">Lokasi Pelanggan - Google Maps</h4>
                                        <button type="button" class="btn btn-primary" id="btnEditMaps">
                                            <i class="ri-map-pin-line me-1"></i> Edit Maps
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-none mb-3" id="mapsAction">
                                            <button type="button" class="btn btn-success" id="btnSimpanMaps">
                                                <i class="ri-save-line me-1"></i> Simpan Lokasi
                                            </button>
                                            <button type="button" class="btn btn-light ms-2" id="btnBatalMaps">
                                                <i class="ri-close-line me-1"></i> Batal
                                            </button>
                                        </div>
                                        <div class="mb-3">
                                            <input type="text" class="form-control" id="searchMaps"
                                                placeholder="Cari alamat pelanggan...">
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <small id="mapsInfo" class="text-muted">Lokasi pelanggan ditampilkan pada
                                                peta.</small>
                                            <div style="width:200px;">
                                                <select class="form-select form-select-sm" id="mapType">
                                                    <option value="roadmap">Peta Jalan</option>
                                                    <option value="satellite">Satelit</option>
                                                    <option value="hybrid">Satelit + Label</option>
                                                    <option value="terrain">Terrain</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div id="googleMap"
                                            style="width:100%;height:450px;border-radius:8px;border:1px solid #dee2e6;">
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Latitude</label>
                                                <input type="text" class="form-control" id="latitude" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Longitude</label>
                                                <input type="text" class="form-control" id="longitude" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?= $this->include('/partials/footer') ?>
                    <?= $this->include('/partials/customizer') ?>
                    <?= $this->include('/partials/vendor-scripts') ?>
                    <script src="/assets/js/app.js"></script>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                    'use strict';
                    const API_PROFIL = '<?= base_url('home/api/v1/profil-pelanggan') ?>';
                    const API_MAPS = '<?= base_url('home/api/v1/profil-pelanggan/maps') ?>';
                    let dataProfil = null;
                    let map = null;
                    let marker = null;
                    let autocomplete = null;
                    let googleMapsReady = false;
                    let mapsEditing = false;
                    let profilEditing = false;
                    let posisiAwal = null;
                    let profilAwal = null;
                    let lokasiDefault = {
                        lat: -7.8712,
                        lng: 111.4629
                    };

                    function toastSuccess(message) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: message,
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });
                    }

                    function toastError(message) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: message,
                            confirmButtonText: 'OK'
                        });
                    }

                    function escapeHtml(value) {
                        return String(value ?? '').replace(/[&<>"']/g, function(char) {
                            return {
                                '&': '&amp;',
                                '<': '&lt;',
                                '>': '&gt;',
                                '"': '&quot;',
                                "'": '&#039;'
                            } [char];
                        });
                    }
                    async function requestApi(url, method = 'GET', data = null) {
                        const options = {
                            method: method,
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        };
                        if (data !== null) {
                            options.headers['Content-Type'] = 'application/json';
                            options.body = JSON.stringify(data);
                        }
                        const response = await fetch(url, options);
                        let result;
                        try {
                            result = await response.json();
                        } catch (error) {
                            throw new Error('Respons server bukan JSON yang valid.');
                        }
                        if (!response.ok || result.status !== true) {
                            let message = result.message || 'Permintaan gagal diproses.';
                            if (result.data && result.data.errors) {
                                message += '\n' + Object.values(result.data.errors).join('\n');
                            }
                            throw new Error(message);
                        }
                        return result;
                    }

                    function formatRupiah(value) {
                        let number = Number(value);
                        if (!Number.isFinite(number)) number = 0;
                        return 'Rp ' + number.toLocaleString('id-ID');
                    }

                    function formatTanggal(value) {
                        if (!value) return '-';
                        const date = new Date(value);
                        if (Number.isNaN(date.getTime())) return value;
                        return date.toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: 'long',
                            year: 'numeric'
                        });
                    }

                    function renderProfil(data) {
                        dataProfil = data;
                        document.getElementById('viewNama').textContent = data.nama || '-';
                        document.getElementById('viewAlamat').textContent = data.alamat || '-';
                        document.getElementById('viewNoHp').textContent = data.no_hp || '-';
                        document.getElementById('viewEmail').textContent = data.email || '-';
                        document.getElementById('viewPaket').textContent = data.id_paket || '-';
                        document.getElementById('viewTarif').textContent = formatRupiah(data.tarif);
                        document.getElementById('viewStatus').textContent = data.status_plg || data.status || '-';
                        document.getElementById('viewTanggal').textContent = formatTanggal(data.terdaftar_mulai || data
                            .tanggal_registrasi);
                        document.getElementById('nama').value = data.nama || '';
                        document.getElementById('alamat').value = data.alamat || '';
                        document.getElementById('no_hp').value = data.no_hp || '';
                        document.getElementById('email').value = data.email || '';
                        let lat = parseFloat(data.latitude);
                        let lng = parseFloat(data.longitude);
                        if (Number.isFinite(lat) && Number.isFinite(lng)) {
                            lokasiDefault = {
                                lat: lat,
                                lng: lng
                            };
                        }
                        document.getElementById('latitude').value = Number.isFinite(lat) ? lat : '';
                        document.getElementById('longitude').value = Number.isFinite(lng) ? lng : '';
                        if (googleMapsReady) {
                            buatPeta();
                        }
                    }
                    async function loadProfil() {
                        document.getElementById('loadingProfil').style.display = 'block';
                        document.getElementById('profilContent').style.display = 'none';
                        try {
                            const response = await requestApi(API_PROFIL);
                            const profil = response.data && response.data.profil ? response.data.profil : null;
                            if (!profil) {
                                throw new Error(
                                    'Data profil tidak ditemukan pada respons API. Pastikan controller mengirim data.data.profil.'
                                );
                            }
                            renderProfil(profil);
                            document.getElementById('loadingProfil').style.display = 'none';
                            document.getElementById('profilContent').style.display = 'block';
                        } catch (error) {
                            document.getElementById('loadingProfil').innerHTML =
                                '<div class="alert alert-danger mb-0">' + escapeHtml(error.message) +
                                '</div><button type="button" class="btn btn-primary mt-3" onclick="loadProfil()">Coba Lagi</button>';
                        }
                    }

                    function toggleProfilEdit(editing) {
                        profilEditing = editing;
                        document.querySelectorAll('.profil-input').forEach(function(input) {
                            input.classList.toggle('d-none', !editing);
                        });
                        ['viewNama', 'viewAlamat', 'viewNoHp', 'viewEmail'].forEach(function(id) {
                            document.getElementById(id).classList.toggle('d-none', editing);
                        });
                        document.getElementById('profilAction').classList.toggle('d-none', !editing);
                        document.getElementById('btnEditProfil').classList.toggle('d-none', editing);
                    }

                    function mulaiEditProfil() {
                        profilAwal = {
                            nama: document.getElementById('nama').value,
                            alamat: document.getElementById('alamat').value,
                            no_hp: document.getElementById('no_hp').value,
                            email: document.getElementById('email').value
                        };
                        toggleProfilEdit(true);
                    }

                    function batalEditProfil() {
                        if (profilAwal) {
                            document.getElementById('nama').value = profilAwal.nama;
                            document.getElementById('alamat').value = profilAwal.alamat;
                            document.getElementById('no_hp').value = profilAwal.no_hp;
                            document.getElementById('email').value = profilAwal.email;
                        }
                        toggleProfilEdit(false);
                    }

                    function setButtonLoading(button, loading, loadingText = 'Memproses...') {
                        if (!button) return;
                        if (loading) {
                            if (!button.dataset.originalHtml) {
                                button.dataset.originalHtml = button.innerHTML;
                            }
                            button.disabled = true;
                            button.innerHTML =
                                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                                loadingText;
                        } else {
                            button.disabled = false;
                            if (button.dataset.originalHtml) {
                                button.innerHTML = button.dataset.originalHtml;
                                delete button.dataset.originalHtml;
                            }
                        }
                    }

                    async function simpanProfil() {
                        const button = document.getElementById('btnSimpanProfil');
                        const data = {
                            nama: document.getElementById('nama').value.trim(),
                            alamat: document.getElementById('alamat').value.trim(),
                            no_hp: document.getElementById('no_hp').value.trim(),
                            email: document.getElementById('email').value.trim()
                        };
                        setButtonLoading(button, true);
                        try {
                            const response = await requestApi(API_PROFIL, 'PUT', data);
                            toggleProfilEdit(false);
                            await loadProfil();
                            toastSuccess(response.message || 'Profil berhasil diperbarui.');
                        } catch (error) {
                            toastError(error.message);
                        } finally {
                            setButtonLoading(button, false);
                        }
                    }

                    function buatPeta() {
                        if (!googleMapsReady) return;
                        const mapElement = document.getElementById('googleMap');
                        if (!map) {
                            map = new google.maps.Map(mapElement, {
                                center: lokasiDefault,
                                zoom: 15,
                                mapTypeId: 'roadmap',
                                mapTypeControl: false,
                                streetViewControl: true,
                                fullscreenControl: true,
                                zoomControl: true
                            });
                            marker = new google.maps.Marker({
                                position: lokasiDefault,
                                map: map,
                                draggable: false,
                                title: 'Lokasi Pelanggan'
                            });
                            map.addListener('click', function(event) {
                                if (!mapsEditing) return;
                                ubahPosisiMarker(event.latLng);
                            });
                            marker.addListener('dragend', function(event) {
                                if (!mapsEditing) return;
                                ubahPosisiMarker(event.latLng);
                            });
                            const searchInput = document.getElementById('searchMaps');
                            autocomplete = new google.maps.places.Autocomplete(searchInput, {
                                fields: ['formatted_address', 'geometry', 'name'],
                                types: ['geocode']
                            });
                            autocomplete.bindTo('bounds', map);
                            autocomplete.addListener('place_changed', function() {
                                const place = autocomplete.getPlace();
                                if (!place.geometry || !place.geometry.location) {
                                    toastError('Alamat tidak ditemukan.');
                                    return;
                                }
                                map.setCenter(place.geometry.location);
                                map.setZoom(17);
                                ubahPosisiMarker(place.geometry.location);
                            });
                        } else {
                            map.setCenter(lokasiDefault);
                            marker.setPosition(lokasiDefault);
                        }
                        map.setMapTypeId(document.getElementById('mapType').value);
                        setTimeout(function() {
                            google.maps.event.trigger(map, 'resize');
                            map.setCenter(lokasiDefault);
                        }, 200);
                    }

                    function ubahPosisiMarker(position) {
                        marker.setPosition(position);
                        map.setCenter(position);
                        document.getElementById('latitude').value = position.lat().toFixed(7);
                        document.getElementById('longitude').value = position.lng().toFixed(7);
                    }

                    function mulaiEditMaps() {
                        mapsEditing = true;
                        posisiAwal = {
                            lat: parseFloat(document.getElementById('latitude').value) || lokasiDefault.lat,
                            lng: parseFloat(document.getElementById('longitude').value) || lokasiDefault.lng
                        };
                        marker.setDraggable(true);
                        document.getElementById('mapsAction').classList.remove('d-none');
                        document.getElementById('btnEditMaps').classList.add('d-none');
                        document.getElementById('mapsInfo').textContent =
                            'Klik peta atau geser marker untuk menentukan lokasi pelanggan.';
                        document.getElementById('searchMaps').disabled = false;
                    }

                    function batalEditMaps() {
                        mapsEditing = false;
                        marker.setDraggable(false);
                        marker.setPosition(posisiAwal);
                        map.setCenter(posisiAwal);
                        document.getElementById('latitude').value = posisiAwal.lat;
                        document.getElementById('longitude').value = posisiAwal.lng;
                        document.getElementById('mapsAction').classList.add('d-none');
                        document.getElementById('btnEditMaps').classList.remove('d-none');
                        document.getElementById('mapsInfo').textContent = 'Lokasi pelanggan ditampilkan pada peta.';
                    }
                    async function simpanMaps() {
                        const button = document.getElementById('btnSimpanMaps');
                        const latitude = document.getElementById('latitude').value;
                        const longitude = document.getElementById('longitude').value;
                        if (!latitude || !longitude) {
                            toastError('Pilih lokasi pelanggan pada peta terlebih dahulu.');
                            return;
                        }
                        setButtonLoading(button, true);
                        try {
                            const response = await requestApi(API_MAPS, 'PUT', {
                                latitude: latitude,
                                longitude: longitude
                            });
                            mapsEditing = false;
                            marker.setDraggable(false);
                            document.getElementById('mapsAction').classList.add('d-none');
                            document.getElementById('btnEditMaps').classList.remove('d-none');
                            document.getElementById('mapsInfo').textContent =
                                'Lokasi pelanggan ditampilkan pada peta.';
                            toastSuccess(response.message || 'Lokasi Maps berhasil disimpan.');
                            await loadProfil();
                        } catch (error) {
                            toastError(error.message);
                        } finally {
                            setButtonLoading(button, false);
                        }
                    }
                    window.initGoogleMaps = function() {
                        googleMapsReady = true;
                        buatPeta();
                    };
                    document.addEventListener('DOMContentLoaded', function() {
                        document.getElementById('btnEditProfil').addEventListener('click', mulaiEditProfil);
                        document.getElementById('btnBatalProfil').addEventListener('click', batalEditProfil);
                        document.getElementById('btnSimpanProfil').addEventListener('click', simpanProfil);
                        document.getElementById('btnEditMaps').addEventListener('click', mulaiEditMaps);
                        document.getElementById('btnBatalMaps').addEventListener('click', batalEditMaps);
                        document.getElementById('btnSimpanMaps').addEventListener('click', simpanMaps);
                        document.getElementById('mapType').addEventListener('change', function() {
                            if (map) map.setMapTypeId(this.value);
                        });
                        document.getElementById('searchMaps').disabled = true;
                        loadProfil();
                    });
                    </script>
                    <script async defer
                        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAo1o7UQmN2dVZ718qNqruhTFqkpFPuIws&libraries=places&callback=initGoogleMaps">
                    </script>
</body>

</html>