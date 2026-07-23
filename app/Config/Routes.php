<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('/mobil', 'Mobil::index');
$routes->get('/mobil/detail/(:num)', 'Mobil::detail/$1');
$routes->get('/mobil/create', 'Mobil::create');
$routes->post('/mobil/store', 'Mobil::store');
$routes->get('/mobil/edit/(:num)', 'Mobil::edit/$1');
$routes->post('/mobil/update/(:num)', 'Mobil::update/$1');
$routes->post('/mobil/status/(:num)', 'Mobil::updateStatus/$1');
$routes->post('/mobil/delete/(:num)', 'Mobil::delete/$1');
