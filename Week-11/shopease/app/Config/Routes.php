<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman utama langsung memuat landing page ShopEase
$routes->get('/', 'Home::index', ['as' => 'home']);

$routes->get('products', 'Shop::index', ['as' => 'products']);
$routes->get('products/(:segment)', 'Shop::show/$1', ['as' => 'product']);
$routes->get('about', 'Pages::about', ['as' => 'about']);

// Autentikasi — hanya untuk tamu (yang belum login)
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('register', 'Auth::registerForm', ['as' => 'register']);
    $routes->post('register', 'Auth::register');
    $routes->get('login', 'Auth::loginForm', ['as' => 'login']);
    $routes->post('login', 'Auth::login');
});
$routes->post('logout', 'Auth::logout', ['as' => 'logout']);

// Halaman terproteksi — wajib login
$routes->group('account', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Account::index', ['as' => 'account']);
});

// URL yang tidak terdaftar ditampilkan dengan halaman 404 bertema ShopEase
$routes->set404Override('App\Controllers\Pages::notFound');
