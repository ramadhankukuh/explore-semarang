<?php

/**
 * Routes.php — Explore Semarang
 * Semua route didefinisikan di sini.
 *
 * SOAL 02: Routes + Filter AuthFilter untuk halaman admin
 *
 * @package Config
 */

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ============================================================
// GUEST ROUTES (Bisa diakses tanpa login)
// ============================================================

// Halaman Utama (Home)
$routes->get('/', 'HomeController::index');

// Halaman Destinasi
$routes->get('/destinasi', 'DestinasiController::index');

// Halaman Wisata Alam
$routes->get('/alam', 'AlamController::index');

// Halaman Kuliner
$routes->get('/kuliner', 'KulinerController::index');


// ============================================================
// AUTH ROUTES (Login / Logout)
// ============================================================

// Halaman Login (hanya untuk Guest — jika sudah login, redirect dashboard)
$routes->get('/login',  'AuthController::index');
$routes->post('/login', 'AuthController::authenticate');

// Logout
$routes->get('/logout', 'AuthController::logout');


// ============================================================
// ADMIN ROUTES (Hanya bisa diakses oleh user yang sudah login)
// Dilindungi oleh filter 'auth' => AuthFilter
// ============================================================

$routes->group('/admin', ['filter' => 'auth'], function ($routes) {

    // Dashboard Admin
    $routes->get('dashboard', 'Admin\DashboardController::index');

    // Kelola Konten
    $routes->get('konten',  'Admin\KontenController::index');
    $routes->post('konten', 'Admin\KontenController::store');

    // Pengaturan
    $routes->get('pengaturan',  'Admin\PengaturanController::index');
    $routes->post('pengaturan', 'Admin\PengaturanController::update');

});
