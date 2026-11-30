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
}
