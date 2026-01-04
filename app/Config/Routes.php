<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'AuthController::index');
$routes->post('/login', 'AuthController::login');
$routes->get('/register', 'AuthController::register');
$routes->post('/register/store', 'AuthController::store');
$routes->get('/dashboard', 'AuthController::dashboard');
$routes->get('/logout', 'AuthController::logout');

$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/datapasien', 'DataPasien::index');
$routes->get('/datadokter', 'DataDokter::index');
$routes->get('/dataperawat', 'DataPerawat::index');
$routes->get('/datakasur', 'DataKasur::index');
$routes->get('/pasienmasuk', 'PasienMasuk::index');
$routes->get('/pasienkeluar', 'PasienKeluar::index');
$routes->get('/about_us', 'AboutUsController::index');
$routes->get('/kelolauser', 'KelolaUser::index');

$routes->get('/edit_datapasien/(:alphanum)', 'DataPasien::edit/$1');
$routes->post('/update_datapasien/(:alphanum)', 'DataPasien::update/$1');
$routes->get('/delete_datapasien/(:alphanum)', 'DataPasien::delete/$1');
$routes->get('/tambah_datapasien', 'DataPasien::create');
$routes->post('/store_datapasien', 'DataPasien::store');

$routes->get('/edit_datadokter/(:alphanum)', 'DataDokter::edit/$1');
$routes->post('/update_datadokter/(:alphanum)', 'DataDokter::update/$1');
$routes->get('/delete_datadokter/(:alphanum)', 'DataDokter::delete/$1');
$routes->get('/tambah_datadokter', 'DataDokter::create');
$routes->post('/store_datadokter', 'DataDokter::store');

$routes->get('/edit_dataperawat/(:alphanum)', 'DataPerawat::edit/$1');
$routes->post('/update_dataperawat/(:alphanum)', 'DataPerawat::update/$1');
$routes->get('/delete_dataperawat/(:alphanum)', 'DataPerawat::delete/$1');
$routes->get('/tambah_dataperawat', 'DataPerawat::create');
$routes->post('/store_dataperawat', 'DataPerawat::store');


$routes->get('/edit_pasienmasuk/(:alphanum)', 'PasienMasuk::edit/$1');
$routes->post('/update_pasienmasuk/(:alphanum)', 'PasienMasuk::update/$1');
$routes->get('/delete_pasienmasuk/(:alphanum)', 'PasienMasuk::delete/$1');
$routes->get('/tambah_pasienmasuk', 'PasienMasuk::create');
$routes->post('/store_pasienmasuk', 'PasienMasuk::store');


$routes->get('/edit_pasienkeluar/(:alphanum)', 'PasienKeluar::edit/$1');
$routes->post('/update_pasienkeluar/(:alphanum)', 'PasienKeluar::update/$1');
$routes->get('/delete_pasienkeluar/(:alphanum)', 'PasienKeluar::delete/$1');
$routes->get('/tambah_pasienkeluar', 'PasienKeluar::create');
$routes->post('/store_pasienkeluar', 'PasienKeluar::store');


$routes->get('/edit_datakasur/(:alphanum)', 'DataKasur::edit/$1');
$routes->post('/update_datakasur/(:alphanum)', 'DataKasur::update/$1');
$routes->get('/delete_datakasur/(:alphanum)', 'DataKasur::delete/$1');
$routes->get('/tambah_datakasur', 'DataKasur::create');
$routes->post('/store_datakasur', 'DataKasur::store');


$routes->get('/edit_kelolauser/(:alphanum)', 'KelolaUser::edit/$1');
$routes->post('/update_kelolauser/(:alphanum)', 'KelolaUser::update/$1');
$routes->get('/delete_kelolauser/(:alphanum)', 'KelolaUser::delete/$1');


