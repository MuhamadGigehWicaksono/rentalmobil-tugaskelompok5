<?php

/**
 * Route tambahan fitur Import CSV Mobil.
 * File ini dipanggil dari app/Config/Routes.php.
 */
$routes->get('/mobil/import', 'ImportMobil::index');
$routes->get('/mobil/import/template', 'ImportMobil::template');
$routes->post('/mobil/import/process', 'ImportMobil::process');
