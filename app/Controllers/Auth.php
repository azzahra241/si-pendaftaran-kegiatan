<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if (session()->get('login')) {
            return redirect()->to('/profil');
        }

        return view('auth/login');
    }

    public function prosesLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->where('email', $this->request->getPost('email'))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->set([
            'id'    => $user['id'],
            'nama'  => $user['nama'] ?? 'Pengguna',
            'email' => $user['email'],
            'role'  => $user['role'] ?? 'user',
            'login' => true,
        ]);

        return redirect()->to('/profil')->with('success', 'Berhasil login.');
    }

    public function register()
    {
        if (session()->get('login')) {
            return redirect()->to('/profil');
        }

        return view('auth/register');
    }

    public function prosesRegister()
    {
        $rules = [
            'nama'            => 'required|min_length[3]|max_length[100]',
            'email'           => 'required|valid_email|is_unique[users.email]',
            'password'        => 'required|min_length[6]',
            'konfirmasi_pass' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'user',
        ]);

        return redirect()->to('/login')->with('success', 'Pendaftaran akun berhasil, silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda sudah logout.');
    }
}