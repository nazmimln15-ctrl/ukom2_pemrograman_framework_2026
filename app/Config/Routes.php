<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('login', 'Auth::index');   
$routes->post('login/auth', 'Auth::loginProcess'); 
$routes->get('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Dashboard::index');

    $routes->get('produk', 'Produk::index');
    $routes->get('produk/create', 'Produk::create');
    $routes->post('produk/store', 'Produk::store');
    $routes->get('produk/edit/(:num)', 'Produk::edit/$1');
    $routes->post('produk/update/(:num)', 'Produk::update/$1');
    $routes->get('produk/delete/(:num)', 'Produk::delete/$1');

    $routes->get('produk/export-excel', 'Produk::exportExcel');
    $routes->get('produk/export-pdf', 'Produk::exportPdf');
    $routes->get('produk/cetak', 'Produk::cetak');
});

$routes->get('produk/preview-excel', 'Produk::previewExcel'); 
$routes->get('produk/export-excel', 'Produk::exportExcel');  
