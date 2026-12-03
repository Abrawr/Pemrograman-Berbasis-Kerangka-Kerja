<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);

// Publik & Jelajah Event
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// Autentikasi
$routes->group('', ['filter' => 'guest'], static function ($routes): void {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::attemptRegister');
});
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// Alur Pemesanan, Pembayaran Simulasi & E-Ticket Customer
$routes->group('', ['filter' => 'auth:customer,admin,organizer,officer'], static function ($routes): void {
    $routes->post('booking/checkout', 'BookingController::checkout');
    $routes->get('booking/payment/(:segment)', 'BookingController::payment/$1');
    $routes->post('booking/payment/(:segment)', 'BookingController::processPayment/$1');
    $routes->get('my-orders', 'BookingController::myOrders');
    $routes->get('tickets/(:segment)', 'BookingController::ticket/$1');
});

// Panel Operasional (Admin, Organizer, Officer)
$routes->group('panel', ['filter' => 'auth:admin,organizer,officer'], static function ($routes): void {
    $routes->get('/', 'PanelController::dashboard');
    $routes->get('checkin', 'PanelController::checkin');
    $routes->post('checkin', 'PanelController::verifyCheckin');
});

$routes->group('panel', ['filter' => 'auth:admin,organizer'], static function ($routes): void {
    $routes->get('events', 'PanelController::events');
    $routes->get('events/create', 'PanelController::eventForm');
    $routes->post('events/save', 'PanelController::saveEvent');
    $routes->get('events/edit/(:num)', 'PanelController::eventForm/$1');
    $routes->post('events/delete/(:num)', 'PanelController::deleteEvent/$1');
    $routes->get('orders', 'PanelController::orders');
});

$routes->group('panel', ['filter' => 'auth:admin'], static function ($routes): void {
    $routes->get('users', 'PanelController::users');
    $routes->post('users/update/(:num)', 'PanelController::updateUser/$1');
});
