<?php

use App\Controllers\Form;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->resource('form');
$routes->view('form','form');
$routes->get('form', 'Form::index');
