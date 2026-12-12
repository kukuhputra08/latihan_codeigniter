<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', static fn () => redirect()->to('/mahasiswa'));

$routes->get('mahasiswa', 'Mahasiswa::index');
$routes->get('mahasiswa/new', 'Mahasiswa::new');
$routes->post('mahasiswa', 'Mahasiswa::create');
$routes->get('mahasiswa/(:num)', 'Mahasiswa::show/$1');
$routes->get('mahasiswa/(:num)/edit', 'Mahasiswa::edit/$1');
$routes->put('mahasiswa/(:num)', 'Mahasiswa::update/$1');
$routes->delete('mahasiswa/(:num)', 'Mahasiswa::delete/$1');
