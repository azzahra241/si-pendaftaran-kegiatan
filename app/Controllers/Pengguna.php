<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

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
        $messages = $this->pesanValidasiPengguna();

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
                'role'          => $this->request->getPost('role'),
                'no_hp'         => $this->request->getPost('no_hp'),
                'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'aktif'         => 1,
            ]);
        } catch (DatabaseException $e) {
            log_message('error', 'Gagal menyimpan data pengguna: {message}', ['message' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Data pengguna gagal disimpan.');
        }

        if ($userId === false) {
            return redirect()->back()->withInput()->with('error', 'Data pengguna gagal disimpan.');
        }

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
        $messages = $this->pesanValidasiPengguna();
        $messages['aktif'] = [
            'required' => 'Status akun wajib dipilih.',
            'in_list'  => 'Status akun tidak valid.',
        ];
        $messages['password'] = [
            'min_length' => 'Kata sandi minimal 6 karakter.',
        ];

        if ($this->request->getPost('aktif') !== null) {
            $rules['aktif'] = 'required|in_list[0,1]';
        }

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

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

        try {
            $updated = $this->userModel->update($id, $data);
        } catch (DatabaseException $e) {
            log_message('error', 'Gagal memperbarui data pengguna: {message}', ['message' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Data pengguna gagal diperbarui.');
        }

        if (! $updated) {
            return redirect()->back()->withInput()->with('error', 'Data pengguna gagal diperbarui.');
        }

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

        try {
            $updated = $this->userModel->update($id, ['aktif' => 0]);
        } catch (DatabaseException $e) {
            log_message('error', 'Gagal menonaktifkan pengguna: {message}', ['message' => $e->getMessage()]);

            return redirect()->to('/pengguna')->with('error', 'Akun gagal dinonaktifkan.');
        }

        if (! $updated) {
            return redirect()->to('/pengguna')->with('error', 'Akun gagal dinonaktifkan.');
        }

        return redirect()->to('/pengguna')->with('sukses', 'Pengguna dinonaktifkan.');
    }

    private function pesanValidasiPengguna(): array
    {
        return [
            'nama' => [
                'required'   => 'Nama wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Masukkan alamat email yang valid.',
                'is_unique'   => 'Email sudah terdaftar atau digunakan oleh akun lain.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal 6 karakter.',
            ],
            'role' => [
                'required' => 'Peran pengguna wajib dipilih.',
                'in_list'  => 'Peran pengguna harus Admin atau Peserta.',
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
    }
}
