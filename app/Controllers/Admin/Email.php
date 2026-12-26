<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\Email_m;
use Throwable;

class Email extends BaseController
{
    protected $Email_m;

    public function __construct()
    {
        $this->Email_m = new Email_m();
    }

    public function index()
    {
        return redirect()->to(base_url('admin-email-kirimemail_plg'));
    }

    private function responseJson($status, $message, $data = [], $code = 200)
    {
        return $this
            ->response
            ->setStatusCode($code)
            ->setContentType('application/json', 'UTF-8')
            ->setJSON([
                'status' => (bool) $status,
                'message' => (string) $message,
                'data' => $data
            ]);
    }

    private function dataPermintaan()
    {
        $raw = trim((string) $this->request->getBody());
        if (strpos(strtolower($this->request->getHeaderLine('Content-Type')), 'application/json') !== false) {
            $json = json_decode($raw, true);
            if (is_array($json)) {
                return $json;
            }
        }
        $post = $this->request->getPost();
        if (!empty($post)) {
            return $post;
        }
        $input = $this->request->getRawInput();
        if (!empty($input)) {
            return $input;
        }
        parse_str($raw, $parsed);
        return is_array($parsed) ? $parsed : [];
    }

    private function dataTemplate($data)
    {
        return [
            'nama_pengirim' => trim((string) ($data['nama_pengirim'] ?? 'KASSANDRA WIFI')),
            'email_pengirim' => trim((string) ($data['email_pengirim'] ?? '')),
            'subject' => trim((string) ($data['subject'] ?? '')),
            'isi_pesan' => (string) ($data['isi_pesan'] ?? ''),
            'tanda_tangan' => trim((string) ($data['tanda_tangan'] ?? $data['ttd'] ?? ''))
        ];
    }

    private function validasiTemplate($data)
    {
        if ($data['nama_pengirim'] === '') {
            return 'Nama pengirim wajib diisi.';
        }
        if (!filter_var($data['email_pengirim'], FILTER_VALIDATE_EMAIL)) {
            return 'Email pengirim tidak valid.';
        }
        if ($data['subject'] === '') {
            return 'Subject wajib diisi.';
        }
        if (trim($data['isi_pesan']) === '') {
            return 'Isi pesan wajib diisi.';
        }
        return '';
    }

    public function kirimemail_plg()
    {
        return view('admin/email', [
            'judul' => 'Kirim Email Pelanggan',
            'aksi' => 'kirimemail_plg',
            'pelanggan' => $this->Email_m->pelangganAktif()
        ]);
    }

    public function kirimemail_semua($id = 'E001')
    {
        $template = $this->Email_m->view_id($id);
        if (!$template) {
            $template = [
                'id_email' => $id,
                'nama_pengirim' => 'KASSANDRA WIFI',
                'email_pengirim' => 'wifi@kassandra.my.id',
                'subject' => '',
                'isi_pesan' => '',
                'tanda_tangan' => 'wifi@kassandra.my.id'
            ];
        }
        return view('admin/email', [
            'judul' => 'Kirim Email Semua Pelanggan',
            'aksi' => 'kirimemail_semua',
            'pelanggan' => [],
            'subject' => $template['subject'],
            'isi_pesan' => $template['isi_pesan'],
            'tanda_tangan' => $template['tanda_tangan'],
            'nama_pengirim' => $template['nama_pengirim'],
            'email_pengirim' => $template['email_pengirim'],
            'id_email' => $id
        ]);
    }

    public function kirimemail_umum()
    {
        return view('admin/email', [
            'judul' => 'Kirim Email Umum',
            'aksi' => 'kirimemail_umum',
            'pelanggan' => []
        ]);
    }

    public function apiDaftar()
    {
        try {
            return $this->responseJson(true, 'Data email berhasil dimuat.', $this->Email_m->view());
        } catch (Throwable $e) {
            log_message('error', $e->getMessage());
            return $this->responseJson(false, 'Gagal memuat data email.', [], 500);
        }
    }

    public function apiDetail($id = null)
    {
        $row = $this->Email_m->view_id($id);
        if (!$row) {
            return $this->responseJson(false, 'Template email tidak ditemukan.', [], 404);
        }
        return $this->responseJson(true, 'Template email berhasil dimuat.', $row);
    }

    public function apiSimpan()
    {
        try {
            $input = $this->dataTemplate($this->dataPermintaan());
            $error = $this->validasiTemplate($input);
            if ($error !== '') {
                return $this->responseJson(false, $error, [], 422);
            }
            $max = $this->Email_m->id_urut();
            $id = (string) ($max['id_email'] ?? '');
            $angka = 0;
            if (preg_match('/^E(\d+)/', $id, $match)) {
                $angka = (int) $match[1];
            }
            $input['id_email'] = 'E' . str_pad((string) ($angka + 1), 3, '0', STR_PAD_LEFT);
            if (!$this->Email_m->add($input)) {
                return $this->responseJson(false, 'Template email gagal disimpan.', [], 500);
            }
            return $this->responseJson(true, 'Template email berhasil disimpan.', ['id_email' => $input['id_email']], 201);
        } catch (Throwable $e) {
            log_message('error', 'Email apiSimpan: ' . $e->getMessage());
            return $this->responseJson(false, 'Terjadi kesalahan saat menyimpan template.', [], 500);
        }
    }

    public function apiUbah($id = null)
    {
        try {
            $input = $this->dataTemplate($this->dataPermintaan());
            $error = $this->validasiTemplate($input);
            if ($error !== '') {
                return $this->responseJson(false, $error, [], 422);
            }
            if (!$this->Email_m->simpanTemplate($id, $input)) {
                return $this->responseJson(false, 'Template email gagal disimpan.', [], 500);
            }
            return $this->responseJson(true, 'Template email berhasil disimpan.', ['id_email' => $id]);
        } catch (Throwable $e) {
            log_message('error', 'Email apiUbah: ' . $e->getMessage());
            return $this->responseJson(false, 'Terjadi kesalahan saat menyimpan template.', [], 500);
        }
    }

    public function apiHapus($id = null)
    {
        try {
            if (!$this->Email_m->view_id($id)) {
                return $this->responseJson(false, 'Template email tidak ditemukan.', [], 404);
            }
            if (!$this->Email_m->delete_data($id)) {
                return $this->responseJson(false, 'Template gagal dihapus.', [], 500);
            }
            return $this->responseJson(true, 'Template berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('error', 'Email apiHapus: ' . $e->getMessage());
            return $this->responseJson(false, 'Terjadi kesalahan saat menghapus.', [], 500);
        }
    }

    private function templateHtmlEmail($isi, $tandaTangan = '')
    {
        $isi = (string) $isi;
        $tandaTangan = trim((string) $tandaTangan);

        // =========================
        // KONFIGURASI TEMPLATE
        // =========================
        $warnaBackground = '#f1f5f9';
        $warnaCard = '#ffffff';
        $warnaHeader = '#0f172a';
        $warnaAksen = '#2563eb';
        $warnaTeks = '#334155';
        $warnaFooter = '#64748b';
        $fontFamily = 'Arial,Helvetica,sans-serif';

        // =========================
        // LOGO WIFI
        // =========================
        $gambarWifi = 'https://wifi.kassandra.my.id/assets/images/logo.png';

        // =========================
        // TEMPLATE EMAIL MODERN
        // =========================
        $html = '<!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Kassandra WiFi</title>
    </head>
    <body style="
        margin:0;
        padding:0;
        background:' . $warnaBackground . ';
        font-family:' . $fontFamily . ';
        color:' . $warnaTeks . ';
    ">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background:' . $warnaBackground . ';">
    <tr>
    <td align="center" style="padding:35px 15px;">

    <!-- =========================
        CONTAINER EMAIL
    ========================= -->
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="
        width:100%;
        max-width:600px;
        background:' . $warnaCard . ';
        border-radius:12px;
        overflow:hidden;
        border:1px solid #e2e8f0;
    ">

    <!-- =========================
        HEADER EMAIL
    ========================= -->
    <tr>
    <td style="
        padding:28px 30px;
        background:' . $warnaHeader . ';
        border-bottom:4px solid ' . $warnaAksen . ';
    ">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
    <tr>
    <td style="
        color:#ffffff;
        font-size:22px;
        font-weight:bold;
        letter-spacing:1px;
    ">
    KASSANDRA WIFI
    </td>
    </tr>
    </table>
    </td>
    </tr>

    <!-- =========================
        ISI PESAN
    ========================= -->
    <tr>
    <td style="
        padding:35px 30px;
        background:' . $warnaCard . ';
        color:' . $warnaTeks . ';
        font-size:15px;
        line-height:1.8;
        word-wrap:break-word;
    ">
    ' . $isi . '
    </td>
    </tr>

    <!-- =========================
        FOOTER EMAIL
    ========================= -->
    <tr>
    <td style="
        padding:25px 30px;
        background:#f8fafc;
        border-top:1px solid #e2e8f0;
        text-align:center;
    ">

    <img src="' . $gambarWifi . '" alt="Kassandra WiFi" width="100" style="
        display:block;
        width:100px;
        max-width:100px;
        height:auto;
        margin:0 auto 15px auto;
    ">

    <div style="
        color:' . $warnaFooter . ';
        font-size:12px;
        line-height:1.7;
    ">
    Pesan ini dikirim otomatis oleh sistem aplikasi KassandraWiFi.
    <br>
    Mohon tidak membalas email ini secara langsung.
    </div>

    <div style="
        margin-top:15px;
        color:' . $warnaAksen . ';
        font-size:14px;
        font-weight:bold;
    ">
    <a href="mailto:wifi@kassandra.my.id" style="
        color:' . $warnaAksen . ';
        text-decoration:none;
    ">
    wifi@kassandra.my.id
    </a>
    </div>

    <div style="
        margin-top:15px;
        color:#94a3b8;
        font-size:11px;
    ">
    &copy; Kassandra WiFi
    </div>

    </td>
    </tr>

    </table>
    <!-- AKHIR CONTAINER EMAIL -->

    </td>
    </tr>
    </table>
    </body>
    </html>';

        return $html;
    }

    private function kirimEmail($data, $penerima)
    {
        $email = service('email');
        $email->clear(true);
        $email->setFrom($data['email_pengirim'], $data['nama_pengirim']);
        $email->setTo($penerima);
        $email->setSubject($data['subject']);
        $isi = $this->templateHtmlEmail($data['isi_pesan'], $data['tanda_tangan'] ?? '');
        $email->setMailType('html');
        $email->setMessage($isi);
        return $email->send();
    }

    public function apiKirimPelanggan()
    {
        try {
            $requestData = $this->dataPermintaan();
            $data = $this->dataTemplate($requestData);
            $data['email_penerima'] = trim((string) ($requestData['email_penerima'] ?? ''));
            $error = $this->validasiTemplate($data);
            if ($error !== '') {
                return $this->responseJson(false, $error, [], 422);
            }
            if (!filter_var($data['email_penerima'], FILTER_VALIDATE_EMAIL)) {
                return $this->responseJson(false, 'Email penerima tidak valid.', [], 422);
            }
            if (!$this->kirimEmail($data, $data['email_penerima'])) {
                log_message('error', 'Email pelanggan gagal: ' . service('email')->printDebugger(['headers', 'subject']));
                return $this->responseJson(false, 'Email gagal dikirim. Periksa konfigurasi SMTP.', [], 500);
            }
            return $this->responseJson(true, 'Email berhasil dikirim ke pelanggan.');
        } catch (Throwable $e) {
            log_message('error', 'Email apiKirimPelanggan: ' . $e->getMessage());
            return $this->responseJson(false, 'Terjadi kesalahan saat mengirim email.', [], 500);
        }
    }

    public function apiKirimUmum()
    {
        return $this->apiKirimPelanggan();
    }

    public function apiKirimSemua($id = 'E001')
    {
        try {
            $template = $this->Email_m->view_id($id);
            if (!$template) {
                return $this->responseJson(false, 'Template ' . $id . ' belum disimpan. Simpan pesan terlebih dahulu.', [], 404);
            }
            $error = $this->validasiTemplate($template);
            if ($error !== '') {
                return $this->responseJson(false, $error, [], 422);
            }
            $pelanggan = $this->Email_m->pelangganAktif();
            if (!$pelanggan) {
                return $this->responseJson(false, 'Tidak ditemukan email pelanggan aktif.', [], 422);
            }
            $berhasil = 0;
            $gagal = 0;
            foreach ($pelanggan as $plg) {
                $penerima = trim((string) ($plg['email'] ?? ''));
                if (!filter_var($penerima, FILTER_VALIDATE_EMAIL)) {
                    $gagal++;
                    continue;
                }
                try {
                    if ($this->kirimEmail($template, $penerima)) {
                        $berhasil++;
                    } else {
                        $gagal++;
                    }
                } catch (Throwable $e) {
                    $gagal++;
                    log_message('error', 'Gagal kirim email ' . $penerima . ': ' . $e->getMessage());
                }
            }
            return $this->responseJson(true, 'Pengiriman selesai. Berhasil: ' . $berhasil . ', gagal: ' . $gagal . '.', ['berhasil' => $berhasil, 'gagal' => $gagal]);
        } catch (Throwable $e) {
            log_message('error', 'Email apiKirimSemua: ' . $e->getMessage());
            return $this->responseJson(false, 'Terjadi kesalahan saat mengirim email massal.', [], 500);
        }
    }
}