<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login(): string
    {
        return view('auth/login', [
            'title'      => 'Masuk - LariKuy',
            'isLoggedIn' => false,
            'activeNav'  => '',
        ]);
    }

    public function register(): string
    {
        return view('auth/register', [
            'title'      => 'Daftar Akun - LariKuy',
            'isLoggedIn' => false,
            'activeNav'  => '',
        ]);
    }

    public function lupaPassword(): string
    {
        return view('auth/lupa_password', [
            'title'      => 'Lupa Kata Sandi - LariKuy',
            'isLoggedIn' => false,
            'activeNav'  => '',
        ]);
    }
}
