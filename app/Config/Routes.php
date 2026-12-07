<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Auth (registrasi, login, logout)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::prosesLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::prosesRegister');
$routes->get('logout', 'Auth::logout');

// Pendaftaran kegiatan (wajib login)
$routes->post('pendaftaran', 'Pendaftaran::daftar', ['filter' => 'login']);
$routes->post('pendaftaran/batal/(:num)', 'Pendaftaran::batal/$1', ['filter' => 'login']);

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