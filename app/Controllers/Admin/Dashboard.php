<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use App\Models\UserModel;

class Dashboard extends AdminBaseController
{
    public function index()
    {
        $db         = $this->db();
        $eventModel = new EventModel();
        $userModel  = new UserModel();

        $totalEvent  = $eventModel->countAllResults();
        $eventDibuka = (new EventModel())->where('status', 'dibuka')->countAllResults();
        $totalUser   = $userModel->where('role !=', 'admin')->where('aktif', 1)->countAllResults();

        $rekapStatus = $db->table('pendaftaran p')
            ->select("
                COUNT(CASE WHEN p.status IN ('terdaftar', 'hadir') THEN 1 END) AS total_aktif,
                COUNT(CASE WHEN p.status = 'terdaftar' THEN 1 END) AS total_terdaftar,
                COUNT(CASE WHEN p.status = 'hadir' THEN 1 END) AS total_hadir,
                COUNT(CASE WHEN p.status = 'dibatalkan' THEN 1 END) AS total_dibatalkan
            ")
            ->join('event e', 'e.id = p.event_id')
            ->where('e.deleted_at', null)
            ->get()
            ->getRowArray() ?? [];

        $eventTerbaru = $db->table('event e')
            ->select("
                e.*,
                COALESCE(k.total_kuota, 0) AS total_kuota,
                COUNT(CASE WHEN p.status IN ('terdaftar', 'hadir') THEN 1 END) AS total_terisi
            ")
            ->join('(SELECT event_id, SUM(kuota) AS total_kuota FROM kategori_lari GROUP BY event_id) k', 'k.event_id = e.id', 'left')
            ->join('pendaftaran p', 'p.event_id = e.id', 'left')
            ->where('e.deleted_at', null)
            ->groupBy('e.id')
            ->orderBy('e.tanggal_event', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $pendaftaranTerbaru = $db->table('pendaftaran p')
            ->select('p.id, p.no_bib, p.status, p.waktu_daftar, p.waktu_checkin, u.nama AS peserta_nama, e.nama AS event_nama, kl.nama AS kategori_nama')
            ->join('users u', 'u.id = p.user_id')
            ->join('event e', 'e.id = p.event_id')
            ->join('kategori_lari kl', 'kl.id = p.kategori_id')
            ->where('e.deleted_at', null)
            ->orderBy('p.waktu_daftar', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return view('admin/dashboard', [
            'statistik' => [
                'total_event'       => $totalEvent,
                'event_dibuka'      => $eventDibuka,
                'total_user'        => $totalUser,
                'total_aktif'       => (int) ($rekapStatus['total_aktif'] ?? 0),
                'total_terdaftar'   => (int) ($rekapStatus['total_terdaftar'] ?? 0),
                'total_hadir'       => (int) ($rekapStatus['total_hadir'] ?? 0),
                'total_dibatalkan'  => (int) ($rekapStatus['total_dibatalkan'] ?? 0),
            ],
            'eventTerbaru'       => $eventTerbaru,
            'pendaftaranTerbaru' => $pendaftaranTerbaru,
        ]);
    }
}
