<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\Pelanggan_m;
use CodeIgniter\HTTP\ResponseInterface;
use PHPMailer\PHPMailer\PHPMailer;
use Throwable;

class Pelanggan extends BaseController
{
    protected Pelanggan_m $Pelanggan_m;

    // KONFIGURASI EMAIL
    protected string $emailPengirim = 'wifi@kassandra.my.id';
    protected string $namaPengirim = 'Kassandra WiFi';

    // KONFIGURASI TELEGRAM ADMIN
    // Gunakan token BOT BARU, jangan gunakan token lama yang telah terekspos.
    protected string $telegramBotToken = '1306451202:AAHguI0JNC-YbiH-WWtKOFbUZD1klCqigjE';
    protected string $telegramChatID = '-1001769208109';

    // KONFIGURASI TELEGRAM NOTIFIKASI LOKASI
    protected string $telegramBotTokenMaps = '1306451202:AAHguI0JNC-YbiH-WWtKOFbUZD1klCqigjE';
    protected string $telegramChatIDMaps = '-1001769208109';

    // GOOGLE MAPS STATIC API KEY
    protected string $googleMapsApiKey = 'AIzaSyAo1o7UQmN2dVZ718qNqruhTFqkpFPuIws&callback=initMap';

    protected string $urlLogin = 'https://wifi.kassandra.my.id';
    protected string $urlIklan1 = 'https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/iklan1.jpg';
    protected string $urlKassandra = 'https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/kassandra.jpg';
    protected string $urlIklan3 = 'https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/iklan3.jpg';
    protected string $urlPayment = 'https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/payment.png';
    protected string $urlWifi = 'https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/wifi.png';

    public function __construct()
    {
        date_default_timezone_set('Asia/Jakarta');
        $this->Pelanggan_m = new Pelanggan_m();
        helper(['url', 'form']);
    }

    public function index()
    {
        return view('admin/pelanggan');
    }

    private function json(bool $status, string $message, $data = [], int $httpCode = 200): ResponseInterface
    {
        return $this->response->setStatusCode($httpCode)->setJSON([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ]);
    }

    private function dataPermintaan(): array
    {
        $contentType = strtolower(trim($this->request->getHeaderLine('Content-Type')));
        $rawBody = trim((string) $this->request->getBody());

        if ($rawBody !== '' && (
            strpos($contentType, 'application/json') !== false ||
            strpos($rawBody, '{') === 0 ||
            strpos($rawBody, '[') === 0
        )) {
            $decoded = json_decode($rawBody, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }

            $formData = [];
            parse_str($rawBody, $formData);

            if ($formData !== []) {
                return $formData;
            }

            log_message(
                'warning',
                '[Pelanggan::dataPermintaan] Body request tidak dapat diparse. Content-Type=' . $contentType
            );
        }

        $post = $this->request->getPost();

        if (is_array($post) && $post !== []) {
            return $post;
        }

        $rawInput = $this->request->getRawInput();

        if (is_array($rawInput) && $rawInput !== []) {
            return $rawInput;
        }

        if ($rawBody !== '') {
            $formData = [];
            parse_str($rawBody, $formData);

            if ($formData !== []) {
                return $formData;
            }
        }

        return [];
    }

    private function validasiPelanggan(array $data, bool $baru, string $id = ''): array
    {
        $nama = trim((string) ($data['nama'] ?? ''));
        $alamat = trim((string) ($data['alamat'] ?? ''));
        $noHp = trim((string) ($data['no_hp'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $idPaket = trim((string) ($data['id_paket'] ?? ''));
        $tanggal = trim((string) ($data['terdaftar_mulai'] ?? ''));
        $status = trim((string) ($data['status_plg'] ?? 'Aktif'));
        $latitude = trim((string) ($data['latitude'] ?? ''));
        $longitude = trim((string) ($data['longitude'] ?? ''));

        if ($nama === '' || $alamat === '' || $noHp === '' || $idPaket === '') {
            throw new \InvalidArgumentException('Nama, alamat, nomor HP, dan paket wajib diisi.');
        }

        if (strlen($noHp) > 15) {
            throw new \InvalidArgumentException('Nomor HP maksimal 15 karakter sesuai database.');
        }

        if ($email === '') {
            throw new \InvalidArgumentException('Email wajib diisi sesuai struktur database pelanggan.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Format email tidak valid.');
        }

        if ($this->Pelanggan_m->cekDuplikat('no_hp', $noHp, $baru ? null : $id)) {
            throw new \InvalidArgumentException('Nomor HP sudah digunakan pelanggan lain.');
        }

        if ($this->Pelanggan_m->cekDuplikat('email', $email, $baru ? null : $id)) {
            throw new \InvalidArgumentException('Email sudah digunakan pelanggan lain.');
        }

        if (!in_array($status, ['Aktif', 'Disable'], true)) {
            throw new \InvalidArgumentException('Status pelanggan tidak valid.');
        }

        if ($tanggal === '') {
            $tanggal = date('Y-m-d');
        }

        $date = \DateTime::createFromFormat('Y-m-d', $tanggal);

        if (!$date || $date->format('Y-m-d') !== $tanggal) {
            throw new \InvalidArgumentException('Tanggal terdaftar harus berformat YYYY-MM-DD.');
        }

        if (
            ($latitude !== '' && !is_numeric($latitude)) ||
            ($longitude !== '' && !is_numeric($longitude))
        ) {
            throw new \InvalidArgumentException('Latitude dan longitude harus berupa angka.');
        }

        if (($latitude === '') xor ($longitude === '')) {
            throw new \InvalidArgumentException('Latitude dan longitude harus diisi berpasangan.');
        }

        if ($latitude === '') {
            $latitude = '-7.865064567444242';
            $longitude = '111.49539222618237';
        }

        $paket = $this->Pelanggan_m->daftarPaket();
        $paketValid = false;

        foreach ($paket as $item) {
            if ((string) $item['id_paket'] === $idPaket) {
                $paketValid = true;
                break;
            }
        }

        if (!$paketValid) {
            throw new \InvalidArgumentException('Paket internet yang dipilih tidak ditemukan.');
        }

        $hasil = [
            'nama' => $nama,
            'alamat' => $alamat,
            'no_hp' => $noHp,
            'terdaftar_mulai' => $tanggal,
            'email' => $email,
            'id_paket' => $idPaket,
            'status_plg' => $status,
            'level' => 'PLG',
            'id_token' => '',
            'catatan' => ''
        ];

        $password = (string) ($data['password'] ?? '');

        if ($baru) {
            if (strlen($password) < 6) {
                throw new \InvalidArgumentException('Password pelanggan baru minimal 6 karakter.');
            }

            $hasil['password'] = md5($password);
        } elseif ($password !== '') {
            if (strlen($password) < 6) {
                throw new \InvalidArgumentException('Password baru minimal 6 karakter.');
            }

            $hasil['password'] = md5($password);
        }

        return [
            $hasil,
            [
                'latitude' => $latitude,
                'longitude' => $longitude
            ]
        ];
    }

    private function escapeHtml($value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }

    private function templateEmail(string $isi): string
    {
        return '
        <div style="font-family:Roboto,Arial,sans-serif;color:#222;max-width:650px;margin:auto;">
            <div style="border:1px dashed #253f59;background:lavender;padding:20px;font-size:15px;line-height:1.8;">
                ' . $isi . '
                <p style="text-align:center;margin-top:25px;">
                    <a href="' . $this->urlLogin . '" target="_blank"
                       style="color:#fff;background-color:#589bf2;border-radius:15px;padding:12px 24px;text-decoration:none;">
                        <b>Login Aplikasi KassandraWiFi</b>
                    </a>
                </p>
            </div>
            <div style="padding:15px;text-align:center;">
                <img src="' . $this->urlIklan1 . '" style="width:35%;max-width:220px;">
                <img src="' . $this->urlKassandra . '" style="width:60%;max-width:350px;">
                <br>
                <img src="' . $this->urlIklan3 . '" style="width:35%;max-width:220px;">
                <img src="' . $this->urlPayment . '" style="width:60%;max-width:350px;">
            </div>
            <p style="font-size:14px;text-align:center;">
                <i>Pesan ini dikirim otomatis oleh system aplikasi KassandraWiFi</i>
                <br>
                <img src="' . $this->urlWifi . '" style="max-width:150px;">
                <br><b>~ wifi@kassandra.my.id ~</b>
            </p>
        </div>';
    }

    private function kirimEmail(string $emailTujuan, string $namaTujuan, string $subject, string $body): bool
    {
        try {
            if (!filter_var($emailTujuan, FILTER_VALIDATE_EMAIL)) {
                log_message('warning', '[Pelanggan::kirimEmail] Email tujuan tidak valid.');
                return false;
            }

            $mail = new PHPMailer(true);

            // Konfigurasi SMTP dapat diaktifkan jika diperlukan.
            // Semua pengaturan tetap berada langsung di controller.
            //
            // $mail->isSMTP();
            // $mail->Host = 'smtp.gmail.com';
            // $mail->SMTPAuth = true;
            // $mail->Username = 'EMAIL_SMTP';
            // $mail->Password = 'PASSWORD_SMTP';
            // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            // $mail->Port = 587;

            $mail->CharSet = 'UTF-8';
            $mail->setFrom($this->emailPengirim, $this->namaPengirim);
            $mail->addAddress($emailTujuan, $namaTujuan);
            $mail->Subject = $subject;
            $mail->isHTML(true);
            $mail->Body = $body;
            $mail->AltBody = strip_tags(str_replace('<br>', "\n", $body));

            return $mail->send();
        } catch (Throwable $e) {
            log_message('error', '[Pelanggan::kirimEmail] ' . $e->getMessage());
            return false;
        }
    }

    private function emailPendaftaran(array $data, string $password): bool
    {
        $nama = $this->escapeHtml($data['nama']);
        $alamat = $this->escapeHtml($data['alamat']);
        $noHp = $this->escapeHtml($data['no_hp']);
        $email = $this->escapeHtml($data['email']);
        $paket = $this->escapeHtml($data['paket'] ?? $data['id_paket']);
        $passwordHtml = $this->escapeHtml($password);

        $isi = '
            <p>Selamat <b>' . $nama . '</b>, Anda berhasil mendaftar Kassandra WiFi.</p>
            <p>Pemasangan baru wifi akan dilakukan secepatnya 1 sampai 3 hari setelah proses pendaftaran.</p>
            <p>Kami memberikan layanan hotspot wifi unlimited 24 jam non stop tanpa lemot kecuali saat wifi down.</p>
            <p>Gunakan Aplikasi KassandraWiFi untuk selalu memantau tagihan anda dan juga melihat informasi terupdate dari admin.</p>
            <br>
            Berikut kami sampaikan informasi data pendaftaran Anda:
            <br><br>
            Nama : ' . $nama . '
            <br>Alamat : ' . $alamat . '
            <br>No HP : ' . $noHp . '
            <br>Paket internet : ' . $paket . '
            <br>Email : ' . $email . '
            <br>Password : ' . $passwordHtml . '
            <br>Status : Aktif
        ';

        return $this->kirimEmail(
            $data['email'],
            $data['nama'],
            'Selamat ' . $data['nama'] . ' Anda berhasil mendaftar',
            $this->templateEmail($isi)
        );
    }

    private function emailUpdatePelanggan(array $data): bool
    {
        $nama = $this->escapeHtml($data['nama']);
        $alamat = $this->escapeHtml($data['alamat']);
        $noHp = $this->escapeHtml($data['no_hp']);
        $email = $this->escapeHtml($data['email']);
        $paket = $this->escapeHtml($data['paket'] ?? $data['id_paket']);
        $status = $this->escapeHtml($data['status_plg']);

        $isi = '
            <p>Berhasil memperbarui data pelanggan dengan data sebagai berikut:</p>
            <br>
            Nama : ' . $nama . '
            <br>Alamat : ' . $alamat . '
            <br>No HP : ' . $noHp . '
            <br>Paket internet : ' . $paket . '
            <br>Email : ' . $email . '
            <br>Status : ' . $status . '
        ';

        return $this->kirimEmail(
            $data['email'],
            $data['nama'],
            'Selamat ' . $data['nama'] . ' Anda berhasil memperbarui data',
            $this->templateEmail($isi)
        );
    }

    private function emailPasswordBaru(array $data, string $password): bool
    {
        $nama = $this->escapeHtml($data['nama']);
        $passwordHtml = $this->escapeHtml($password);

        $isi = '
            <p>Berhasil mengganti password, berikut informasi akun Anda:</p>
            <br>
            Nama : ' . $nama . '
            <br>Password baru : ' . $passwordHtml . '
        ';

        return $this->kirimEmail(
            $data['email'],
            $data['nama'],
            'Selamat ' . $data['nama'] . ' Password Anda berhasil diganti',
            $this->templateEmail($isi)
        );
    }

    private function kirimTelegram(string $pesan): bool
    {
        try {
            if (
                $this->telegramBotToken === '' ||
                $this->telegramBotToken === 'ISI_TOKEN_BOT_TELEGRAM_BARU' ||
                $this->telegramChatID === ''
            ) {
                log_message('warning', '[Pelanggan::kirimTelegram] Token atau Chat ID Telegram belum diisi.');
                return false;
            }

            $url = 'https://api.telegram.org/bot' . $this->telegramBotToken . '/sendMessage';

            $ch = curl_init($url);

            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => [
                    'chat_id' => $this->telegramChatID,
                    'text' => $pesan
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 20
            ]);

            $result = curl_exec($ch);
            $error = curl_error($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            curl_close($ch);

            if ($result === false || $error !== '') {
                log_message('error', '[Pelanggan::kirimTelegram] cURL error: ' . $error);
                return false;
            }

            $response = json_decode($result, true);

            if ($httpCode !== 200 || empty($response['ok'])) {
                log_message('error', '[Pelanggan::kirimTelegram] Telegram error: ' . $result);
                return false;
            }

            return true;
        } catch (Throwable $e) {
            log_message('error', '[Pelanggan::kirimTelegram] ' . $e->getMessage());
            return false;
        }
    }

    private function kirimTelegramLokasi(array $data, string $latitude, string $longitude): bool
    {
        $filePeta = null;
        try {
            if ($this->telegramBotTokenMaps === '' || $this->telegramChatIDMaps === '') {
                log_message('error', '[Pelanggan::kirimTelegramLokasi] Token bot atau Chat ID Telegram Maps kosong.');
                return false;
            }

            // API key Static Maps hanya berupa key. Buang query tambahan jika terlanjur tersimpan.
            $apiKey = trim(explode('&', $this->googleMapsApiKey)[0]);
            if ($apiKey === '' || strpos($apiKey, 'ISI_GOOGLE_MAPS_API_KEY') !== false) {
                log_message('error', '[Pelanggan::kirimTelegramLokasi] Google Maps Static API key belum valid/diisi.');
                return false;
            }

            if (!is_numeric($latitude) || !is_numeric($longitude) ||
                (float) $latitude < -90 || (float) $latitude > 90 ||
                (float) $longitude < -180 || (float) $longitude > 180) {
                log_message('error', '[Pelanggan::kirimTelegramLokasi] Koordinat tidak valid.');
                return false;
            }

            $mapsImageUrl = 'https://maps.googleapis.com/maps/api/staticmap?' . http_build_query([
                'center' => $latitude . ',' . $longitude,
                'zoom' => 16,
                'size' => '600x300',
                'maptype' => 'roadmap',
                'markers' => 'color:red|label:L|' . $latitude . ',' . $longitude,
                'key' => $apiKey
            ]);

            // Download image dari Google terlebih dahulu; Telegram menerima file gambar,
            // bukan URL Google yang harus diunduh ulang oleh server Telegram.
            $chMaps = curl_init($mapsImageUrl);
            curl_setopt_array($chMaps, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS => 3,
                CURLOPT_CONNECTTIMEOUT => 15,
                CURLOPT_TIMEOUT => 35,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_USERAGENT => 'CI4-KassandraWiFi/1.0'
            ]);
            $imageBytes = curl_exec($chMaps);
            $mapsCurlError = curl_error($chMaps);
            $mapsHttpCode = (int) curl_getinfo($chMaps, CURLINFO_HTTP_CODE);
            $mapsContentType = (string) curl_getinfo($chMaps, CURLINFO_CONTENT_TYPE);
            curl_close($chMaps);

            if ($imageBytes === false || $mapsCurlError !== '') {
                log_message('error', '[Pelanggan::kirimTelegramLokasi] Google Static Maps cURL error: ' . $mapsCurlError);
                return false;
            }

            if ($mapsHttpCode !== 200 || stripos($mapsContentType, 'image/') !== 0 || strlen($imageBytes) < 1000) {
                // Hindari mencatat URL lengkap karena URL berisi API key.
                log_message('error', '[Pelanggan::kirimTelegramLokasi] Google Static Maps gagal. HTTP=' .
                    $mapsHttpCode . ', Content-Type=' . $mapsContentType . ', Bytes=' . strlen($imageBytes) .
                    ', Response=' . substr(strip_tags((string) $imageBytes), 0, 500));
                return false;
            }

            $filePeta = tempnam(sys_get_temp_dir(), 'kassandra_maps_');
            if ($filePeta === false || file_put_contents($filePeta, $imageBytes) === false) {
                log_message('error', '[Pelanggan::kirimTelegramLokasi] Gagal membuat file sementara gambar peta.');
                return false;
            }
            unset($imageBytes);

            $tanggalWaktu = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta')))
                ->format('d F Y / H:i:s');

            $pesan = "Pelanggan memperbarui lokasi Maps:\n";
            $pesan .= 'Tanggal / Waktu (WIB): ' . $tanggalWaktu . "\n";
            $pesan .= 'ID Pelanggan: ' . ($data['id_pelanggan'] ?? '-') . "\n";
            $pesan .= 'Nama: ' . ($data['nama'] ?? '-') . "\n";
            $pesan .= 'Alamat: ' . ($data['alamat'] ?? '-') . "\n";
            $pesan .= 'Latitude: ' . $latitude . "\n";
            $pesan .= 'Longitude: ' . $longitude;

            $telegramUrl = 'https://api.telegram.org/bot' . $this->telegramBotTokenMaps . '/sendPhoto';
            $chTelegram = curl_init($telegramUrl);
            curl_setopt_array($chTelegram, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => [
                    'chat_id' => $this->telegramChatIDMaps,
                    'photo' => new \CURLFile($filePeta, 'image/png', 'lokasi-pelanggan.png'),
                    'caption' => $pesan
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 15,
                CURLOPT_TIMEOUT => 45,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2
            ]);

            $telegramResult = curl_exec($chTelegram);
            $telegramCurlError = curl_error($chTelegram);
            $telegramHttpCode = (int) curl_getinfo($chTelegram, CURLINFO_HTTP_CODE);
            curl_close($chTelegram);

            if ($telegramResult === false || $telegramCurlError !== '') {
                log_message('error', '[Pelanggan::kirimTelegramLokasi] Telegram cURL error: ' . $telegramCurlError);
                return false;
            }

            $telegramResponse = json_decode((string) $telegramResult, true);
            if ($telegramHttpCode !== 200 || !is_array($telegramResponse) || empty($telegramResponse['ok'])) {
                log_message('error', '[Pelanggan::kirimTelegramLokasi] Telegram sendPhoto gagal. HTTP=' .
                    $telegramHttpCode . ', Response=' . substr((string) $telegramResult, 0, 1000));
                return false;
            }

            log_message('info', '[Pelanggan::kirimTelegramLokasi] Foto peta berhasil dikirim ke Telegram. ID=' .
                ($data['id_pelanggan'] ?? '-'));
            return true;
        } catch (Throwable $e) {
            log_message('error', '[Pelanggan::kirimTelegramLokasi] Exception: ' . $e->getMessage());
            return false;
        } finally {
            if ($filePeta !== null && is_file($filePeta)) {
                @unlink($filePeta);
            }
        }
    }

    public function apiDaftar()
    {
        try {
            return $this->json(true, 'Data pelanggan berhasil dimuat.', [
                'pelanggan' => $this->Pelanggan_m->daftarPelanggan(),
                'paket' => $this->Pelanggan_m->daftarPaket()
            ]);
        } catch (Throwable $e) {
            log_message('error', '[Pelanggan::apiDaftar] ' . $e->getMessage());
            return $this->json(false, 'Gagal mengambil data pelanggan.', [], 500);
        }
    }

    public function apiDetail($id = null)
    {
        try {
            $id = trim((string) $id);

            if ($id === '') {
                return $this->json(false, 'ID pelanggan tidak valid.', [], 400);
            }

            $data = $this->Pelanggan_m->detailPelanggan($id);

            if (!$data) {
                return $this->json(false, 'Data pelanggan tidak ditemukan.', [], 404);
            }

            return $this->json(true, 'Detail pelanggan berhasil dimuat.', [
                'pelanggan' => $data
            ]);
        } catch (Throwable $e) {
            log_message('error', '[Pelanggan::apiDetail] ' . $e->getMessage());
            return $this->json(false, 'Gagal mengambil detail pelanggan.', [], 500);
        }
    }

    public function apiSimpan()
    {
        try {
            $payload = $this->dataPermintaan();

            if ($payload === []) {
                return $this->json(false, 'Data request kosong atau format form tidak dikenali.', [], 400);
            }

            [$data, $koordinat] = $this->validasiPelanggan($payload, true);

            if (!$this->Pelanggan_m->simpanPelanggan($data, $koordinat)) {
                return $this->json(false, 'Pelanggan gagal disimpan.', [], 500);
            }

            // Notifikasi dilakukan setelah transaksi database berhasil.
            $detail = $this->Pelanggan_m->detailPelanggan(
                (string) ($data['id_pelanggan'] ?? '')
            );

            // Model membuat ID pelanggan sendiri, ambil data terakhir berdasarkan email.
            if (!$detail) {
                $detail = $this->Pelanggan_m->detailPelangganByEmail($data['email']);
            }

            if ($detail) {
                $detail['paket'] = $detail['paket'] ?? $data['id_paket'];
                $this->emailPendaftaran($detail, (string) ($payload['password'] ?? ''));
            }

            return $this->json(true, 'Pelanggan berhasil ditambahkan.');
        } catch (\InvalidArgumentException $e) {
            return $this->json(false, $e->getMessage(), [], 422);
        } catch (Throwable $e) {
            log_message('error', '[Pelanggan::apiSimpan] ' . $e->getMessage());
            return $this->json(false, 'Terjadi kesalahan saat menyimpan pelanggan. Periksa log CI4 untuk detail database.', [], 500);
        }
    }

    public function apiUbah($id = null)
    {
        try {
            $id = trim((string) $id);

            $lama = $this->Pelanggan_m->detailPelanggan($id);

            if ($id === '' || !$lama) {
                return $this->json(false, 'Data pelanggan tidak ditemukan.', [], 404);
            }

            $payload = $this->dataPermintaan();

            if ($payload === []) {
                return $this->json(false, 'Data request kosong atau format form tidak dikenali.', [], 400);
            }

            [$data, $koordinat] = $this->validasiPelanggan($payload, false, $id);

            $koordinatBerubah =
                (string) ($lama['latitude'] ?? '') !== (string) $koordinat['latitude'] ||
                (string) ($lama['longitude'] ?? '') !== (string) $koordinat['longitude'];

            if (!$this->Pelanggan_m->ubahPelanggan($id, $data, $koordinat)) {
                return $this->json(false, 'Data pelanggan gagal diperbarui.', [], 500);
            }

            $detail = $this->Pelanggan_m->detailPelanggan($id);

            if ($detail) {
                $detail['paket'] = $detail['paket'] ?? $data['id_paket'];

                // Telegram pemberitahuan perubahan data pelanggan.
                $pesan = "Update Data Pelanggan:\n";
                $pesan .= 'Tanggal / Waktu: ' . date('d F Y / H:i:s', time()) . "\n\n";
                $pesan .= 'ID Pelanggan: ' . $id . "\n";
                $pesan .= 'Nama: ' . $detail['nama'] . "\n";
                $pesan .= 'Alamat: ' . $detail['alamat'] . "\n";
                $pesan .= 'No HP: ' . $detail['no_hp'] . "\n";
                $pesan .= 'Email: ' . $detail['email'] . "\n";
                $pesan .= 'Paket: ' . ($detail['paket'] ?? $detail['id_paket']) . "\n";
                $pesan .= 'Status: ' . $detail['status_plg'];

                $this->kirimTelegram($pesan);

                // Email pemberitahuan perubahan data.
                $this->emailUpdatePelanggan($detail);

            }

            return $this->json(true, 'Data pelanggan berhasil diperbarui.');
        } catch (\InvalidArgumentException $e) {
            return $this->json(false, $e->getMessage(), [], 422);
        } catch (Throwable $e) {
            log_message('error', '[Pelanggan::apiUbah] ID=' . (string) $id . ' | ' . $e->getMessage());
            return $this->json(false, 'Terjadi kesalahan saat memperbarui pelanggan. Periksa log CI4 untuk detail database.', [], 500);
        }
    }

    /**
     * Update koordinat Maps pelanggan melalui endpoint khusus.
     * Route contoh: POST /admin/pelanggan/api/maps/(:segment)
     * Payload: latitude, longitude
     */
    public function apiUbahMaps($id = null)
    {
        $db = null;

        try {
            $id = trim((string) $id);
            if ($id === '') {
                return $this->json(false, 'ID pelanggan tidak valid.', [], 400);
            }

            $payload = $this->dataPermintaan();
            $latitude = trim((string) ($payload['latitude'] ?? ''));
            $longitude = trim((string) ($payload['longitude'] ?? ''));

            if ($latitude === '' || $longitude === '' || !is_numeric($latitude) || !is_numeric($longitude)) {
                return $this->json(false, 'Latitude dan longitude wajib diisi dengan angka.', [], 422);
            }

            if ((float) $latitude < -90 || (float) $latitude > 90 || (float) $longitude < -180 || (float) $longitude > 180) {
                return $this->json(false, 'Koordinat latitude atau longitude berada di luar rentang yang valid.', [], 422);
            }

            $detailLama = $this->Pelanggan_m->detailPelanggan($id);
            if (!$detailLama) {
                return $this->json(false, 'Data pelanggan tidak ditemukan.', [], 404);
            }

            $db = \Config\Database::connect('apk_internet');
            $idMaps = trim((string) ($detailLama['id_maps'] ?? ''));
            if ($idMaps === '') {
                return $this->json(false, 'ID Maps pelanggan tidak ditemukan.', [], 422);
            }

            $db->transBegin();
            $db->table('tb_maps')->where('id_maps', $idMaps)->update([
                'latitude' => $latitude,
                'longitude' => $longitude
            ]);

            if ($db->transStatus() === false) {
                $db->transRollback();
                return $this->json(false, 'Gagal menyimpan koordinat Maps pelanggan.', [], 500);
            }
            $db->transCommit();

            $detail = $this->Pelanggan_m->detailPelanggan($id);
            if (!$detail) {
                $detail = $detailLama;
            }
            $detail['latitude'] = $latitude;
            $detail['longitude'] = $longitude;

            // Kirim foto peta ke Telegram setelah update DB sukses.
            $telegramMapsTerkirim = $this->kirimTelegramLokasi($detail, $latitude, $longitude);

            return $this->json(true, $telegramMapsTerkirim
                ? 'Maps pelanggan berhasil diperbarui dan peta berhasil dikirim ke Telegram.'
                : 'Maps pelanggan berhasil diperbarui, tetapi Telegram gagal mengirim peta. Periksa log CI4.',
                ['telegram_maps_terkirim' => $telegramMapsTerkirim]
            );
        } catch (Throwable $e) {
            if ($db !== null && $db->transStatus() !== false) {
                $db->transRollback();
            }
            log_message('error', '[Pelanggan::apiUbahMaps] ID=' . (string) $id . ' | ' . $e->getMessage());
            return $this->json(false, 'Terjadi kesalahan saat memperbarui Maps pelanggan.', [], 500);
        }
    }

    public function apiUbahStatus($id = null)
    {
        try {
            $data = $this->dataPermintaan();

            if ($data === []) {
                return $this->json(false, 'Data request kosong atau format form tidak dikenali.', [], 400);
            }

            $status = trim((string) ($data['status_plg'] ?? ''));

            if (!in_array($status, ['Aktif', 'Disable'], true)) {
                return $this->json(false, 'Status harus Aktif atau Disable.', [], 422);
            }

            if (!$this->Pelanggan_m->detailPelanggan((string) $id)) {
                return $this->json(false, 'Data pelanggan tidak ditemukan.', [], 404);
            }

            $this->Pelanggan_m->ubahStatusPelanggan((string) $id, $status);

            return $this->json(true, 'Status pelanggan berhasil diperbarui.');
        } catch (Throwable $e) {
            log_message('error', '[Pelanggan::apiUbahStatus] ' . $e->getMessage());
            return $this->json(false, 'Gagal mengubah status pelanggan.', [], 500);
        }
    }

    public function apiUbahPassword($id = null)
    {
        try {
            $id = trim((string) $id);
            $lama = $this->Pelanggan_m->detailPelanggan($id);

            if ($id === '' || !$lama) {
                return $this->json(false, 'Data pelanggan tidak ditemukan.', [], 404);
            }

            $payload = $this->dataPermintaan();
            $password = (string) ($payload['password'] ?? '');

            if (strlen($password) < 6) {
                return $this->json(false, 'Password baru minimal 6 karakter.', [], 422);
            }

            $dataUpdate = [
                'password' => md5($password)
            ];

            if (!$this->Pelanggan_m->ubahPasswordPelanggan($id, $dataUpdate)) {
                return $this->json(false, 'Gagal mengubah password pelanggan.', [], 500);
            }

            $this->emailPasswordBaru($lama, $password);

            return $this->json(true, 'Password pelanggan berhasil diperbarui.');
        } catch (Throwable $e) {
            log_message('error', '[Pelanggan::apiUbahPassword] ID=' . (string) $id . ' | ' . $e->getMessage());
            return $this->json(false, 'Terjadi kesalahan saat mengganti password pelanggan.', [], 500);
        }
    }

    // Alias untuk kompatibilitas route lama.
    public function api_ubah_password($id = null)
    {
        return $this->apiUbahPassword($id);
    }

    public function apiHapus($id = null)
    {
        try {
            $id = trim((string) $id);

            if ($id === '') {
                return $this->json(false, 'ID pelanggan tidak valid.', [], 400);
            }

            if (!$this->Pelanggan_m->detailPelanggan($id)) {
                return $this->json(false, 'Data pelanggan tidak ditemukan.', [], 404);
            }

            $this->Pelanggan_m->hapusPelanggan($id);

            return $this->json(true, 'Pelanggan berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('error', '[Pelanggan::apiHapus] ' . $e->getMessage());
            return $this->json(false, 'Gagal menghapus pelanggan.', [], 500);
        }
    }
}