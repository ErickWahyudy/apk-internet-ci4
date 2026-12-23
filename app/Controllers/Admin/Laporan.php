<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Admin\Laporan_m;
class Laporan extends BaseController
{
    protected $laporanModel;
    public function __construct()
    {
        $this->laporanModel = new Laporan_m();
    }
    public function index()
    {
        $tahunSekarang = (int) date('Y');
        $tahunMulai = $tahunSekarang - 4;
        $tahunSelesai = $tahunSekarang;
        $data = [
            'judul' => 'Laporan Keuangan',
            'years_range' => range($tahunSelesai, $tahunMulai),
            'data' => $this->laporanModel->getLaporanKeuangan($tahunMulai, $tahunSelesai)
        ];
        return view('admin/laporan', $data);
    }
}