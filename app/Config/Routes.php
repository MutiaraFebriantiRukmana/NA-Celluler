<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


// 1. ROUTE AUTHENTICATION 


$routes->get('/', 'AuthController::index');
$routes->get('/login', 'AuthController::index');
$routes->post('/login/process', 'AuthController::loginProcess');
$routes->get('/logout', 'AuthController::logout');



// ROUTE DASHBOARD 
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);



// 3. ROUTE MODUL PENGELOLAAN BARANG 
$routes->group('barang', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'BarangController::index', ['as' => 'barang_index']);
    $routes->post('store', 'BarangController::store', ['as' => 'barang_store']);
    $routes->post('update/(:num)', 'BarangController::update/$1', ['as' => 'barang_update']);
    $routes->get('delete/(:num)', 'BarangController::delete/$1', ['as' => 'barang_delete']);
    $routes->get('export', 'BarangController::export', ['as' => 'barang_export']);
});


// 4. ROUTE MODUL LAPORAN HARIAN 

$routes->group('laporan', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'LaporanController::index');
    $routes->post('store', 'LaporanController::store');
    $routes->post('update/(:num)', 'LaporanController::update/$1'); 
    $routes->get('delete/(:num)', 'LaporanController::delete/$1');
    $routes->post('downloadPdf', 'LaporanController::downloadPdf');
});
$routes->get('grafik-penjualan', 'GrafikController::index', ['filter' => 'auth']);