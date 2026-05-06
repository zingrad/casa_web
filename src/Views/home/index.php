<?php require_once 'Views/shared/header.php' ?>
<section class="banner hidden md:block" id="inicio">
    <div class="mascara">
        <div class="container m-auto">
            <div class="content pt-30">
                <h2 class="text-5xl font-bold text-blue-50 text-center">
                    Sua casa a um clique!
                </h2>
                <span class="block text-center text-blue-50 text-2xl uppercase font-light mt-4">Oportunidade Casa Web</span>
                <div class="text-center mt-6">
                    <a href="index.php?controller=PainelController&metodo=index"
                        class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        Saiba Mais
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container mt-14 m-auto">
        <h3 class="text-2xl uppercase font-light text-blue-900 text-center">O que você quer conquistar?</h3>
        <div class="content flex justify-center gap-5 my-8">
            <div class="comprar">
                <div class="fundo">
                   <h3 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white hover:text-blue-400 font-semibold transition">
                        Comprar
                    </h3>
                </div>
            </div>
            <div class="alugar">
                <div class="fundoa">
                    <h3 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-white hover:text-blue-400 font-semibold transition">
                        Alugar
                    </h3>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="produtos" id="comprar">
    <div class="container mt-14 m-auto px-4">
        <div class="pt-10">
            <h3 class="text-3xl text-center text-blue-900 font-light uppercase mb-10">Novas Oportunidades</h3>
            <h4 class="text-6xl text-center text-slate-800 font-bold uppercase mb-10">Comprar</h4>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">

                <!-- Imagem -->
                <div class="w-full h-56 overflow-hidden">
                    <img src="lib/img/imagens/casa2.jpg"
                        alt="Imóvel"
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                </div>

                <!-- Endereço -->
                <div class="p-4">
                    <p class="text-2xl font-bold text-slate-800 hover:text-red-500 transition">
                        Rua Exemplo, 123
                    </p>
                    <span class="text-lg text-gray-500">
                        São Paulo
                    </span>
                </div>

                <!-- Valor -->
                <div class="px-4 pb-4">
                    <p class="text-xl font-semibold text-slate-700">
                        R$ 450.000,00
                    </p>
                    <div class="h-px bg-gray-200 mt-4"></div>
                </div>

                <!-- Ícones -->
                <div class="grid grid-cols-4 text-center text-gray-500 px-4 mt-4">
                    <div>
                        <i class="fa-solid fa-bed text-xl"></i><br>
                        <span class="text-sm">Quartos</span>
                    </div>
                    <div>
                        <i class="fa-solid fa-bath text-xl"></i><br>
                        <span class="text-sm">Banheiros</span>
                    </div>
                    <div>
                        <i class="fa-regular fa-square text-xl"></i><br>
                        <span class="text-sm">M²</span>
                    </div>
                    <div>
                        <i class="fa-solid fa-square-minus text-xl"></i><br>
                        <span class="text-sm">Const.</span>
                    </div>
                </div>

                <!-- Valores -->
                <div class="grid grid-cols-4 text-center text-slate-700 font-medium px-4 py-4">
                    <div>3</div>
                    <div>2</div>
                    <div>120</div>
                    <div>90</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="produtos" id="alugar">
    <div class="container mt-14 m-auto px-4">
        <div class="pt-10">
            <h3 class="text-3xl text-center text-blue-900 font-light uppercase mb-10">Novas Oportunidades</h3>
            <h4 class="text-6xl text-center text-slate-800 font-bold uppercase mb-10">Alugar</h4>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">

                <!-- Imagem -->
                <div class="w-full h-56 overflow-hidden">
                    <img src="lib/img/imagens/casa2.jpg"
                        alt="Imóvel"
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                </div>

                <!-- Endereço -->
                <div class="p-4">
                    <p class="text-2xl font-bold text-slate-800 hover:text-red-500 transition">
                        Rua Exemplo, 123
                    </p>
                    <span class="text-lg text-gray-500">
                        São Paulo
                    </span>
                </div>

                <!-- Valor -->
                <div class="px-4 pb-4">
                    <p class="text-xl font-semibold text-slate-700">
                        R$ 450.000,00
                    </p>
                    <div class="h-px bg-gray-200 mt-4"></div>
                </div>

                <!-- Ícones -->
                <div class="grid grid-cols-4 text-center text-gray-500 px-4 mt-4">
                    <div>
                        <i class="fa-solid fa-bed text-xl"></i><br>
                        <span class="text-sm">Quartos</span>
                    </div>
                    <div>
                        <i class="fa-solid fa-bath text-xl"></i><br>
                        <span class="text-sm">Banheiros</span>
                    </div>
                    <div>
                        <i class="fa-regular fa-square text-xl"></i><br>
                        <span class="text-sm">M²</span>
                    </div>
                    <div>
                        <i class="fa-solid fa-square-minus text-xl"></i><br>
                        <span class="text-sm">Const.</span>
                    </div>
                </div>

                <!-- Valores -->
                <div class="grid grid-cols-4 text-center text-slate-700 font-medium px-4 py-4">
                    <div>3</div>
                    <div>2</div>
                    <div>120</div>
                    <div>90</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- DEPOIMENTOS -->
<section id="depoimentos" class="mt-10">
    <div class="max-w-7xl mx-auto px-4">
        <h3 class="text-4xl font-light tracking-widest uppercase text-center text-slate-800 mb-8">
            Veja o que nossos clientes estão dizendo
        </h3>

        <div class="bg-slate-900 flex justify-center items-center p-10">
            <div class="relative w-full max-w-4xl">

                <div class="overflow-hidden">
                    <div class="flex transition-transform duration-500 slides">

                        <!-- Slide 1 -->
                        <div class="min-w-full text-center slide">
                            <p class="text-base text-white mb-4">
                                There are many variations of passages of Lorem Ipsum available...
                            </p>
                            <cite class="text-xl font-semibold text-red-500">
                                Fulano de tal, São Paulo
                            </cite>
                        </div>

                        <!-- Slide 2 -->
                        <div class="min-w-full text-center slide">
                            <p class="text-base text-white mb-4">
                                There are many variations of passages of Lorem Ipsum available...
                            </p>
                            <cite class="text-xl font-semibold text-red-500">
                                Ciclano da Silva, Rio de Janeiro
                            </cite>
                        </div>

                        <!-- Slide 3 -->
                        <div class="min-w-full text-center slide">
                            <p class="text-base text-white mb-4">
                                There are many variations of passages of Lorem Ipsum available...
                            </p>
                            <cite class="text-xl font-semibold text-red-500">
                                Beltrano da Costa, Porto Alegre
                            </cite>
                        </div>

                        <!-- Slide 4 -->
                        <div class="min-w-full text-center slide">
                            <p class="text-base text-white mb-4">
                                There are many variations of passages of Lorem Ipsum available...
                            </p>
                            <cite class="text-xl font-semibold text-red-500">
                                José de tal, Brasília
                            </cite>
                        </div>

                    </div>
                </div>

                <!-- Controles -->
                <button class="absolute left-0 top-1/2 -translate-y-1/2 text-white text-3xl px-4 prev">
                    &#10094;
                </button>
                <button class="absolute right-0 top-1/2 -translate-y-1/2 text-white text-3xl px-4 next">
                    &#10095;
                </button>

            </div>
        </div>
    </div>
</section>

<!-- PARALLAX -->
<section class="mt-10 paralax">
  <div class="max-w-7xl mx-auto px-4">
  </div>
</section>

<!-- CONTATO -->
<section id="contato" class="mt-16">
    <div class="max-w-7xl mx-auto px-4">

        <h3 class="text-2xl font-light tracking-widest uppercase text-center text-slate-800 mb-10">
            O imóvel que você procura está aqui!
        </h3>

        <div class="flex flex-wrap justify-center gap-12">

            <!-- Telefone -->
            <div class="text-center w-72">
                <i class="fa-solid fa-phone text-6xl text-red-500 mb-4"></i>
                <span class="block text-2xl font-black text-slate-800 tracking-widest">Telefone</span>
                <p class="mt-4 text-base">
                    Ligue gratuitamente<br>
                    0800 000-0000
                </p>
            </div>

            <!-- Localização -->
            <div class="text-center w-72">
                <i class="fa-solid fa-location-dot text-6xl text-red-500 mb-4"></i>
                <span class="block text-2xl font-black text-slate-800 tracking-widest">Localização</span>
                <p class="mt-4 text-base">
                    Rua Devs, 7070 - Centro<br>
                    São Paulo - SP
                </p>
            </div>

            <!-- Email -->
            <div class="text-center w-72">
                <i class="fa-solid fa-envelope text-6xl text-red-500 mb-4"></i>
                <span class="block text-2xl font-black text-slate-800 tracking-widest">Email</span>
                <p class="mt-4 text-base">
                    Contate-nos via e-mail<br>
                    contato.casaweb@casaweb.com
                </p>
            </div>

        </div>
    </div>
</section>

<!-- FORMULÁRIO -->
<section class="bg-slate-700 mt-16 py-20">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-12">

        <!-- Texto -->
        <div>
            <h3 class="text-white text-2xl font-light uppercase tracking-widest text-center mb-6">
                Seu imóvel a um clique!
            </h3>
            <p class="text-white text-base text-center leading-relaxed">
                It is a long established fact that a reader will be distracted by the readable content...
            </p>
        </div>

        <!-- Form -->
        <div>
            <h3 class="text-white text-2xl font-light uppercase tracking-widest text-center mb-10">
                Contato
            </h3>

            <form class="text-white text-sm space-y-6 form">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label>Nome</label>
                        <input type="text" class="w-full mt-2 p-2 text-black rounded">
                    </div>

                    <div>
                        <label>Sobrenome</label>
                        <input type="text" class="w-full mt-2 p-2 text-black rounded">
                    </div>
                </div>

                <div>
                    <label>Email</label>
                    <input type="email" required class="w-full mt-2 p-2 text-black rounded">
                </div>

                <div class="flex flex-wrap items-center gap-6">
                    <span class="font-semibold">Interesse:</span>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="interesse" value="COMPRAR"> Comprar
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="interesse" value="ALUGAR"> Alugar
                    </label>
                </div>

                <div>
                    <label>Mensagem</label>
                    <textarea class="w-full mt-2 p-2 text-black rounded h-28"></textarea>
                </div>

                <button
                    type="submit"
                    class="w-full bg-red-500 text-white text-xl py-3 rounded hover:bg-red-600 transition">
                    Enviar mensagem
                </button>

            </form>
        </div>

    </div>
</section>
<?php require_once 'Views/shared/footer.php' ?>