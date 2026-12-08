<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\KategoriLariModel;
use App\Models\PendaftaranModel;
use App\Models\UserModel;
use DateTime;
use Throwable;

class Home extends BaseController
{
    private const USIA_PERLU_WALI = 17;

    public function index(): string
    {
        $events = (new EventModel())->dibuka();

        return view('home/index', [
            'events' => $events,
        ]);
    }

    public function detail(int $id)
    {
        $event = (new EventModel())->find($id);
        if (! $event || $event['status'] === 'draft') {
            return redirect()->to('/')->with('error', 'Event tidak ditemukan.');
        }

        $kategoriList = (new KategoriLariModel())->withSisaKuota($id);
        $userId       = (int) (session()->get('id') ?? session()->get('user_id') ?? 0);

        $perluWali   = false;
        $pendaftaran = null;

        if ($userId > 0) {
            $user = (new UserModel())->find($userId);
            if ($user && ! empty($user['tanggal_lahir']) && ! empty($event['tanggal_event'])) {
                try {
                    $usia      = (new DateTime($user['tanggal_lahir']))->diff(new DateTime($event['tanggal_event']))->y;
                    $perluWali = $usia < self::USIA_PERLU_WALI;
                } catch (Throwable $e) {
                    $perluWali = false;
                }
            }

            $pendaftaran = (new PendaftaranModel())
                ->where('event_id', $id)
                ->where('user_id', $userId)
                ->where('status !=', 'dibatalkan')
                ->first();
        }

        return view('event/detail', [
            'event'        => $event,
            'kategoriList' => $kategoriList,
            'pendaftaran'  => $pendaftaran,
            'perluWali'    => $perluWali,
        ]);
    }
}
