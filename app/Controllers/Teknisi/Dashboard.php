<?php
namespace App\Controllers\Teknisi;
use App\Controllers\BaseController;
use App\Models\InternetDashboardModel;
class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('internet_logged_in') || session()->get('internet_role') !== 'Teknisi') {
            return redirect()->to(base_url('login'));
        }
        $model = new InternetDashboardModel();
        return view('teknisi/dashboard', [
            'judul' => 'Dashboard Teknisi',
            'dataPeta' => $model->getPetaPelanggan(),
            'tagihan' => $model->getTagihanBelumLunasTeknisi()
        ]);
    }
}