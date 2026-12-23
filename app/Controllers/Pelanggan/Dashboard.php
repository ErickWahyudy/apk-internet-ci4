<?php
namespace App\Controllers\Pelanggan;
use App\Controllers\BaseController;
use App\Models\InternetDashboardModel;
class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('internet_logged_in') || session()->get('internet_role') !== 'Pelanggan') {
            return redirect()->to(base_url('login'));
        }
        $idPelanggan = (int) session()->get('id_pelanggan');
        if ($idPelanggan <= 0) {
            return redirect()->to(base_url('logout'));
        }
        $data = (new InternetDashboardModel())->summaryPelanggan($idPelanggan);
        return view('pelanggan/dashboard', [
            'judul' => 'Dashboard Pelanggan',
            'summary' => $data,
            'tagihan' => $data['tagihan'],
            'informasi' => $data['informasi']
        ]);
    }
}