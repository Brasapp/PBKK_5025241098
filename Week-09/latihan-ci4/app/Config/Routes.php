<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Latihan 1: SIAKAD — CRUD data mahasiswa
$routes->group('siakad', static function ($routes) {
    $routes->get('/', 'Mahasiswa::index');
    $routes->get('create', 'Mahasiswa::create');
    $routes->post('store', 'Mahasiswa::store');
    $routes->get('(:num)/edit', 'Mahasiswa::edit/$1');
    $routes->post('(:num)/update', 'Mahasiswa::update/$1');
    $routes->post('(:num)/delete', 'Mahasiswa::delete/$1');
});

// Latihan 2: Toko Online — katalog untuk pembeli + kelola produk
$routes->group('toko', static function ($routes) {
    $routes->get('/', 'Toko::index');
    $routes->get('produk/(:num)', 'Toko::show/$1');

    $routes->get('kelola', 'Produk::index');
    $routes->get('kelola/create', 'Produk::create');
    $routes->post('kelola/store', 'Produk::store');
    $routes->get('kelola/(:num)/edit', 'Produk::edit/$1');
    $routes->post('kelola/(:num)/update', 'Produk::update/$1');
    $routes->post('kelola/(:num)/delete', 'Produk::delete/$1');
});
