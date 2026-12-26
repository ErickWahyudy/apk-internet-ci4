<?= $this->include('landingpage/header') ?>
<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center py-5">
        <h1 class="display-4 text-white animated slideInDown mb-3">Contact</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                <li class="breadcrumb-item text-primary active" aria-current="page">Contact</li>
            </ol>
        </nav>
    </div>
</div>
<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h6 class="section-title bg-white text-center text-primary px-3">Contact Us</h6>
            <h1 class="display-6 mb-4">If You Have Any Query, Please Feel Free Contact Us</h1>
        </div>
        <div class="row g-0 justify-content-center">
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.5s">
                <p class="text-center mb-4">Silakan isi formulir berikut untuk menghubungi Kassandra WiFi. Pesan Anda
                    akan langsung diteruskan kepada tim kami melalui Telegram.</p>
                <form id="contactForm" method="post" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Lengkap"
                                    maxlength="100" required>
                                <label for="nama">Nama Lengkap</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="tel" class="form-control" id="no_hp" name="no_hp"
                                    placeholder="Contoh: 6284474228" maxlength="20" pattern="[0-9+(). -]{8,20}"
                                    required>
                                <label for="no_hp">Nomor HP / WhatsApp</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Alamat"
                                    maxlength="500" required>
                                <label for="alamat">Alamat</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea style="height:100pt;" class="form-control" id="pesan" name="pesan"
                                    placeholder="Tuliskan pesan kamu" maxlength="4000" required></textarea>
                                <label for="pesan">Tuliskan Pesan Kamu</label>
                            </div>
                        </div>
                        <div class="col-12 text-center">
                            <button class="btn btn-primary rounded-pill py-3 px-5" type="submit" id="btnKirim">
                                <i class="fa fa-paper-plane me-2"></i>Kirim Pesan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('contactForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = this;
    const button = document.getElementById('btnKirim');
    const originalText = button.innerHTML;
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    button.disabled = true;
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
    try {
        const response = await fetch('<?= site_url("landingpage/kirim_pesan") ?>', {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const result = await response.json();
        if (result.csrf_name && result.csrf_hash) {
            const csrfInput = form.querySelector('input[name="' + result.csrf_name + '"]');
            if (csrfInput) {
                csrfInput.value = result.csrf_hash;
            }
        }
        if (!response.ok || !result.status) {
            throw new Error(result.message || 'Pesan gagal dikirim.');
        }
        form.reset();
        if (typeof Swal !== 'undefined') {
            await Swal.fire({
                icon: 'success',
                title: 'Pesan Berhasil Dikirim!',
                text: result.message,
                confirmButtonText: 'OK',
                confirmButtonColor: '#198754'
            });
        } else {
            alert(result.message);
        }
    } catch (error) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Mengirim Pesan!',
                text: error.message || 'Terjadi kesalahan saat mengirim pesan.',
                confirmButtonText: 'OK'
            });
        } else {
            alert(error.message || 'Terjadi kesalahan saat mengirim pesan.');
        }
    } finally {
        button.disabled = false;
        button.innerHTML = originalText;
    }
});
</script>
<div class="container-xxl pt-5 px-0 wow fadeIn" data-wow-delay="0.1s">
    <iframe class="w-100 mb-n2" style="height:450px;"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d252881.1514391924!2d111.52941495!3d-7.9712315!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e790b859cfee851%3A0x3027a76e352bea0!2sKabupaten%20Ponorogo%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1669501949328!5m2!1sid!2sid"
        frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
</div>
<?= $this->include('landingpage/footer') ?>