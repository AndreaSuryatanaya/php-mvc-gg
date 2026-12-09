<?php

use App\App\Router;

require_once __DIR__ . '/../../vendor/autoload.php';

// $server = $_SERVER['REQUEST_URI'];

// echo "<pre>";
// var_dump($server);
// echo "<pre>";

// Daftarin
Router::add('/', 'App\Controller\HomeController', 'index');
Router::add('/about', 'App\Controller\HomeController', 'about');


// Running
Router::run();
