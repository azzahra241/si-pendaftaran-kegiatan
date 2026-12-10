<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('event/(:num)', 'Home::detail/$1');

// Auth (registrasi, login, logout)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::prosesLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::prosesRegister');
$routes->get('logout', 'Auth::logout');

// Pendaftaran kegiatan (wajib login)
$routes->post('pendaftaran', 'Pendaftaran::daftar', ['filter' => 'login']);
$routes->get('riwayat', 'Pendaftaran::riwayat', ['filter' => 'login']);
$routes->post('pendaftaran/batal/(:num)', 'Pendaftaran::batal/$1', ['filter' => 'login']);
$routes->get('tiket/(:num)', 'Pendaftaran::tiket/$1', ['filter' => 'login']);

// Profil pengguna (wajib login)
$routes->get('profil', 'Profil::index', ['filter' => 'login']);
$routes->post('profil/simpan', 'Profil::simpan', ['filter' => 'login']);

// Kelola pengguna (khusus admin)
$routes->group('pengguna', ['filter' => ['login', 'role:admin']], static function ($routes) {
    $routes->get('/', 'Pengguna::index');
    $routes->get('tambah', 'Pengguna::tambah');
    $routes->post('simpan', 'Pengguna::simpan');
    $routes->get('edit/(:num)', 'Pengguna::edit/$1');
    $routes->post('update/(:num)', 'Pengguna::update/$1');
    $routes->post('hapus/(:num)', 'Pengguna::hapus/$1');
});

// Panel Admin (khusus admin)
$routes->group('admin', ['filter' => ['login', 'role:admin'], 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    // CRUD Event
    $routes->get('event', 'Event::index');
    $routes->get('event/tambah', 'Event::tambah');
    $routes->post('event/simpan', 'Event::simpan');
    $routes->get('event/detail/(:num)', 'Event::detail/$1');
    $routes->get('event/edit/(:num)', 'Event::edit/$1');
    $routes->post('event/update/(:num)', 'Event::update/$1');
    $routes->post('event/hapus/(:num)', 'Event::hapus/$1');

    // CRUD Kategori Lari
    $routes->get('event/(:num)/kategori', 'Kategori::index/$1');
    $routes->get('event/(:num)/kategori/tambah', 'Kategori::tambah/$1');
    $routes->post('event/(:num)/kategori/simpan', 'Kategori::simpan/$1');
    $routes->get('kategori/edit/(:num)', 'Kategori::edit/$1');
    $routes->post('kategori/update/(:num)', 'Kategori::update/$1');
    $routes->post('kategori/hapus/(:num)', 'Kategori::hapus/$1');

    // Daftar Peserta
    $routes->get('peserta', 'Peserta::index');
    $routes->get('peserta/detail/(:num)', 'Peserta::detail/$1');
    $routes->post('peserta/batal/(:num)', 'Peserta::batal/$1');
    $routes->post('peserta/checkin/(:num)', 'Checkin::proses/$1');

    // Check-in
    $routes->get('checkin', 'Checkin::index');
    $routes->post('checkin/proses', 'Checkin::proses');
    $routes->post('checkin/batal/(:num)', 'Checkin::batal/$1');

    // Laporan & Export CSV
    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/export', 'Laporan::exportCsv');
});
