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

    .tox {
        width: 100% !important;
        margin-bottom: 15px
    }

    .email-compose label {
        font-weight: 500
    }

    .email-toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 2147483647;
        width: min(380px, calc(100vw - 30px));
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none
    }

    .email-toast {
        pointer-events: auto;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 8px;
        color: #fff;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .22);
        font-family: inherit;
        animation: emailToastIn .25s ease-out
    }

    .email-toast.success {
        background: #0ab39c
    }

    .email-toast.error {
        background: #f06548
    }

    .email-toast .email-toast-icon {
        font-size: 20px;
        font-weight: 700;
        line-height: 1.2
    }

    .email-toast .email-toast-message {
        flex: 1;
        font-size: 14px;
        line-height: 1.45
    }

    .email-toast .email-toast-close {
        border: 0;
        background: transparent;
        color: #fff;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        padding: 0 0 0 5px
    }

    @keyframes emailToastIn {
        from {
            opacity: 0;
            transform: translateX(20px)
        }

        to {
            opacity: 1;
            transform: translateX(0)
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
                    <?php echo view('/partials/page-title', ['pagetitle' => 'Administrator', 'title' => 'Email']); ?>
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
                                    <a href="<?= base_url('admin-home') ?>" class="btn btn-primary w-100 mb-3">
                                        <i class="ri-home-line me-1"></i> Back to Home
                                    </a>
                                    <h5 class="card-title mb-3">Folders</h5>
                                    <div class="list-group email-sidebar">
                                        <a href="<?= base_url('admin-email-kirimemail_plg') ?>"
                                            class="list-group-item <?= $aksi === 'kirimemail_plg' ? 'active' : '' ?>">
                                            <i class="ri-inbox-line"></i> Kirim email pelanggan
                                        </a>
                                        <a href="<?= base_url('admin-email-kirimemail_semua/E001') ?>"
                                            class="list-group-item <?= $aksi === 'kirimemail_semua' ? 'active' : '' ?>">
                                            <i class="ri-mail-line"></i> Kirim email semua plg
                                        </a>
                                        <a href="<?= base_url('admin-email-kirimemail_umum') ?>"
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
                                                name="nama_pengirim" value="<?= esc($nama_pengirim) ?>" required>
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
                                                placeholder="Subject :" required>
                                            <label class="form-label" for="isi_pesan">Isi Pesan</label>
                                            <textarea class="form-control" id="isi_pesan" name="isi_pesan"
                                                required></textarea>
                                            <label class="form-label" for="ttd">Tanda Tangan</label>
                                            <input type="text" class="form-control" id="ttd" name="ttd"
                                                value="<?= esc($tanda_tangan) ?>" required>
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
                                                name="nama_pengirim" value="<?= esc($nama_pengirim) ?>" required>
                                            <label class="form-label" for="subject">Subject</label>
                                            <input type="text" class="form-control" id="subject" name="subject"
                                                value="<?= esc($subject) ?>" required>
                                            <label class="form-label" for="isi_pesan">Isi Pesan</label>
                                            <textarea class="form-control" id="isi_pesan" name="isi_pesan"
                                                required><?= esc($isi_pesan) ?></textarea>
                                            <label class="form-label" for="tanda_tangan">Tanda Tangan</label>
                                            <input type="text" class="form-control" id="tanda_tangan"
                                                name="tanda_tangan" value="<?= esc($tanda_tangan) ?>" required>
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
                                                name="nama_pengirim" value="<?= esc($nama_pengirim) ?>" required>
                                            <label class="form-label" for="email_penerima">Email Penerima</label>
                                            <input type="email" class="form-control" id="email_penerima"
                                                name="email_penerima" placeholder="Email penerima :" required>
                                            <label class="form-label" for="subject">Subject</label>
                                            <input type="text" class="form-control" id="subject" name="subject"
                                                placeholder="Subject :" required>
                                            <label class="form-label" for="isi_pesan">Isi Pesan</label>
                                            <textarea class="form-control" id="isi_pesan" name="isi_pesan"
                                                required></textarea>
                                            <label class="form-label" for="ttd">Tanda Tangan</label>
                                            <input type="text" class="form-control" id="ttd" name="ttd"
                                                value="<?= esc($tanda_tangan) ?>" required>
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
    <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
    <script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script>
    'use strict';
    document.addEventListener('DOMContentLoaded', function() {
        const aksi = <?= json_encode($aksi) ?>;
        const API = <?= json_encode(rtrim(base_url('home/api/v1/email'),'/')) ?>;
        const E001 = <?= json_encode(base_url('home/api/v1/email/E001')) ?>;
        const textarea = document.getElementById('isi_pesan');
        let editor = null;
        if (textarea && window.ClassicEditor) {
            ClassicEditor.create(textarea, {
                toolbar: [
                    'undo', 'redo', '|', 'heading', '|', 'bold', 'italic', '|',
                    'link', '|', 'bulletedList', 'numberedList', '|', 'blockQuote'
                ]
            }).then(function(instance) {
                editor = instance;
                textarea.removeAttribute('required');
            }).catch(function(error) {
                console.error('CKEditor gagal diinisialisasi:', error);
                toast('error', 'CKEditor gagal dimuat. Periksa koneksi CDN dan console browser.');
            });
        } else if (textarea) {
            console.error('CKEditor tidak ditemukan. Pastikan CDN CKEditor 5 berhasil dimuat.');
        }

        function toast(icon, title) {
            const message = title || (icon === 'success' ? 'Proses berhasil.' : 'Permintaan gagal diproses.');
            let container = document.getElementById('emailToastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'emailToastContainer';
                container.className = 'email-toast-container';
                container.setAttribute('aria-live', 'polite');
                container.setAttribute('aria-atomic', 'false');
                document.body.appendChild(container);
            }
            const item = document.createElement('div');
            item.className = 'email-toast ' + (icon === 'success' ? 'success' : 'error');
            const symbol = document.createElement('span');
            symbol.className = 'email-toast-icon';
            symbol.textContent = icon === 'success' ? '\u2713' : '\u2716';
            const text = document.createElement('div');
            text.className = 'email-toast-message';
            text.textContent = message;
            const close = document.createElement('button');
            close.type = 'button';
            close.className = 'email-toast-close';
            close.setAttribute('aria-label', 'Tutup notifikasi');
            close.textContent = '\u00d7';
            close.addEventListener('click', function() {
                item.remove();
            });
            item.appendChild(symbol);
            item.appendChild(text);
            item.appendChild(close);
            container.appendChild(item);
            window.setTimeout(function() {
                if (item.isConnected) item.remove();
                if (container.isConnected && container.childElementCount === 0) container.remove();
            }, 5000);
        }

        function errorAlert(message) {
            toast('error', message || 'Permintaan gagal diproses.');
        }
        async function requestApi(url, method, data) {
            const options = {
                method: method,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            };
            if (data !== undefined) {
                options.body = JSON.stringify(data);
            }
            const response = await fetch(url, options);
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
            return editor ? editor.getData() : (textarea ? textarea.value : '');
        }

        function validasiIsiPesan() {
            const isi = getIsiPesan().replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();
            if (!isi) {
                toast('warning', 'Isi pesan wajib diisi.');
                if (editor) {
                    editor.editing.view.focus();
                } else if (textarea) {
                    textarea.focus();
                }
                return false;
            }
            return true;
        }

        function resetForm(form) {
            form.reset();
            if (editor) {
                editor.setData('');
            }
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
                    toast('success', result.message || 'Permintaan berhasil diproses.');
                    resetForm(formPelanggan);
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
                    toast('success', result.message || 'Permintaan berhasil diproses.');
                    resetForm(formUmum);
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
                    toast('success', result.message || 'Permintaan berhasil diproses.');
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
                        toast('success', result.message || 'Permintaan berhasil diproses.');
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