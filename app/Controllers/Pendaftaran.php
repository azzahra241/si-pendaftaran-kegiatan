<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PendaftaranModel;

class Pendaftaran extends BaseController
{
    public function riwayat()
    {
        $userId = $this->currentUserId();
        if ($userId === 0) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $pendaftaran = (new PendaftaranModel())->byUser($userId);

        return view('pendaftaran/riwayat', [
            'pendaftaran' => $pendaftaran,
        ]);
    }

    public function tiket(int $pendaftaranId)
    {
        $userId = $this->currentUserId();
        if ($userId === 0) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $tiket = (new PendaftaranModel())->tiket($pendaftaranId, $userId);
        if (! $tiket) {
            return redirect()->to('/riwayat')->with('error', 'Tiket pendaftaran tidak ditemukan.');
        }

        return view('pendaftaran/tiket', [
            'pendaftaran' => $tiket,
        ]);
    }

    public function daftar()
    {
        $userId = $this->currentUserId();
        if ($userId === 0) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $aturan = [
            'kategori_id'         => 'required|is_natural_no_zero',
            'ukuran_jersey'       => 'required|in_list[S,M,L,XL,XXL]',
            'kontak_darurat_nama' => 'required|max_length[100]',
            'kontak_darurat_telp' => 'required|max_length[20]',
            'setuju_waiver'       => 'required|in_list[1]',
            'nama_wali'           => 'permit_empty|max_length[100]',
        ];
        $pesan = [
            'kategori_id'         => ['required' => 'Pilih kategori lari.', 'is_natural_no_zero' => 'Kategori tidak valid.'],
            'ukuran_jersey'       => ['required' => 'Pilih ukuran jersey.', 'in_list' => 'Ukuran jersey tidak valid.'],
            'kontak_darurat_nama' => ['required' => 'Nama kontak darurat wajib diisi.', 'max_length' => 'Nama kontak darurat maksimal 100 karakter.'],
            'kontak_darurat_telp' => ['required' => 'Nomor telepon kontak darurat wajib diisi.', 'max_length' => 'Nomor telepon maksimal 20 karakter.'],
            'setuju_waiver'       => ['required' => 'Anda harus menyetujui pernyataan kesehatan (waiver).', 'in_list' => 'Anda harus menyetujui pernyataan kesehatan (waiver).'],
            'nama_wali'           => ['max_length' => 'Nama wali maksimal 100 karakter.'],
        ];

        if (! $this->validate($aturan, $pesan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $hasil = (new PendaftaranModel())->daftar(
            $userId,
            (int) $this->request->getPost('kategori_id'),
            $this->request->getPost(['ukuran_jersey', 'kontak_darurat_nama', 'kontak_darurat_telp', 'setuju_waiver', 'nama_wali'])
        );

        if ($hasil['ok']) {
            return redirect()->to('/tiket/' . $hasil['pendaftaran_id'])->with('success', $hasil['pesan']);
        }

        return redirect()->back()->withInput()->with('error', $hasil['pesan']);
    }

    public function batal(int $pendaftaranId)
    {
        $userId = $this->currentUserId();
        if ($userId === 0) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $hasil = (new PendaftaranModel())->batal($pendaftaranId, $userId);

        return redirect()->to('/riwayat')->with($hasil['ok'] ? 'success' : 'error', $hasil['pesan']);
    }

    private function currentUserId(): int
    {
        return (int) (session()->get('id') ?? session()->get('user_id') ?? 0);
    }
}
