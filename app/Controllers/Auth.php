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
            return redirect()->to(session()->get('role') === 'admin' ? '/admin/dashboard' : '/profil');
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

        if ((int) ($user['aktif'] ?? 0) !== 1) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda tidak aktif');
        }

        $role = $user['role'] ?? 'peserta';

        session()->set([
            'id'    => $user['id'],
            'nama'  => $user['nama'] ?? 'Pengguna',
            'email' => $user['email'],
            'role'  => $role,
            'login' => true,
        ]);

        $redirect = $role === 'admin' ? '/admin/dashboard' : '/profil';

        return redirect()->to($redirect)->with('sukses', 'Berhasil login.');
    }

    public function register()
    {
        if (session()->get('login')) {
            return redirect()->to(session()->get('role') === 'admin' ? '/admin/dashboard' : '/profil');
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
            'no_hp'           => 'required|max_length[20]',
            'tanggal_lahir'   => 'required|valid_date[Y-m-d]',
            'jenis_kelamin'   => 'required|in_list[Laki-laki,Perempuan]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'password'      => $this->request->getPost('password'),
            'role'          => 'peserta',
            'no_hp'         => $this->request->getPost('no_hp'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'aktif'         => 1,
        ]);

        return redirect()->to('/login')->with('sukses', 'Pendaftaran akun berhasil, silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('sukses', 'Anda sudah logout.');
    }
}