<?php
namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\Pelanggan\Profil_m;
use CodeIgniter\HTTP\ResponseInterface;
use PHPMailer\PHPMailer\PHPMailer;
use Throwable;

class Profil extends BaseController
{
    protected Profil_m $profilModel;

    protected string $emailPengirim = 'wifi@kassandra.my.id';
    protected string $namaPengirim = 'Kassandra WiFi';

    protected string $telegramBotToken = '1306451202:AAHguI0JNC-YbiH-WWtKOFbUZD1klCqigjE';
    protected string $telegramChatID = '-1001769208109';

    protected string $urlLogin = 'https://wifi.kassandra.my.id';
    protected string $urlWifi = 'https://wifi.kassandra.my.id/assets/images/logo.png';

    public function __construct()
    {
        $this->profilModel = new Profil_m();
        helper(['url', 'form']);
    }

    private function idPelanggan()
    {
        return session()->get('id_pelanggan');
    }

    private function jsonResponse(bool $status, string $message, $data = null, int $httpCode = 200): ResponseInterface
    {
        return $this->response
            ->setStatusCode($httpCode)
            ->setContentType('application/json')
            ->setJSON([
                'status' => $status,
                'message' => $message,
                'data' => $data
            ]);
    }

    private function inputData(): array
    {
        $json = $this->request->getJSON(true);

        if (is_array($json)) {
            return $json;
        }

        $raw = $this->request->getRawInput();

        if (is_array($raw) && !empty($raw)) {
            return $raw;
        }

        return $this->request->getPost();
    }

    public function index()
    {
        if (!$this->idPelanggan()) {
            return redirect()->to(base_url('login'));
        }

        return view('pelanggan/profil', [
            'title' => 'Profil Pelanggan',
            'pagetitle' => 'Layanan Pelanggan'
        ]);
    }

    public function apiDetail()
    {
        try {
            $idPelanggan = $this->idPelanggan();

            if (!$idPelanggan) {
                return $this->jsonResponse(false, 'Sesi pelanggan tidak valid. Silakan login kembali.', null, 401);
            }

            $data = $this->profilModel->detailProfil((string) $idPelanggan);

            if (!$data) {
                return $this->jsonResponse(false, 'Data profil pelanggan tidak ditemukan.', null, 404);
            }

            return $this->jsonResponse(true, 'Data profil berhasil dimuat.', [
                'profil' => $data
            ]);
        } catch (Throwable $e) {
            log_message('error', '[Profil Pelanggan Detail] ' . $e->getMessage());

            return $this->jsonResponse(false, 'Terjadi kesalahan saat mengambil data profil.', null, 500);
        }
    }

    public function apiUbah()
    {
        try {
            $idPelanggan = $this->idPelanggan();

            if (!$idPelanggan) {
                return $this->jsonResponse(false, 'Sesi pelanggan tidak valid. Silakan login kembali.', null, 401);
            }

            $input = $this->inputData();

            $data = [
                'nama' => trim((string) ($input['nama'] ?? '')),
                'alamat' => trim((string) ($input['alamat'] ?? '')),
                'no_hp' => trim((string) ($input['no_hp'] ?? '')),
                'email' => trim((string) ($input['email'] ?? ''))
            ];

            $rules = [
                'nama' => 'required|min_length[3]|max_length[100]',
                'alamat' => 'required|min_length[5]|max_length[255]',
                'no_hp' => 'required|min_length[8]|max_length[20]',
                'email' => 'required|valid_email|max_length[100]'
            ];

            if (!$this->validateData($data, $rules)) {
                return $this->jsonResponse(false, 'Periksa kembali data profil yang Anda masukkan.', [
                    'errors' => $this->validator->getErrors()
                ], 422);
            }

            foreach (['email', 'no_hp'] as $field) {
                if ($this->profilModel->cekDuplikat($field, $data[$field], (string) $idPelanggan)) {
                    return $this->jsonResponse(false, ucfirst($field) . ' sudah digunakan pelanggan lain.', [
                        'field' => $field
                    ], 409);
                }
            }

            $profilLama = $this->profilModel->detailProfil((string) $idPelanggan);

            if (!$profilLama) {
                return $this->jsonResponse(false, 'Data profil pelanggan tidak ditemukan.', null, 404);
            }

            if (!$this->profilModel->ubahProfil((string) $idPelanggan, $data)) {
                return $this->jsonResponse(false, 'Profil gagal diperbarui.', null, 500);
            }

            // Notifikasi internal backend. Statusnya tidak dikirim ke pelanggan.
            $this->kirimEmailProfil($data, $profilLama);
            $this->kirimTelegramAdmin($idPelanggan, $profilLama, $data);

            return $this->jsonResponse(true, 'Profil berhasil diperbarui.', null);
        } catch (Throwable $e) {
            log_message('error', '[Profil Pelanggan Update] ' . $e->getMessage());

            return $this->jsonResponse(false, 'Terjadi kesalahan saat menyimpan profil. Silakan coba kembali.', null, 500);
        }
    }

    public function apiUbahMaps()
    {
        try {
            $idPelanggan = $this->idPelanggan();

            if (!$idPelanggan) {
                return $this->jsonResponse(false, 'Sesi pelanggan tidak valid. Silakan login kembali.', null, 401);
            }

            $input = $this->inputData();

            $data = [
                'latitude' => trim((string) ($input['latitude'] ?? '')),
                'longitude' => trim((string) ($input['longitude'] ?? ''))
            ];

            $rules = [
                'latitude' => 'required|decimal|greater_than_equal_to[-90]|less_than_equal_to[90]',
                'longitude' => 'required|decimal|greater_than_equal_to[-180]|less_than_equal_to[180]'
            ];

            if (!$this->validateData($data, $rules)) {
                return $this->jsonResponse(false, 'Latitude atau longitude tidak valid.', [
                    'errors' => $this->validator->getErrors()
                ], 422);
            }

            if (!$this->profilModel->ubahMapsProfil((string) $idPelanggan, $data)) {
                return $this->jsonResponse(false, 'Lokasi Maps gagal diperbarui.', null, 500);
            }

            return $this->jsonResponse(true, 'Lokasi Maps pelanggan berhasil diperbarui.', null);
        } catch (Throwable $e) {
            log_message('error', '[Profil Pelanggan Update Maps] ' . $e->getMessage());

            return $this->jsonResponse(false, 'Terjadi kesalahan saat menyimpan lokasi Maps.', null, 500);
        }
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
        $warnaBackground = '#f1f5f9';
        $warnaCard = '#ffffff';
        $warnaHeader = '#0f172a';
        $warnaAksen = '#2563eb';
        $warnaTeks = '#334155';
        $warnaFooter = '#64748b';
        $fontFamily = 'Arial,Helvetica,sans-serif';

        $gambarWifi = htmlspecialchars((string) $this->urlWifi, ENT_QUOTES, 'UTF-8');
        $urlLogin = htmlspecialchars((string) $this->urlLogin, ENT_QUOTES, 'UTF-8');

        return '<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Kassandra WiFi</title>
</head>
<body style="margin:0;padding:0;background:' . $warnaBackground . ';font-family:' . $fontFamily . ';color:' . $warnaTeks . ';">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background:' . $warnaBackground . ';">
<tr>
<td align="center" style="padding:35px 15px;">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="width:100%;max-width:600px;background:' . $warnaCard . ';border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
<tr>
<td style="padding:28px 30px;background:' . $warnaHeader . ';border-bottom:4px solid ' . $warnaAksen . ';color:#ffffff;font-size:22px;font-weight:bold;letter-spacing:1px;">
KASSANDRA WIFI
</td>
</tr>
<tr>
<td style="padding:35px 30px;background:' . $warnaCard . ';color:' . $warnaTeks . ';font-size:15px;line-height:1.8;word-wrap:break-word;">
' . $isi . '
<p style="text-align:center;margin:25px 0 10px;">
<a href="' . $urlLogin . '" target="_blank" style="display:inline-block;color:#ffffff;background-color:' . $warnaAksen . ';border-radius:8px;padding:12px 24px;text-decoration:none;font-weight:bold;">Login Aplikasi KassandraWiFi</a>
</p>
</td>
</tr>
<tr>
<td style="padding:25px 30px;background:#f8fafc;border-top:1px solid #e2e8f0;text-align:center;">
<div style="color:' . $warnaFooter . ';font-size:12px;line-height:1.7;">
Pesan ini dikirim otomatis oleh sistem aplikasi KassandraWiFi.<br>
Mohon tidak membalas email ini secara langsung.
</div>
<div style="margin-top:15px;color:' . $warnaAksen . ';font-size:14px;font-weight:bold;">
<a href="mailto:wifi@kassandra.my.id" style="color:' . $warnaAksen . ';text-decoration:none;">wifi@kassandra.my.id</a>
</div>
<img src="' . $gambarWifi . '" alt="Kassandra WiFi" width="100" style="display:block;width:100px;max-width:100px;height:auto;margin:15px auto;">
<div style="margin-top:10px;color:#94a3b8;font-size:11px;">&copy; Kassandra WiFi</div>
</td>
</tr>
</table>
</td>
</tr>
</table>
</body>
</html>';
    }

    private function kirimEmail(string $emailTujuan, string $namaTujuan, string $subject, string $body): bool
    {
        try {
            if (!filter_var($emailTujuan, FILTER_VALIDATE_EMAIL)) {
                log_message('warning', '[Profil::kirimEmail] Email tujuan tidak valid.');
                return false;
            }

            $mail = new PHPMailer(true);

            // Konfigurasi SMTP dapat diaktifkan jika diperlukan.
            // Pengaturan mengikuti controller Admin Pelanggan.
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
            log_message('error', '[Profil::kirimEmail] ' . $e->getMessage());

            return false;
        }
    }

    private function kirimEmailProfil(array $baru, array $lama): bool
    {
        try {
            $nama = $this->escapeHtml($baru['nama']);
            $alamat = $this->escapeHtml($baru['alamat']);
            $noHp = $this->escapeHtml($baru['no_hp']);
            $email = $this->escapeHtml($baru['email']);

            $isi = '
                <p>Halo <b>' . $nama . '</b>,</p>
                <p>Data profil akun pelanggan Anda berhasil diperbarui.</p>
                <p>Berikut informasi profil terbaru Anda:</p>
                <br>
                Nama : ' . $nama . '
                <br>Alamat : ' . $alamat . '
                <br>No HP : ' . $noHp . '
                <br>Email : ' . $email . '
                <br><br>
                <p>Jika perubahan ini bukan Anda yang melakukan, silakan hubungi admin Kassandra WiFi.</p>
                <p>Terima kasih telah menggunakan layanan Kassandra WiFi.</p>
            ';

            return $this->kirimEmail(
                $baru['email'],
                $baru['nama'],
                'Pemberitahuan Perubahan Profil Kassandra WiFi',
                $this->templateEmail($isi)
            );
        } catch (Throwable $e) {
            log_message('error', '[Profil Pelanggan Email] ' . $e->getMessage());

            return false;
        }
    }

    private function kirimTelegramAdmin($idPelanggan, array $lama, array $baru): bool
    {
        try {
            if (!$this->telegramBotToken || !$this->telegramChatID) {
                log_message('error', '[Profil Pelanggan Telegram] Token atau Chat ID belum dikonfigurasi.');

                return false;
            }

            $pesan = "🔔 *Profil pelanggan diperbarui*\n" .
                "ID Pelanggan: `" . $idPelanggan . "`\n" .
                "Nama: " . ($lama['nama'] ?? '-') . " → " . $baru['nama'] . "\n" .
                "Email: " . ($lama['email'] ?? '-') . " → " . $baru['email'] . "\n" .
                "No HP: " . ($lama['no_hp'] ?? '-') . " → " . $baru['no_hp'];

            $client = \Config\Services::curlrequest([
                'timeout' => 10,
                'http_errors' => false
            ]);

            $response = $client->post(
                'https://api.telegram.org/bot' . $this->telegramBotToken . '/sendMessage',
                [
                    'form_params' => [
                        'chat_id' => $this->telegramChatID,
                        'text' => $pesan,
                        'parse_mode' => 'Markdown'
                    ]
                ]
            );

            $result = json_decode($response->getBody(), true);

            return $response->getStatusCode() === 200 && ($result['ok'] ?? false) === true;
        } catch (Throwable $e) {
            log_message('error', '[Profil Pelanggan Telegram] ' . $e->getMessage());

            return false;
        }
    }
}