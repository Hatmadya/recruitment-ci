<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/login', 'Auth::login');
$routes->post('/auth/auth', 'Auth::auth');
$routes->get('/auth/logout', 'Auth::logout');

$routes->get('/applicants', 'Applicants::index');
$routes->get('/applicants/create', 'Applicants::create');
$routes->post('/applicants/store', 'Applicants::store');
$routes->get('/applicants/edit/(:num)', 'Applicants::edit/$1');
$routes->post('/applicants/update/(:num)', 'Applicants::update/$1');
$routes->get('/applicants/delete/(:num)', 'Applicants::delete/$1');

$routes->get('/users', 'Users::index');
$routes->get('/users/create', 'Users::create');
$routes->post('/users/store', 'Users::store');
$routes->get('/users/edit/(:num)', 'Users::edit/$1');
$routes->post('/users/update/(:num)', 'Users::update/$1');
$routes->get('/users/delete/(:num)', 'Users::delete/$1');

