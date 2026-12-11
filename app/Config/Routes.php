<?php

use App\Controllers\Admin\NewsController as AdminNewsController;
use App\Controllers\Auth;
use App\Controllers\News;
use App\Controllers\Pages;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public pages
$routes->get('/', 'Pages::view/home');
$routes->get('home', 'Pages::view/home');
$routes->get('about', 'Pages::view/about');

// Public news archive (published articles only)
$routes->get('news', [News::class, 'index']);
$routes->get('news/(:segment)', [News::class, 'show']);

// Authentication
$routes->get('login', [Auth::class, 'login']);
$routes->post('login', [Auth::class, 'attemptLogin']);
$routes->post('logout', [Auth::class, 'logout'], ['filter' => 'auth']);

// Admin CRUD & Publish Workflow (role-protected)
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('news', [AdminNewsController::class, 'index'], ['filter' => 'role:admin,editor,author']);
    $routes->get('news/new', [AdminNewsController::class, 'new'], ['filter' => 'role:admin,editor,author']);
    $routes->post('news', [AdminNewsController::class, 'create'], ['filter' => 'role:admin,editor,author']);
    $routes->get('news/(:num)/edit', [AdminNewsController::class, 'edit'], ['filter' => 'role:admin,editor,author']);
    $routes->post('news/(:num)/update', [AdminNewsController::class, 'update'], ['filter' => 'role:admin,editor,author']);
    $routes->post('news/(:num)/submit', [AdminNewsController::class, 'submit'], ['filter' => 'role:admin,editor,author']);

    // Editor & Admin only actions
    $routes->post('news/(:num)/publish', [AdminNewsController::class, 'publish'], ['filter' => 'role:admin,editor']);
    $routes->post('news/(:num)/reject', [AdminNewsController::class, 'reject'], ['filter' => 'role:admin,editor']);
    $routes->post('news/(:num)/archive', [AdminNewsController::class, 'archive'], ['filter' => 'role:admin,editor']);
    $routes->post('news/(:num)/delete', [AdminNewsController::class, 'delete'], ['filter' => 'role:admin,editor']);
});

// Keep catch-all page route LAST
$routes->get('(:segment)', [Pages::class, 'view']);
