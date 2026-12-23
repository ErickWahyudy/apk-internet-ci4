<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\Pengeluaran_m;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Pengeluaran extends BaseController
{
    protected Pengeluaran_m $Pengeluaran_m;
    protected string $timezone = 'Asia/Jakarta';

    public function __construct()
    {
        date_default_timezone_set($this->timezone);
        $this->Pengeluaran_m = new Pengeluaran_m();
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

    private function validasi(array $payload): array
    {
        $jenis = trim((string) ($payload['jenis_pengeluaran'] ?? ''));
        $biaya = trim((string) ($payload['biaya_pengeluaran'] ?? ''));
        $tanggal = trim((string) ($payload['tanggal'] ?? ''));
        $keterangan = trim((string) ($payload['keterangan'] ?? ''));

        if ($jenis === '') {
            throw new \InvalidArgumentException('Jenis pengeluaran wajib diisi.');
        }

        if ($biaya === '' || !is_numeric($biaya) || (float) $biaya < 0) {
            throw new \InvalidArgumentException('Biaya pengeluaran harus berupa angka dan tidak boleh negatif.');
        }

        if ($tanggal === '') {
            throw new \InvalidArgumentException('Tanggal pengeluaran wajib diisi.');
        }

        $date = \DateTime::createFromFormat('!Y-m-d', $tanggal, new \DateTimeZone($this->timezone));

        if (!$date || $date->format('Y-m-d') !== $tanggal) {
            throw new \InvalidArgumentException('Tanggal harus berformat YYYY-MM-DD.');
        }

        if ($keterangan === '') {
            throw new \InvalidArgumentException('Keterangan wajib diisi.');
        }

        return [
            'jenis_pengeluaran' => $jenis,
            'biaya_pengeluaran' => (float) $biaya,
            'tanggal' => $tanggal,
            'keterangan' => $keterangan
        ];
    }

    public function index()
    {
        $tahun = (int) ($this->request->getGet('tahun') ?? date('Y'));

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        try {
            $data = $this->Pengeluaran_m->daftarPengeluaranTahun($tahun);
            $total = $this->Pengeluaran_m->totalPengeluaranLunas($tahun);

            return view('admin/pengeluaran', [
                'judul' => 'Data Tagihan Pengeluaran',
                'tahun' => $tahun,
                'data' => $data,
                'pengeluaran' => $total
            ]);
        } catch (Throwable $e) {
            log_message('error', '[Pengeluaran::index] ' . $e->getMessage());

            return view('admin/pengeluaran', [
                'judul' => 'Data Tagihan Pengeluaran',
                'tahun' => $tahun,
                'data' => [],
                'pengeluaran' => 0,
                'error' => 'Gagal mengambil data pengeluaran. Periksa log CI4.'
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

            return $this->json(true, 'Data pengeluaran berhasil dimuat.', [
                'pengeluaran' => $this->Pengeluaran_m->daftarPengeluaranTahun($tahun),
                'total_lunas' => $this->Pengeluaran_m->totalPengeluaranLunas($tahun)
            ]);
        } catch (Throwable $e) {
            log_message('error', '[Pengeluaran::apiDaftar] ' . $e->getMessage());

            return $this->json(false, 'Gagal mengambil data pengeluaran.', [], 500);
        }
    }

    public function apiDetail($id = null)
    {
        try {
            $id = trim((string) $id);

            if ($id === '') {
                return $this->json(false, 'ID pengeluaran tidak valid.', [], 400);
            }

            $data = $this->Pengeluaran_m->detailPengeluaran($id);

            if (!$data) {
                return $this->json(false, 'Data pengeluaran tidak ditemukan.', [], 404);
            }

            return $this->json(true, 'Detail pengeluaran berhasil dimuat.', [
                'pengeluaran' => $data
            ]);
        } catch (Throwable $e) {
            log_message('error', '[Pengeluaran::apiDetail] ' . $e->getMessage());

            return $this->json(false, 'Gagal mengambil detail pengeluaran.', [], 500);
        }
    }

    public function apiSimpan()
    {
        try {
            $payload = $this->dataPermintaan();

            if ($payload === []) {
                return $this->json(false, 'Data request kosong.', [], 400);
            }

            $data = $this->validasi($payload);
            $id = $this->Pengeluaran_m->buatIdPengeluaran();
            $data['id_pengeluaran'] = $id;

            if (!$this->Pengeluaran_m->simpanPengeluaran($data)) {
                return $this->json(false, 'Gagal menyimpan pengeluaran.', [], 500);
            }

            return $this->json(true, 'Pengeluaran berhasil ditambahkan.', [
                'id_pengeluaran' => $id
            ]);
        } catch (\InvalidArgumentException $e) {
            return $this->json(false, $e->getMessage(), [], 422);
        } catch (Throwable $e) {
            log_message('error', '[Pengeluaran::apiSimpan] ' . $e->getMessage());

            return $this->json(false, 'Terjadi kesalahan saat menambahkan pengeluaran. Periksa log CI4.', [], 500);
        }
    }

    public function apiUbah($id = null)
    {
        try {
            $id = trim((string) $id);

            if ($id === '') {
                return $this->json(false, 'ID pengeluaran tidak valid.', [], 400);
            }

            if (!$this->Pengeluaran_m->pengeluaranAda($id)) {
                return $this->json(false, 'Data pengeluaran tidak ditemukan.', [], 404);
            }

            $payload = $this->dataPermintaan();

            if ($payload === []) {
                return $this->json(false, 'Data request kosong.', [], 400);
            }

            $data = $this->validasi($payload);

            if (!$this->Pengeluaran_m->ubahPengeluaran($id, $data)) {
                return $this->json(false, 'Gagal memperbarui pengeluaran.', [], 500);
            }

            return $this->json(true, 'Pengeluaran berhasil diperbarui.');
        } catch (\InvalidArgumentException $e) {
            return $this->json(false, $e->getMessage(), [], 422);
        } catch (Throwable $e) {
            log_message('error', '[Pengeluaran::apiUbah] ID=' . (string) $id . ' | ' . $e->getMessage());

            return $this->json(false, 'Terjadi kesalahan saat memperbarui pengeluaran. Periksa log CI4.', [], 500);
        }
    }

    public function apiHapus($id = null)
    {
        try {
            $id = trim((string) $id);

            if ($id === '') {
                return $this->json(false, 'ID pengeluaran tidak valid.', [], 400);
            }

            if (!$this->Pengeluaran_m->pengeluaranAda($id)) {
                return $this->json(false, 'Data pengeluaran tidak ditemukan.', [], 404);
            }

            if (!$this->Pengeluaran_m->hapusPengeluaran($id)) {
                return $this->json(false, 'Gagal menghapus pengeluaran.', [], 500);
            }

            return $this->json(true, 'Pengeluaran berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('error', '[Pengeluaran::apiHapus] ID=' . (string) $id . ' | ' . $e->getMessage());

            return $this->json(false, 'Terjadi kesalahan saat menghapus pengeluaran. Periksa log CI4.', [], 500);
        }
    }
}
?>