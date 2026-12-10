<?php

namespace App\Controllers;

use App\Models\UserModel;

class Pengguna extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('pengguna/index', [
            'pengguna' => $this->userModel->findAll(),
        ]);
    }

    public function tambah()
    {
        return view('pengguna/tambah');
    }

    public function simpan()
    {
        $rules = [
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'           => 'required|in_list[admin,peserta]',
            'no_hp'          => 'required|max_length[20]',
            'tanggal_lahir'  => 'required|valid_date[Y-m-d]',
            'jenis_kelamin'  => 'required|in_list[Laki-laki,Perempuan]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'password'      => $this->request->getPost('password'),
            'role'          => $this->request->getPost('role'),
            'no_hp'         => $this->request->getPost('no_hp'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'aktif'         => 1,
        ]);

        return redirect()->to('/pengguna')->with('sukses', 'Pengguna ditambahkan.');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/pengguna')->with('error', 'Data tidak ditemukan.');
        }

        return view('pengguna/edit', ['user' => $user]);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/pengguna')->with('error', 'Data tidak ditemukan.');
        }

        $rules = [
            'nama'          => 'required|min_length[3]|max_length[100]',
            'email'         => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role'          => 'required|in_list[admin,peserta]',
            'no_hp'         => 'required|max_length[20]',
            'tanggal_lahir' => 'required|valid_date[Y-m-d]',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
        ];

        if ($this->request->getPost('aktif') !== null) {
            $rules['aktif'] = 'required|in_list[0,1]';
        }

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'role'          => $this->request->getPost('role'),
            'no_hp'         => $this->request->getPost('no_hp'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
        ];

        if ($this->request->getPost('aktif') !== null) {
            $data['aktif'] = (int) $this->request->getPost('aktif');
        }

        $pass = (string) $this->request->getPost('password');
        if ($pass !== '') {
            $data['password'] = $pass;
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/pengguna')->with('sukses', 'Data pengguna diperbarui.');
    }

    public function hapus($id)
    {
        if ((int) $id === (int) session()->get('id')) {
            return redirect()->to('/pengguna')->with('error', 'Akun sendiri tidak bisa dihapus.');
        }

        if (! $this->userModel->find($id)) {
            return redirect()->to('/pengguna')->with('error', 'Data tidak ditemukan.');
        }

        if (! $this->userModel->update($id, ['aktif' => 0])) {
            return redirect()->to('/pengguna')->with('error', 'Akun gagal dinonaktifkan.');
        }

        return redirect()->to('/pengguna')->with('sukses', 'Pengguna dinonaktifkan.');
    }
}
