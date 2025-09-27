<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Admin::index'); // default dashboard
$routes->get('admin', 'Admin::index');
$routes->get('admin/create', 'Admin::create');
$routes->post('admin/store', 'Admin::store');
$routes->get('admin/edit/(:num)', 'Admin::edit/$1');
$routes->post('admin/update/(:num)', 'Admin::update/$1');
$routes->get('admin/delete/(:num)', 'Admin::delete/$1');
$routes->get('admin/create', 'Admin::create');
$routes->get('login', 'Login::index');
$routes->post('login/auth', 'Login::auth');
$routes->get('logout', 'Login::logout');
$routes->get('login/logout', 'Login::logout');
$routes->get('user/edit', 'User::edit');
$routes->post('user/update', 'User::update');

// User dashboard
$routes->get('user', 'User::index');
