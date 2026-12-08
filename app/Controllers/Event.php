<?php

namespace App\Controllers;

class Event extends BaseController
{
    public function detail(int $id = 1): string
    {
        $events = [
            1 => [
                'event' => [
                    'id'            => 1,
                    'nama'          => 'Campus Morning Run 2027',
                    'penyelenggara' => 'Komunitas Lari Mahasiswa Nusantara (Simulasi)',
                    'tanggal_event' => 'Minggu, 14 Maret 2027',
                    'batas_daftar'  => '10 Maret 2027, 23:59 WIB',
                    'lokasi'        => 'Lapangan Utama Kampus Terpadu, Gedung Serbaguna Lantai 1',
                    'deskripsi'     => 'Lari santai pagi melintasi jalur utama kampus dengan pengamanan rute panitia, pos minum tiap 2,5 km, dan pengambilan race pack satu hari sebelum lomba. Satu akun hanya dapat memilih satu kategori lari.',
                ],
                'kategoriList' => [
                    [
                        'id'       => 1,
                        'nama'     => '5K Fun Run',
                        'jarak'    => '5 km',
                        'usia_min' => 12,
                        'bib_awal' => 1001,
                        'terisi'   => 158,
                        'kuota'    => 200,
                        'sisa'     => 42,
                    ],
                    [
                        'id'       => 2,
                        'nama'     => '10K Endurance',
                        'jarak'    => '10 km',
                        'usia_min' => 17,
                        'bib_awal' => 2001,
                        'terisi'   => 100,
                        'kuota'    => 100,
                        'sisa'     => 0,
                    ],
                ],
            ],
            2 => [
                'event' => [
                    'id'            => 2,
                    'nama'          => 'Botanical Park Fun Run 2027',
                    'penyelenggara' => 'Unit Kegiatan Olahraga Kampus (Simulasi)',
                    'tanggal_event' => 'Minggu, 11 April 2027',
                    'batas_daftar'  => '7 April 2027, 23:59 WIB',
                    'lokasi'        => 'Taman Raya Kota, Gerbang Utama Timur',
                    'deskripsi'     => 'Lari pagi menyusuri jalur hijau Taman Raya Kota dengan rute ramah pemula, pos hidrasi setiap 2,5 km, serta pengambilan race pack satu hari sebelum hari pelaksanaan.',
                ],
                'kategoriList' => [
                    [
                        'id'       => 3,
                        'nama'     => '5K Fun Run',
                        'jarak'    => '5 km',
                        'usia_min' => 12,
                        'bib_awal' => 1001,
                        'terisi'   => 82,
                        'kuota'    => 200,
                        'sisa'     => 118,
                    ],
                    [
                        'id'       => 4,
                        'nama'     => '10K Endurance',
                        'jarak'    => '10 km',
                        'usia_min' => 17,
                        'bib_awal' => 2001,
                        'terisi'   => 36,
                        'kuota'    => 100,
                        'sisa'     => 64,
                    ],
                ],
            ],
        ];

        $data = $events[$id] ?? $events[1];

        return view('event/detail', [
            'title'        => $data['event']['nama'] . ' - LariKuy',
            'isLoggedIn'   => true,
            'activeNav'    => 'event',
            'userName'     => 'Nadia Kartika',
            'event'        => $data['event'],
            'kategoriList' => $data['kategoriList'],
        ]);
    }
}
