<?php

namespace App\Controller;

class BaseController
{
    public function index()
    {
      require_once 'Views/home/index.php';
    }
}