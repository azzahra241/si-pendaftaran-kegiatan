<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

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
        $messages = [
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Masukkan alamat email yang valid.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal 6 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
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
        $messages = [
            'nama' => [
                'required'   => 'Nama wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Masukkan alamat email yang valid.',
                'is_unique'   => 'Email sudah terdaftar.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal 6 karakter.',
            ],
            'konfirmasi_pass' => [
                'required' => 'Konfirmasi kata sandi wajib diisi.',
                'matches'  => 'Konfirmasi kata sandi tidak sama dengan kata sandi.',
            ],
            'no_hp' => [
                'required'   => 'Nomor HP wajib diisi.',
                'max_length' => 'Nomor HP maksimal 20 karakter.',
            ],
            'tanggal_lahir' => [
                'required'   => 'Tanggal lahir wajib diisi.',
                'valid_date' => 'Tanggal lahir harus menggunakan format yang valid.',
            ],
            'jenis_kelamin' => [
                'required' => 'Jenis kelamin wajib dipilih.',
                'in_list'  => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ((string) $this->request->getPost('tanggal_lahir') > date('Y-m-d')) {
            return redirect()->back()->withInput()->with('errors', [
                'tanggal_lahir' => 'Tanggal lahir tidak boleh melebihi tanggal hari ini.',
            ]);
        }

        try {
            $userId = $this->userModel->insert([
                'nama'          => $this->request->getPost('nama'),
                'email'         => $this->request->getPost('email'),
                'password'      => $this->request->getPost('password'),
                'role'          => 'peserta',
                'no_hp'         => $this->request->getPost('no_hp'),
                'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'aktif'         => 1,
            ]);
        } catch (DatabaseException $e) {
            log_message('error', 'Gagal menyimpan pendaftaran akun: {message}', ['message' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Pendaftaran akun gagal disimpan.');
        }

        if ($userId === false) {
            return redirect()->back()->withInput()->with('error', 'Pendaftaran akun gagal disimpan.');
        }

        return redirect()->to('/login')->with('sukses', 'Pendaftaran akun berhasil, silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('sukses', 'Anda sudah logout.');
    }
}