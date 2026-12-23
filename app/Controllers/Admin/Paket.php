<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\Paket_m;
use Throwable;

class Paket extends BaseController
{
    protected $paketModel;
    protected string $qrisPath;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->paketModel = new Paket_m();
        $this->qrisPath = FCPATH . 'themes/qris/';
    }

    public function index()
    {
        return view('admin/paket', [
            'judul' => 'Master Paket Internet',
            'data' => $this->paketModel->daftarPaket()
        ]);
    }

    private function json(bool $status, string $message, array $data = [], int $code = 200)
    {
        return $this->response
            ->setStatusCode($code)
            ->setJSON([
                'status' => $status,
                'message' => $message,
                'data' => $data
            ]);
    }

    /**
     * Membaca request POST, PUT, PATCH dengan aman.
     * JSON hanya diparse jika Content-Type JSON.
     * Form-urlencoded PUT dibaca dari raw body.
     */
    private function requestData(): array
    {
        $contentType = strtolower(
            trim(explode(';', $this->request->getHeaderLine('Content-Type'))[0])
        );

        if ($contentType === 'application/json') {
            $body = $this->request->getBody();

            if ($body === '') {
                return [];
            }

            $json = json_decode($body, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \InvalidArgumentException(
                    'Format JSON tidak valid: ' . json_last_error_msg()
                );
            }

            return is_array($json) ? $json : [];
        }

        if (
            $contentType === 'application/x-www-form-urlencoded' ||
            $contentType === ''
        ) {
            if ($this->request->getMethod() === 'POST') {
                $post = $this->request->getPost();

                if (is_array($post) && !empty($post)) {
                    return $post;
                }
            }

            $body = $this->request->getBody();

            if ($body !== '') {
                $parsed = [];
                parse_str($body, $parsed);

                if (is_array($parsed) && !empty($parsed)) {
                    return $parsed;
                }
            }

            return [];
        }

        $post = $this->request->getPost();

        return is_array($post) ? $post : [];
    }

    private function validasi(array $data): array
    {
        $paket = trim((string) ($data['paket'] ?? ''));
        $tarif = $data['tarif'] ?? null;
        $ppn = $data['ppn'] ?? null;

        if ($paket === '') {
            throw new \InvalidArgumentException('Nama paket wajib diisi.');
        }

        if (mb_strlen($paket) > 100) {
            throw new \InvalidArgumentException('Nama paket maksimal 100 karakter.');
        }

        if (
            $tarif === '' ||
            $tarif === null ||
            !is_numeric($tarif) ||
            (float) $tarif < 0
        ) {
            throw new \InvalidArgumentException('Tarif harus berupa angka minimal 0.');
        }

        if (
            $ppn === '' ||
            $ppn === null ||
            !is_numeric($ppn) ||
            (float) $ppn < 0
        ) {
            throw new \InvalidArgumentException('PPN harus berupa angka minimal 0.');
        }

        return [
            'paket' => $paket,
            'tarif' => (float) $tarif,
            'ppn' => (float) $ppn
        ];
    }

    public function apiDaftar()
    {
        try {
            return $this->json(
                true,
                'Data paket berhasil dimuat.',
                $this->paketModel->daftarPaket()
            );
        } catch (Throwable $e) {
            log_message('error', 'Paket apiDaftar: ' . $e->getMessage());

            return $this->json(false, 'Gagal memuat daftar paket.', [], 500);
        }
    }

    public function apiDetail(string $id)
    {
        try {
            $row = $this->paketModel->detailPaket($id);

            return $row
                ? $this->json(true, 'Detail paket ditemukan.', $row)
                : $this->json(false, 'Data paket tidak ditemukan.', [], 404);
        } catch (Throwable $e) {
            log_message('error', 'Paket apiDetail: ' . $e->getMessage());

            return $this->json(false, 'Gagal memuat detail paket.', [], 500);
        }
    }

    public function apiSimpan()
    {
        try {
            $requestData = $this->requestData();
            $data = $this->validasi($requestData);

            $data['id_paket'] = $this->paketModel->buatIdPaket();
            $data['qris'] = '';

            if (!$this->paketModel->simpanPaket($data)) {
                log_message(
                    'error',
                    'Paket apiSimpan DB Error: ' .
                    json_encode(\Config\Database::connect('apk_internet')->error())
                );

                return $this->json(false, 'Gagal menyimpan paket.', [], 500);
            }

            return $this->json(true, 'Paket berhasil ditambahkan.', [
                'id_paket' => $data['id_paket']
            ]);
        } catch (\InvalidArgumentException $e) {
            return $this->json(false, $e->getMessage(), [], 422);
        } catch (Throwable $e) {
            log_message('error', 'Paket apiSimpan: ' . $e->getMessage());

            return $this->json(
                false,
                'Terjadi kesalahan saat menyimpan paket.',
                [],
                500
            );
        }
    }

    public function apiUbah(string $id)
    {
        try {
            $paketLama = $this->paketModel->detailPaket($id);

            if (!$paketLama) {
                return $this->json(false, 'Data paket tidak ditemukan.', [], 404);
            }

            $requestData = $this->requestData();

            log_message('debug', 'Paket apiUbah request: ' . json_encode($requestData));

            $data = $this->validasi($requestData);

            $result = $this->paketModel->ubahPaket($id, $data);

            if (!$result) {
                log_message(
                    'error',
                    'Paket apiUbah gagal update DB. ID: ' . $id .
                    ' Data: ' . json_encode($data)
                );

                return $this->json(false, 'Gagal mengubah paket di database.', [], 500);
            }

            return $this->json(true, 'Paket berhasil diperbarui.');
        } catch (\InvalidArgumentException $e) {
            return $this->json(false, $e->getMessage(), [], 422);
        } catch (Throwable $e) {
            log_message('error', 'Paket apiUbah Exception: ' . $e->getMessage());

            return $this->json(
                false,
                'Terjadi kesalahan saat mengubah paket.',
                [],
                500
            );
        }
    }

    public function apiUploadQris(string $id)
    {
        try {
            $paket = $this->paketModel->detailPaket($id);

            if (!$paket) {
                return $this->json(false, 'Data paket tidak ditemukan.', [], 404);
            }

            $file = $this->request->getFile('foto');

            if (!$file || !$file->isValid()) {
                return $this->json(false, 'Silakan pilih file gambar QRIS.', [], 422);
            }

            if ($file->getSize() > 10 * 1024 * 1024) {
                return $this->json(false, 'Ukuran file maksimal 10 MB.', [], 422);
            }

            $mime = $file->getMimeType();

            $allowed = [
                'image/jpeg',
                'image/png',
                'image/gif',
                'image/webp'
            ];

            if (!in_array($mime, $allowed, true)) {
                return $this->json(
                    false,
                    'Format file harus JPG, PNG, GIF, atau WEBP.',
                    [],
                    422
                );
            }

            if (
                !is_dir($this->qrisPath) &&
                !mkdir($this->qrisPath, 0755, true) &&
                !is_dir($this->qrisPath)
            ) {
                throw new \RuntimeException('Folder QRIS tidak dapat dibuat.');
            }

            $ext = strtolower($file->getExtension());
            $name = 'qris_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $old = $paket['qris'] ?? '';

            $file->move($this->qrisPath, $name);

            if (!$this->paketModel->ubahPaket($id, ['qris' => $name])) {
                @unlink($this->qrisPath . $name);

                return $this->json(false, 'Gagal menyimpan nama file QRIS.', [], 500);
            }

            if ($old && is_file($this->qrisPath . basename($old))) {
                @unlink($this->qrisPath . basename($old));
            }

            return $this->json(true, 'QRIS berhasil diunggah.', [
                'qris' => $name
            ]);
        } catch (Throwable $e) {
            log_message('error', 'Paket apiUploadQris: ' . $e->getMessage());

            return $this->json(
                false,
                'Terjadi kesalahan saat upload QRIS.',
                [],
                500
            );
        }
    }

    public function apiHapusQris(string $id)
    {
        try {
            $paket = $this->paketModel->detailPaket($id);

            if (!$paket) {
                return $this->json(false, 'Data paket tidak ditemukan.', [], 404);
            }

            if (!$this->paketModel->ubahPaket($id, ['qris' => ''])) {
                return $this->json(false, 'Gagal menghapus QRIS dari data.', [], 500);
            }

            $file = $paket['qris'] ?? '';

            if ($file && is_file($this->qrisPath . basename($file))) {
                @unlink($this->qrisPath . basename($file));
            }

            return $this->json(true, 'QRIS berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('error', 'Paket apiHapusQris: ' . $e->getMessage());

            return $this->json(
                false,
                'Terjadi kesalahan saat menghapus QRIS.',
                [],
                500
            );
        }
    }

    public function apiHapus(string $id)
    {
        try {
            $paket = $this->paketModel->detailPaket($id);

            if (!$paket) {
                return $this->json(false, 'Data paket tidak ditemukan.', [], 404);
            }

            if (!$this->paketModel->hapusPaket($id)) {
                return $this->json(false, 'Gagal menghapus paket.', [], 500);
            }

            if (
                !empty($paket['qris']) &&
                is_file($this->qrisPath . basename($paket['qris']))
            ) {
                @unlink($this->qrisPath . basename($paket['qris']));
            }

            return $this->json(true, 'Paket berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('error', 'Paket apiHapus: ' . $e->getMessage());

            return $this->json(
                false,
                'Terjadi kesalahan saat menghapus paket.',
                [],
                500
            );
        }
    }
}