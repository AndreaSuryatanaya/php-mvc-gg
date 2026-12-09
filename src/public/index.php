<?php

use App\App\Router;

require_once __DIR__ . '/../../vendor/autoload.php';

// $server = $_SERVER['REQUEST_URI'];

// echo "<pre>";
// var_dump($server);
// echo "<pre>";

// Daftarin
Router::add('/', fn() => print 'Halaman depan');
Router::add("/about", fn() => print 'Halaman About');


// Running
Router::run();
