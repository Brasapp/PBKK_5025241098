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

// Dashboard admin — wajib login sebagai admin
$routes->group('admin', ['filter' => ['auth', 'admin'], 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'Dashboard::index', ['as' => 'admin']);

    $routes->get('categories', 'Categories::index', ['as' => 'admin.categories']);
    $routes->get('categories/new', 'Categories::new', ['as' => 'admin.categories.new']);
    $routes->post('categories', 'Categories::create');
    $routes->get('categories/(:num)/edit', 'Categories::edit/$1', ['as' => 'admin.categories.edit']);
    $routes->post('categories/(:num)', 'Categories::update/$1', ['as' => 'admin.categories.update']);
    $routes->post('categories/(:num)/delete', 'Categories::delete/$1', ['as' => 'admin.categories.delete']);

    $routes->get('products', 'Products::index', ['as' => 'admin.products']);
    $routes->get('products/new', 'Products::new', ['as' => 'admin.products.new']);
    $routes->post('products', 'Products::create');
    $routes->get('products/(:num)/edit', 'Products::edit/$1', ['as' => 'admin.products.edit']);
    $routes->post('products/(:num)', 'Products::update/$1', ['as' => 'admin.products.update']);
    $routes->post('products/(:num)/delete', 'Products::delete/$1', ['as' => 'admin.products.delete']);
});

// URL yang tidak terdaftar ditampilkan dengan halaman 404 bertema ShopEase
$routes->set404Override('App\Controllers\Pages::notFound');
