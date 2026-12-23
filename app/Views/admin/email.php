<?= $this->include('/partials/main') ?>

<head>
    <?php echo view('/partials/title-meta', ['title' => 'Email']); ?>
    <?= $this->include('/partials/head-css') ?>
    <style>
    .email-compose .form-control,
    .email-compose .form-select {
        margin-bottom: 15px
    }

    .email-compose textarea {
        min-height: 300px
    }

    .email-sidebar .list-group-item.active {
        background-color: #405189;
        border-color: #405189
    }

    .email-sidebar .list-group-item i {
        margin-right: 8px
    }

    .swal2-container {
        z-index: 20000 !important
    }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <?= $this->include('/partials/menu') ?>
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <?php echo view('/partials/page-title', ['pagetitle' => 'Internet', 'title' => 'Email']); ?>
                    <?php
                $aksi = $aksi ?? 'kirimemail_plg';
                $pelanggan = $pelanggan ?? [];
                $subject = $subject ?? '';
                $isi_pesan = $isi_pesan ?? '';
                $tanda_tangan = $tanda_tangan ?? 'wifi@kassandra.my.id';
                $email_pengirim = $email_pengirim ?? 'wifi@kassandra.my.id';
                $nama_pengirim = $nama_pengirim ?? 'KASSANDRA WIFI';
                ?>
                    <div class="row">
                        <div class="col-xl-3 col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <a href="<?= base_url('/admin/home') ?>" class="btn btn-primary w-100 mb-3">
                                        <i class="ri-home-line me-1"></i> Back to Home
                                    </a>
                                    <h5 class="card-title mb-3">Folders</h5>
                                    <div class="list-group email-sidebar">
                                        <a href="<?= base_url('internet/admin/email/kirimemail_plg') ?>"
                                            class="list-group-item <?= $aksi === 'kirimemail_plg' ? 'active' : '' ?>">
                                            <i class="ri-inbox-line"></i> Kirim email pelanggan
                                        </a>
                                        <a href="<?= base_url('internet/admin/email/kirimemail_semua/E001') ?>"
                                            class="list-group-item <?= $aksi === 'kirimemail_semua' ? 'active' : '' ?>">
                                            <i class="ri-mail-line"></i> Kirim email semua plg
                                        </a>
                                        <a href="<?= base_url('internet/admin/email/kirimemail_umum') ?>"
                                            class="list-group-item <?= $aksi === 'kirimemail_umum' ? 'active' : '' ?>">
                                            <i class="ri-file-text-line"></i> Kirim email umum
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-9 col-lg-8">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">Compose New Message</h5>
                                    <?php if ($aksi === 'kirimemail_semua'): ?>
                                    <button type="button" class="btn btn-warning" id="btnKirimSemua">
                                        <i class="ri-mail-send-line me-1"></i> Kirim Email Sekarang
                                    </button>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body">
                                    <?php if ($aksi === 'kirimemail_plg'): ?>
                                    <form id="formEmailPelanggan">
                                        <div class="email-compose">
                                            <label class="form-label" for="email_pengirim">Email Pengirim</label>
                                            <select class="form-select" name="email_pengirim" id="email_pengirim"
                                                required>
                                                <option value="wifi@kassandra.my.id">wifi@kassandra.my.id</option>
                                                <option value="cs@kassandra.my.id">cs@kassandra.my.id</option>
                                                <option value="kassandrawifi@kassandra.my.id">
                                                    kassandrawifi@kassandra.my.id</option>
                                                <option value="erik@kassandra.my.id">erik@kassandra.my.id</option>
                                            </select>
                                            <label class="form-label" for="nama_pengirim">Nama Pengirim</label>
                                            <input type="text" class="form-control" id="nama_pengirim"
                                                name="nama_pengirim" value="KASSANDRA WIFI" autocomplete="off" required>
                                            <label class="form-label" for="email_penerima">Email Penerima</label>
                                            <select name="email_penerima" id="email_penerima" class="form-select"
                                                required>
                                                <option value="">--Pilih Pelanggan--</option>
                                                <?php foreach ($pelanggan as $plg): ?>
                                                <option value="<?= esc($plg['email'] ?? '') ?>">
                                                    <?= esc($plg['email'] ?? '') ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <label class="form-label" for="subject">Subject</label>
                                            <input type="text" class="form-control" id="subject" name="subject"
                                                autocomplete="off" placeholder="Subject :" required>
                                            <label class="form-label" for="isi_pesan">Isi Pesan</label>
                                            <textarea class="form-control ckeditor" id="isi_pesan" name="isi_pesan"
                                                autocomplete="off" required></textarea>
                                            <label class="form-label" for="ttd">Tanda Tangan</label>
                                            <input type="text" class="form-control" id="ttd" name="ttd"
                                                autocomplete="off" value="wifi@kassandra.my.id" required>
                                            <div class="text-end mt-3">
                                                <button type="submit" class="btn btn-primary" id="btnSendPelanggan">
                                                    <i class="ri-mail-send-line me-1"></i> Send
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <?php elseif ($aksi === 'kirimemail_semua'): ?>
                                    <form id="formEmailSemua">
                                        <div class="email-compose">
                                            <label class="form-label" for="email_pengirim">Email Pengirim</label>
                                            <select class="form-select" name="email_pengirim" id="email_pengirim"
                                                required>
                                                <option value="wifi@kassandra.my.id">wifi@kassandra.my.id</option>
                                                <option value="cs@kassandra.my.id">cs@kassandra.my.id</option>
                                                <option value="kassandrawifi@kassandra.my.id">
                                                    kassandrawifi@kassandra.my.id</option>
                                                <option value="erik@kassandra.my.id">erik@kassandra.my.id</option>
                                            </select>
                                            <label class="form-label" for="nama_pengirim">Nama Pengirim</label>
                                            <input type="text" class="form-control" id="nama_pengirim"
                                                name="nama_pengirim" value="KASSANDRA WIFI" autocomplete="off" required>
                                            <label class="form-label" for="subject">Subject</label>
                                            <input type="text" class="form-control" id="subject" name="subject"
                                                value="<?= esc($subject) ?>" autocomplete="off" placeholder="Subject :"
                                                required>
                                            <label class="form-label" for="isi_pesan">Isi Pesan</label>
                                            <textarea class="form-control ckeditor" id="isi_pesan" name="isi_pesan"
                                                autocomplete="off" required><?= esc($isi_pesan) ?></textarea>
                                            <label class="form-label" for="tanda_tangan">Tanda Tangan</label>
                                            <input type="text" class="form-control" id="tanda_tangan"
                                                name="tanda_tangan" autocomplete="off" value="<?= esc($tanda_tangan) ?>"
                                                required>
                                            <div class="text-end mt-3">
                                                <button type="submit" class="btn btn-success" id="btnSimpanTemplate">
                                                    <i class="ri-save-line me-1"></i> Simpan pesan
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <?php elseif ($aksi === 'kirimemail_umum'): ?>
                                    <form id="formEmailUmum">
                                        <div class="email-compose">
                                            <label class="form-label" for="email_pengirim">Email Pengirim</label>
                                            <select class="form-select" name="email_pengirim" id="email_pengirim"
                                                required>
                                                <option value="wifi@kassandra.my.id">wifi@kassandra.my.id</option>
                                                <option value="cs@kassandra.my.id">cs@kassandra.my.id</option>
                                                <option value="kassandrawifi@kassandra.my.id">
                                                    kassandrawifi@kassandra.my.id</option>
                                                <option value="erik@kassandra.my.id">erik@kassandra.my.id</option>
                                            </select>
                                            <label class="form-label" for="nama_pengirim">Nama Pengirim</label>
                                            <input type="text" class="form-control" id="nama_pengirim"
                                                name="nama_pengirim" value="KASSANDRA WIFI" autocomplete="off" required>
                                            <label class="form-label" for="email_penerima">Email Penerima</label>
                                            <input type="email" class="form-control" id="email_penerima"
                                                name="email_penerima" autocomplete="off" placeholder="Email penerima :"
                                                required>
                                            <label class="form-label" for="subject">Subject</label>
                                            <input type="text" class="form-control" id="subject" name="subject"
                                                autocomplete="off" placeholder="Subject :" required>
                                            <label class="form-label" for="isi_pesan">Isi Pesan</label>
                                            <textarea class="form-control ckeditor" id="isi_pesan" name="isi_pesan"
                                                autocomplete="off" required></textarea>
                                            <label class="form-label" for="ttd">Tanda Tangan</label>
                                            <input type="text" class="form-control" id="ttd" name="ttd"
                                                autocomplete="off" value="wifi@kassandra.my.id" required>
                                            <div class="text-end mt-3">
                                                <button type="submit" class="btn btn-primary" id="btnSendUmum">
                                                    <i class="ri-mail-send-line me-1"></i> Send
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <?php endif; ?>
                                </div>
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
    <script src="<?= base_url('themes/kassandra-wifi/ckeditor/ckeditor.js') ?>"></script>
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script>
    'use strict';
    document.addEventListener('DOMContentLoaded', function() {
        const aksi = <?= json_encode($aksi) ?>;
        const API = <?= json_encode(rtrim(base_url('home/api/v1/email'),'/')) ?>;
        const E001 = <?= json_encode(base_url('home/api/v1/email/E001')) ?>;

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
                title: 'Gagal',
                text: message || 'Permintaan gagal diproses.'
            });
        }
        async function requestApi(url, method, data) {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: data === undefined ? undefined : JSON.stringify(data)
            });
            const text = await response.text();
            let result;
            try {
                result = JSON.parse(text);
            } catch (e) {
                throw new Error('Response server bukan JSON: ' + text.substring(0, 250));
            }
            if (!response.ok || result.status === false) {
                throw new Error(result.message || 'HTTP ' + response.status);
            }
            return result;
        }

        function getIsiPesan() {
            if (window.CKEDITOR && CKEDITOR.instances.isi_pesan) {
                return CKEDITOR.instances.isi_pesan.getData();
            }
            const textarea = document.getElementById('isi_pesan');
            return textarea ? textarea.value : '';
        }
        if (window.CKEDITOR && document.getElementById('isi_pesan')) {
            CKEDITOR.replace('isi_pesan');
        }
        const formPelanggan = document.getElementById('formEmailPelanggan');
        if (formPelanggan) {
            formPelanggan.addEventListener('submit', async function(event) {
                event.preventDefault();
                const data = {
                    email_pengirim: document.getElementById('email_pengirim').value,
                    nama_pengirim: document.getElementById('nama_pengirim').value,
                    email_penerima: document.getElementById('email_penerima').value,
                    subject: document.getElementById('subject').value,
                    isi_pesan: getIsiPesan(),
                    ttd: document.getElementById('ttd').value
                };
                const button = document.getElementById('btnSendPelanggan');
                button.disabled = true;
                try {
                    const result = await requestApi(API + '/kirim-pelanggan', 'POST', data);
                    toast('success', result.message);
                    formPelanggan.reset();
                    if (window.CKEDITOR && CKEDITOR.instances.isi_pesan) {
                        CKEDITOR.instances.isi_pesan.setData('');
                    }
                } catch (error) {
                    errorAlert(error.message);
                } finally {
                    button.disabled = false;
                }
            });
        }
        const formUmum = document.getElementById('formEmailUmum');
        if (formUmum) {
            formUmum.addEventListener('submit', async function(event) {
                event.preventDefault();
                const data = {
                    email_pengirim: document.getElementById('email_pengirim').value,
                    nama_pengirim: document.getElementById('nama_pengirim').value,
                    email_penerima: document.getElementById('email_penerima').value,
                    subject: document.getElementById('subject').value,
                    isi_pesan: getIsiPesan(),
                    ttd: document.getElementById('ttd').value
                };
                const button = document.getElementById('btnSendUmum');
                button.disabled = true;
                try {
                    const result = await requestApi(API + '/kirim-umum', 'POST', data);
                    toast('success', result.message);
                    formUmum.reset();
                    if (window.CKEDITOR && CKEDITOR.instances.isi_pesan) {
                        CKEDITOR.instances.isi_pesan.setData('');
                    }
                } catch (error) {
                    errorAlert(error.message);
                } finally {
                    button.disabled = false;
                }
            });
        }
        const formSemua = document.getElementById('formEmailSemua');
        if (formSemua) {
            formSemua.addEventListener('submit', async function(event) {
                event.preventDefault();
                const data = {
                    nama_pengirim: document.getElementById('nama_pengirim').value,
                    email_pengirim: document.getElementById('email_pengirim').value,
                    subject: document.getElementById('subject').value,
                    isi_pesan: getIsiPesan(),
                    tanda_tangan: document.getElementById('tanda_tangan').value
                };
                const button = document.getElementById('btnSimpanTemplate');
                button.disabled = true;
                try {
                    const result = await requestApi(E001, 'PUT', data);
                    toast('success', result.message);
                } catch (error) {
                    errorAlert(error.message);
                } finally {
                    button.disabled = false;
                }
            });
            const btnKirimSemua = document.getElementById('btnKirimSemua');
            if (btnKirimSemua) {
                btnKirimSemua.addEventListener('click', async function() {
                    const confirm = await Swal.fire({
                        icon: 'warning',
                        title: 'Kirim Email Semua Pelanggan?',
                        text: 'Email akan dikirim ke seluruh pelanggan aktif.',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Kirim Sekarang',
                        cancelButtonText: 'Batal'
                    });
                    if (!confirm.isConfirmed) {
                        return;
                    }
                    btnKirimSemua.disabled = true;
                    try {
                        const result = await requestApi(API + '/E001/kirim-semua', 'POST', {});
                        toast('success', result.message);
                    } catch (error) {
                        errorAlert(error.message);
                    } finally {
                        btnKirimSemua.disabled = false;
                    }
                });
            }
        }
    });
    </script>
</body>

</html>