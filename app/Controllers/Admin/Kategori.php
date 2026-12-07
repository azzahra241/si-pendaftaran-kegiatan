<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use App\Models\KategoriLariModel;
use App\Models\PendaftaranModel;

class Kategori extends AdminBaseController
{
    private const BIB_MAKS_URUT = 999;

    protected EventModel $eventModel;
    protected KategoriLariModel $kategoriModel;
    protected PendaftaranModel $pendaftaranModel;

    public function __construct()
    {
        $this->eventModel       = new EventModel();
        $this->kategoriModel    = new KategoriLariModel();
        $this->pendaftaranModel = new PendaftaranModel();
    }

    public function index(int $eventId)
    {
        $event = $this->eventModel->find($eventId);
        if (! $event) {
            return redirect()->to('/admin/event')->with('error', 'Event tidak ditemukan.');
        }

        return view('admin/kategori/index', [
            'event'    => $event,
            'kategori' => $this->kategoriModel->withSisaKuota($eventId),
        ]);
    }

    public function tambah(int $eventId)
    {
        $event = $this->eventModel->find($eventId);
        if (! $event) {
            return redirect()->to('/admin/event')->with('error', 'Event tidak ditemukan.');
        }

        return view('admin/kategori/tambah', [
            'event' => $event,
        ]);
    }

    public function simpan(int $eventId)
    {
        $event = $this->eventModel->find($eventId);
        if (! $event) {
            return redirect()->to('/admin/event')->with('error', 'Event tidak ditemukan.');
        }

        if (! $this->validate($this->aturanValidasi())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama    = trim((string) $this->request->getPost('nama'));
        $kuota   = (int) $this->request->getPost('kuota');
        $bibAwal = (int) $this->request->getPost('bib_awal');

        if ($this->duplikatNamaKategori($eventId, $nama)) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori sudah ada pada event ini.');
        }

        $bentrok = $this->cekBentrokBib($eventId, $bibAwal, $kuota);
        if ($bentrok !== null) {
            return redirect()->back()->withInput()->with('error', $bentrok);
        }

        $this->kategoriModel->insert([
            'event_id' => $eventId,
            'nama'     => $nama,
            'jarak_km' => (float) $this->request->getPost('jarak_km'),
            'kuota'    => $kuota,
            'usia_min' => (int) $this->request->getPost('usia_min'),
            'bib_awal' => $bibAwal,
        ]);

        return redirect()->to('/admin/event/' . $eventId . '/kategori')->with('success', 'Kategori lari berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (! $kategori) {
            return redirect()->to('/admin/event')->with('error', 'Kategori tidak ditemukan.');
        }

        $event = $this->eventModel->find((int) $kategori['event_id']);
        if (! $event) {
            return redirect()->to('/admin/event')->with('error', 'Event untuk kategori ini tidak ditemukan.');
        }

        $kategori['terisi'] = $this->pendaftaranModel->terisi($id);

        return view('admin/kategori/edit', [
            'event'    => $event,
            'kategori' => $kategori,
        ]);
    }

    public function update(int $id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (! $kategori) {
            return redirect()->to('/admin/event')->with('error', 'Kategori tidak ditemukan.');
        }

        $eventId = (int) $kategori['event_id'];
        if (! $this->eventModel->find($eventId)) {
            return redirect()->to('/admin/event')->with('error', 'Event untuk kategori ini tidak ditemukan.');
        }

        if (! $this->validate($this->aturanValidasi())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama    = trim((string) $this->request->getPost('nama'));
        $kuota   = (int) $this->request->getPost('kuota');
        $bibAwal = (int) $this->request->getPost('bib_awal');

        if ($this->duplikatNamaKategori($eventId, $nama, $id)) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori sudah digunakan oleh kategori lain di event ini.');
        }

        $terisi = $this->pendaftaranModel->terisi($id);
        if ($kuota < $terisi) {
            return redirect()->back()->withInput()->with(
                'error',
                "Kuota tidak boleh kurang dari jumlah peserta terdaftar saat ini ({$terisi})."
            );
        }

        $jumlahRiwayatDaftar = $this->pendaftaranModel->where('kategori_id', $id)->countAllResults();
        if ($jumlahRiwayatDaftar > 0 && $bibAwal !== (int) $kategori['bib_awal']) {
            return redirect()->back()->withInput()->with(
                'error',
                'Nomor BIB awal tidak dapat diubah karena sudah ada peserta terdaftar pada kategori ini.'
            );
        }

        $bentrok = $this->cekBentrokBib($eventId, $bibAwal, $kuota, $id);
        if ($bentrok !== null) {
            return redirect()->back()->withInput()->with('error', $bentrok);
        }

        $this->kategoriModel->update($id, [
            'nama'     => $nama,
            'jarak_km' => (float) $this->request->getPost('jarak_km'),
            'kuota'    => $kuota,
            'usia_min' => (int) $this->request->getPost('usia_min'),
            'bib_awal' => $bibAwal,
        ]);

        return redirect()->to('/admin/event/' . $eventId . '/kategori')->with('success', 'Kategori lari berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (! $kategori) {
            return redirect()->to('/admin/event')->with('error', 'Kategori tidak ditemukan.');
        }

        $eventId = (int) $kategori['event_id'];
        $terpakai = $this->pendaftaranModel->where('kategori_id', $id)->countAllResults();
        if ($terpakai > 0) {
            return redirect()->to('/admin/event/' . $eventId . '/kategori')
                ->with('error', 'Kategori tidak dapat dihapus karena sudah memiliki data pendaftaran.');
        }

        $this->kategoriModel->delete($id);

        return redirect()->to('/admin/event/' . $eventId . '/kategori')->with('success', 'Kategori lari berhasil dihapus.');
    }

    private function aturanValidasi(): array
    {
        return [
            'nama'     => 'required|max_length[50]',
            'jarak_km' => 'required|numeric|greater_than[0]|less_than_equal_to[999.9]',
            'kuota'    => 'required|is_natural_no_zero|less_than_equal_to[' . self::BIB_MAKS_URUT . ']',
            'usia_min' => 'required|is_natural|less_than_equal_to[255]',
            'bib_awal' => 'required|is_natural_no_zero',
        ];
    }

    private function duplikatNamaKategori(int $eventId, string $nama, ?int $kecualiId = null): bool
    {
        $builder = $this->kategoriModel
            ->where('event_id', $eventId)
            ->where('nama', $nama);

        if ($kecualiId !== null) {
            $builder->where('id !=', $kecualiId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Cegah rentang BIB [bib_awal .. bib_awal + kuota - 1] bertabrakan dengan kategori lain di event yang sama.
     */
    private function cekBentrokBib(int $eventId, int $bibAwal, int $kuota, ?int $kecualiId = null): ?string
    {
        $bibAkhir = $bibAwal + $kuota - 1;
        $builder  = $this->kategoriModel->where('event_id', $eventId);

        if ($kecualiId !== null) {
            $builder->where('id !=', $kecualiId);
        }

        foreach ($builder->findAll() as $lain) {
            $lainAwal  = (int) $lain['bib_awal'];
            $lainAkhir = $lainAwal + (int) $lain['kuota'] - 1;

            if ($bibAwal <= $lainAkhir && $bibAkhir >= $lainAwal) {
                return sprintf(
                    'Rentang BIB (%d–%d) bertabrakan dengan kategori %s (%d–%d).',
                    $bibAwal,
                    $bibAkhir,
                    $lain['nama'],
                    $lainAwal,
                    $lainAkhir
                );
            }
        }

        return null;
    }
}
