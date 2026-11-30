<?php

namespace App\Models;

use CodeIgniter\Model;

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
                ? (new \DateTime($p['tanggal_lahir']))->diff(new \DateTime($p['tanggal_event']))->y
                : null;
        }
        unset($p);

        return $hasil;
    }
}
