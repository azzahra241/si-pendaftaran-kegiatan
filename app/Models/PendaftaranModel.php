<?php

namespace App\Models;

use CodeIgniter\Model;
use DateTime;
use Throwable;

class PendaftaranModel extends Model
{
    protected $table         = 'pendaftaran';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'event_id', 'kategori_id', 'user_id', 'no_urut', 'no_bib',
        'ukuran_jersey', 'kontak_darurat_nama', 'kontak_darurat_telp',
        'setuju_waiver', 'nama_wali', 'status', 'waktu_daftar', 'waktu_checkin',
    ];

    protected $useTimestamps = false;

    private const JERSEY          = ['S', 'M', 'L', 'XL', 'XXL'];
    private const USIA_PERLU_WALI = 17;   
    private const BIB_MAKS_URUT   = 999;  

    public function daftar(int $userId, int $kategoriId, array $input): array
    {
        $jersey     = (string) ($input['ukuran_jersey'] ?? '');
        $kontakNama = trim((string) ($input['kontak_darurat_nama'] ?? ''));
        $kontakTelp = trim((string) ($input['kontak_darurat_telp'] ?? ''));
        $waiver     = (int) ($input['setuju_waiver'] ?? 0);
        $namaWali   = trim((string) ($input['nama_wali'] ?? ''));

        if (! in_array($jersey, self::JERSEY, true)) {
            return $this->gagal('Ukuran jersey tidak valid.');
        }
        if ($kontakNama === '' || $kontakTelp === '') {
            return $this->gagal('Kontak darurat wajib diisi.');
        }
        if ($waiver !== 1) {
            return $this->gagal('Anda harus menyetujui pernyataan kesehatan (waiver).');
        }

        $db = $this->db;

        $kategori = $db->table('kategori_lari')->where('id', $kategoriId)->get()->getRowArray();
        if (! $kategori) {
            return $this->gagal('Kategori lari tidak ditemukan.');
        }
        $eventId = (int) $kategori['event_id'];

        $db->transBegin();

        try {
            $event = $db->query(
                'SELECT *, (batas_daftar < NOW()) AS lewat_batas
                   FROM event
                  WHERE id = ? AND deleted_at IS NULL
                    FOR UPDATE',
                [$eventId]
            )->getRowArray();

            if (! $event) {
                return $this->gagal('Event tidak ditemukan.');
            }
            $user = $db->table('users')->where('id', $userId)->get()->getRowArray();
            if (! $user || (int) $user['aktif'] !== 1) {
                return $this->gagal('Akun tidak ditemukan atau tidak aktif.');
            }
            $lama = $this->where('event_id', $eventId)->where('user_id', $userId)->first();
            if ($lama && $lama['status'] !== 'dibatalkan') {
                return $this->gagal('Anda sudah terdaftar di event ini.');
            }

            if ($event['status'] !== 'dibuka') {
                return $this->gagal('Pendaftaran event ini belum dibuka atau sudah ditutup.');
            }
            if ((int) $event['lewat_batas'] === 1) {
                return $this->gagal('Batas waktu pendaftaran sudah lewat.');
            }
            if (empty($user['tanggal_lahir'])) {
                return $this->gagal('Tanggal lahir belum diisi. Lengkapi profil Anda terlebih dahulu.');
            }

            $kategori = $db->table('kategori_lari')->where('id', $kategoriId)->get()->getRowArray();

            $usia = (new DateTime($user['tanggal_lahir']))->diff(new DateTime($event['tanggal_event']))->y;
            if ($usia < (int) $kategori['usia_min']) {
                return $this->gagal(sprintf(
                    'Usia minimal kategori %s adalah %d tahun (usia Anda pada hari event: %d tahun).',
                    $kategori['nama'], $kategori['usia_min'], $usia
                ));
            }
            $perluWali = $usia < self::USIA_PERLU_WALI;
            if ($perluWali && $namaWali === '') {
                return $this->gagal('Peserta di bawah 17 tahun wajib mengisi nama wali.');
            }

            if ($this->terisi($kategoriId) >= (int) $kategori['kuota']) {
                return $this->gagal(sprintf('Kuota kategori %s sudah penuh.', $kategori['nama']));
            }

            $data = [
                'ukuran_jersey'       => $jersey,
                'kontak_darurat_nama' => $kontakNama,
                'kontak_darurat_telp' => $kontakTelp,
                'setuju_waiver'       => 1,
                'nama_wali'           => $perluWali ? $namaWali : null,
            ];
            $riwayat = new RiwayatStatusModel();

            if ($lama && (int) $lama['kategori_id'] === $kategoriId) {
                $db->table('pendaftaran')->where('id', $lama['id'])
                    ->set($data + ['status' => 'terdaftar', 'waktu_checkin' => null])
                    ->set('updated_at', 'NOW()', false)
                    ->update();

                $pendaftaranId = (int) $lama['id'];
                $noBib         = (int) $lama['no_bib'];
                $riwayat->insert([
                    'pendaftaran_id' => $pendaftaranId, 'status_lama' => 'dibatalkan',
                    'status_baru' => 'terdaftar', 'diubah_oleh' => $userId,
                ]);
                $pesan = "Pendaftaran Anda diaktifkan kembali. Nomor BIB Anda: {$noBib}.";
            } else {
                $maks   = $this->selectMax('no_urut')->where('kategori_id', $kategoriId)->first();
                $noUrut = (int) ($maks['no_urut'] ?? 0) + 1;
                if ($noUrut > self::BIB_MAKS_URUT) {
                    return $this->gagal('Nomor BIB untuk kategori ini sudah habis.');
                }
                $noBib = (int) $kategori['bib_awal'] + $noUrut - 1;

                $baru = $data + [
                    'kategori_id' => $kategoriId, 'no_urut' => $noUrut,
                    'no_bib' => $noBib, 'status' => 'terdaftar',
                ];

                if ($lama) {
                    $db->table('pendaftaran')->where('id', $lama['id'])
                        ->set($baru + ['waktu_checkin' => null])
                        ->set('updated_at', 'NOW()', false)
                        ->update();
                    $pendaftaranId = (int) $lama['id'];
                    $riwayat->insert([
                        'pendaftaran_id' => $pendaftaranId, 'status_lama' => 'dibatalkan',
                        'status_baru' => 'terdaftar', 'diubah_oleh' => $userId,
                    ]);
                } else {
                    $id = $this->insert($baru + ['event_id' => $eventId, 'user_id' => $userId]);
                    if ($id === false) {
                        return $this->gagal('Pendaftaran gagal disimpan. Silakan coba lagi.');
                    }
                    $pendaftaranId = (int) $id;
                    $riwayat->insert([
                        'pendaftaran_id' => $pendaftaranId, 'status_lama' => null,
                        'status_baru' => 'terdaftar', 'diubah_oleh' => $userId,
                    ]);
                }
                $pesan = "Pendaftaran berhasil. Nomor BIB Anda: {$noBib}.";
            }

            if ($db->transStatus() === false) {
                return $this->gagal('Pendaftaran gagal disimpan. Silakan coba lagi.');
            }
            $db->transCommit();

            return ['ok' => true, 'pesan' => $pesan, 'pendaftaran_id' => $pendaftaranId, 'no_bib' => $noBib];
        } catch (Throwable $e) {
            log_message('error', 'Gagal daftar fun run: ' . $e->getMessage());

            return $this->gagal('Terjadi kesalahan pada sistem. Silakan coba lagi.');
        }
    }

    public function batal(int $pendaftaranId, int $userId): array
    {
        $db = $this->db;

        $awal = $db->table('pendaftaran')->where('id', $pendaftaranId)->get()->getRowArray();
        if (! $awal || (int) $awal['user_id'] !== $userId) {
            return $this->gagal('Pendaftaran tidak ditemukan.');
        }

        $db->transBegin();

        try {
            $event = $db->query(
                'SELECT *, (batas_daftar < NOW()) AS lewat_batas
                   FROM event
                  WHERE id = ? AND deleted_at IS NULL
                    FOR UPDATE',
                [(int) $awal['event_id']]
            )->getRowArray();
            if (! $event) {
                return $this->gagal('Event tidak ditemukan.');
            }

            $p = $db->table('pendaftaran')->where('id', $pendaftaranId)->get()->getRowArray();

            if ($p['status'] === 'dibatalkan') {
                return $this->gagal('Pendaftaran ini sudah dibatalkan.');
            }
            if ($p['status'] === 'hadir') {
                return $this->gagal('Peserta yang sudah mengambil race pack tidak dapat membatalkan pendaftaran.');
            }
            if ((int) $event['lewat_batas'] === 1) {
                return $this->gagal('Pembatalan hanya bisa dilakukan sebelum batas waktu pendaftaran.');
            }

            $db->table('pendaftaran')->where('id', $pendaftaranId)
                ->set('status', 'dibatalkan')
                ->set('updated_at', 'NOW()', false)
                ->update();

            (new RiwayatStatusModel())->insert([
                'pendaftaran_id' => $pendaftaranId, 'status_lama' => 'terdaftar',
                'status_baru' => 'dibatalkan', 'diubah_oleh' => $userId,
            ]);

            if ($db->transStatus() === false) {
                return $this->gagal('Pembatalan gagal disimpan. Silakan coba lagi.');
            }
            $db->transCommit();

            return ['ok' => true, 'pesan' => 'Pendaftaran berhasil dibatalkan. Kursi Anda dikembalikan.',
                    'pendaftaran_id' => $pendaftaranId, 'no_bib' => (int) $p['no_bib']];
        } catch (Throwable $e) {
            log_message('error', 'Gagal batal pendaftaran: ' . $e->getMessage());

            return $this->gagal('Terjadi kesalahan pada sistem. Silakan coba lagi.');
        }
    }

    public function terisi(int $kategoriId): int
    {
        return $this->where('kategori_id', $kategoriId)
            ->whereIn('status', ['terdaftar', 'hadir'])
            ->countAllResults();
    }

    public function byUser(int $userId): array
    {
        return $this->select('pendaftaran.*, event.nama AS event_nama, event.tanggal_event, '
                . 'event.lokasi, event.batas_daftar, kategori_lari.nama AS kategori_nama')
            ->join('event', 'event.id = pendaftaran.event_id')
            ->join('kategori_lari', 'kategori_lari.id = pendaftaran.kategori_id')
            ->where('pendaftaran.user_id', $userId)
            ->orderBy('pendaftaran.waktu_daftar', 'DESC')
            ->findAll();
    }

    public function tiket(int $pendaftaranId, int $userId): ?array
    {
        return $this->select('pendaftaran.*, event.nama AS event_nama, event.penyelenggara, '
                . 'event.tanggal_event, event.lokasi, kategori_lari.nama AS kategori_nama, '
                . 'users.nama AS peserta_nama')
            ->join('event', 'event.id = pendaftaran.event_id')
            ->join('kategori_lari', 'kategori_lari.id = pendaftaran.kategori_id')
            ->join('users', 'users.id = pendaftaran.user_id')
            ->where('pendaftaran.id', $pendaftaranId)
            ->where('pendaftaran.user_id', $userId)
            ->first();
    }

    public function byEvent(int $eventId, ?int $kategoriId = null, ?string $status = null, ?string $cari = null): array
    {
        $builder = $this->select('pendaftaran.*, users.nama AS peserta_nama, users.email, '
                . 'users.no_hp, users.tanggal_lahir, kategori_lari.nama AS kategori_nama, '
                . 'event.tanggal_event')
            ->join('users', 'users.id = pendaftaran.user_id')
            ->join('kategori_lari', 'kategori_lari.id = pendaftaran.kategori_id')
            ->join('event', 'event.id = pendaftaran.event_id')
            ->where('pendaftaran.event_id', $eventId);

        if ($kategoriId !== null) {
            $builder->where('pendaftaran.kategori_id', $kategoriId);
        }
        if ($status !== null && $status !== '') {
            $builder->where('pendaftaran.status', $status);
        }
        if ($cari !== null && $cari !== '') {
            $builder->groupStart()
                ->like('users.nama', $cari)
                ->orLike('pendaftaran.no_bib', $cari)
                ->groupEnd();
        }

        $hasil = $builder->orderBy('pendaftaran.no_bib', 'ASC')->findAll();

        foreach ($hasil as &$p) {
            $p['usia'] = $p['tanggal_lahir']
                ? (new DateTime($p['tanggal_lahir']))->diff(new DateTime($p['tanggal_event']))->y
                : null;
        }
        unset($p);
        return $hasil;
    }

    public function jumlahByKategori(int $kategoriId): int
    {
        return $this->where('kategori_id', $kategoriId)->countAllResults();
    }

    public function ringkasanStatus(?int $eventId = null, ?int $kategoriId = null): array
    {
        $builder = $this->db->table('pendaftaran p')
            ->select("
                COUNT(CASE WHEN p.status IN ('terdaftar', 'hadir') THEN 1 END) AS total_aktif,
                COUNT(CASE WHEN p.status = 'terdaftar' THEN 1 END) AS total_terdaftar,
                COUNT(CASE WHEN p.status = 'hadir' THEN 1 END) AS total_hadir,
                COUNT(CASE WHEN p.status = 'dibatalkan' THEN 1 END) AS total_dibatalkan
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
            'total_aktif'      => (int) ($row['total_aktif'] ?? 0),
            'total_terdaftar'  => (int) ($row['total_terdaftar'] ?? 0),
            'total_hadir'      => (int) ($row['total_hadir'] ?? 0),
            'total_dibatalkan' => (int) ($row['total_dibatalkan'] ?? 0),
        ];
    }

    public function terbaruAdmin(int $limit = 10): array
    {
        return $this->db->table('pendaftaran p')
            ->select('p.id, p.no_bib, p.status, p.waktu_daftar, p.waktu_checkin, u.nama AS peserta_nama, e.nama AS event_nama, kl.nama AS kategori_nama')
            ->join('users u', 'u.id = p.user_id')
            ->join('event e', 'e.id = p.event_id')
            ->join('kategori_lari kl', 'kl.id = p.kategori_id')
            ->where('e.deleted_at', null)
            ->orderBy('p.waktu_daftar', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function filterAdmin(
        ?int $eventId = null,
        ?int $kategoriId = null,
        ?string $status = null,
        ?string $cari = null,
        ?array $onlyStatuses = null,
        bool $urutCheckin = false
    ): array {
        $builder = $this->db->table('pendaftaran p')
            ->select(
                'p.*, u.nama AS peserta_nama, u.email, u.no_hp, u.tanggal_lahir, u.jenis_kelamin, '
                . 'e.nama AS event_nama, e.tanggal_event, kl.nama AS kategori_nama, kl.jarak_km'
            )
            ->join('users u', 'u.id = p.user_id')
            ->join('event e', 'e.id = p.event_id')
            ->join('kategori_lari kl', 'kl.id = p.kategori_id')
            ->where('e.deleted_at', null);

        if ($eventId !== null) {
            $builder->where('p.event_id', $eventId);
        }
        if ($kategoriId !== null) {
            $builder->where('p.kategori_id', $kategoriId);
        }
        if ($onlyStatuses !== null && $onlyStatuses !== []) {
            $builder->whereIn('p.status', $onlyStatuses);
        }
        if ($status !== null && $status !== '') {
            $builder->where('p.status', $status);
        }
        if ($cari !== null && $cari !== '') {
            $builder->groupStart()
                ->like('u.nama', $cari)
                ->orLike('u.email', $cari)
                ->orLike('p.no_bib', $cari)
                ->groupEnd();
        }

        if ($urutCheckin) {
            $builder->orderBy('p.status', 'ASC')->orderBy('p.no_bib', 'ASC');
        } else {
            $builder->orderBy('e.tanggal_event', 'DESC')
                ->orderBy('kl.jarak_km', 'ASC')
                ->orderBy('p.no_bib', 'ASC');
        }

        $rows = $builder->get()->getResultArray();
        foreach ($rows as &$row) {
            $row['usia'] = $this->hitungUsia($row['tanggal_lahir'] ?? null, $row['tanggal_event'] ?? null);
        }
        unset($row);

        return $rows;
    }

    public function detailAdmin(int $id): ?array
    {
        $peserta = $this->db->table('pendaftaran p')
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
            return null;
        }

        $peserta['usia'] = $this->hitungUsia($peserta['tanggal_lahir'] ?? null, $peserta['tanggal_event'] ?? null);

        return $peserta;
    }

    public function rekapJersey(?int $eventId = null, ?int $kategoriId = null): array
    {
        $builder = $this->db->table('pendaftaran p')
            ->select('p.ukuran_jersey, COUNT(*) AS jumlah')
            ->join('event e', 'e.id = p.event_id')
            ->where('e.deleted_at', null)
            ->whereIn('p.status', ['terdaftar', 'hadir']);

        if ($eventId !== null) {
            $builder->where('p.event_id', $eventId);
        }
        if ($kategoriId !== null) {
            $builder->where('p.kategori_id', $kategoriId);
        }

        $hasil = array_fill_keys(self::JERSEY, 0);
        foreach ($builder->groupBy('p.ukuran_jersey')->get()->getResultArray() as $row) {
            $ukuran = (string) ($row['ukuran_jersey'] ?? '');
            if (array_key_exists($ukuran, $hasil)) {
                $hasil[$ukuran] = (int) $row['jumlah'];
            }
        }

        return $hasil;
    }

    public function batalOlehAdmin(int $pendaftaranId, ?int $adminId = null): array
    {
        return $this->ubahStatusAdmin(
            $pendaftaranId,
            0,
            '',
            $adminId,
            static function (array $p): ?string {
                if ($p['status'] === 'dibatalkan') {
                    return 'Pendaftaran ini sudah dibatalkan sebelumnya.';
                }
                if ($p['status'] === 'hadir') {
                    return 'Peserta yang sudah check-in tidak dapat dibatalkan.';
                }

                return null;
            },
            'dibatalkan',
            false,
            'Pendaftaran peserta berhasil dibatalkan.'
        );
    }

    public function checkin(int $pendaftaranId, int $eventId, string $noBib, ?int $adminId = null): array
    {
        if ($pendaftaranId <= 0 && ($eventId <= 0 || $noBib === '')) {
            return $this->gagal('Pilih peserta atau masukkan event dan nomor BIB.');
        }
        if ($pendaftaranId <= 0 && ! ctype_digit($noBib)) {
            return $this->gagal('Nomor BIB harus berupa angka.');
        }

        return $this->ubahStatusAdmin(
            $pendaftaranId,
            $eventId,
            $noBib,
            $adminId,
            static function (array $p): ?string {
                if ($p['status'] === 'dibatalkan') {
                    return 'Pendaftaran sudah dibatalkan sehingga tidak dapat check-in.';
                }
                if ($p['status'] === 'hadir') {
                    return sprintf('Peserta %s (BIB %s) sudah melakukan check-in sebelumnya.', $p['peserta_nama'], $p['no_bib']);
                }

                return null;
            },
            'hadir',
            true,
            'Check-in berhasil: %s (BIB %s).'
        );
    }

    public function batalCheckin(int $pendaftaranId, ?int $adminId = null): array
    {
        return $this->ubahStatusAdmin(
            $pendaftaranId,
            0,
            '',
            $adminId,
            static fn (array $p): ?string => $p['status'] !== 'hadir' ? 'Peserta ini belum berstatus hadir.' : null,
            'terdaftar',
            false,
            'Status check-in %s (BIB %s) dikembalikan ke terdaftar.',
            true
        );
    }

    /**
     * Eksekusi perubahan status oleh admin secara atomik (FOR UPDATE + riwayat_status).
     */
    private function ubahStatusAdmin(
        int $pendaftaranId,
        int $eventId,
        string $noBib,
        ?int $adminId,
        callable $validasiStatus,
        string $statusBaru,
        bool $isiWaktuCheckin,
        string $pesanSukses,
        bool $kosongkanWaktuCheckin = false
    ): array {
        $db = $this->db;
        $db->transBegin();

        try {
            $sql = 'SELECT p.*, u.nama AS peserta_nama
                      FROM pendaftaran p
                      JOIN event e ON e.id = p.event_id
                      JOIN users u ON u.id = p.user_id
                     WHERE %s AND e.deleted_at IS NULL
                       FOR UPDATE';

            $p = $pendaftaranId > 0
                ? $db->query(sprintf($sql, 'p.id = ?'), [$pendaftaranId])->getRowArray()
                : $db->query(sprintf($sql, 'p.event_id = ? AND p.no_bib = ?'), [$eventId, (int) $noBib])->getRowArray();

            if (! $p) {
                return $this->gagal($pendaftaranId > 0 ? 'Data pendaftaran tidak ditemukan.' : 'Data pendaftaran atau nomor BIB tidak ditemukan.');
            }

            $err = $validasiStatus($p);
            if ($err !== null) {
                return $this->gagal($err);
            }

            $builder = $db->table('pendaftaran')
                ->where('id', (int) $p['id'])
                ->set('status', $statusBaru)
                ->set('updated_at', 'NOW()', false);

            if ($isiWaktuCheckin) {
                $builder->set('waktu_checkin', 'NOW()', false);
            } elseif ($kosongkanWaktuCheckin) {
                $builder->set('waktu_checkin', null);
            }
            $builder->update();

            (new RiwayatStatusModel())->insert([
                'pendaftaran_id' => (int) $p['id'],
                'status_lama'    => $p['status'],
                'status_baru'    => $statusBaru,
                'diubah_oleh'    => ($adminId !== null && $adminId > 0) ? $adminId : null,
            ]);

            if ($db->transStatus() === false) {
                return $this->gagal('Perubahan status gagal disimpan. Silakan coba lagi.');
            }

            $db->transCommit();

            return [
                'ok'             => true,
                'pesan'          => str_contains($pesanSukses, '%s')
                    ? sprintf($pesanSukses, $p['peserta_nama'], $p['no_bib'])
                    : $pesanSukses,
                'pendaftaran_id' => (int) $p['id'],
                'no_bib'         => (int) $p['no_bib'],
            ];
        } catch (Throwable $e) {
            log_message('error', 'Gagal ubah status admin: ' . $e->getMessage());

            return $this->gagal('Terjadi kesalahan sistem saat memproses perubahan status.');
        }
    }

    private function hitungUsia(?string $tanggalLahir, ?string $tanggalEvent): ?int
    {
        if (empty($tanggalLahir) || empty($tanggalEvent)) {
            return null;
        }

        try {
            return (new DateTime($tanggalLahir))->diff(new DateTime($tanggalEvent))->y;
        } catch (Throwable $e) {
            return null;
        }
    }

    private function gagal(string $pesan): array
    {
        $this->db->transRollback();
        return ['ok' => false, 'pesan' => $pesan, 'pendaftaran_id' => null, 'no_bib' => null];
    }
}