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

        $daftar = $this->where('event_id', $eventId)
            ->orderBy('jarak_km', 'ASC')
            ->findAll();

        foreach ($daftar as &$k) {
            $k['terisi']     = $pendaftaran->terisi((int) $k['id']);
            $k['sisa_kuota'] = (int) $k['kuota'] - $k['terisi'];
        }
        unset($k);

        return $daftar;
    }
}
