<?php

namespace App\App;

class Router
{
   // property
   private static array $routes = [];

   // static method
   // callable = bisa di panggil , function
   // void = tidak mengembalikan apapun
   public static function add(string $method, string $path, string $controller, string $function): void
   {
      self::$routes[] = [
         'method' => $method,
         'path' => $path,
         'controller' => $controller,
         'function' => $function
      ];
   }

   public static function run(): void
   {

      // $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

      $requestUri = $_SERVER['REQUEST_URI'] ?? '/';

      $path = parse_url($requestUri, PHP_URL_PATH);
      // /about

      // penjagaan ++ supaya input aman
      $path = $path ?: '/';
      $method = $_SERVER['REQUEST_METHOD'];


      // cari path nya di index
      foreach (self::$routes as $route) {
         if ($route['path'] === $path && $route['method'] === $method) {
            $controller = new $route['controller'];
            $function = $route['function'];
            $controller->$function();
            return;
         }
      }

      http_response_code(404);
      echo 'CONTROLLER NOT FOUND';
   }
}
