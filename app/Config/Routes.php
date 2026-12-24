<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');

// Auth (Public)
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::processRegister');
$routes->get('logout', 'AuthController::logout');

// Protected Area (wajib login melalui filter 'auth')
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    $routes->group('cycles', static function ($routes) {
        $routes->get('/', 'CycleController::index');
        $routes->get('create', 'CycleController::create');
        $routes->post('store', 'CycleController::store');
        $routes->get('edit/(:num)', 'CycleController::edit/$1');
        $routes->post('update/(:num)', 'CycleController::update/$1');
        $routes->post('delete/(:num)', 'CycleController::delete/$1');
    });
});