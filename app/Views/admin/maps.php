<?= $this->include('/partials/main') ?>

<head>
    <?php echo view('/partials/title-meta', ['title' => 'Data Peta Pelanggan']); ?>
    <?= $this->include('/partials/head-css') ?>
    <style>
    #map {
        width: 100%;
        height: 600px;
        border-radius: 5px;
    }

    #loading-maps {
        display: none;
        text-align: center;
        padding: 20px;
    }

    .maps-card {
        border: 0;
    }

    .maps-info {
        min-width: 220px;
        font-size: 13px;
    }

    .maps-info h5 {
        font-weight: 600;
        margin-bottom: 8px;
    }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('/partials/menu') ?>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?php echo view('/partials/page-title', ['pagetitle' => 'Internet', 'title' => 'Data Peta Pelanggan']); ?>
                    <div class="card maps-card">
                        <div class="card-header d-flex align-items-center">
                            <h5 class="card-title mb-0 flex-grow-1">Peta Pelanggan</h5>
                            <button type="button" class="btn btn-primary btn-sm" id="btnRefreshMaps">
                                <i class="ri-refresh-line me-1"></i> Refresh
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="loading-maps">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <div class="mt-2">Memuat data peta pelanggan...</div>
                            </div>
                            <div id="maps-error" class="alert alert-danger d-none"></div>
                            <div id="map"></div>
                        </div>
                    </div>
                </div>
            </div>
            <?= $this->include('/partials/footer') ?>
        </div>
    </div>
    <?= $this->include('/partials/customizer') ?>
    <?= $this->include('/partials/vendor-scripts') ?>
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script>
    'use strict';

    let map;
    let infoWindow;
    let markers = [];

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('btnRefreshMaps').addEventListener('click', loadMapsData);
        loadMapsData();
    });

    function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
            zoom: 12,
            center: new google.maps.LatLng(-7.951984, 111.430882),
            mapTypeId: google.maps.MapTypeId.ROADMAP
        });
        infoWindow = new google.maps.InfoWindow();
    }

    async function loadMapsData() {
        const loading = document.getElementById('loading-maps');
        const error = document.getElementById('maps-error');

        loading.style.display = 'block';
        error.classList.add('d-none');

        try {
            const response = await fetch(<?= json_encode(base_url('home/api/v1/maps')) ?>, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            const result = await response.json();

            if (!response.ok || result.status !== true) {
                throw new Error(result.message || 'Gagal mengambil data Maps Pelanggan.');
            }

            const data = result.data || [];

            if (!map) {
                if (typeof google === 'undefined' || !google.maps) {
                    throw new Error('Google Maps belum berhasil dimuat.');
                }
                initMap();
            }

            markers.forEach(function(marker) {
                marker.setMap(null);
            });

            markers = [];

            const bounds = new google.maps.LatLngBounds();
            let markerCount = 0;

            data.forEach(function(item) {
                const latitude = parseFloat(item.latitude);
                const longitude = parseFloat(item.longitude);

                if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                    return;
                }

                const statusKode = item.status || '';
                let statusText = 'Belum Ada Tagihan';
                let markerIcon = 'https://maps.google.com/mapfiles/ms/icons/blue-dot.png';

                if (statusKode === 'LS') {
                    statusText = 'Lunas';
                    markerIcon = 'https://maps.google.com/mapfiles/ms/icons/green-dot.png';
                } else if (statusKode === 'BL') {
                    statusText = 'Belum Lunas';
                    markerIcon = 'https://maps.google.com/mapfiles/ms/icons/red-dot.png';
                }

                const tanggal = formatTanggal(item.terdaftar_mulai);

                const marker = new google.maps.Marker({
                    position: new google.maps.LatLng(latitude, longitude),
                    map: map,
                    icon: markerIcon
                });

                const content =
                    '<div class="maps-info">' +
                    '<h5>' + escapeHtml(item.nama || '') + '</h5>' +
                    '<p>' + escapeHtml(item.no_hp || '') +
                    '<br>' + escapeHtml(item.alamat || '') +
                    '<br>Tgl Daftar : ' + escapeHtml(tanggal) +
                    '<br><br>Status Tagihan Terakhir : <strong>' +
                    escapeHtml(statusText) + '</strong></p></div>';

                marker.addListener('click', function() {
                    infoWindow.setContent(content);
                    infoWindow.open(map, marker);
                });

                markers.push(marker);
                bounds.extend(marker.getPosition());
                markerCount++;
            });

            loading.style.display = 'none';

            if (markerCount > 0) {
                map.fitBounds(bounds);
            } else {
                error.textContent = 'Data pelanggan atau koordinat Maps belum tersedia.';
                error.classList.remove('d-none');
            }

        } catch (e) {
            loading.style.display = 'none';
            error.textContent = e.message || 'Gagal memuat data Maps Pelanggan.';
            error.classList.remove('d-none');
        }
    }

    function formatTanggal(value) {
        if (!value) {
            return '-';
        }

        const date = new Date(value);

        if (isNaN(date.getTime())) {
            return value;
        }

        return new Intl.DateTimeFormat('id-ID', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        }).format(date);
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
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAo1o7UQmN2dVZ718qNqruhTFqkpFPuIws&callback=initMap">
    </script>
</body>

</html>