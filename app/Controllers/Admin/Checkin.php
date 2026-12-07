<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use App\Models\KategoriLariModel;
use App\Models\RiwayatStatusModel;
use Throwable;

class Checkin extends AdminBaseController
{
    public function index()
    {
        $eventId    = $this->queryInt('event_id');
        $kategoriId = $this->queryInt('kategori_id');
        $cari       = trim((string) ($this->request->getGet('cari') ?? ''));

        $eventModel    = new EventModel();
        $kategoriModel = new KategoriLariModel();
        $events        = $eventModel->semuaTerbaru();

        // Jika parameter event_id tidak dikirim sama sekali, pilih event aktif terbaru agar halaman siap pakai.
        if ($this->request->getGet('event_id') === null && $events !== []) {
            $eventDibuka = $eventModel->dibuka();
            $eventId     = (int) ($eventDibuka[0]['id'] ?? $events[0]['id']);
        }

        $kategori = [];
        if ($eventId !== null) {
            $kategori = $kategoriModel->where('event_id', $eventId)
                ->orderBy('jarak_km', 'ASC')
                ->findAll();
        }

        $builder = $this->db()->table('pendaftaran p')
            ->select(
                'p.*, u.nama AS peserta_nama, u.email, u.no_hp, '
                . 'e.nama AS event_nama, e.tanggal_event, kl.nama AS kategori_nama'
            )
            ->join('users u', 'u.id = p.user_id')
            ->join('event e', 'e.id = p.event_id')
            ->join('kategori_lari kl', 'kl.id = p.kategori_id')
            ->where('e.deleted_at', null)
            ->whereIn('p.status', ['terdaftar', 'hadir']);

        if ($eventId !== null) {
            $builder->where('p.event_id', $eventId);
        }

        if ($kategoriId !== null) {
            $builder->where('p.kategori_id', $kategoriId);
        }

        if ($cari !== '') {
            $builder->groupStart()
                ->like('p.no_bib', $cari)
                ->orLike('u.nama', $cari)
                ->orLike('u.email', $cari)
                ->groupEnd();
        }

        $peserta = $builder->orderBy('p.status', 'ASC')
            ->orderBy('p.no_bib', 'ASC')
            ->get()
            ->getResultArray();

        $ringkasan = $this->ringkasanCheckin($eventId, $kategoriId);

        return view('admin/checkin/index', [
            'events'    => $events,
            'kategori'  => $kategori,
            'peserta'   => $peserta,
            'ringkasan' => $ringkasan,
            'filter'    => [
                'event_id'    => $eventId,
                'kategori_id' => $kategoriId,
                'cari'        => $cari,
            ],
        ]);
    }

    public function proses()
    {
        $pendaftaranId = (int) ($this->request->getPost('pendaftaran_id') ?? 0);
        $eventId       = (int) ($this->request->getPost('event_id') ?? 0);
        $noBib         = trim((string) ($this->request->getPost('no_bib') ?? ''));

        if ($pendaftaranId <= 0 && ($eventId <= 0 || $noBib === '')) {
            return $this->responCheckin(false, 'Pilih peserta atau masukkan event dan nomor BIB.');
        }

        if ($pendaftaranId <= 0 && ! ctype_digit($noBib)) {
            return $this->responCheckin(false, 'Nomor BIB harus berupa angka.');
        }

        $db = $this->db();
        $db->transBegin();

        try {
            if ($pendaftaranId > 0) {
                $p = $db->query(
                    'SELECT p.*, u.nama AS peserta_nama
                       FROM pendaftaran p
                       JOIN event e ON e.id = p.event_id
                       JOIN users u ON u.id = p.user_id
                      WHERE p.id = ? AND e.deleted_at IS NULL
                        FOR UPDATE',
                    [$pendaftaranId]
                )->getRowArray();
            } else {
                $p = $db->query(
                    'SELECT p.*, u.nama AS peserta_nama
                       FROM pendaftaran p
                       JOIN event e ON e.id = p.event_id
                       JOIN users u ON u.id = p.user_id
                      WHERE p.event_id = ? AND p.no_bib = ? AND e.deleted_at IS NULL
                        FOR UPDATE',
                    [$eventId, (int) $noBib]
                )->getRowArray();
            }

            if (! $p) {
                $db->transRollback();
                return $this->responCheckin(false, 'Data pendaftaran atau nomor BIB tidak ditemukan.');
            }

            if ($p['status'] === 'dibatalkan') {
                $db->transRollback();
                return $this->responCheckin(false, 'Pendaftaran sudah dibatalkan sehingga tidak dapat check-in.');
            }

            if ($p['status'] === 'hadir') {
                $db->transRollback();
                return $this->responCheckin(
                    false,
                    sprintf('Peserta %s (BIB %s) sudah melakukan check-in sebelumnya.', $p['peserta_nama'], $p['no_bib'])
                );
            }

            $db->table('pendaftaran')
                ->where('id', (int) $p['id'])
                ->set('status', 'hadir')
                ->set('waktu_checkin', 'NOW()', false)
                ->set('updated_at', 'NOW()', false)
                ->update();

            (new RiwayatStatusModel())->insert([
                'pendaftaran_id' => (int) $p['id'],
                'status_lama'    => 'terdaftar',
                'status_baru'    => 'hadir',
                'diubah_oleh'    => $this->currentAdminId() ?: null,
            ]);

            if ($db->transStatus() === false) {
                $db->transRollback();
                return $this->responCheckin(false, 'Check-in gagal disimpan. Silakan coba lagi.');
            }

            $db->transCommit();

            return $this->responCheckin(
                true,
                sprintf('Check-in berhasil: %s (BIB %s).', $p['peserta_nama'], $p['no_bib']),
                ['pendaftaran_id' => (int) $p['id'], 'no_bib' => $p['no_bib']]
            );
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal proses check-in: ' . $e->getMessage());
            return $this->responCheckin(false, 'Terjadi kesalahan sistem saat memproses check-in.');
        }
    }

    public function batal(int $pendaftaranId)
    {
        $db = $this->db();
        $db->transBegin();

        try {
            $p = $db->query(
                'SELECT p.*, u.nama AS peserta_nama
                   FROM pendaftaran p
                   JOIN event e ON e.id = p.event_id
                   JOIN users u ON u.id = p.user_id
                  WHERE p.id = ? AND e.deleted_at IS NULL
                    FOR UPDATE',
                [$pendaftaranId]
            )->getRowArray();

            if (! $p) {
                $db->transRollback();
                return $this->responCheckin(false, 'Data pendaftaran tidak ditemukan.');
            }

            if ($p['status'] !== 'hadir') {
                $db->transRollback();
                return $this->responCheckin(false, 'Peserta ini belum berstatus hadir.');
            }

            $db->table('pendaftaran')
                ->where('id', $pendaftaranId)
                ->set('status', 'terdaftar')
                ->set('waktu_checkin', null)
                ->set('updated_at', 'NOW()', false)
                ->update();

            (new RiwayatStatusModel())->insert([
                'pendaftaran_id' => $pendaftaranId,
                'status_lama'    => 'hadir',
                'status_baru'    => 'terdaftar',
                'diubah_oleh'    => $this->currentAdminId() ?: null,
            ]);

            if ($db->transStatus() === false) {
                $db->transRollback();
                return $this->responCheckin(false, 'Pembatalan check-in gagal disimpan.');
            }

            $db->transCommit();

            return $this->responCheckin(
                true,
                sprintf('Status check-in %s (BIB %s) dikembalikan ke terdaftar.', $p['peserta_nama'], $p['no_bib']),
                ['pendaftaran_id' => $pendaftaranId, 'no_bib' => $p['no_bib']]
            );
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal batal check-in: ' . $e->getMessage());
            return $this->responCheckin(false, 'Terjadi kesalahan sistem saat membatalkan check-in.');
        }
    }

    private function ringkasanCheckin(?int $eventId, ?int $kategoriId): array
    {
        $builder = $this->db()->table('pendaftaran p')
            ->select("
                COUNT(CASE WHEN p.status IN ('terdaftar', 'hadir') THEN 1 END) AS total_aktif,
                COUNT(CASE WHEN p.status = 'terdaftar' THEN 1 END) AS belum_checkin,
                COUNT(CASE WHEN p.status = 'hadir' THEN 1 END) AS sudah_checkin
            ")
            ->join('event e', 'e.id = p.event_id')
            ->where('e.deleted_at', null);

        if ($eventId !== null) {
            $builder->where('p.event_id', $eventId);
        }
        if ($kategoriId !== null) {
            $builder->where('p.kategori_id', $kategoriId);
        }

        $row = $builder->get()->getRowArray() ?? [];

        return [
            'total_aktif'   => (int) ($row['total_aktif'] ?? 0),
            'belum_checkin' => (int) ($row['belum_checkin'] ?? 0),
            'sudah_checkin' => (int) ($row['sudah_checkin'] ?? 0),
        ];
    }

    private function responCheckin(bool $ok, string $pesan, array $data = [])
    {
        if ($this->request->isAJAX()) {
            return $this->response
                ->setStatusCode($ok ? 200 : 422)
                ->setJSON([
                    'ok'    => $ok,
                    'pesan' => $pesan,
                    'data'  => $data,
                ]);
        }

        return redirect()->back()->with($ok ? 'success' : 'error', $pesan);
    }
}
