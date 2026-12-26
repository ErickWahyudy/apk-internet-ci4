<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Admin\Maps_m;
use CodeIgniter\API\ResponseTrait;
class Maps extends BaseController
{
    use ResponseTrait;
    protected $mapsModel;
    public function __construct()
    {
        $this->mapsModel = new Maps_m();
    }
    public function index()
    {
        return view('admin/maps', [
            'judul' => 'Data Peta Pelanggan'
        ]);
    }
    public function apiData()
    {
        try {
            $data = $this->mapsModel->viewPelangganAktif();
            $tagihan = $this->mapsModel->viewTagihanBelumLunas();
            return $this->respond([
                'status' => true,
                'message' => 'Data Maps Pelanggan berhasil diambil.',
                'data' => $data,
                'tagihan' => $tagihan
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'API Maps Pelanggan: ' . $e->getMessage());
            return $this->respond([
                'status' => false,
                'message' => 'Gagal mengambil data Maps Pelanggan.',
                'data' => [],
                'tagihan' => []
            ], 500);
        }
    }
}