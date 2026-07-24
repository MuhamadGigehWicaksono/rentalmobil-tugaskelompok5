<?php

/**
 * Route tambahan fitur Kalkulator Sewa.
 * File ini dipanggil dari app/Config/Routes.php.
 */
$routes->get('/kalkulator-sewa', 'KalkulatorSewa::index');
$routes->post('/kalkulator-sewa/hitung', 'KalkulatorSewa::calculate');
