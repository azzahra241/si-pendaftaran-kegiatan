<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('beranda', [
            'title'      => 'LariKuy - Sistem Informasi Pendaftaran Fun Run',
            'isLoggedIn' => false,
            'activeNav'  => 'event',
        ]);
    }
}
