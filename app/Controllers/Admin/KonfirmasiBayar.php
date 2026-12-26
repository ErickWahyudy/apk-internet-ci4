<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Admin\KonfirmasiBayar_m;
use Config\Database;
class KonfirmasiBayar extends BaseController
{
    protected $konfirmasi;
    protected $db;
    public function __construct()
    {
        $this->konfirmasi = new KonfirmasiBayar_m();
        $this->db = Database::connect();
    }
    public function index()
    {
        $data = [
            'judul' => 'Konfirmasi Bayar',
            'data' => $this->konfirmasi->view_konfirmasi_byr()
        ];
        return view('admin/konfirmasi_bayar', $data);
    }
    public function apiDaftar()
    {
        $data = $this->konfirmasi->view_konfirmasi_byr();
        return $this->response->setJSON([
            'status' => true,
            'data' => $data
        ]);
    }
    public function apiDetail($id = '')
    {
        if ($id === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'ID konfirmasi tidak valid.'
            ]);
        }
        $data = $this->konfirmasi->konfirmasibyr_id($id);
        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => false,
                'message' => 'Data konfirmasi tidak ditemukan.'
            ]);
        }
        return $this->response->setJSON([
            'status' => true,
            'data' => $data
        ]);
    }
    public function apiHapus($id = '')
    {
        if ($id === '') {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'ID konfirmasi tidak valid.'
            ]);
        }
        $konfirmasi = $this->konfirmasi->konfirmasibyr_id($id);
        if (!$konfirmasi) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => false,
                'message' => 'Data konfirmasi tidak ditemukan.'
            ]);
        }
        $this->db->transBegin();
        try {
            $hapus = $this->konfirmasi->delete_konfir_bayar($id);
            if (!$hapus || $this->db->transStatus() === false) {
                $this->db->transRollback();
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => false,
                    'message' => 'Data konfirmasi gagal dihapus.'
                ]);
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Hapus konfirmasi bayar: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => false,
                'message' => 'Terjadi kesalahan saat menghapus data konfirmasi.'
            ]);
        }
        $namaFile = basename((string) ($konfirmasi['bukti_bayar'] ?? ''));
        if ($namaFile !== '') {
            $path = FCPATH . 'themes/bukti_bayar/' . $namaFile;
            if (is_file($path)) {
                @unlink($path);
            }
        }
        return $this->response->setJSON([
            'status' => true,
            'message' => 'Data konfirmasi berhasil dihapus.'
        ]);
    }
}