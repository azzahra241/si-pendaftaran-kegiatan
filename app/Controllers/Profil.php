<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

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

        $messages = [
            'nama' => [
                'required'   => 'Nama wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Masukkan alamat email yang valid.',
                'is_unique'   => 'Email sudah digunakan oleh akun lain.',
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
            'password' => [
                'min_length' => 'Kata sandi minimal 6 karakter.',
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

        try {
            $updated = $this->userModel->update($id, $data);
        } catch (DatabaseException $e) {
            log_message('error', 'Gagal memperbarui profil pengguna: {message}', ['message' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Profil gagal diperbarui.');
        }

        if (! $updated) {
            return redirect()->back()->withInput()->with('error', 'Profil gagal diperbarui.');
        }

        session()->set(['nama' => $data['nama'], 'email' => $data['email']]);

        return redirect()->to('/profil')->with('sukses', 'Profil diperbarui.');
    }
}