<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ============================================================
// PUBLIC ROUTES
// ============================================================
$routes->get('/',              'Home::index');
$routes->get('/tentang',       'Home::tentang');
$routes->get('/paket',         'Home::paket');
$routes->get('/booking',       'Home::booking');
$routes->post('/booking/store','Home::bookingStore');

// ============================================================
// AUTH ROUTES
// ============================================================
$routes->get('/login',         'Auth::index');
$routes->post('/login',        'Auth::login');
$routes->get('/register',      'Auth::register');
$routes->post('/register',     'Auth::registerStore');
$routes->get('/logout',        'Auth::logout');

// ============================================================
// CUSTOMER ROUTES
// ============================================================
$routes->group('customer', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard',             'CustomerDashboard::index');
    $routes->get('bookings',              'CustomerDashboard::bookings');
    $routes->get('invoice/(:num)',        'CustomerDashboard::invoice/$1');
});

// ============================================================
// ADMIN ROUTES
// ============================================================
$routes->group('admin', ['filter' => 'kasir'], function ($routes) {
    $routes->get('dashboard',                    'AdminDashboard::index');
    $routes->get('api/chart',                    'AdminDashboard::chartData');

    // Booking management
    $routes->get('bookings',                     'AdminDashboard::bookings');
    $routes->post('bookings/(:num)/status',      'AdminDashboard::updateStatus/$1');
    $routes->post('bookings/(:num)/payment',     'AdminDashboard::confirmPayment/$1');
    $routes->get('bookings/(:num)/receipt',       'AdminDashboard::receipt/$1');

    // Package management (admin only)
    $routes->get('paket',                        'AdminDashboard::packages');
    $routes->post('paket/store',                 'AdminDashboard::packageStore');
    $routes->post('paket/(:num)/update',         'AdminDashboard::packageUpdate/$1');
    $routes->post('paket/(:num)/delete',         'AdminDashboard::packageDelete/$1');

    // Reports
    $routes->get('laporan',                      'AdminDashboard::reports');
    $routes->get('laporan/data',                 'AdminDashboard::reportData');

    // User management (admin only)
    $routes->get('users',                        'AdminDashboard::users');
    $routes->post('users/store',                 'AdminDashboard::userStore');
    $routes->post('users/(:segment)/update',     'AdminDashboard::userUpdate/$1');
    $routes->post('users/(:segment)/delete',     'AdminDashboard::userDelete/$1');
});