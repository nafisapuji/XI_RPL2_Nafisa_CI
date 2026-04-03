<?php

namespace App\Controllers;

class Halo extends BaseController
{
    public function index()
    {
        $data['title'] = 'Halo Dunia !';
        $data['msg'] = 'Selamat Datang di CodeIgniter 4';
        echo view('halo_view',$data);
    }
}
