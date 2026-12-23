<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\Informasi_m;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Informasi extends BaseController
{
    protected Informasi_m $Informasi_m;
    protected string $uploadPath;
    protected array $allowedExtensions = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx',
        'ppt', 'pptx', 'jpg', 'png', 'jpeg', 'txt'
    ];

    public function __construct()
    {
        $this->Informasi_m = new Informasi_m();
        helper(['url', 'form']);

        $this->uploadPath = FCPATH . 'themes/file_informasi/';

        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    public function index()
    {
        return view('admin/informasi');
    }

    private function json(
        bool $status,
        string $message,
        $data = [],
        int $httpCode = 200
    ): ResponseInterface {
        return $this->response
            ->setStatusCode($httpCode)
            ->setJSON([
                'status' => $status,
                'message' => $message,
                'data' => $data
            ]);
    }

    private function dataPermintaan(): array
    {
        $contentType = strtolower(
            trim($this->request->getHeaderLine('Content-Type'))
        );

        $rawBody = trim((string) $this->request->getBody());

        if (
            $rawBody !== '' &&
            (
                strpos($contentType, 'application/json') !== false ||
                strpos($rawBody, '{') === 0 ||
                strpos($rawBody, '[') === 0
            )
        ) {
            $decoded = json_decode($rawBody, true);

            if (
                json_last_error() === JSON_ERROR_NONE &&
                is_array($decoded)
            ) {
                return $decoded;
            }

            $formData = [];
            parse_str($rawBody, $formData);

            if ($formData !== []) {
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

        if ($rawBody !== '') {
            $formData = [];
            parse_str($rawBody, $formData);

            if ($formData !== []) {
                return $formData;
            }
        }

        return [];
    }

    public function apiList()
    {
        try {
            return $this->json(
                true,
                'Data informasi berhasil dimuat',
                $this->Informasi_m->getAll()
            );
        } catch (Throwable $e) {
            log_message(
                'error',
                'Informasi::apiList - ' . $e->getMessage()
            );

            return $this->json(
                false,
                'Gagal memuat data informasi',
                [],
                500
            );
        }
    }

    public function apiDetail($id = null)
    {
        $row = $this->Informasi_m->find($id);

        if (!$row) {
            return $this->json(
                false,
                'Data informasi tidak ditemukan',
                [],
                404
            );
        }

        return $this->json(
            true,
            'Detail informasi berhasil dimuat',
            $row
        );
    }

    public function apiCreate()
    {
        $data = $this->dataPermintaan();

        $informasi = trim(
            (string) ($data['informasi'] ?? '')
        );

        if ($informasi === '') {
            return $this->json(
                false,
                'Jenis informasi wajib diisi',
                [],
                422
            );
        }

        try {
            $id = $this->buatIdInformasi();

            $saved = $this->Informasi_m->insert([
                'id_informasi' => $id,
                'informasi' => $informasi,
                'berkas' => ''
            ]);

            if (!$saved) {
                return $this->json(
                    false,
                    'Data informasi gagal disimpan',
                    $this->Informasi_m->errors(),
                    422
                );
            }

            return $this->json(
                true,
                'Data informasi berhasil ditambahkan',
                ['id_informasi' => $id],
                201
            );
        } catch (Throwable $e) {
            log_message(
                'error',
                'Informasi::apiCreate - ' . $e->getMessage()
            );

            return $this->json(
                false,
                'Terjadi kesalahan saat menyimpan informasi',
                [],
                500
            );
        }
    }

    public function apiUpdate($id = null)
    {
        $row = $this->Informasi_m->find($id);

        if (!$row) {
            return $this->json(
                false,
                'Data informasi tidak ditemukan',
                [],
                404
            );
        }

        $data = $this->dataPermintaan();

        $informasi = trim(
            (string) ($data['informasi'] ?? '')
        );

        if ($informasi === '') {
            return $this->json(
                false,
                'Jenis informasi wajib diisi',
                [],
                422
            );
        }

        try {
            if (!$this->Informasi_m->update($id, [
                'informasi' => $informasi
            ])) {
                return $this->json(
                    false,
                    'Data informasi gagal diperbarui',
                    $this->Informasi_m->errors(),
                    422
                );
            }

            return $this->json(
                true,
                'Data informasi berhasil diperbarui',
                $this->Informasi_m->find($id)
            );
        } catch (Throwable $e) {
            log_message(
                'error',
                'Informasi::apiUpdate - ' . $e->getMessage()
            );

            return $this->json(
                false,
                'Terjadi kesalahan saat memperbarui informasi',
                [],
                500
            );
        }
    }

    public function apiUpload($id = null)
    {
        $row = $this->Informasi_m->find($id);

        if (!$row) {
            return $this->json(
                false,
                'Data informasi tidak ditemukan',
                [],
                404
            );
        }

        $file = $this->request->getFile('berkas');

        if (
            !$file ||
            !$file->isValid() ||
            $file->hasMoved()
        ) {
            return $this->json(
                false,
                'Silakan pilih file yang valid untuk diunggah',
                [],
                422
            );
        }

        $ext = strtolower($file->getClientExtension());

        if (!in_array($ext, $this->allowedExtensions, true)) {
            return $this->json(
                false,
                'Format file tidak diizinkan. Format: ' .
                implode(', ', $this->allowedExtensions),
                [],
                422
            );
        }

        if ($file->getSizeByUnit('kb') > 10000) {
            return $this->json(
                false,
                'Ukuran file maksimal 10 MB',
                [],
                422
            );
        }

        $originalName = $file->getClientName();

        $safeName = preg_replace(
            '/[^A-Za-z0-9._-]/',
            '_',
            $originalName
        );

        $safeName = substr($safeName, 0, 180);

        if ($safeName === '') {
            $safeName = 'informasi_' . $id . '.' . $ext;
        }

        $target = $safeName;
        $counter = 1;

        while (is_file($this->uploadPath . $target)) {
            $name = pathinfo(
                $safeName,
                PATHINFO_FILENAME
            );

            $extension = pathinfo(
                $safeName,
                PATHINFO_EXTENSION
            );

            $target = $name . '_' . $counter . '.' . $extension;
            $counter++;
        }

        try {
            if (!$file->move($this->uploadPath, $target)) {
                return $this->json(
                    false,
                    'File gagal diunggah',
                    [],
                    500
                );
            }

            if (!$this->Informasi_m->update($id, [
                'berkas' => $target
            ])) {
                @unlink($this->uploadPath . $target);

                return $this->json(
                    false,
                    'Data file gagal disimpan ke database',
                    [],
                    500
                );
            }

            if (
                !empty($row['berkas']) &&
                $row['berkas'] !== $target &&
                is_file($this->uploadPath . $row['berkas'])
            ) {
                @unlink($this->uploadPath . $row['berkas']);
            }

            return $this->json(
                true,
                'File informasi berhasil diunggah',
                [
                    'berkas' => $target,
                    'url' => base_url(
                        'themes/file_informasi/' .
                        rawurlencode($target)
                    )
                ]
            );
        } catch (Throwable $e) {
            log_message(
                'error',
                'Informasi::apiUpload - ' . $e->getMessage()
            );

            return $this->json(
                false,
                'Terjadi kesalahan saat mengunggah file',
                [],
                500
            );
        }
    }

    public function apiHapusFile($id = null)
    {
        $row = $this->Informasi_m->find($id);

        if (!$row) {
            return $this->json(
                false,
                'Data informasi tidak ditemukan',
                [],
                404
            );
        }

        try {
            if (!$this->Informasi_m->update($id, [
                'berkas' => ''
            ])) {
                return $this->json(
                    false,
                    'Data file gagal diperbarui',
                    [],
                    500
                );
            }

            if (
                !empty($row['berkas']) &&
                is_file($this->uploadPath . $row['berkas'])
            ) {
                @unlink($this->uploadPath . $row['berkas']);
            }

            return $this->json(
                true,
                'File informasi berhasil dihapus'
            );
        } catch (Throwable $e) {
            log_message(
                'error',
                'Informasi::apiHapusFile - ' . $e->getMessage()
            );

            return $this->json(
                false,
                'Terjadi kesalahan saat menghapus file',
                [],
                500
            );
        }
    }

    public function apiDelete($id = null)
    {
        $row = $this->Informasi_m->find($id);

        if (!$row) {
            return $this->json(
                false,
                'Data informasi tidak ditemukan',
                [],
                404
            );
        }

        try {
            if (!$this->Informasi_m->delete($id)) {
                return $this->json(
                    false,
                    'Data informasi gagal dihapus',
                    [],
                    500
                );
            }

            if (
                !empty($row['berkas']) &&
                is_file($this->uploadPath . $row['berkas'])
            ) {
                @unlink($this->uploadPath . $row['berkas']);
            }

            return $this->json(
                true,
                'Data informasi berhasil dihapus'
            );
        } catch (Throwable $e) {
            log_message(
                'error',
                'Informasi::apiDelete - ' . $e->getMessage()
            );

            return $this->json(
                false,
                'Terjadi kesalahan saat menghapus data',
                [],
                500
            );
        }
    }

    private function buatIdInformasi(): string
    {
        do {
            $max = $this->Informasi_m->getMaxId();
            $nomor = 0;

            if (
                $max &&
                preg_match('/^I(\d{3})/', $max, $matches)
            ) {
                $nomor = (int) $matches[1];
            }

            $nomor = ($nomor + 1) % 1000;

            $id = 'I' .
                str_pad(
                    (string) $nomor,
                    3,
                    '0',
                    STR_PAD_LEFT
                ) .
                strtoupper(
                    substr(bin2hex(random_bytes(4)), 0, 6)
                );
        } while ($this->Informasi_m->find($id));

        return $id;
    }
}