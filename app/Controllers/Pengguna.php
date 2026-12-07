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
            'role'     => 'required|in_list[admin,user]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
        ]);

        return redirect()->to('/pengguna')->with('success', 'Pengguna ditambahkan.');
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
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role'  => 'required|in_list[admin,user]',
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'role'  => $this->request->getPost('role'),
        ];

        $pass = (string) $this->request->getPost('password');
        if ($pass !== '') {
            $data['password'] = password_hash($pass, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/pengguna')->with('success', 'Data pengguna diperbarui.');
    }

    public function hapus($id)
    {
        if ((int) $id === (int) session()->get('id')) {
            return redirect()->to('/pengguna')->with('error', 'Akun sendiri tidak bisa dihapus.');
        }

        $this->userModel->delete($id);
        return redirect()->to('/pengguna')->with('success', 'Pengguna dihapus.');
    }
}
