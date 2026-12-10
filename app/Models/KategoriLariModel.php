<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriLariModel extends Model
{
    protected $table         = 'kategori_lari';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['event_id', 'nama', 'jarak_km', 'kuota', 'usia_min', 'bib_awal'];
    protected $useTimestamps = false;

    public function withSisaKuota(int $eventId): array
    {
        $pendaftaran = new PendaftaranModel();

        $daftar = $this->byEvent($eventId);

        foreach ($daftar as &$k) {
            $k['terisi']     = $pendaftaran->terisi((int) $k['id']);
            $k['sisa_kuota'] = (int) $k['kuota'] - $k['terisi'];
        }
        unset($k);

        return $daftar;
    }

    public function byEvent(int $eventId): array
    {
        return $this->where('event_id', $eventId)
            ->orderBy('jarak_km', 'ASC')
            ->findAll();
    }

    public function duplikatNama(int $eventId, string $nama, ?int $kecualiId = null): bool
    {
        $builder = $this->where('event_id', $eventId)->where('nama', $nama);
        if ($kecualiId !== null) {
            $builder->where('id !=', $kecualiId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Cegah rentang BIB [bib_awal .. bib_awal + kuota - 1] bertabrakan dengan kategori lain di event yang sama.
     */
    public function cekBentrokBib(int $eventId, int $bibAwal, int $kuota, ?int $kecualiId = null): ?string
    {
        $bibAkhir = $bibAwal + $kuota - 1;
        $builder  = $this->where('event_id', $eventId);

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

    public function rekapLaporan(?int $eventId = null, ?int $kategoriId = null): array
    {
        $builder = $this->db->table('kategori_lari kl')
            ->select("
                kl.id,
                kl.event_id,
                e.nama AS event_nama,
                kl.nama AS kategori_nama,
                kl.jarak_km,
                kl.kuota,
                COUNT(CASE WHEN p.status IN ('terdaftar', 'hadir') THEN 1 END) AS terisi,
                COUNT(CASE WHEN p.status = 'terdaftar' THEN 1 END) AS terdaftar,
                COUNT(CASE WHEN p.status = 'hadir' THEN 1 END) AS hadir,
                COUNT(CASE WHEN p.status = 'dibatalkan' THEN 1 END) AS dibatalkan
            ")
            ->join('event e', 'e.id = kl.event_id')
            ->join('pendaftaran p', 'p.kategori_id = kl.id', 'left')
            ->where('e.deleted_at', null);

        if ($eventId !== null) {
            $builder->where('kl.event_id', $eventId);
        }
        if ($kategoriId !== null) {
            $builder->where('kl.id', $kategoriId);
        }

        $rows = $builder->groupBy('kl.id')
            ->orderBy('e.tanggal_event', 'DESC')
            ->orderBy('kl.jarak_km', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$row) {
            $kuota  = (int) $row['kuota'];
            $terisi = (int) $row['terisi'];
            $hadir  = (int) $row['hadir'];

            $row['kuota']            = $kuota;
            $row['terisi']           = $terisi;
            $row['terdaftar']        = (int) $row['terdaftar'];
            $row['hadir']            = $hadir;
            $row['dibatalkan']       = (int) $row['dibatalkan'];
            $row['sisa_kuota']       = max(0, $kuota - $terisi);
            $row['persentase_hadir'] = $terisi > 0 ? round(($hadir / $terisi) * 100, 1) : 0.0;
        }
        unset($row);

        return $rows;
    }
}
