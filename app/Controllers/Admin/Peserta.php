<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use App\Models\KategoriLariModel;
use App\Models\PendaftaranModel;
use App\Models\RiwayatStatusModel;
use Throwable;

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

        $eventModel       = new EventModel();
        $kategoriModel    = new KategoriLariModel();
        $pendaftaranModel = new PendaftaranModel();

        $events   = $eventModel->semuaTerbaru();
        $kategori = [];

        if ($eventId !== null) {
            $kategori = $kategoriModel->where('event_id', $eventId)
                ->orderBy('jarak_km', 'ASC')
                ->findAll();

            $peserta = $pendaftaranModel->byEvent(
                $eventId,
                $kategoriId,
                $status !== '' ? $status : null,
                $cari !== '' ? $cari : null
            );
        } else {
            $peserta = $this->semuaPeserta($status, $cari);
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
        $peserta = $this->db()->table('pendaftaran p')
            ->select(
                'p.*, u.nama AS peserta_nama, u.email, u.no_hp, u.tanggal_lahir, u.jenis_kelamin, '
                . 'e.nama AS event_nama, e.tanggal_event, e.lokasi, e.penyelenggara, '
                . 'kl.nama AS kategori_nama, kl.jarak_km'
            )
            ->join('users u', 'u.id = p.user_id')
            ->join('event e', 'e.id = p.event_id')
            ->join('kategori_lari kl', 'kl.id = p.kategori_id')
            ->where('p.id', $id)
            ->where('e.deleted_at', null)
            ->get()
            ->getRowArray();

        if (! $peserta) {
            return redirect()->to('/admin/peserta')->with('error', 'Data pendaftaran peserta tidak ditemukan.');
        }

        $peserta['usia'] = $this->hitungUsia($peserta['tanggal_lahir'] ?? null, $peserta['tanggal_event'] ?? null);
        $riwayat         = (new RiwayatStatusModel())->byPendaftaran($id);

        return view('admin/peserta/detail', [
            'peserta' => $peserta,
            'riwayat' => $riwayat,
        ]);
    }

    public function batal(int $id)
    {
        $db = $this->db();
        $db->transBegin();

        try {
            $p = $db->query(
                'SELECT p.*
                   FROM pendaftaran p
                   JOIN event e ON e.id = p.event_id
                  WHERE p.id = ? AND e.deleted_at IS NULL
                    FOR UPDATE',
                [$id]
            )->getRowArray();

            if (! $p) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Data pendaftaran tidak ditemukan.');
            }

            if ($p['status'] === 'dibatalkan') {
                $db->transRollback();
                return redirect()->back()->with('error', 'Pendaftaran ini sudah dibatalkan sebelumnya.');
            }

            if ($p['status'] === 'hadir') {
                $db->transRollback();
                return redirect()->back()->with('error', 'Peserta yang sudah check-in tidak dapat dibatalkan.');
            }

            $db->table('pendaftaran')
                ->where('id', $id)
                ->set('status', 'dibatalkan')
                ->set('updated_at', 'NOW()', false)
                ->update();

            (new RiwayatStatusModel())->insert([
                'pendaftaran_id' => $id,
                'status_lama'    => $p['status'],
                'status_baru'    => 'dibatalkan',
                'diubah_oleh'    => $this->currentAdminId() ?: null,
            ]);

            if ($db->transStatus() === false) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Pembatalan pendaftaran gagal disimpan.');
            }

            $db->transCommit();
            return redirect()->back()->with('success', 'Pendaftaran peserta berhasil dibatalkan.');
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Admin gagal batal pendaftaran: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat membatalkan pendaftaran.');
        }
    }

    private function semuaPeserta(string $status, string $cari): array
    {
        $builder = $this->db()->table('pendaftaran p')
            ->select(
                'p.*, u.nama AS peserta_nama, u.email, u.no_hp, u.tanggal_lahir, '
                . 'kl.nama AS kategori_nama, e.nama AS event_nama, e.tanggal_event'
            )
            ->join('users u', 'u.id = p.user_id')
            ->join('kategori_lari kl', 'kl.id = p.kategori_id')
            ->join('event e', 'e.id = p.event_id')
            ->where('e.deleted_at', null);

        if ($status !== '') {
            $builder->where('p.status', $status);
        }

        if ($cari !== '') {
            $builder->groupStart()
                ->like('u.nama', $cari)
                ->orLike('u.email', $cari)
                ->orLike('p.no_bib', $cari)
                ->groupEnd();
        }

        $hasil = $builder->orderBy('e.tanggal_event', 'DESC')
            ->orderBy('p.no_bib', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($hasil as &$row) {
            $row['usia'] = $this->hitungUsia($row['tanggal_lahir'] ?? null, $row['tanggal_event'] ?? null);
        }
        unset($row);

        return $hasil;
    }
}
