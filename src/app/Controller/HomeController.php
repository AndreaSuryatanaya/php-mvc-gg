<?php

namespace App\Controller;

class HomeController
{
   function index(): void
   {
      echo 'HomeController.index()';
   }

   public function about()
   {
      echo "Autho: Andrea";
   }

   public function aboutWithID(string $id): void
   {
      echo "Author : Andrea";
      echo "<br>";
      echo "ID : " . $id;
   }
}
