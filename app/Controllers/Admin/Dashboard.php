<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Admin\Dashboard_m;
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
        $data = [
            'title' => 'Dashboard Administrator Internet',
            'pagetitle' => 'Internet',
            'ringkasan' => $this->Dashboard_m->getRingkasan()
        ];
        return view('admin/dashboard', $data);
    }
}