<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profil extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $user = $this->userModel->find(session()->get('id'));
        return view('profil', ['user' => $user]);
    }

    public function simpan()
    {
        $id = session()->get('id');

        $rules = [
            'nama'          => 'required|min_length[3]|max_length[100]',
            'email'         => "required|valid_email|is_unique[users.email,id,{$id}]",
            'no_hp'         => 'required|max_length[20]',
            'tanggal_lahir' => 'required|valid_date[Y-m-d]',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'          => $this->request->getPost('nama'),
            'email'         => $this->request->getPost('email'),
            'no_hp'         => $this->request->getPost('no_hp'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
        ];

        $pass = (string) $this->request->getPost('password');
        if ($pass !== '') {
            $data['password'] = $pass;
        }

        $this->userModel->update($id, $data);
        session()->set(['nama' => $data['nama'], 'email' => $data['email']]);

        return redirect()->to('/profil')->with('sukses', 'Profil diperbarui.');
    }
}