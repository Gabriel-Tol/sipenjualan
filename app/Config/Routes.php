<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

service('auth')->routes($routes);

// Dashboard — accessible by all authenticated users
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'DashboardController::index');

    // Kategori — admin only
    $routes->resource('kategori', ['filter' => 'permission:admin-access']);

    // Barang — admin only
    $routes->resource('barang', ['filter' => 'permission:admin-access']);
    $routes->get('barang/search', 'BarangController::search');
});
