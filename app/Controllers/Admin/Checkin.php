<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use App\Models\KategoriLariModel;
use App\Models\PendaftaranModel;

class Checkin extends AdminBaseController
{
    public function index()
    {
        $eventId    = $this->queryInt('event_id');
        $kategoriId = $this->queryInt('kategori_id');
        $cari       = trim((string) ($this->request->getGet('cari') ?? ''));

        $eventModel       = new EventModel();
        $kategoriModel    = new KategoriLariModel();
        $pendaftaranModel = new PendaftaranModel();
        $events           = $eventModel->semuaTerbaru();

        // Jika parameter event_id tidak dikirim sama sekali, pilih event aktif terbaru agar halaman siap pakai.
        if ($this->request->getGet('event_id') === null && $events !== []) {
            $eventDibuka = $eventModel->dibuka();
            $eventId     = (int) ($eventDibuka[0]['id'] ?? $events[0]['id']);
        }

        $kategori = $eventId !== null ? $kategoriModel->byEvent($eventId) : [];
        $peserta  = $pendaftaranModel->filterAdmin(
            $eventId,
            $kategoriId,
            null,
            $cari !== '' ? $cari : null,
            ['terdaftar', 'hadir'],
            true
        );

        $statusSummary = $pendaftaranModel->ringkasanStatus($eventId, $kategoriId);

        return view('admin/checkin/index', [
            'events'    => $events,
            'kategori'  => $kategori,
            'peserta'   => $peserta,
            'ringkasan' => [
                'total_aktif'   => $statusSummary['total_aktif'],
                'belum_checkin' => $statusSummary['total_terdaftar'],
                'sudah_checkin' => $statusSummary['total_hadir'],
            ],
            'filter'    => [
                'event_id'    => $eventId,
                'kategori_id' => $kategoriId,
                'cari'        => $cari,
            ],
        ]);
    }

    public function proses(?int $pendaftaranId = null)
    {
        $id      = $pendaftaranId ?? (int) ($this->request->getPost('pendaftaran_id') ?? 0);
        $eventId = (int) ($this->request->getPost('event_id') ?? 0);
        $noBib   = trim((string) ($this->request->getPost('no_bib') ?? ''));

        $hasil = (new PendaftaranModel())->checkin($id, $eventId, $noBib, $this->currentAdminId());

        return $this->responCheckin(
            $hasil['ok'],
            $hasil['pesan'],
            $hasil['ok'] ? ['pendaftaran_id' => $hasil['pendaftaran_id'], 'no_bib' => $hasil['no_bib']] : []
        );
    }

    public function batal(int $pendaftaranId)
    {
        $hasil = (new PendaftaranModel())->batalCheckin($pendaftaranId, $this->currentAdminId());

        return $this->responCheckin(
            $hasil['ok'],
            $hasil['pesan'],
            $hasil['ok'] ? ['pendaftaran_id' => $hasil['pendaftaran_id'], 'no_bib' => $hasil['no_bib']] : []
        );
    }

    private function responCheckin(bool $ok, string $pesan, array $data = [])
    {
        if ($this->request->isAJAX()) {
            return $this->response
                ->setStatusCode($ok ? 200 : 422)
                ->setJSON([
                    'ok'         => $ok,
                    'pesan'      => $pesan,
                    'data'       => $data,
                    'csrf_name'  => csrf_token(),
                    'csrf_token' => csrf_hash(),
                ]);
        }

        return redirect()->back()->with($ok ? 'sukses' : 'error', $pesan);
    }
}
