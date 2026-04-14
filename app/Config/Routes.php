<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'JenisBan::index');
$routes->get('/jenisban', 'JenisBan::index');
$routes->get('/jenisban/tambah', 'JenisBan::tambah');
$routes->post('/jenisban/simpan', 'JenisBan::simpan');
$routes->get('/jenisban/edit/(:num)', 'JenisBan::edit/$1');
$routes->post('/jenisban/update/(:num)', 'JenisBan::update/$1');
$routes->get('/jenisban/hapus/(:num)', 'JenisBan::hapus/$1');

$routes->get('/merkban', 'MerkBan::index');
$routes->get('/merkban/tambah', 'MerkBan::tambah');
$routes->post('/merkban/simpan', 'MerkBan::simpan');
$routes->get('/merkban/edit/(:num)', 'MerkBan::edit/$1');
$routes->post('/merkban/update/(:num)', 'MerkBan::update/$1');
$routes->get('/merkban/hapus/(:num)', 'MerkBan::hapus/$1');


$routes->get('ukuranban', 'UkuranBan::index');
$routes->get('ukuranban/tambah', 'UkuranBan::tambah');
$routes->post('ukuranban/simpan', 'UkuranBan::simpan');
$routes->get('ukuranban/edit/(:num)', 'UkuranBan::edit/$1');
$routes->post('ukuranban/update/(:num)', 'UkuranBan::update/$1');
$routes->get('ukuranban/hapus/(:num)', 'UkuranBan::hapus/$1');

$routes->get('/driver', 'Driver::index');
$routes->get('/driver/tambah', 'Driver::tambah');
$routes->post('/driver/simpan', 'Driver::simpan');
$routes->get('/driver/edit/(:num)', 'Driver::edit/$1');
$routes->post('/driver/update/(:num)', 'Driver::update/$1');
$routes->get('/driver/hapus/(:num)', 'Driver::hapus/$1');

$routes->get('/ban-keluar', 'BanKeluar::index');
$routes->get('/ban-keluar/tambah', 'BanKeluar::tambah');
$routes->post('/ban-keluar/simpan', 'BanKeluar::simpan');
$routes->get('/ban-keluar/edit/(:num)', 'BanKeluar::edit/$1');
$routes->post('/ban-keluar/update/(:num)', 'BanKeluar::update/$1');
$routes->get('/ban-keluar/hapus/(:num)', 'BanKeluar::hapus/$1');

$routes->get('/banmasuk', 'BanMasuk::index');
$routes->get('/banmasuk/tambah', 'BanMasuk::tambah');
$routes->post('/banmasuk/simpan', 'BanMasuk::simpan');
$routes->get('/banmasuk/hapus/(:num)', 'BanMasuk::hapus/$1');

