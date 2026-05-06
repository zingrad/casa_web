<?php 
  if ($_GET) {
   $controller = strtolower(str_replace("Controller"," ", $_GET['controller']));
   $metodo = strtolower($_GET['metodo']);
  }
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casa Web - Imobiliaria Online</title>

    <script type="text/javascript" src="lib/js/jquery-3.7.1.min.js"></script>
    <script type="text/javascript" src="lib/js/ajax.js"></script>
    <script type="text/javascript" src="lib/js/carrousel.js"></script>
    <script type="text/javascript" src="lib/js/animacoes.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="lib/css/site.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
  <header class="bg-white shadow header">
  <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col md:flex-row items-center md:justify-between gap-4">
    
    <!-- Logo -->
    <div class="flex items-center gap-2">
      <span class="text-2xl sm:text-3xl font-bold text-gray-800">
       <a href="index.php?controller=BaseController&metodo=index"> Casa<span class="text-blue-600">Web</span></a>
      </span>
      <span class="text-sm sm:text-lg text-gray-500">
        Imobiliária
      </span>

      <i class="ml-5 fa-brands fa-xl fa-facebook-f"></i>
      <i class="fa-brands fa-xl fa-instagram"></i>
      <i class="fa-brands fa-xl fa-youtube"></i>
    </div>

    <!-- Menu -->
    <nav class="flex flex-wrap justify-center gap-3 sm:gap-4 md:gap-8 text-sm sm:text-base">
      <a href="#inicio" class="text-gray-600 hover:text-blue-600 transition">
        Inicio
      </a>
      <a href="#comprar" class="text-gray-600 hover:text-blue-600 transition">
        Comprar
      </a>
      <a href="#alugar" class="text-gray-600 hover:text-blue-600 transition">
        Alugar
      </a>
      <a href="#depoimentos" class="text-gray-600 hover:text-blue-600 transition">
        Depoimentos
      </a>
      <a href="#contato" class="text-gray-600 hover:text-blue-600 transition">
        Contato
      </a>
    </nav>

  </div>
</header>

