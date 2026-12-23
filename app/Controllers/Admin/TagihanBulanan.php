<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\TagihanBulanan_m;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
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

            $mail->Subject = 'Terima Kasih Sdr/i ' . ($data['nama'] ?? 'Pelanggan') .
                ' Sudah Melakukan Pembayaran Tagihan KassandraWiFi Untuk Bulan ' .
                ($data['bulan'] ?? '') . ' / Tahun ' . ($data['tahun'] ?? '');

            $mail->isHTML(true);

            $content = '
            <table>
                <thead>
                    <tr>
                        <td style="font-family:Roboto,RobotoDraft,Helvetica,Arial,sans-serif;border-width:1px;border-style:dashed;border-color:rgb(37,63,89);background:lavender;color:rgb(0,0,0);font-size:16px;padding-left:1em;padding-right:1em">
                            <p style="font-size:18px">
                                Terima kasih Sdr/i ' . $nama . ' sudah melakukan pembayaran tagihan
                                KassandraWiFi untuk Bulan ' . $bulan . ' / Tahun ' . $tahun . '
                            </p>

                            Dengan rincian Biaya Tagihan:
                            <br>
                            <b>Rp. ' . $nominal . '</b>

                            <br>
                            Tetap nikmati layanan internet 24 jam nonstop tanpa lemot kecuali saat down dari KassandraWiFi.

                            <p align="center" style="font-family:Roboto,RobotoDraft,Helvetica,Arial,sans-serif">
                                <a href="' . htmlspecialchars($linkNota, ENT_QUOTES, 'UTF-8') . '" target="_blank" style="color:rgb(255,255,255);background-color:#589bf2;border:none;border-radius:15px;padding:10px 20px;text-decoration:none">
                                    Download Nota
                                </a>
                            </p>

                            <br><br>
                        </td>
                    </tr>
                </thead>
            </table>

            <p style="font-size:18px;padding-left:1em;padding-right:1em">
                Bayar lebih mudah melalui merchant KassandraWiFi berikut ini:
            </p>

            <table>
                <thead>
                    <tr>
                        <td style="padding-left:1em;padding-right:1em">
                            <img src="https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/transferbank.png" height="35">
                            &nbsp;
                            <img src="https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/shopeepay.png" height="22">
                            &nbsp;
                            <img src="https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/linkaja.png" height="35">
                            &nbsp;
                            <img src="https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/dana.png" height="35">
                            &nbsp;
                            <img src="https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/alfamart.png" height="35">
                            &nbsp;
                            <img src="https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/indomaret.png" height="35">
                        </td>
                    </tr>
                </thead>
            </table>

            <br>

            <p style="font-size:16px;padding-left:1em;padding-right:1em">
                <i>Pesan ini dikirim otomatis oleh system aplikasi KassandraWiFi</i>
                <br>
                <img src="https://wifi.kassandra.my.id/themes/kassandra-wifi/img/img/wifi.png">
                <br>
                <b>~ wifi@kassandra.my.id ~</b>
            </p>';

            $mail->Body = $content;
            $mail->AltBody = 'Terima kasih ' . ($data['nama'] ?? 'Pelanggan') .
                ' sudah melakukan pembayaran tagihan KassandraWiFi bulan ' .
                ($data['bulan'] ?? '') . ' tahun ' . ($data['tahun'] ?? '') .
                '. Nominal Rp. ' . $nominal . '. Download nota: ' . $linkNota;

            $mail->send();

            log_message('info', 'Email konfirmasi pembayaran berhasil dikirim ke ' . $data['email'] . ', ID tagihan: ' . $idTagihan);

            return true;
        } catch (Throwable $e) {
            log_message('error', 'Email konfirmasi pembayaran gagal: ' . $e->getMessage());
            return false;
        }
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