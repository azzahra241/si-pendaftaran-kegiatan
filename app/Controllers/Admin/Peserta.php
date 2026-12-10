<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use App\Models\KategoriLariModel;
use App\Models\PendaftaranModel;
use App\Models\RiwayatStatusModel;

class Peserta extends AdminBaseController
{
    private const STATUS_VALID = ['terdaftar', 'hadir', 'dibatalkan'];

    public function index()
    {
        $eventId    = $this->queryInt('event_id');
        $kategoriId = $this->queryInt('kategori_id');
        $status     = trim((string) ($this->request->getGet('status') ?? ''));
        $cari       = trim((string) ($this->request->getGet('cari') ?? ''));

        if ($status !== '' && ! in_array($status, self::STATUS_VALID, true)) {
            $status = '';
        }

        $events           = (new EventModel())->semuaTerbaru();
        $kategoriModel    = new KategoriLariModel();
        $pendaftaranModel = new PendaftaranModel();

        $kategori = $eventId !== null ? $kategoriModel->byEvent($eventId) : [];

        if ($eventId !== null) {
            $peserta = $pendaftaranModel->byEvent(
                $eventId,
                $kategoriId,
                $status !== '' ? $status : null,
                $cari !== '' ? $cari : null
            );
        } else {
            $peserta = $pendaftaranModel->filterAdmin(
                null,
                null,
                $status !== '' ? $status : null,
                $cari !== '' ? $cari : null
            );
        }

        return view('admin/peserta/index', [
            'events'       => $events,
            'kategori'     => $kategori,
            'peserta'      => $peserta,
            'daftarStatus' => self::STATUS_VALID,
            'filter'       => [
                'event_id'    => $eventId,
                'kategori_id' => $kategoriId,
                'status'      => $status,
                'cari'        => $cari,
            ],
        ]);
    }

    public function detail(int $id)
    {
        $peserta = (new PendaftaranModel())->detailAdmin($id);
        if (! $peserta) {
            return redirect()->to('/admin/peserta')->with('error', 'Data pendaftaran peserta tidak ditemukan.');
        }

        return view('admin/peserta/detail', [
            'peserta' => $peserta,
            'riwayat' => (new RiwayatStatusModel())->byPendaftaran($id),
        ]);
    }

    public function batal(int $id)
    {
        $hasil = (new PendaftaranModel())->batalOlehAdmin($id, $this->currentAdminId());

        return redirect()->back()->with($hasil['ok'] ? 'sukses' : 'error', $hasil['pesan']);
    }
}
