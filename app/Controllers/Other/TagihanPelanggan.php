<?php
namespace App\Controllers\Other;

use App\Controllers\BaseController;
use App\Models\Other\TagihanPelanggan_m;
use CodeIgniter\API\ResponseTrait;
use Throwable;

class TagihanPelanggan extends BaseController
{
    use ResponseTrait;

    protected TagihanPelanggan_m $tagihanModel;

    // KONFIGURASI TELEGRAM ADMIN
    protected string $telegramBotToken = '1306451202:AAHguI0JNC-YbiH-WWtKOFbUZD1klCqigjE';
    protected string $telegramChatID = '-1001769208109';

    public function __construct()
    {
        date_default_timezone_set('Asia/Jakarta');
        $this->tagihanModel = new TagihanPelanggan_m();
    }

    private function jsonError(string $message, int $status = 400)
    {
        return $this->respond([
            'status' => false,
            'message' => $message,
            'data' => null
        ], $status);
    }

    private function getDataTagihan(string $uuid): ?array
    {
        $uuid = trim($uuid);

        if ($uuid === '') {
            return null;
        }

        return $this->tagihanModel->view_uuid($uuid);
    }

    // ==================== TELEGRAM ADMIN ====================

    private function kirimTelegramKonfirmasi(array $data, string $fileBukti): bool
    {
        try {
            if (
                $this->telegramBotToken === '' ||
                $this->telegramBotToken === 'ISI_TOKEN_BOT_TELEGRAM_BARU' ||
                $this->telegramChatID === ''
            ) {
                log_message('warning', '[TagihanPelanggan::kirimTelegramKonfirmasi] Token atau Chat ID Telegram belum diisi.');
                return false;
            }

            if (!is_file($fileBukti) || !is_readable($fileBukti)) {
                log_message('error', '[TagihanPelanggan::kirimTelegramKonfirmasi] File bukti pembayaran tidak ditemukan atau tidak dapat dibaca.');
                return false;
            }

            $tanggalWaktu = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta')))
                ->format('d F Y / H:i:s');

            $pesan = "KONFIRMASI PEMBAYARAN WIFI\n\n";
            $pesan .= 'Tanggal / Waktu (WIB): ' . $tanggalWaktu . "\n";
            $pesan .= 'ID Konfirmasi: ' . ($data['id_konfirmasi'] ?? '-') . "\n";
            $pesan .= 'ID Pelanggan: ' . ($data['id_pelanggan'] ?? '-') . "\n";
            $pesan .= 'ID Tagihan: ' . ($data['id_tagihan'] ?? '-') . "\n";
            $pesan .= 'File Bukti: ' . ($data['bukti_bayar'] ?? '-') . "\n\n";
            $pesan .= 'Silakan periksa bukti pembayaran dan lakukan verifikasi.';

            $mimeType = mime_content_type($fileBukti);

            if (!in_array($mimeType, ['image/jpeg', 'image/png'], true)) {
                log_message('error', '[TagihanPelanggan::kirimTelegramKonfirmasi] MIME file bukti pembayaran tidak valid.');
                return false;
            }

            $telegramUrl = 'https://api.telegram.org/bot' . $this->telegramBotToken . '/sendPhoto';

            $ch = curl_init($telegramUrl);

            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => [
                    'chat_id' => $this->telegramChatID,
                    'photo' => new \CURLFile(
                        $fileBukti,
                        $mimeType,
                        $data['bukti_bayar'] ?? basename($fileBukti)
                    ),
                    'caption' => $pesan
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 15,
                CURLOPT_TIMEOUT => 45,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2
            ]);

            $result = curl_exec($ch);
            $error = curl_error($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

            curl_close($ch);

            if ($result === false || $error !== '') {
                log_message('error', '[TagihanPelanggan::kirimTelegramKonfirmasi] cURL error: ' . $error);
                return false;
            }

            $response = json_decode((string) $result, true);

            if ($httpCode !== 200 || !is_array($response) || empty($response['ok'])) {
                log_message('error', '[TagihanPelanggan::kirimTelegramKonfirmasi] Telegram sendPhoto gagal. HTTP=' . $httpCode . ', Response=' . substr((string) $result, 0, 1000));
                return false;
            }

            log_message('info', '[TagihanPelanggan::kirimTelegramKonfirmasi] Bukti pembayaran berhasil dikirim ke Telegram. ID=' . ($data['id_konfirmasi'] ?? '-'));

            return true;
        } catch (Throwable $e) {
            log_message('error', '[TagihanPelanggan::kirimTelegramKonfirmasi] ' . $e->getMessage());
            return false;
        }
    }

    // ==================== VIEW ====================

    public function tagihan(string $uuid)
    {
        $dataTagihan = $this->getDataTagihan($uuid);
        return view('other/tagihan', [
            'uuid' => $uuid,
            'dataTagihan' => $dataTagihan,
            'tagihanTidakDitemukan' => empty($dataTagihan)
        ]);
    }

    public function qris(string $uuid)
    {
        $dataTagihan = $this->getDataTagihan($uuid);
        return view('other/qris', [
            'uuid' => $uuid,
            'dataTagihan' => $dataTagihan,
            'tagihanTidakDitemukan' => empty($dataTagihan)
        ]);
    }

    public function konfirmasi_bayar(string $uuid)
    {
        $dataTagihan = $this->getDataTagihan($uuid);
        return view('other/konfirmasi_bayar', [
            'uuid' => $uuid,
            'dataTagihan' => $dataTagihan,
            'tagihanTidakDitemukan' => empty($dataTagihan)
        ]);
    }

    // ==================== API ====================

    public function detail(string $uuid)
    {
        $tagihan = $this->getDataTagihan($uuid);

        if (!$tagihan) {
            return $this->jsonError('Data tagihan tidak ditemukan.', 404);
        }

        return $this->respond([
            'status' => true,
            'message' => 'Data tagihan berhasil ditemukan.',
            'data' => $tagihan
        ]);
    }

    public function tunggakan(string $uuid)
{
    $uuid = trim($uuid);

    if ($uuid === '') {
        return $this->jsonError('UUID tagihan tidak valid.');
    }

    $data = $this->tagihanModel->view_tunggakan_uuid($uuid);

    if (!$data) {
        return $this->jsonError('Data tagihan tidak ditemukan.', 404);
    }

    if (empty($data['qris'])) {
        $data['qris_message'] = 'QRIS untuk total tagihan Rp' . number_format($data['total_tagihan'], 0, ',', '.') . ' belum tersedia.';
    } else {
        $data['qris_message'] = 'QRIS ditemukan untuk total tagihan Rp' . number_format($data['total_tagihan'], 0, ',', '.') . '.';
    }

    return $this->respond([
        'status' => true,
        'message' => 'Data tunggakan pelanggan berhasil ditemukan.',
        'data' => $data
    ]);
}

    public function riwayatKonfirmasi(string $uuid)
    {
        $tagihan = $this->getDataTagihan($uuid);

        if (!$tagihan) {
            return $this->jsonError('Data tagihan tidak ditemukan.', 404);
        }

        return $this->respond([
            'status' => true,
            'message' => 'Riwayat konfirmasi berhasil ditemukan.',
            'data' => $this->tagihanModel->view_konfirmasi_uuid($uuid)
        ]);
    }

    public function simpanKonfirmasi(string $uuid)
    {
        $tagihan = $this->getDataTagihan($uuid);

        if (!$tagihan) {
            return $this->jsonError('Data tagihan tidak ditemukan.', 404);
        }

        $file = $this->request->getFile('bukti_bayar');

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $this->jsonError('Bukti pembayaran belum dipilih atau file tidak valid.');
        }

        if (!in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png'], true)) {
            return $this->jsonError('Format bukti pembayaran harus JPG, JPEG, atau PNG.');
        }

        if ($file->getSize() > 10 * 1024 * 1024) {
            return $this->jsonError('Ukuran bukti pembayaran maksimal 10 MB.');
        }

        if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png'], true)) {
            return $this->jsonError('File harus berupa gambar JPG atau PNG.');
        }

        $folder = FCPATH . 'themes/bukti_bayar';

        if (!is_dir($folder) && !mkdir($folder, 0755, true) && !is_dir($folder)) {
            return $this->jsonError('Folder bukti pembayaran tidak dapat dibuat.', 500);
        }

        $namaFile = $file->getRandomName();

        if (!$file->move($folder, $namaFile)) {
            return $this->jsonError('Upload bukti pembayaran gagal.', 500);
        }

        $idTerakhir = $this->tagihanModel->id_urut_konfirmasi();
        $nomorUrut = 1;

        if ($idTerakhir && preg_match('/^K(\d{3})/', $idTerakhir, $match)) {
            $nomorUrut = ((int) $match[1]) + 1;
        }

        $idKonfirmasi = 'K' . str_pad((string) $nomorUrut, 3, '0', STR_PAD_LEFT) . strtoupper(bin2hex(random_bytes(3)));

        $dataInsert = [
            'id_konfirmasi' => $idKonfirmasi,
            'id_pelanggan' => $tagihan['id_pelanggan'],
            'id_tagihan' => $tagihan['id_tagihan'],
            'uuid' => $uuid,
            'bukti_bayar' => $namaFile,
            'tgl_konfirmasi' => date('Y-m-d H:i:s')
        ];

        if (!$this->tagihanModel->add_konfirmasi_byr($dataInsert)) {
            @unlink($folder . DIRECTORY_SEPARATOR . $namaFile);
            return $this->jsonError('Data konfirmasi pembayaran gagal disimpan.', 500);
        }

        // Kirim foto bukti pembayaran ke Telegram admin setelah database berhasil.
        $telegramTerkirim = $this->kirimTelegramKonfirmasi(
            $dataInsert,
            $folder . DIRECTORY_SEPARATOR . $namaFile
        );

        return $this->respondCreated([
            'status' => true,
            'message' => 'Konfirmasi pembayaran berhasil dikirim.',
            'data' => array_merge($dataInsert, [
                'telegram_terkirim' => $telegramTerkirim
            ])
        ]);
    }
}