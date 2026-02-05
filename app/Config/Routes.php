<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index');
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/komik', 'Komik::index');
$routes->get('/indikator', 'IndikatorController::index');
$routes->get('/tables', 'TableController::index');

$routes->get('/komik/(:segment)', 'Komik::detail/$1');
$routes->get('/tables/(:segment)', 'TableController::detail/$1');
$routes->post('/tables/save', 'TableController::save');
$routes->get('/tables/data/(:segment)', 'TableController::showData/$1');

$routes->get('/indikator/(:segment)', 'IndikatorController::detail/$1');
$routes->get('/indikator/data/(:segment)', 'IndikatorController::viewData/$1');
$routes->get('/indikator/add/(:segment)', 'IndikatorController::addData/$1');
$routes->post('/indikator/save/(:segment)', 'IndikatorController::store/$1');
