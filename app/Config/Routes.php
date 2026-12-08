<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Auth & PWA Manifest (Publik - Bisa diakses sebelum login)
$routes->get('login', 'Home::login');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');
$routes->get('manifest.json', 'PwaController::manifest');

// Halaman Utama & Modul Terpisah (Wajib Login)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // 1. Dashboard Ringkasan Harian
    $routes->get('/', 'PembukuanController::index');

    // 2. Halaman Input Transaksi Terpisah
    $routes->get('transaksi/input', 'PembukuanController::inputTransaksi');
    $routes->post('transaksi/simpan', 'PembukuanController::simpanTransaksi');
    $routes->get('transaksi/hapus/(:num)', 'PembukuanController::hapusTransaksi/$1');

    // 3. Halaman Laporan Keseluruhan
    $routes->get('laporan', 'PembukuanController::laporan');
    $routes->get('transaksi/export', 'PembukuanController::exportExcel');
    $routes->get('transaksi/export-pdf', 'PembukuanController::exportPdf');

    // 4. Halaman Kas Laci
    $routes->get('kas-laci', 'PembukuanController::kasLaci');
    $routes->post('kas-laci/buka', 'PembukuanController::bukaKasLaci');
    $routes->post('kas-laci/tambah/(:num)', 'PembukuanController::tambahSaldoLaci/$1');
    $routes->get('kas-laci/hapus/(:num)', 'PembukuanController::hapusKasLaci/$1');

    // 5. Halaman Rekening Bank
    $routes->get('bank', 'PembukuanController::bank');
    $routes->post('bank/simpan', 'PembukuanController::simpanBank');
    $routes->post('bank/topup/(:num)', 'PembukuanController::topupBank/$1');
    $routes->get('bank/hapus/(:num)', 'PembukuanController::hapusBank/$1');

    // 6. Halaman Jenis Transaksi
    $routes->get('jenis-transaksi', 'PembukuanController::jenisTransaksi');
    $routes->post('jenis-transaksi/simpan', 'PembukuanController::simpanJenisTransaksi');
    $routes->get('jenis-transaksi/hapus/(:num)', 'PembukuanController::hapusJenisTransaksi/$1');

    // 7. Halaman Catatan Piutang (Controller Terpisah)
    $routes->get('piutang', 'PiutangController::index');
    $routes->post('piutang/simpan', 'PiutangController::simpan');
    $routes->post('piutang/lunasi/(:num)', 'PiutangController::lunasi/$1');
    $routes->get('piutang/hapus/(:num)', 'PiutangController::hapus/$1');
});
