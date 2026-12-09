<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman utama langsung memuat landing page ShopEase
$routes->get('/', 'Home::index', ['as' => 'home']);

$routes->get('products', 'Shop::index', ['as' => 'products']);
$routes->get('products/(:segment)', 'Shop::show/$1', ['as' => 'product']);
$routes->get('about', 'Pages::about', ['as' => 'about']);

// URL yang tidak terdaftar ditampilkan dengan halaman 404 bertema ShopEase
$routes->set404Override('App\Controllers\Pages::notFound');
