<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table         = 'event';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nama', 'penyelenggara', 'deskripsi', 'lokasi',
        'tanggal_event', 'batas_daftar', 'poster', 'status', 'created_by',
    ];

    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function dibuka(): array
    {
        return $this->where('status', 'dibuka')
            ->orderBy('tanggal_event', 'ASC')
            ->findAll();
    }

    public function semuaTerbaru(): array
    {
        return $this->orderBy('tanggal_event', 'DESC')->findAll();
    }

    /**
     * Daftar event dengan ringkasan kategori, kuota, dan jumlah pendaftar untuk admin/dashboard/laporan.
     */
    public function daftarDenganRingkasan(?int $eventId = null, ?string $status = null, ?string $cari = null, ?int $limit = null): array
    {
        $builder = $this->db->table('event e')
            ->select("
                e.*,
                COALESCE(k.jumlah_kategori, 0) AS jumlah_kategori,
                COALESCE(k.total_kuota, 0) AS total_kuota,
                COUNT(CASE WHEN p.status IN ('terdaftar', 'hadir') THEN 1 END) AS total_aktif,
                COUNT(CASE WHEN p.status IN ('terdaftar', 'hadir') THEN 1 END) AS total_terisi,
                COUNT(CASE WHEN p.status = 'terdaftar' THEN 1 END) AS total_terdaftar,
                COUNT(CASE WHEN p.status = 'hadir' THEN 1 END) AS total_hadir,
                COUNT(CASE WHEN p.status = 'dibatalkan' THEN 1 END) AS total_dibatalkan
            ")
            ->join(
                '(SELECT event_id, COUNT(*) AS jumlah_kategori, SUM(kuota) AS total_kuota FROM kategori_lari GROUP BY event_id) k',
                'k.event_id = e.id',
                'left'
            )
            ->join('pendaftaran p', 'p.event_id = e.id', 'left')
            ->where('e.deleted_at', null);

        if ($eventId !== null) {
            $builder->where('e.id', $eventId);
        }
        if ($status !== null && $status !== '') {
            $builder->where('e.status', $status);
        }
        if ($cari !== null && $cari !== '') {
            $builder->groupStart()
                ->like('e.nama', $cari)
                ->orLike('e.penyelenggara', $cari)
                ->orLike('e.lokasi', $cari)
                ->groupEnd();
        }

        $builder->groupBy('e.id')->orderBy('e.tanggal_event', 'DESC');
        if ($limit !== null && $limit > 0) {
            $builder->limit($limit);
        }

        $rows = $builder->get()->getResultArray();

        foreach ($rows as &$row) {
            $kuota = (int) $row['total_kuota'];
            $aktif = (int) $row['total_aktif'];
            $hadir = (int) $row['total_hadir'];

            $row['jumlah_kategori']  = (int) $row['jumlah_kategori'];
            $row['total_kuota']      = $kuota;
            $row['total_aktif']      = $aktif;
            $row['total_terisi']     = $aktif;
            $row['total_terdaftar']  = (int) $row['total_terdaftar'];
            $row['total_hadir']      = $hadir;
            $row['total_dibatalkan'] = (int) $row['total_dibatalkan'];
            $row['sisa_kuota']       = max(0, $kuota - $aktif);
            $row['persentase_hadir'] = $aktif > 0 ? round(($hadir / $aktif) * 100, 1) : 0.0;
        }
        unset($row);

        return $rows;
    }

    public function duplikatNamaTanggal(string $nama, string $tanggalEvent, ?int $kecualiId = null): bool
    {
        $builder = $this->db->table('event')
            ->where('nama', $nama)
            ->where('tanggal_event', $tanggalEvent);

        if ($kecualiId !== null) {
            $builder->where('id !=', $kecualiId);
        }

        return $builder->countAllResults() > 0;
    }
}
