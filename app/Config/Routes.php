<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route redirect ke login
$routes->get('/', 'Auth::login');
$routes->get('/test-email', 'Testemail::index');

// Auth routes
$routes->group('auth', function($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::processLogin');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::processRegister');
    $routes->post('processRegister', 'Auth::processRegister');
    $routes->get('otp', 'Auth::otp');
    $routes->post('otp', 'Auth::verifyOTP');
    $routes->post('resend-otp', 'Auth::resendOTP');
    $routes->get('logout', 'Auth::logout');
});

// Dashboard routes (protected by AuthFilter)
$routes->group('dashboard', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('add-note', 'Dashboard::addNote');
    $routes->post('save-note', 'Dashboard::saveNote');
    $routes->get('edit-note/(:num)', 'Dashboard::editNote/$1');
    $routes->post('update-note/(:num)', 'Dashboard::updateNote/$1');
    $routes->get('delete-note/(:num)', 'Dashboard::deleteNote/$1');
    $routes->get('login-history', 'Dashboard::loginHistory');
});

// Shortcut route
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);