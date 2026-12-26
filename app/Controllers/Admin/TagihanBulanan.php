<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\TagihanBulanan_m;
use PHPMailer\PHPMailer\PHPMailer;
use Throwable;

class TagihanBulanan extends BaseController
{
    protected $tagihanModel;

    public function __construct()
    {
        $this->tagihanModel = new TagihanBulanan_m();
    }

    public function index()
    {
        return view('admin/tagihan_bulanan', [
            'title' => 'Tagihan Bulanan'
        ]);
    }

    public function apiDaftar()
    {
        try {
            $data = $this->tagihanModel->daftarTunggakan();
            if (!is_array($data)) {
                $data = [];
            }
            // Link tagihan menggunakan UUID langsung tanpa JWT.
            foreach ($data as &$item) {
                $uuid = trim((string) ($item['uuid_terlama'] ?? ''));
                $item['url_tagihan'] = $uuid !== ''
                    ? base_url('other/tagihan/' . rawurlencode($uuid))
                    : '';
            }
            unset($item);
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Data tagihan berhasil dimuat.',
                'data' => $data
            ]);
        } catch (Throwable $e) {
            log_message('error', 'TagihanBulanan apiDaftar: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Gagal mengambil data tagihan bulanan.'
            ]);
        }
    }

    public function apiKirimEmailTunggakan($idPelanggan)
    {
        try {
            $idPelanggan = trim((string) $idPelanggan);
            if ($idPelanggan === '') {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'ID pelanggan tidak valid.'
                ]);
            }

            $daftar = $this->tagihanModel->daftarTunggakan();
            $pelanggan = null;
            foreach ((array) $daftar as $item) {
                if ((string) ($item['id_pelanggan'] ?? '') === $idPelanggan) {
                    $pelanggan = $item;
                    break;
                }
            }

            if (!$pelanggan) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Data tunggakan pelanggan tidak ditemukan.'
                ]);
            }

            $emailPenerima = trim((string) ($pelanggan['email'] ?? $pelanggan['email_pelanggan'] ?? ''));
            if (!filter_var($emailPenerima, FILTER_VALIDATE_EMAIL)) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'message' => 'Email pelanggan tidak tersedia atau tidak valid.'
                ]);
            }

            $namaAsli = (string) ($pelanggan['nama'] ?? 'Pelanggan');
            $nama = htmlspecialchars($namaAsli, ENT_QUOTES, 'UTF-8');
            $bulanTextAsli = implode(', ', array_map(static function ($bulan) {
                return (string) ($bulan['label'] ?? '');
            }, (array) ($pelanggan['bulan_belum'] ?? [])));
            $bulanText = htmlspecialchars($bulanTextAsli, ENT_QUOTES, 'UTF-8');
            $totalText = number_format((float) ($pelanggan['total_tagihan'] ?? 0), 0, ',', '.');
            $linkTagihan = trim((string) ($pelanggan['url_tagihan'] ?? ''));
            $uuid = trim((string) ($pelanggan['uuid_terlama'] ?? ''));
            $linkQris = $uuid !== '' ? base_url('other/tagihan/' . rawurlencode($uuid)) : '';

            if ($linkTagihan === '' && $linkQris === '') {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'message' => 'Link tagihan dan QRIS tidak tersedia untuk pelanggan ini.'
                ]);
            }

            if (!class_exists(PHPMailer::class)) {
                log_message('error', 'PHPMailer belum tersedia melalui Composer.');
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Library PHPMailer belum tersedia.'
                ]);
            }

            $linkTagihanHtml = $linkTagihan !== ''
                ? '<p><b>Rincian tagihan:</b><br><a href="' . htmlspecialchars($linkTagihan, ENT_QUOTES, 'UTF-8') . '" style="color:#2563eb;word-break:break-all;">' . htmlspecialchars($linkTagihan, ENT_QUOTES, 'UTF-8') . '</a></p>'
                : '';
            $linkQrisHtml = $linkQris !== ''
                ? '<p><b>Link pembayaran QRIS:</b><br><a href="' . htmlspecialchars($linkQris, ENT_QUOTES, 'UTF-8') . '" style="color:#2563eb;word-break:break-all;">' . htmlspecialchars($linkQris, ENT_QUOTES, 'UTF-8') . '</a></p>'
                : '';

            $content = '
<div style="font-size:20px;font-weight:bold;color:#0f172a;margin-bottom:20px;">Informasi Tagihan</div>
<p>Pelanggan Yth. Sdr/i <b>' . $nama . '</b>, kami informasikan tagihan WiFi Anda yang masih belum dibayar.</p>
<div style="margin:25px 0;padding:20px;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:8px;">
    <div style="font-size:13px;color:#64748b;margin-bottom:8px;">Bulan Belum Dibayar</div>
    <div style="font-size:16px;font-weight:bold;color:#0f172a;">' . ($bulanText !== '' ? $bulanText : '-') . '</div>
    <div style="font-size:13px;color:#64748b;margin-top:18px;">Total Biaya Tagihan</div>
    <div style="font-size:26px;font-weight:bold;color:#2563eb;">Rp ' . $totalText . '</div>
</div>
<p>Silakan cek rincian tagihan dan lakukan pembayaran melalui tautan berikut:</p>
' . $linkTagihanHtml . $linkQrisHtml . '
<p style="margin-top:25px;">Mohon segera melakukan pembayaran demi kenyamanan layanan internet bersama. Abaikan pesan ini jika sudah melakukan pembayaran. Terima kasih.</p>
<p style="font-size:13px;color:#64748b;font-style:italic;">Pesan ini dikirim otomatis oleh sistem aplikasi.</p>';

            $mail = new PHPMailer(true);
            $mail->CharSet = 'UTF-8';
            $mail->setFrom('wifi@kassandra.my.id', 'Kassandra WiFi');
            $mail->addAddress($emailPenerima, $namaAsli);
            $mail->Subject = 'Informasi Pembayaran Tagihan Kassandra WiFi';
            $mail->isHTML(true);
            $mail->Body = $this->templateHtmlEmail($content);
            $mail->AltBody = 'Pelanggan Yth. Sdr/i ' . $namaAsli . ', tagihan internet belum dibayar. Bulan: ' . $bulanTextAsli . '. Total biaya tagihan: Rp ' . $totalText . '. Rincian: ' . $linkTagihan . '. Link QRIS: ' . $linkQris . '. Mohon segera melakukan pembayaran. Abaikan pesan ini jika sudah membayar. Pesan otomatis dari sistem aplikasi.';
            $mail->send();

            log_message('info', 'Email pemberitahuan tunggakan terkirim ke ' . $emailPenerima . ', ID pelanggan: ' . $idPelanggan);
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Email pemberitahuan tagihan berhasil dikirim ke ' . $emailPenerima . '.'
            ]);
        } catch (Throwable $e) {
            log_message('error', 'TagihanBulanan apiKirimEmailTunggakan: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Gagal mengirim email pemberitahuan tagihan.'
            ]);
        }
    }

    public function apiDetail($id)
    {
        try {
            $data = $this->tagihanModel->detailTagihan((int) $id);
            if (!$data) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Tagihan tidak ditemukan.'
                ]);
            }
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Detail tagihan berhasil dimuat.',
                'data' => $data
            ]);
        } catch (Throwable $e) {
            log_message('error', 'TagihanBulanan apiDetail: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Gagal mengambil detail tagihan.'
            ]);
        }
    }

    public function apiBayar($id)
    {
        try {
            $id = (int) $id;
            if ($id <= 0) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'ID tagihan tidak valid.'
                ]);
            }
            $data = $this->tagihanModel->detailTagihan($id);
            if (!$data) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Tagihan tidak ditemukan.'
                ]);
            }
            if ($data['status'] !== 'BL') {
                return $this->response->setStatusCode(409)->setJSON([
                    'status' => 'error',
                    'message' => 'Tagihan sudah lunas.'
                ]);
            }
            $this->tagihanModel->bayarTagihan($id);
            $emailStatus = $this->kirimEmailKonfirmasiPembayaran($data);
            $message = 'Tagihan berhasil ditandai lunas.';
            if (!$emailStatus) {
                $message .= ' Namun email konfirmasi gagal dikirim. Silakan periksa log email.';
            } else {
                $message .= ' Email konfirmasi pembayaran berhasil dikirim.';
            }
            return $this->response->setJSON([
                'status' => 'success',
                'message' => $message,
                'email_sent' => $emailStatus
            ]);
        } catch (Throwable $e) {
            log_message('error', 'TagihanBulanan apiBayar: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Gagal memproses pembayaran.'
            ]);
        }
    }

    private function kirimEmailKonfirmasiPembayaran(array $data): bool
    {
        try {
            if (empty($data['email'])) {
                log_message('error', 'Email konfirmasi gagal: email pelanggan kosong. ID tagihan: ' . ($data['id_tagihan'] ?? ''));
                return false;
            }
            if (!class_exists(PHPMailer::class)) {
                log_message('error', 'PHPMailer belum tersedia melalui Composer.');
                return false;
            }
            $nama = htmlspecialchars($data['nama'] ?? 'Pelanggan', ENT_QUOTES, 'UTF-8');
            $bulan = htmlspecialchars($data['bulan'] ?? '', ENT_QUOTES, 'UTF-8');
            $tahun = htmlspecialchars((string) ($data['tahun'] ?? ''), ENT_QUOTES, 'UTF-8');
            $idTagihan = (int) ($data['id_tagihan'] ?? 0);
            $nominal = number_format((float) ($data['tagihan'] ?? 0), 0, ',', '.');
            $linkNota = 'https://wifi.kassandra.my.id/struk/bayar_tagihan/' . $idTagihan;
            $mail = new PHPMailer(true);

            /*
             * Konfigurasi mengikuti CI3.
             * CI3 menggunakan pengiriman mail default tanpa SMTP eksplisit.
             */
            $mail->CharSet = 'UTF-8';
            $mail->setFrom('wifi@kassandra.my.id', 'Kassandra WiFi');
            $mail->addAddress($data['email'], $data['nama'] ?? '');
            $mail->Subject = 'Terima Kasih Sdr/i ' . ($data['nama'] ?? 'Pelanggan')
                . ' Sudah Melakukan Pembayaran Tagihan KassandraWiFi Untuk Bulan '
                . ($data['bulan'] ?? '') . ' / Tahun ' . ($data['tahun'] ?? '');
            $mail->isHTML(true);
            $content = '
<div style="font-size:20px;font-weight:bold;color:#0f172a;margin-bottom:20px;">
    Pembayaran Tagihan Berhasil
</div>
<p style="margin:0 0 15px 0;">
    Terima kasih Sdr/i <b>' . $nama . '</b> sudah melakukan pembayaran tagihan KassandraWiFi untuk Bulan <b>' . $bulan . ' / Tahun ' . $tahun . '</b>.
</p>
<div style="margin:25px 0;padding:20px;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:8px;">
    <div style="font-size:13px;color:#64748b;margin-bottom:8px;">Rincian Biaya Tagihan</div>
    <div style="font-size:26px;font-weight:bold;color:#2563eb;">Rp ' . $nominal . '</div>
    <div style="font-size:13px;color:#64748b;margin-top:8px;">Periode: ' . $bulan . ' / ' . $tahun . '</div>
</div>
<p style="margin:0 0 20px 0;">
    Tetap nikmati layanan internet 24 jam nonstop dari KassandraWiFi.
</p>
<div style="text-align:center;margin:30px 0;">
    <a href="' . htmlspecialchars($linkNota, ENT_QUOTES, 'UTF-8') . '" target="_blank" style="display:inline-block;color:#ffffff;background-color:#2563eb;border-radius:6px;padding:13px 25px;text-decoration:none;font-weight:bold;">
        Download Nota Pembayaran
    </a>
</div>
<p style="font-size:13px;color:#64748b;margin-top:25px;">
    Jika tombol tidak dapat dibuka, salin tautan berikut ke browser:<br>
    <a href="' . htmlspecialchars($linkNota, ENT_QUOTES, 'UTF-8') . '" style="color:#2563eb;word-break:break-all;">' . htmlspecialchars($linkNota, ENT_QUOTES, 'UTF-8') . '</a>
</p>';
            $mail->Body = $this->templateHtmlEmail($content);

            $mail->AltBody = 'Terima kasih ' . ($data['nama'] ?? 'Pelanggan')
                . ' sudah melakukan pembayaran tagihan KassandraWiFi bulan '
                . ($data['bulan'] ?? '') . ' tahun ' . ($data['tahun'] ?? '')
                . '. Nominal Rp. ' . $nominal . '. Download nota: ' . $linkNota;
            $mail->send();
            log_message('info', 'Email konfirmasi pembayaran berhasil dikirim ke ' . $data['email'] . ', ID tagihan: ' . $idTagihan);
            return true;
        } catch (Throwable $e) {
            log_message('error', 'Email konfirmasi pembayaran gagal: ' . $e->getMessage());
            return false;
        }
    }

    private function templateHtmlEmail($isi, $tandaTangan = '')
    {
        $isi = (string) $isi;
        $tandaTangan = trim((string) $tandaTangan);
        $warnaBackground = '#f1f5f9';
        $warnaCard = '#ffffff';
        $warnaHeader = '#0f172a';
        $warnaAksen = '#2563eb';
        $warnaTeks = '#334155';
        $warnaFooter = '#64748b';
        $fontFamily = 'Arial,Helvetica,sans-serif';
        $gambarWifi = 'https://wifi.kassandra.my.id/assets/images/logo.png';
        $html = '<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Kassandra WiFi</title>
</head>
<body style="margin:0;padding:0;background:' . $warnaBackground . ';font-family:' . $fontFamily . ';color:' . $warnaTeks . ';">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background:' . $warnaBackground . ';">
<tr><td align="center" style="padding:35px 15px;">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="width:100%;max-width:600px;background:' . $warnaCard . ';border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
<tr><td style="padding:28px 30px;background:' . $warnaHeader . ';border-bottom:4px solid ' . $warnaAksen . ';">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%"><tr><td style="color:#ffffff;font-size:22px;font-weight:bold;letter-spacing:1px;">KASSANDRA WIFI</td></tr></table>
</td></tr>
<tr><td style="padding:35px 30px;background:' . $warnaCard . ';color:' . $warnaTeks . ';font-size:15px;line-height:1.8;word-wrap:break-word;">' . $isi . '</td></tr>
<tr><td style="padding:25px 30px;background:#f8fafc;border-top:1px solid #e2e8f0;text-align:center;">
<img src="' . $gambarWifi . '" alt="Kassandra WiFi" width="100" style="display:block;width:100px;max-width:100px;height:auto;margin:0 auto 15px auto;">
<div style="color:' . $warnaFooter . ';font-size:12px;line-height:1.7;">Pesan ini dikirim otomatis oleh sistem aplikasi KassandraWiFi.<br>Mohon tidak membalas email ini secara langsung.</div>
<div style="margin-top:15px;color:' . $warnaAksen . ';font-size:14px;font-weight:bold;"><a href="mailto:wifi@kassandra.my.id" style="color:' . $warnaAksen . ';text-decoration:none;">wifi@kassandra.my.id</a></div>
<div style="margin-top:15px;color:#94a3b8;font-size:11px;">&copy; Kassandra WiFi</div>
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>';
        return $html;
    }

    public function apiUbah($id)
    {
        try {
            $id = (int) $id;
            $tagihan = $this->tagihanModel->detailTagihan($id);
            if (!$tagihan) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Tagihan tidak ditemukan.'
                ]);
            }
            $input = $this->request->getJSON(true);
            if (!is_array($input)) {
                $input = $this->request->getPost();
            }
            $nominal = isset($input['tagihan']) ? (float) $input['tagihan'] : -1;
            $status = $input['status'] ?? $tagihan['status'];
            if ($nominal < 0 || !in_array($status, ['BL', 'LS'], true)) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'message' => 'Nominal atau status tagihan tidak valid.'
                ]);
            }
            $data = [
                'tagihan' => $nominal,
                'status' => $status
            ];
            if ($status === 'LS') {
                $data['tgl_bayar'] = date('Y-m-d');
            } else {
                $data['tgl_bayar'] = null;
            }
            $this->tagihanModel->ubahTagihan($id, $data);
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Tagihan berhasil diperbarui.'
            ]);
        } catch (Throwable $e) {
            log_message('error', 'TagihanBulanan apiUbah: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Gagal memperbarui tagihan.'
            ]);
        }
    }

    public function apiHapus($id)
    {
        try {
            $id = (int) $id;
            $tagihan = $this->tagihanModel->detailTagihan($id);
            if (!$tagihan) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Tagihan tidak ditemukan.'
                ]);
            }
            $this->tagihanModel->hapusTagihan($id);
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Tagihan berhasil dihapus.'
            ]);
        } catch (Throwable $e) {
            log_message('error', 'TagihanBulanan apiHapus: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Gagal menghapus tagihan.'
            ]);
        }
    }
}
?>