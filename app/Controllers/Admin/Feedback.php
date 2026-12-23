<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Admin\Feedback_m;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;
class Feedback extends BaseController
{
    protected Feedback_m $Feedback_m;
    public function __construct()
    {
        $this->Feedback_m = new Feedback_m();
    }
    public function index()
    {
        return view('admin/feedback');
    }
    private function json(bool $status,string $message,$data = [],int $httpCode = 200): ResponseInterface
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
        if ($rawBody !== '' && (strpos($contentType, 'application/json') !== false || strpos($rawBody, '{') === 0 || strpos($rawBody, '[') === 0)) {
            $decoded = json_decode($rawBody, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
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
    private function buatIdFeedback(): string
    {
        do {
            $last = $this->Feedback_m->id_urut();
            $lastId = (string) ($last['id_feedback'] ?? '');
            $nomor = 0;
            if (preg_match('/^F(\d{3})/', $lastId, $matches)) {
                $nomor = (int) $matches[1];
            }
            $nomor++;
            if ($nomor > 999) {
                throw new \RuntimeException('Nomor urut feedback telah mencapai batas 999.');
            }
            $prefix = 'F' . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
            $karakter = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            $acak = '';
            for ($i = 0; $i < 6; $i++) {
                $acak .= $karakter[random_int(0, strlen($karakter) - 1)];
            }
            $id = $prefix . $acak;
        } while ($this->Feedback_m->view_id($id));
        return $id;
    }
    public function apiDaftar()
    {
        try {
            return $this->json(true, 'Data feedback berhasil dimuat.', $this->Feedback_m->view());
        } catch (Throwable $e) {
            log_message('error', 'Feedback::apiDaftar - ' . $e->getMessage());
            return $this->json(false, 'Gagal memuat data feedback.', [], 500);
        }
    }
    public function apiDetail($id = null)
    {
        try {
            $id = trim((string) $id);
            if ($id === '') {
                return $this->json(false, 'ID feedback tidak valid.', [], 400);
            }
            $row = $this->Feedback_m->view_id($id);
            if (!$row) {
                return $this->json(false, 'Data feedback tidak ditemukan.', [], 404);
            }
            return $this->json(true, 'Detail feedback berhasil dimuat.', $row);
        } catch (Throwable $e) {
            log_message('error', 'Feedback::apiDetail - ' . $e->getMessage());
            return $this->json(false, 'Gagal mengambil detail feedback.', [], 500);
        }
    }
    public function apiSimpan()
    {
        try {
            $data = $this->dataPermintaan();
            if ($data === []) {
                return $this->json(false, 'Data permintaan kosong atau format data tidak dikenali.', [], 400);
            }
            $nama = trim((string) ($data['nama'] ?? ''));
            $noHp = trim((string) ($data['no_hp'] ?? ''));
            $nilai = trim((string) ($data['nilai'] ?? ''));
            $feedback = trim((string) ($data['feedback'] ?? ''));
            $tanggal = trim((string) ($data['tanggal'] ?? ''));
            if ($tanggal === '') {
                $tanggal = date('Y-m-d');
            }
            $validasi = [
                'nama' => $nama,
                'no_hp' => $noHp,
                'nilai' => $nilai,
                'feedback' => $feedback,
                'tanggal' => $tanggal
            ];
            $aturan = [
                'nama' => 'required|max_length[255]',
                'no_hp' => 'required|max_length[100]',
                'nilai' => 'required|numeric',
                'feedback' => 'required',
                'tanggal' => 'required|valid_date[Y-m-d]'
            ];
            if (!$this->validateData($validasi, $aturan)) {
                return $this->json(false, 'Validasi gagal. Periksa kembali data yang diisi.', $this->validator->getErrors(), 422);
            }
            $simpan = [
                'id_feedback' => $this->buatIdFeedback(),
                'nama' => $nama,
                'no_hp' => $noHp,
                'nilai' => $nilai,
                'feedback' => $feedback,
                'tanggal' => $tanggal
            ];
            if (!$this->Feedback_m->add($simpan)) {
                return $this->json(false, 'Data feedback gagal disimpan.', $this->Feedback_m->errors(), 422);
            }
            return $this->json(true, 'Data feedback berhasil ditambahkan.', [
                'id_feedback' => $simpan['id_feedback']
            ], 201);
        } catch (Throwable $e) {
            log_message('error', 'Feedback::apiSimpan - ' . $e->getMessage());
            return $this->json(false, 'Terjadi kesalahan saat menyimpan feedback.', [], 500);
        }
    }
    public function apiUbah($id = null)
    {
        try {
            $id = trim((string) $id);
            if ($id === '') {
                return $this->json(false, 'ID feedback tidak valid.', [], 400);
            }
            $row = $this->Feedback_m->view_id($id);
            if (!$row) {
                return $this->json(false, 'Data feedback tidak ditemukan.', [], 404);
            }
            $data = $this->dataPermintaan();
            if ($data === []) {
                return $this->json(false, 'Data permintaan kosong atau format data tidak dikenali.', [], 400);
            }
            $nilai = trim((string) ($data['nilai'] ?? ''));
            $feedback = trim((string) ($data['feedback'] ?? ''));
            $tanggal = trim((string) ($data['tanggal'] ?? ''));
            $validasi = [
                'nilai' => $nilai,
                'feedback' => $feedback,
                'tanggal' => $tanggal
            ];
            $aturan = [
                'nilai' => 'required|numeric',
                'feedback' => 'required',
                'tanggal' => 'required|valid_date[Y-m-d]'
            ];
            if (!$this->validateData($validasi, $aturan)) {
                log_message('warning', 'Feedback::apiUbah validasi gagal: ' . json_encode($this->validator->getErrors()));
                return $this->json(false, 'Validasi gagal. Periksa kembali data yang diisi.', $this->validator->getErrors(), 422);
            }
            $update = [
                'nilai' => $nilai,
                'feedback' => $feedback,
                'tanggal' => $tanggal
            ];
            if (!$this->Feedback_m->update_data($id, $update)) {
                log_message('error', 'Feedback::apiUbah gagal: ' . json_encode($this->Feedback_m->errors()));
                return $this->json(false, 'Data feedback gagal diperbarui.', $this->Feedback_m->errors(), 422);
            }
            return $this->json(true, 'Data feedback berhasil diperbarui.', $this->Feedback_m->view_id($id));
        } catch (Throwable $e) {
            log_message('error', 'Feedback::apiUbah ID ' . (string) $id . ' - ' . $e->getMessage());
            return $this->json(false, 'Terjadi kesalahan saat memperbarui feedback.', [], 500);
        }
    }
    public function apiHapus($id = null)
    {
        try {
            $id = trim((string) $id);
            if ($id === '') {
                return $this->json(false, 'ID feedback tidak valid.', [], 400);
            }
            $row = $this->Feedback_m->view_id($id);
            if (!$row) {
                return $this->json(false, 'Data feedback tidak ditemukan.', [], 404);
            }
            if (!$this->Feedback_m->delete_data($id)) {
                return $this->json(false, 'Data feedback gagal dihapus.', [], 500);
            }
            return $this->json(true, 'Data feedback berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('error', 'Feedback::apiHapus - ' . $e->getMessage());
            return $this->json(false, 'Terjadi kesalahan saat menghapus feedback.', [], 500);
        }
    }
}