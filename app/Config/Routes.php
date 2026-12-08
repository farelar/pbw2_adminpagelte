<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman utama dan Dashboard memakai method yang sama
$routes->get('/', 'Pages::dashboard');
$routes->get('dashboard', 'Pages::dashboard');

// Halaman Profil Mahasiswa
$routes->get('profil-mahasiswa', 'Pages::profil');
