<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->post('pendaftaran', 'Pendaftaran::daftar');
$routes->post('pendaftaran/batal/(:num)', 'Pendaftaran::batal/$1');