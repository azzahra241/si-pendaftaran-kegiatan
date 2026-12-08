<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('event/(:num)', 'Event::detail/$1');
$routes->get('login', 'Auth::login');
$routes->get('register', 'Auth::register');
$routes->get('lupa-password', 'Auth::lupaPassword');
$routes->post('pendaftaran', 'Pendaftaran::daftar');
$routes->post('pendaftaran/batal/(:num)', 'Pendaftaran::batal/$1');