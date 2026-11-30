<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatStatusModel extends Model
{
    protected $table         = 'riwayat_status';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['pendaftaran_id', 'status_lama', 'status_baru', 'diubah_oleh', 'waktu'];
    protected $useTimestamps = false;

    public function byPendaftaran(int $pendaftaranId): array
    {
        return $this->select('riwayat_status.*, users.nama AS diubah_oleh_nama')
            ->join('users', 'users.id = riwayat_status.diubah_oleh', 'left')
            ->where('riwayat_status.pendaftaran_id', $pendaftaranId)
            ->orderBy('riwayat_status.id', 'ASC')
            ->findAll();
    }
}
