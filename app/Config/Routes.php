<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    // Data aset
    $routes->get('aset', 'Aset::index');
    $routes->get('aset/tambah', 'Aset::create');
    $routes->post('aset/simpan', 'Aset::store');
    $routes->get('aset/ubah/(:num)', 'Aset::edit/$1');
    $routes->post('aset/perbarui/(:num)', 'Aset::update/$1');
    $routes->post('aset/hapus/(:num)', 'Aset::delete/$1');

    // Data kerusakan
    $routes->get('kerusakan', 'Kerusakan::index');
    $routes->get('kerusakan/tambah', 'Kerusakan::create');
    $routes->post('kerusakan/simpan', 'Kerusakan::store');
    $routes->get('kerusakan/ubah/(:num)', 'Kerusakan::edit/$1');
    $routes->post('kerusakan/perbarui/(:num)', 'Kerusakan::update/$1');
    $routes->post('kerusakan/hapus/(:num)', 'Kerusakan::delete/$1');
    $routes->post('kerusakan/foto/hapus/(:num)', 'Kerusakan::deleteFoto/$1');

    // Riwayat dan laporan
    $routes->get('riwayat', 'Riwayat::index');
    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/cetak', 'Laporan::cetak');
    $routes->get('laporan/ekspor', 'Laporan::ekspor');

    // Kelola akun admin, khusus Super Admin
    $routes->group('pengguna', ['filter' => 'role:superadmin'], static function ($routes) {
        $routes->get('/', 'Pengguna::index');
        $routes->get('tambah', 'Pengguna::create');
        $routes->post('simpan', 'Pengguna::store');
        $routes->get('ubah/(:num)', 'Pengguna::edit/$1');
        $routes->post('perbarui/(:num)', 'Pengguna::update/$1');
        $routes->post('hapus/(:num)', 'Pengguna::delete/$1');
    });
});
