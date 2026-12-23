<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\TagihanLunas_m;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class TagihanLunas extends BaseController
{
    protected TagihanLunas_m $tagihanModel;

    public function __construct()
    {
        $this->tagihanModel = new TagihanLunas_m();
    }

    /**
     * Halaman Data Lunas Tagihan
     */
    public function index()
    {
        return view('admin/tagihan_lunas', [
            'judul' => 'Data Lunas Tagihan',
            'pagetitle' => 'Internet',
            'dari' => date('Y'),
            'sampai' => date('Y')
        ]);
    }

    /**
     * API Daftar Tagihan Lunas berdasarkan rentang tahun
     * GET home/api/v1/tagihan-lunas?dari=2025&sampai=2026
     */
    public function apiDaftar(): ResponseInterface
    {
        try {
            $dari = $this->request->getGet('dari');
            $sampai = $this->request->getGet('sampai');

            if (
                $dari === null ||
                $sampai === null ||
                !ctype_digit((string) $dari) ||
                !ctype_digit((string) $sampai)
            ) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => false,
                    'message' => 'Tahun Dari dan Sampai harus diisi dengan benar.'
                ]);
            }

            $dari = (int) $dari;
            $sampai = (int) $sampai;

            if ($dari < 2000 || $sampai > 2100) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => false,
                    'message' => 'Rentang tahun tidak valid.'
                ]);
            }

            if ($dari > $sampai) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => false,
                    'message' => 'Tahun Dari tidak boleh lebih besar daripada Tahun Sampai.'
                ]);
            }

            $data = $this->tagihanModel->getTagihanLunas($dari, $sampai);

            $totalBulanIni = $this->tagihanModel->getTotalPembayaranBulanIni($dari);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Data tagihan lunas berhasil dimuat.',
                'data' => $data,
                'total_bulan_ini' => $totalBulanIni,
                'dari' => $dari,
                'sampai' => $sampai,
                'jumlah_data' => count($data)
            ]);
        } catch (Throwable $e) {
            log_message('error', '[TagihanLunas::apiDaftar] ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Terjadi kesalahan saat mengambil data tagihan lunas.'
            ]);
        }
    }

    /**
     * API Detail Tagihan
     * GET home/api/v1/tagihan-lunas/{id}
     */
    public function apiDetail($id): ResponseInterface
    {
        try {
            $id = (int) $id;

            if ($id <= 0) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => false,
                    'message' => 'ID tagihan tidak valid.'
                ]);
            }

            $data = $this->tagihanModel->getTagihanById($id);

            if (!$data) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => false,
                    'message' => 'Data tagihan tidak ditemukan.'
                ]);
            }

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Detail tagihan berhasil dimuat.',
                'data' => $data
            ]);
        } catch (Throwable $e) {
            log_message('error', '[TagihanLunas::apiDetail] ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Terjadi kesalahan saat mengambil detail tagihan.'
            ]);
        }
    }

    /**
     * API Edit Status dan Tanggal Bayar
     * PUT home/api/v1/tagihan-lunas/{id}
     */
    public function apiUbah($id): ResponseInterface
    {
        try {
            $id = (int) $id;

            if ($id <= 0) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => false,
                    'message' => 'ID tagihan tidak valid.'
                ]);
            }

            $tagihan = $this->tagihanModel->getTagihanById($id);

            if (!$tagihan) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => false,
                    'message' => 'Data tagihan tidak ditemukan.'
                ]);
            }

            $input = $this->request->getRawInput();

            $status = $input['status'] ?? $this->request->getPost('status');
            $tglBayar = $input['tgl_bayar'] ?? $this->request->getPost('tgl_bayar');

            if (!in_array($status, ['BL', 'LS'], true)) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => false,
                    'message' => 'Status tagihan harus BL atau LS.'
                ]);
            }

            if (
                empty($tglBayar) ||
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglBayar) ||
                !checkdate(
                    (int) substr($tglBayar, 5, 2),
                    (int) substr($tglBayar, 8, 2),
                    (int) substr($tglBayar, 0, 4)
                )
            ) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => false,
                    'message' => 'Tanggal bayar tidak valid.'
                ]);
            }

            $updated = $this->tagihanModel->updateTagihan($id, [
                'status' => $status,
                'tgl_bayar' => $tglBayar
            ]);

            if (!$updated) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => false,
                    'message' => 'Data tagihan gagal diperbarui.'
                ]);
            }

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Data tagihan berhasil diperbarui.',
                'data' => [
                    'id_tagihan' => $id,
                    'status' => $status,
                    'tgl_bayar' => $tglBayar
                ]
            ]);
        } catch (Throwable $e) {
            log_message('error', '[TagihanLunas::apiUbah] ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Terjadi kesalahan saat memperbarui tagihan.'
            ]);
        }
    }

    /**
     * API Hapus Tagihan
     * DELETE home/api/v1/tagihan-lunas/{id}
     */
    public function apiHapus($id): ResponseInterface
    {
        try {
            $id = (int) $id;

            if ($id <= 0) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => false,
                    'message' => 'ID tagihan tidak valid.'
                ]);
            }

            $tagihan = $this->tagihanModel->getTagihanById($id);

            if (!$tagihan) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => false,
                    'message' => 'Data tagihan tidak ditemukan.'
                ]);
            }

            $deleted = $this->tagihanModel->hapusTagihan($id);

            if (!$deleted) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => false,
                    'message' => 'Data tagihan gagal dihapus.'
                ]);
            }

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Data tagihan berhasil dihapus.',
                'id_tagihan' => $id
            ]);
        } catch (Throwable $e) {
            log_message('error', '[TagihanLunas::apiHapus] ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Terjadi kesalahan saat menghapus tagihan.'
            ]);
        }
    }
}