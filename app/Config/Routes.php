<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('article/(:num)', 'Article::show/$1');

// User authentication
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('signup', 'Auth::signup');
$routes->post('signup', 'Auth::attemptSignup');
$routes->get('logout', 'Auth::logout');

// Admin authentication
$routes->get('admin/login', 'AdminAuth::login');
$routes->post('admin/login', 'AdminAuth::attemptLogin');

// Protected admin dashboard and news management
$routes->group('admin', ['filter' => 'adminAuth'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('news', 'Admin\News::index');
    $routes->get('news/create', 'Admin\News::create');
    $routes->post('news/store', 'Admin\News::store');
    $routes->get('news/edit/(:num)', 'Admin\News::edit/$1');
    $routes->post('news/update/(:num)', 'Admin\News::update/$1');
    $routes->post('news/delete/(:num)', 'Admin\News::delete/$1');
});
