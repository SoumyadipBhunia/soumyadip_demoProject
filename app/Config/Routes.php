<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'LoginController::login');


//login
$routes->get('login', 'LoginController::login');
$routes->get('signup', 'LoginController::signup');
$routes->post('signup-store', 'LoginController::signup_store');
$routes->post('verify', 'LoginController::verify');
$routes->get('logout', 'LoginController::logout');

// Google OAuth Routes
$routes->get('auth/google', 'LoginController::googleLogin');
$routes->get('auth/google/callback', 'LoginController::googleCallback');

// Set Password
$routes->get('set-password', 'LoginController::setPassword');
$routes->post('save-password', 'LoginController::savePassword');

// FaceBook Login
$routes->get('auth/facebook', 'LoginController::facebookLogin');
$routes->get('auth/facebook/callback', 'LoginController::facebookCallback');


// CRUD - Employee Data (protected by auth filter)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('employee', 'EmployeeController::index');
    $routes->get('employee-add', 'EmployeeController::create');
    $routes->post('employee-store', 'EmployeeController::store');
    $routes->get('employee/edit/(:segment)', 'EmployeeController::edit/$1');
    $routes->post('employee/update/(:segment)', 'EmployeeController::update/$1');
    $routes->post('employee/delete/(:segment)', 'EmployeeController::delete/$1');
});

