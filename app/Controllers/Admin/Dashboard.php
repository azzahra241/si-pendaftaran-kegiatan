<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use App\Models\PendaftaranModel;
use App\Models\UserModel;

class Dashboard extends AdminBaseController
{
    public function index()
    {
        $eventModel       = new EventModel();
        $userModel        = new UserModel();
        $pendaftaranModel = new PendaftaranModel();

        $totalEvent  = $eventModel->countAllResults();
        $eventDibuka = (new EventModel())->where('status', 'dibuka')->countAllResults();
        $totalUser   = $userModel->where('role !=', 'admin')->where('aktif', 1)->countAllResults();
        $rekapStatus = $pendaftaranModel->ringkasanStatus();

        return view('admin/dashboard', [
            'statistik' => [
                'total_event'      => $totalEvent,
                'event_dibuka'     => $eventDibuka,
                'total_user'       => $totalUser,
                'total_aktif'      => $rekapStatus['total_aktif'],
                'total_terdaftar'  => $rekapStatus['total_terdaftar'],
                'total_hadir'      => $rekapStatus['total_hadir'],
                'total_dibatalkan' => $rekapStatus['total_dibatalkan'],
            ],
            'eventTerbaru'       => $eventModel->daftarDenganRingkasan(null, null, null, 5),
            'pendaftaranTerbaru' => $pendaftaranModel->terbaruAdmin(10),
        ]);
    }
}
