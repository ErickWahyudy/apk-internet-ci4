<?php
namespace App\Controllers;
use App\Models\Struk_m;
use CodeIgniter\API\ResponseTrait;
class Struk extends BaseController
{
    use ResponseTrait;
    protected $strukModel;
    public function __construct()
    {
        $this->strukModel = new Struk_m();
    }
    public function index()
    {
        $jenis = $this->request->getGet('jenis') ?? 'bulanan';
        $id = trim((string) ($this->request->getGet('id') ?? ''));
        if (!in_array($jenis, ['bulanan', 'lain'], true) || $id === '') {
            return view('other/struk', [
                'jenis' => 'bulanan',
                'id' => '',
                'judul' => 'Struk Pembayaran'
            ]);
        }
        return view('other/struk', [
            'jenis' => $jenis,
            'id' => $id,
            'judul' => 'Struk Pembayaran'
        ]);
    }
    public function apiBulanan($id)
    {
        $id = trim((string) $id);
        if ($id === '' || !ctype_digit($id) || (int) $id < 1) {
            return $this->failValidationErrors('ID tagihan tidak valid.');
        }
        $data = $this->strukModel->getStrukBulanan((int) $id);
        if (!$data) {
            return $this->failNotFound('Data struk tagihan bulanan tidak ditemukan.');
        }
        return $this->respond([
            'status' => true,
            'message' => 'Data struk tagihan bulanan berhasil diambil.',
            'data' => $data
        ]);
    }
    public function apiTagihanLain($id)
    {
        $id = trim((string) $id);
        if ($id === '') {
            return $this->failValidationErrors('ID tagihan lain tidak valid.');
        }
        $data = $this->strukModel->getStrukTagihanLain($id);
        if (!$data) {
            return $this->failNotFound('Data struk tagihan lain tidak ditemukan.');
        }
        return $this->respond([
            'status' => true,
            'message' => 'Data struk tagihan lain berhasil diambil.',
            'data' => $data
        ]);
    }
}