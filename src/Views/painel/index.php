<?php require_once "Views/shared/header.php"; ?>
<section class="w-full mx-auto mt-16">
    <div class="flex">
        <!-- Barra lateral -->
        <aside class="w-1/6 bg-slate-300 h-screen">
            <div class="saudacao bg-slate-50 p-4 mb-6">
                <span class="text-lg">Seja bem vindo Usuário!</span>
            </div>
            <ul class="p-4">
                <li class="my-4"><a href="index.php?controller=ProprietarioController&metodo=index" class="text-blue-700 hover:underline text-xl">
                    <i class="fa-solid  mr-2 fa-user-tie"></i>Proprietário</a></li>
                <li class="my-4"><a href="#" class="text-blue-700 hover:underline text-xl">
                    <i class="fa-solid  mr-2 fa-city"></i>Imovel</a></li>
                <li class="my-4"><a href="#" class="text-blue-700 hover:underline text-xl">
                    <i class="fa-solid  mr-2 fa-user"></i>Usuário</a></li>
                <li class="my-4"><a href="#" class="text-blue-700 hover:underline text-xl">
                    <i class="fa-solid  mr-2 fa-right-from-bracket"></i>Logout</a></li>
            </ul>
        </aside>

        <!-- Conteúdo principal -->
        <main class="w-5/6 p-4">
            <?php 
            if($_GET["controller"] == 'PainelController' && $_GET['metodo'] == 'index'): ?>
                        Olá asdas
           <?php else:  
                    require_once "Views/". $controller . "/" . $metodo . ".php";
           ?>
          
        <?php endif;?>
        </main>
    </div>
</section>
