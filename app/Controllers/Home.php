<?php

namespace App\Controllers;

use App\Models\LoginLog_m;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    protected $LoginLog_m;

    public function index()
    {
        return view('home/index');
    }

    public function count_login()
    {
        $loginLogModel = new \App\Models\LoginLog_m();
        $logs = $loginLogModel->countLoginByMonthCurrentYear();
        return $this->response->setJSON($logs);
    }

    public function root($path = '')
    {
        if ($path !== '') {
            if (@file_exists(APPPATH . 'Views/' . $path . '.php')) {
                return view($path);
            } else {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        } else {
            echo 'Page Not Found.';
        }
    }
}
