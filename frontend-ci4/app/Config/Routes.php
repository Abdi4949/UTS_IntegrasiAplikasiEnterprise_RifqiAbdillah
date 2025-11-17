<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Default route
$routes->get('/', 'Book::index');

// Book routes
$routes->group('books', function($routes) {
    $routes->get('/', 'Book::index');
    $routes->get('create', 'Book::create');
    $routes->post('store', 'Book::store');
    $routes->get('edit/(:num)', 'Book::edit/$1');
    $routes->post('update/(:num)', 'Book::update/$1');
    $routes->get('delete/(:num)', 'Book::delete/$1');
    $routes->get('show/(:num)', 'Book::show/$1');
});