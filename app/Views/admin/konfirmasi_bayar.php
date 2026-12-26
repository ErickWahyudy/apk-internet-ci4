<?= $this->include('partials/main') ?>

<head>
    <?php echo view('partials/title-meta', ['title' => $judul ?? 'Konfirmasi Bayar']); ?>
    <?= $this->include('partials/head-css') ?>
    <link rel="stylesheet" href="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.css') ?>">
    <style>
    .swal2-container {
        z-index: 20000 !important;
    }

    .swal2-popup {
        font-family: inherit !important;
    }

    .swal2-title {
        font-size: 1.25rem !important;
    }

    .swal2-html-container {
        font-size: 1rem !important;
    }

    #tableKonfirmasiBayar .btnHapusKonfirmasi {
        cursor: pointer;
    }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('partials/menu') ?>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?php echo view('partials/page-title', [
                        'pagetitle' => 'Administrator',
                        'title' => $judul ?? 'Konfirmasi Bayar'
                    ]); ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0"><?= esc($judul ?? 'Konfirmasi Bayar') ?></h4>
                                </div>
                                <div class="card-body">
                                    <?php if (session()->getFlashdata('pesan')): ?>
                                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                                        <?= esc(session()->getFlashdata('pesan')) ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                    <?php endif; ?>
                                    <div class="table-responsive">
                                        <table id="tableKonfirmasiBayar"
                                            class="table table-bordered table-striped table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama</th>
                                                    <th>Bulan / Tahun</th>
                                                    <th>Tagihan</th>
                                                    <th>Status</th>
                                                    <th>Bukti Bayar</th>
                                                    <th>Tanggal Konfirmasi</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach (($data ?? []) as $no => $tagihan): ?>
                                                <tr>
                                                    <td><?= $no + 1 ?></td>
                                                    <td><?= esc($tagihan['nama'] ?? '-') ?></td>
                                                    <td><?= esc($tagihan['bulan'] ?? '-') ?> /
                                                        <?= esc($tagihan['tahun'] ?? '-') ?></td>
                                                    <td>Rp
                                                        <?= number_format((float) ($tagihan['tagihan'] ?? 0), 0, ',', '.') ?>
                                                    </td>
                                                    <td>
                                                        <?php if (($tagihan['status'] ?? '') === 'BL'): ?>
                                                        <span class="badge bg-danger">Belum Bayar</span>
                                                        <?php elseif (($tagihan['status'] ?? '') === 'LS'): ?>
                                                        <span class="badge bg-success">Lunas</span>
                                                        <?php else: ?>
                                                        <span
                                                            class="badge bg-secondary"><?= esc($tagihan['status'] ?? '-') ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($tagihan['bukti_bayar'])): ?>
                                                        <?php $fileBukti = basename($tagihan['bukti_bayar']); ?>
                                                        <a href="<?= base_url('themes/bukti_bayar/' . rawurlencode($fileBukti)) ?>"
                                                            target="_blank" rel="noopener noreferrer">
                                                            <img src="<?= base_url('themes/bukti_bayar/' . rawurlencode($fileBukti)) ?>"
                                                                alt="Bukti Bayar" class="img-thumbnail"
                                                                style="width:100px;height:100px;object-fit:cover;">
                                                        </a>
                                                        <?php else: ?>
                                                        <span class="text-muted">Tidak ada bukti</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                            $tanggal = $tagihan['tgl_konfirmasi'] ?? '';
                                                            echo $tanggal && $tanggal !== '0000-00-00' ? esc(date('d-m-Y', strtotime($tanggal))) : '-';
                                                            ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button"
                                                            class="btn btn-danger btn-sm btnHapusKonfirmasi"
                                                            data-id="<?= esc($tagihan['id_konfirmasi'] ?? '') ?>"
                                                            title="Hapus Konfirmasi">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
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
    <?= $this->include('partials/vendor-scripts') ?>
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script>
    'use strict';
    document.addEventListener('DOMContentLoaded', function() {
        if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
            if (!window.jQuery.fn.DataTable.isDataTable('#tableKonfirmasiBayar')) {
                window.jQuery('#tableKonfirmasiBayar').DataTable({
                    responsive: true,
                    autoWidth: false,
                    pageLength: 25,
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
        }
        document.addEventListener('click', async function(e) {
            const button = e.target.closest('.btnHapusKonfirmasi');
            if (!button) return;
            e.preventDefault();
            e.stopPropagation();
            const id = button.getAttribute('data-id');
            if (!id) {
                alert('ID konfirmasi tidak ditemukan.');
                return;
            }
            if (!window.Swal) {
                alert('SweetAlert2 belum berhasil dimuat. Periksa file JS dan CSS.');
                return;
            }
            const result = await Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data konfirmasi pembayaran akan dihapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f06548',
                cancelButtonColor: '#74788d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                buttonsStyling: true,
                customClass: {
                    container: 'swal-konfirmasi-container',
                    popup: 'swal-konfirmasi-popup'
                }
            });
            if (!result.isConfirmed) return;
            Swal.fire({
                title: 'Memproses...',
                text: 'Menghapus data konfirmasi pembayaran.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: function() {
                    Swal.showLoading();
                }
            });
            try {
                const response = await fetch('<?= site_url('home/api/v1/konfirmasi-bayar/') ?>' +
                    encodeURIComponent(id), {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    });
                const text = await response.text();
                let json;
                try {
                    json = JSON.parse(text);
                } catch (error) {
                    throw new Error('Respons server bukan JSON. HTTP ' + response.status);
                }
                if (!response.ok || json.status !== true) {
                    throw new Error(json.message || 'Data gagal dihapus. HTTP ' + response.status);
                }
                await Swal.fire({
                    title: 'Berhasil',
                    text: json.message || 'Data konfirmasi berhasil dihapus.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
                location.reload();
            } catch (error) {
                console.error('Hapus konfirmasi:', error);
                Swal.fire({
                    title: 'Gagal',
                    text: error.message || 'Data gagal dihapus.',
                    icon: 'error'
                });
            }
        });
    });
    </script>
</body>

</html>