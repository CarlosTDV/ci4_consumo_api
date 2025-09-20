<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('planes','PlanesController::verPlanes');
$routes->get('nuevo','PlanesController::nuevo');
$routes->post('agregar','PlanesController::agregar');