<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->get('login', 'AuthController::index');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerView');
$routes->post('register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');

$routes->get('auth/google', 'AuthController::googleLogin');
$routes->get('auth/google-callback', 'AuthController::googleCallback');

$routes->get('auth/facebook', 'AuthController::facebookLogin');
$routes->get('auth/facebook-callback', 'AuthController::facebookCallback');

$routes->group('', ['filter' => 'role:reader'], static function ($routes) {
    $routes->get('user/dashboard', 'UserController::index');
    $routes->get('user/reader_view', 'UserController::create');
    $routes->get('book_requests/create', 'UserController::create');
    $routes->post('book_requests/submitrequest', 'UserController::submitRequest');
});

$routes->group('', ['filter' => 'role:librarian'], static function ($routes) {
    $routes->get('librarian/dashboard', 'LibrarianController::index');
    $routes->get('librarian/approve/(:num)', 'LibrarianController::approve/$1');
    $routes->post('librarian/reject/(:num)', 'LibrarianController::reject/$1');
});
