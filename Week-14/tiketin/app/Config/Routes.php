<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// Authentication
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->post('logout', 'AuthController::logout');

// Payment gateway webhook: no session, HMAC signature verified in PaymentService, CSRF-exempt (Config\Filters).
$routes->post('webhooks/payment', 'WebhookController::payment');

// Built-in sandbox gateway (stands in for Midtrans/Xendit/etc. in development).
$routes->group('sandbox', ['filter' => 'auth'], static function ($routes) {
    $routes->get('pay/(:segment)', 'SandboxGatewayController::show/$1');
    $routes->post('pay/(:segment)', 'SandboxGatewayController::process/$1');
});

// Customer portal
$routes->group('customer', ['namespace' => 'App\Controllers\Customer', 'filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');
    $routes->post('payments', 'PaymentController::store');
    $routes->get('tickets', 'TicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'TicketController::pdf/$1');
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile', 'ProfileController::update');
    $routes->post('profile/password', 'ProfileController::password');
});

// Management portal (admin, organizer, officer). Organizers are scoped to their own events in the controllers.
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'role:admin,organizer,officer'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    $routes->get('checkin', 'ValidationController::index');
    $routes->post('checkin', 'ValidationController::validateTicket');

    $routes->group('', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('users', 'UserController::index');
        $routes->get('users/new', 'UserController::new');
        $routes->post('users', 'UserController::create');
        $routes->get('users/(:num)/edit', 'UserController::edit/$1');
        $routes->put('users/(:num)', 'UserController::update/$1');
        $routes->post('users/(:num)/toggle', 'UserController::toggle/$1');
        $routes->delete('users/(:num)', 'UserController::delete/$1');

        $routes->get('categories', 'CategoryController::index');
        $routes->post('categories', 'CategoryController::create');
        $routes->put('categories/(:num)', 'CategoryController::update/$1');
        $routes->delete('categories/(:num)', 'CategoryController::delete/$1');
    });

    $routes->group('', ['filter' => 'role:admin,organizer'], static function ($routes) {
        $routes->get('events', 'EventController::index');
        $routes->get('events/new', 'EventController::new');
        $routes->post('events', 'EventController::create');
        $routes->get('events/(:num)/edit', 'EventController::edit/$1');
        $routes->put('events/(:num)', 'EventController::update/$1');
        $routes->delete('events/(:num)', 'EventController::delete/$1');
        $routes->post('events/(:num)/officers', 'EventController::assignOfficer/$1');
        $routes->delete('events/(:num)/officers/(:num)', 'EventController::removeOfficer/$1/$2');

        $routes->get('events/(:num)/tickets', 'TicketController::index/$1');
        $routes->post('events/(:num)/tickets', 'TicketController::create/$1');
        $routes->put('tickets/(:num)', 'TicketController::update/$1');
        $routes->delete('tickets/(:num)', 'TicketController::delete/$1');

        $routes->get('bookings', 'BookingController::index');
        $routes->get('bookings/(:segment)', 'BookingController::show/$1');
        $routes->get('payments', 'PaymentController::index');
        $routes->post('payments/(:num)/verify', 'PaymentController::verify/$1');
        $routes->get('etickets', 'ETicketController::index');

        $routes->get('reports', 'ReportController::index');
        $routes->get('reports/export', 'ReportController::export');
    });
});
