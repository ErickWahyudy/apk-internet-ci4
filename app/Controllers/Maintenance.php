<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController; // Gunakan ResourceController untuk respond()

class Maintenance extends ResourceController
{

    public function index()
    {
        return view('maintenance/pages-maintenance');
    }
}
