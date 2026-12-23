<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\Tagihan_lain_m;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Tagihan_lain extends BaseController
{
    protected Tagihan_lain_m $Tagihan_lain_m;
    protected string $timezone = 'Asia/Jakarta';

    public function __construct()
    {
        date_default_timezone_set($this->timezone);
        $this->Tagihan_lain_m = new Tagihan_lain_m();
        helper(['url', 'form']);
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
        $rawBody = trim((string) $this->request->getBody());
        $contentType = strtolower($this->request->getHeaderLine('Content-Type'));

        if ($rawBody !== '' && (strpos($contentType, 'application/json') !== false || strpos($rawBody, '{') === 0)) {
            $decoded = json_decode($rawBody, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }

            parse_str($rawBody, $formData);

            if (is_array($formData) && $formData !== []) {
                return $formData;
            }
        }

        $post = $this->request->getPost();

        if (is_array($post) && $post !== []) {
            return $post;
        }

        $rawInput = $this->request->getRawInput();

        if (is_array($rawInput) && $rawInput !== []) {
            return $rawInput;
        }

        return [];
    }

    private function validasi(array $payload, bool $baru = false): array
    {
        $idPelanggan = trim((string) ($payload['id_pelanggan'] ?? ''));
        $tagihan = trim((string) ($payload['tagihan'] ?? ''));
        $status = strtoupper(trim((string) ($payload['status'] ?? 'BL')));
        $tglBayar = trim((string) ($payload['tgl_bayar'] ?? ''));
        $keterangan = trim((string) ($payload['keterangan'] ?? ''));

        if ($baru && $idPelanggan === '') {
            throw new \InvalidArgumentException('Pelanggan wajib dipilih.');
        }

        if ($tagihan === '' || !is_numeric($tagihan) || (float) $tagihan < 0) {
            throw new \InvalidArgumentException('Tagihan harus berupa angka dan tidak boleh negatif.');
        }

        if (!in_array($status, ['BL', 'LS'], true)) {
            throw new \InvalidArgumentException('Status tagihan tidak valid. Pilih BL atau LS.');
        }

        if ($tglBayar === '') {
            throw new \InvalidArgumentException('Tanggal bayar wajib diisi.');
        }

        $date = \DateTime::createFromFormat('!Y-m-d', $tglBayar, new \DateTimeZone($this->timezone));

        if (!$date || $date->format('Y-m-d') !== $tglBayar) {
            throw new \InvalidArgumentException('Tanggal harus berformat YYYY-MM-DD.');
        }

        if ($keterangan === '') {
            throw new \InvalidArgumentException('Keterangan tagihan wajib diisi.');
        }

        if (mb_strlen($keterangan) > 255) {
            throw new \InvalidArgumentException('Keterangan maksimal 255 karakter.');
        }

        if ($baru && !$this->Tagihan_lain_m->pelangganAktifAda($idPelanggan)) {
            throw new \InvalidArgumentException('Pelanggan tidak ditemukan atau sudah tidak aktif.');
        }

        $data = [
            'tagihan' => (float) $tagihan,
            'status' => $status,
            'tgl_bayar' => $tglBayar,
            'keterangan' => $keterangan
        ];

        // id_pelanggan hanya wajib dan disimpan ketika membuat tagihan baru.
        // Pada edit, pelanggan lama dipertahankan agar relasinya tidak terhapus.
        if ($baru) {
            $data['id_pelanggan'] = $idPelanggan;
        }

        return $data;
    }

    public function index()
    {
        $tahun = (int) ($this->request->getGet('tahun') ?? date('Y'));

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        try {
            $data = $this->Tagihan_lain_m->daftarTagihanTahun($tahun);
            $pelanggan = $this->Tagihan_lain_m->daftarPelangganAktif();

            return view('admin/tagihan_lain', [
                'judul' => 'Tagihan Lain',
                'tahun' => $tahun,
                'data' => $data,
                'pelanggan' => $pelanggan
            ]);
        } catch (Throwable $e) {
            log_message('error', '[Tagihan_lain::index] ' . $e->getMessage());

            return view('admin/tagihan_lain', [
                'judul' => 'Tagihan Lain',
                'tahun' => $tahun,
                'data' => [],
                'pelanggan' => [],
                'error' => 'Gagal mengambil data tagihan. Periksa log CI4.'
            ]);
        }
    }

    public function apiDaftar()
    {
        try {
            $tahun = (int) ($this->request->getGet('tahun') ?? date('Y'));

            if ($tahun < 2000 || $tahun > 2100) {
                return $this->json(false, 'Tahun tidak valid.', [], 422);
            }

            return $this->json(true, 'Data tagihan berhasil dimuat.', [
                'tagihan' => $this->Tagihan_lain_m->daftarTagihanTahun($tahun)
            ]);
        } catch (Throwable $e) {
            log_message('error', '[Tagihan_lain::apiDaftar] ' . $e->getMessage());

            return $this->json(false, 'Gagal mengambil data tagihan.', [], 500);
        }
    }

    public function apiPelangganAktif()
    {
        try {
            return $this->json(true, 'Daftar pelanggan aktif berhasil dimuat.', [
                'pelanggan' => $this->Tagihan_lain_m->daftarPelangganAktif()
            ]);
        } catch (Throwable $e) {
            log_message('error', '[Tagihan_lain::apiPelangganAktif] ' . $e->getMessage());

            return $this->json(false, 'Gagal mengambil pelanggan aktif.', [], 500);
        }
    }

    public function apiSimpan()
    {
        try {
            $payload = $this->dataPermintaan();

            if ($payload === []) {
                return $this->json(false, 'Data request kosong.', [], 400);
            }

            $data = $this->validasi($payload, true);
            $id = $this->Tagihan_lain_m->buatIdTagihan();
            $data['id_tagihan_lain'] = $id;

            if (!$this->Tagihan_lain_m->simpanTagihan($data)) {
                return $this->json(false, 'Gagal menyimpan tagihan.', [], 500);
            }

            return $this->json(true, 'Tagihan lain berhasil ditambahkan.', [
                'id_tagihan_lain' => $id
            ]);
        } catch (\InvalidArgumentException $e) {
            return $this->json(false, $e->getMessage(), [], 422);
        } catch (Throwable $e) {
            log_message('error', '[Tagihan_lain::apiSimpan] ' . $e->getMessage());

            return $this->json(false, 'Terjadi kesalahan saat menambahkan tagihan. Periksa log CI4.', [], 500);
        }
    }

    public function apiUbah($id = null)
    {
        try {
            $id = trim((string) $id);

            if ($id === '') {
                return $this->json(false, 'ID tagihan tidak valid.', [], 400);
            }

            if (!$this->Tagihan_lain_m->tagihanAda($id)) {
                return $this->json(false, 'Data tagihan tidak ditemukan.', [], 404);
            }

            $payload = $this->dataPermintaan();

            if ($payload === []) {
                return $this->json(false, 'Data request kosong.', [], 400);
            }

            $data = $this->validasi($payload, false);

            if (!$this->Tagihan_lain_m->ubahTagihan($id, $data)) {
                return $this->json(false, 'Gagal memperbarui tagihan.', [], 500);
            }

            return $this->json(true, 'Tagihan lain berhasil diperbarui.');
        } catch (\InvalidArgumentException $e) {
            return $this->json(false, $e->getMessage(), [], 422);
        } catch (Throwable $e) {
            log_message('error', '[Tagihan_lain::apiUbah] ID=' . (string) $id . ' | ' . $e->getMessage());

            return $this->json(false, 'Terjadi kesalahan saat memperbarui tagihan. Periksa log CI4.', [], 500);
        }
    }

    public function apiHapus($id = null)
    {
        try {
            $id = trim((string) $id);

            if ($id === '') {
                return $this->json(false, 'ID tagihan tidak valid.', [], 400);
            }

            if (!$this->Tagihan_lain_m->tagihanAda($id)) {
                return $this->json(false, 'Data tagihan tidak ditemukan.', [], 404);
            }

            if (!$this->Tagihan_lain_m->hapusTagihan($id)) {
                return $this->json(false, 'Gagal menghapus tagihan.', [], 500);
            }

            return $this->json(true, 'Tagihan lain berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('error', '[Tagihan_lain::apiHapus] ID=' . (string) $id . ' | ' . $e->getMessage());

            return $this->json(false, 'Terjadi kesalahan saat menghapus tagihan. Periksa log CI4.', [], 500);
        }
    }
}