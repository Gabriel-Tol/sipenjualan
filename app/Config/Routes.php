<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

service('auth')->routes($routes, ['except' => ['login', 'logout']]);

// Custom Login — uses App\Controllers\Auth\LoginController (username-based)
$routes->get('login', 'Auth\LoginController::loginView', ['as' => 'login']);
$routes->post('login', 'Auth\LoginController::loginAction');
$routes->get('logout', 'Auth\LoginController::logoutAction', ['as' => 'logout']);

// Dashboard — accessible by all authenticated users
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'DashboardController::index');

    // Kategori — admin only
    $routes->get('kategori', 'KategoriController::index', ['filter' => 'group:admin']);
    $routes->get('kategori/create', 'KategoriController::create', ['filter' => 'group:admin']);
    $routes->post('kategori', 'KategoriController::store', ['filter' => 'group:admin']);
    $routes->get('kategori/(:num)/edit', 'KategoriController::edit/$1', ['filter' => 'group:admin']);
    $routes->put('kategori/(:num)', 'KategoriController::update/$1', ['filter' => 'group:admin']);
    $routes->delete('kategori/(:num)', 'KategoriController::delete/$1', ['filter' => 'group:admin']);

    // Barang — admin only
    $routes->get('barang', 'BarangController::index', ['filter' => 'group:admin']);
    $routes->get('barang/create', 'BarangController::create', ['filter' => 'group:admin']);
    $routes->post('barang', 'BarangController::store', ['filter' => 'group:admin']);
    $routes->get('barang/(:num)', 'BarangController::show/$1', ['filter' => 'group:admin']);
    $routes->get('barang/(:num)/edit', 'BarangController::edit/$1', ['filter' => 'group:admin']);
    $routes->put('barang/(:num)', 'BarangController::update/$1', ['filter' => 'group:admin']);
    $routes->delete('barang/(:num)', 'BarangController::delete/$1', ['filter' => 'group:admin']);
    $routes->get('barang/search', 'BarangController::search', ['filter' => 'group:admin']);

    // Supplier — admin only
    $routes->get('supplier', 'SupplierController::index', ['filter' => 'group:admin']);
    $routes->get('supplier/create', 'SupplierController::create', ['filter' => 'group:admin']);
    $routes->post('supplier', 'SupplierController::store', ['filter' => 'group:admin']);
    $routes->get('supplier/(:num)/edit', 'SupplierController::edit/$1', ['filter' => 'group:admin']);
    $routes->put('supplier/(:num)', 'SupplierController::update/$1', ['filter' => 'group:admin']);
    $routes->delete('supplier/(:num)', 'SupplierController::delete/$1', ['filter' => 'group:admin']);

    // Barang Masuk — admin only
    $routes->get('barang-masuk', 'BarangMasukController::index', ['filter' => 'group:admin']);
    $routes->get('barang-masuk/create', 'BarangMasukController::create', ['filter' => 'group:admin']);
    $routes->post('barang-masuk', 'BarangMasukController::store', ['filter' => 'group:admin']);
    $routes->get('barang-masuk/(:num)', 'BarangMasukController::show/$1', ['filter' => 'group:admin']);

    // Transaksi / POS — admin only
    $routes->get('transaksi/pos', 'TransaksiController::pos', ['filter' => 'group:admin']);
    $routes->get('transaksi', 'TransaksiController::index', ['filter' => 'group:admin']);
    $routes->get('transaksi/(:num)', 'TransaksiController::show/$1', ['filter' => 'group:admin']);
    $routes->post('transaksi/store', 'TransaksiController::store', ['filter' => 'group:admin']);
    $routes->get('transaksi/nota-pdf/(:num)', 'TransaksiController::notaPdf/$1', ['filter' => 'group:admin']);

    // Stok — admin only
    $routes->get('stok/mutasi', 'StokController::mutasi', ['filter' => 'group:admin']);
});
