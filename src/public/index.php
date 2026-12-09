<?php

use App\App\Router;

require_once __DIR__ . '/../../vendor/autoload.php';

// $server = $_SERVER['REQUEST_URI'];

// echo "<pre>";
// var_dump($server);
// echo "<pre>";

// Daftarin
Router::add('GET', '/', 'App\Controller\HomeController', 'index');
Router::add('GET', '/about', 'App\Controller\HomeController', 'about');
Router::add('GET', '/about/{id}', 'App\Controller\HomeController', 'aboutWithID');


// Running
Router::run();
