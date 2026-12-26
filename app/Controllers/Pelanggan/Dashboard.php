<?php
namespace App\Controllers\Pelanggan;
use App\Controllers\BaseController;
use App\Models\Pelanggan\Dashboard_m;
class Dashboard extends BaseController
{
    protected Dashboard_m $Dashboard_m;
    public function __construct()
    {
        $this->Dashboard_m = new Dashboard_m();
        helper(['url', 'form']);
        date_default_timezone_set('Asia/Jakarta');
    }
    public function index()
    {
        if (session()->get('logged_in') !== true || session()->get('account_type') !== 'pelanggan') {
            return redirect()->to(base_url('login'));
        }
        $idPelanggan = session()->get('id_pelanggan');
        if (empty($idPelanggan)) {
            return redirect()->to(base_url('login'));
        }
        $data = [
            'title' => 'Dashboard Pelanggan Internet',
            'pagetitle' => 'Internet',
            'dashboard' => $this->Dashboard_m->getDashboard($idPelanggan)
        ];
        return view('pelanggan/dashboard', $data);
    }
}