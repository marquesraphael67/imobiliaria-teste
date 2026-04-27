<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Raphael Imóveis - Sua casa está aqui</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
        }
        
        .transition-smooth {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
        }
        
        .navbar-scrolled {
            background-color: white !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05) !important;
        }
        
        /* Estilos do Swiper Hero */
        .swiper {
            width: 100%;
            height: 100%;
        }
        
        .swiper-slide {
            text-align: center;
            background: transparent;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .swiper-pagination-bullet-active {
            background-color: #2c2c2c !important;
        }
        
        /* Estilos da Galeria do Modal */
        .galeria-swiper {
            width: 100%;
            height: 500px;
            border-radius: 16px;
            background: #f5f5f5;
            overflow: hidden;
        }
        
        .galeria-swiper .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
        }
        
        .galeria-swiper .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .thumbnail-swiper {
            width: 100%;
            height: 100px;
            margin-top: 15px;
            padding: 0 10px;
        }
        
        .thumbnail-swiper .swiper-slide {
            width: 100px;
            height: 100px;
            opacity: 0.6;
            cursor: pointer;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .thumbnail-swiper .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .thumbnail-swiper .swiper-slide-thumb-active {
            opacity: 1;
            border-color: #1f1f1f;
        }
        
        .galeria-swiper .swiper-button-next,
        .galeria-swiper .swiper-button-prev {
            color: white;
            background: rgba(0,0,0,0.5);
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }
        
        .galeria-swiper .swiper-button-next:after,
        .galeria-swiper .swiper-button-prev:after {
            font-size: 18px;
        }
        
        /* Cards de Imóveis */
        .card-imagem {
            width: 100%;
            height: 250px;
            overflow: hidden;
            background: #f0f0f0;
        }
        
        .card-imagem img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .card-imagem img:hover {
            transform: scale(1.05);
        }
        
        /* Modal */
        .modal-detalhes {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.85);
            z-index: 1200;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
            padding: 20px;
        }
        
        .modal-detalhes.show {
            display: flex;
        }
        
        .modal-content {
            max-width: 1000px;
            width: 100%;
            background: white;
            border-radius: 24px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        /* Responsivo */
        @media (max-width: 768px) {
            .galeria-swiper {
                height: 300px;
            }
            
            .thumbnail-swiper {
                height: 70px;
            }
            
            .thumbnail-swiper .swiper-slide {
                width: 70px;
                height: 70px;
            }
            
            .galeria-swiper .swiper-button-next,
            .galeria-swiper .swiper-button-prev {
                width: 30px;
                height: 30px;
            }
            
            .card-imagem {
                height: 200px;
            }
        }
        
        .filter-btn.active {
            background-color: #1f1f1f;
            color: white;
            border-color: #1f1f1f;
        }
        
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="antialiased">
    
    <!-- NAVBAR -->
    <header class="fixed top-0 left-0 right-0 z-50 transition-smooth bg-white/90 backdrop-blur-sm shadow-sm" id="navbar">
        <div class="container mx-auto px-4 md:px-6 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-black rounded-xl flex items-center justify-center">
                        <i class="fas fa-building text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-gray-800">RAPHAEL<span class="text-gray-400">IMÓVEIS</span></span>
                </div>
                
                <nav class="hidden md:flex space-x-8 text-sm font-medium">
                    <a href="#home" class="text-gray-600 hover:text-black transition-smooth">Início</a>
                    <a href="#imoveis" class="text-gray-600 hover:text-black transition-smooth">Imóveis</a>
                    <a href="#sobre" class="text-gray-600 hover:text-black transition-smooth">Sobre</a>
                    <a href="#contato" class="text-gray-600 hover:text-black transition-smooth">Contato</a>
                </nav>
                
                <div class="hidden lg:flex items-center space-x-3 bg-gray-100 px-4 py-2 rounded-full">
                    <i class="fab fa-whatsapp text-xl text-gray-700"></i>
                    <span class="text-sm font-semibold text-gray-800">(18) 99704-2147</span>
                </div>
            </div>
        </div>
    </header>

    <!-- HERO SLIDER -->
    <div class="pt-16" id="home">
        <div class="swiper mySwiper h-[500px] md:h-[600px]">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="relative w-full h-full">
                        <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1600" class="w-full h-full object-cover" alt="Imóvel luxo">
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <div class="text-center text-white px-4">
                                <h2 class="text-4xl md:text-6xl font-bold mb-4">Encontre seu novo lar</h2>
                                <p class="text-lg md:text-xl opacity-90">Os melhores imóveis com a segurança que você merece</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="relative w-full h-full">
                        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600" class="w-full h-full object-cover" alt="Apartamento moderno">
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <div class="text-center text-white px-4">
                                <h2 class="text-4xl md:text-6xl font-bold mb-4">Casas e Apartamentos</h2>
                                <p class="text-lg md:text-xl opacity-90">As melhores localizações da cidade</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="relative w-full h-full">
                        <img src="https://images.unsplash.com/photo-1560185007-cde436f6a4d0?w=1600" class="w-full h-full object-cover" alt="Condomínio">
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                            <div class="text-center text-white px-4">
                                <h2 class="text-4xl md:text-6xl font-bold mb-4">Condomínios de alto padrão</h2>
                                <p class="text-lg md:text-xl opacity-90">Segurança e conforto para toda família</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next text-white"></div>
            <div class="swiper-button-prev text-white"></div>
        </div>
    </div>

    <!-- SEÇÃO DE FILTROS E IMÓVEIS -->
    <div class="container mx-auto px-4 md:px-6 py-12" id="imoveis">
        <div class="flex flex-wrap justify-between items-center gap-6 mb-10">
            <div class="flex gap-3 bg-white p-1 rounded-full shadow-sm border border-gray-100">
                <button class="tab-btn active px-6 py-2 rounded-full text-sm font-medium transition-smooth" data-tab="venda">🏠 COMPRAR</button>
                <button class="tab-btn px-6 py-2 rounded-full text-sm font-medium transition-smooth" data-tab="aluguel">🔑 ALUGAR</button>
            </div>
            
            <div class="flex flex-wrap gap-3 items-center">
                <select id="filterTipo" class="bg-white border border-gray-200 rounded-full px-4 py-2 text-sm focus:ring-1 focus:ring-gray-400">
                    <option value="todos">Todos os tipos</option>
                    <option value="casa">Casa</option>
                    <option value="apartamento">Apartamento</option>
                    <option value="condominio">Condomínio</option>
                </select>
                
                <select id="filterBairro" class="bg-white border border-gray-200 rounded-full px-4 py-2 text-sm focus:ring-1 focus:ring-gray-400">
                    <option value="">Todos os bairros</option>
                    @foreach($bairros as $bairro)
                        <option value="{{ $bairro->nome }}">{{ $bairro->nome }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div id="imoveisContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- JS vai popular aqui -->
        </div>
    </div>

    <!-- SEÇÃO SOBRE -->
    <section id="sobre" class="bg-white py-20 mt-16 border-t border-gray-100">
        <div class="container mx-auto px-4 md:px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-bold text-gray-800">Sobre a <span class="text-gray-500">Raphael Imóveis</span></h2>
                <div class="w-16 h-0.5 bg-gray-300 mx-auto mt-3 mb-5"></div>
                <p class="text-gray-500">Atuamos no mercado imobiliário com transparência, agilidade e compromisso. Nossa missão é realizar seu sonho da casa própria.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <i class="fas fa-chart-line text-3xl text-gray-700 mb-4"></i>
                    <h3 class="font-bold text-gray-800">10+ Anos</h3>
                    <p class="text-sm text-gray-500">de experiência no mercado</p>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <i class="fas fa-users text-3xl text-gray-700 mb-4"></i>
                    <h3 class="font-bold text-gray-800">+500 Clientes</h3>
                    <p class="text-sm text-gray-500">satisfeitos com nosso trabalho</p>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-gray-100 shadow-sm">
                    <i class="fas fa-home text-3xl text-gray-700 mb-4"></i>
                    <h3 class="font-bold text-gray-800">+1000 Imóveis</h3>
                    <p class="text-sm text-gray-500">cadastrados em nossa plataforma</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTATO NEWSLETTER -->
    <section id="contato" class="bg-gray-900 text-white py-16">
        <div class="container mx-auto px-4 md:px-6 text-center">
            <h3 class="text-2xl font-bold mb-3">Receba novidades</h3>
            <p class="text-gray-400 mb-6">Cadastre-se e receba ofertas exclusivas no seu e-mail</p>
            <div class="max-w-md mx-auto flex gap-2">
                <input type="email" id="newsEmail" placeholder="Seu melhor e-mail" class="flex-1 px-4 py-2 rounded-full text-gray-800 focus:outline-none">
                <button onclick="alert('Newsletter: ' + $('#newsEmail').val())" class="bg-white text-gray-900 px-6 py-2 rounded-full font-medium hover:bg-gray-200 transition">Assinar</button>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-200 py-8">
        <div class="container mx-auto px-4 md:px-6 text-center">
            <p class="text-gray-500 text-sm">&copy; 2025 Raphael Imóveis - Todos os direitos reservados.</p>
            <p class="text-xs text-gray-400 mt-2">Corretora de imóveis | CRECI: 00000-J</p>
        </div>
    </footer>

    <!-- MODAL DE DETALHES DO IMÓVEL -->
    <div id="modalDetalhes" class="modal-detalhes">
        <div class="modal-content relative">
            <button onclick="fecharModalDetalhes()" class="absolute top-4 right-4 bg-white rounded-full w-10 h-10 flex items-center justify-center shadow-lg z-20 hover:bg-gray-100">
                <i class="fas fa-times text-gray-800"></i>
            </button>
            
            <div class="p-4 md:p-6">
                <div class="galeria-swiper swiper mb-4">
                    <div class="swiper-wrapper" id="galeriaWrapper"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <div class="thumbnail-swiper swiper">
                    <div class="swiper-wrapper" id="thumbnailWrapper"></div>
                </div>
                <div id="detalhesConteudo" class="mt-6"></div>
                <a href="#" id="whatsappLink" target="_blank" class="flex items-center justify-center gap-2 w-full bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition text-lg mt-4">
                    <i class="fab fa-whatsapp text-xl"></i> Falar com corretor
                </a>
            </div>
        </div>
    </div>

    <script>
        let currentTab = 'venda';
        let galeriaSwiper, thumbnailSwiper;

        // Navbar scroll effect
        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 20) $('#navbar').addClass('navbar-scrolled');
            else $('#navbar').removeClass('navbar-scrolled');
        });

        // Hero Swiper
        new Swiper('.mySwiper', {
            loop: true,
            autoplay: { delay: 4500, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        });

        // Fechar modal
        function fecharModalDetalhes() {
            $('#modalDetalhes').removeClass('show');
            if (galeriaSwiper) galeriaSwiper.destroy(true, true);
            if (thumbnailSwiper) thumbnailSwiper.destroy(true, true);
        }

        // Abrir detalhes do imóvel
        function abrirDetalhes(id) {
            console.log('Abrindo detalhes do imóvel:', id);
            
            $.get(`/api/imovel/${id}`, function(imovel) {
                console.log('Imóvel carregado:', imovel);
                
                let imagens = [];
                
                if (imovel.imagens_array && imovel.imagens_array.length > 0) {
                    imagens = imovel.imagens_array;
                } else if (imovel.imagens) {
                    imagens = imovel.imagens.split(',').map(img => {
                        img = img.trim();
                        if (!img.startsWith('http')) {
                            return '/storage/' + img;
                        }
                        return img;
                    });
                } else {
                    imagens = ['https://via.placeholder.com/800x400?text=Sem+Imagem'];
                }
                
                let galeriaHtml = '';
                let thumbnailHtml = '';
                
                imagens.forEach((img, index) => {
                    galeriaHtml += `<div class="swiper-slide"><img src="${img}" class="w-full h-full object-contain" onerror="this.src='https://via.placeholder.com/800x400?text=Erro+Imagem'"></div>`;
                    thumbnailHtml += `<div class="swiper-slide"><img src="${img}" class="w-full h-full object-cover rounded-lg" onerror="this.src='https://via.placeholder.com/100x100?text=Erro'"></div>`;
                });
                
                $('#galeriaWrapper').html(galeriaHtml);
                $('#thumbnailWrapper').html(thumbnailHtml);
                
                let badgeCor = imovel.status === 'venda' ? 'bg-gray-800' : 'bg-gray-600';
                let badgeText = imovel.status === 'venda' ? 'VENDA' : 'ALUGUEL';
                let valorTexto = imovel.status === 'venda' 
                    ? 'R$ ' + parseFloat(imovel.valor).toLocaleString() 
                    : 'R$ ' + parseFloat(imovel.valor).toLocaleString() + '/mês';
                
                let detalhesHtml = `
                    <div class="mb-6">
                        <div class="flex flex-wrap justify-between items-start gap-3 mb-4">
                            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">${imovel.titulo}</h2>
                            <span class="${badgeCor} text-white px-4 py-1 rounded-full text-sm font-bold">${badgeText}</span>
                        </div>
                        <p class="text-gray-500 mb-3"><i class="fas fa-map-pin mr-2"></i> ${imovel.bairro.nome}</p>
                        <p class="text-3xl font-bold text-gray-800 mb-4">${valorTexto}</p>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            <div class="bg-gray-50 p-3 rounded-xl text-center">
                                <i class="fas fa-bed text-gray-600 text-xl mb-1"></i>
                                <p class="text-sm text-gray-500">Quartos</p>
                                <p class="font-bold text-gray-800">${imovel.quartos}</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-xl text-center">
                                <i class="fas fa-bath text-gray-600 text-xl mb-1"></i>
                                <p class="text-sm text-gray-500">Banheiros</p>
                                <p class="font-bold text-gray-800">${imovel.banheiros}</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-xl text-center">
                                <i class="fas fa-ruler-combined text-gray-600 text-xl mb-1"></i>
                                <p class="text-sm text-gray-500">Área</p>
                                <p class="font-bold text-gray-800">${imovel.area} m²</p>
                            </div>
                            <div class="bg-gray-50 p-3 rounded-xl text-center">
                                <i class="fas fa-building text-gray-600 text-xl mb-1"></i>
                                <p class="text-sm text-gray-500">Tipo</p>
                                <p class="font-bold text-gray-800">${imovel.tipo === 'casa' ? 'Casa' : imovel.tipo === 'apartamento' ? 'Apartamento' : 'Condomínio'}</p>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-200 pt-4">
                            <h3 class="font-bold text-gray-800 mb-2">📝 Descrição</h3>
                            <p class="text-gray-600 leading-relaxed whitespace-pre-line">${imovel.descricao || 'Sem descrição'}</p>
                        </div>
                    </div>
                `;
                
                $('#detalhesConteudo').html(detalhesHtml);
                
                let msg = `Olá! Tenho interesse no imóvel: ${imovel.titulo} - ${imovel.bairro.nome} - ${valorTexto}`;
                $('#whatsappLink').attr('href', `https://wa.me/5518997042147?text=${encodeURIComponent(msg)}`);
                
                $('#modalDetalhes').addClass('show');
                
                setTimeout(() => {
                    if (galeriaSwiper) galeriaSwiper.destroy(true, true);
                    if (thumbnailSwiper) thumbnailSwiper.destroy(true, true);
                    
                    galeriaSwiper = new Swiper('.galeria-swiper', {
                        loop: true,
                        navigation: {
                            nextEl: '.galeria-swiper .swiper-button-next',
                            prevEl: '.galeria-swiper .swiper-button-prev'
                        }
                    });
                    
                    thumbnailSwiper = new Swiper('.thumbnail-swiper', {
                        loop: true,
                        slidesPerView: 'auto',
                        spaceBetween: 10,
                        centeredSlides: false,
                        slideToClickedSlide: true
                    });
                    
                    galeriaSwiper.controller.control = thumbnailSwiper;
                    thumbnailSwiper.controller.control = galeriaSwiper;
                }, 100);
            }).fail(function(error) {
                console.error('Erro ao carregar detalhes:', error);
                alert('Erro ao carregar detalhes do imóvel');
            });
        }

        // Carregar imóveis
        function carregarImoveis() {
            let tipoFiltro = $('#filterTipo').val();
            let bairroFiltro = $('#filterBairro').val();
            
            $.get('/api/imoveis', {
                categoria: currentTab,
                tipo: tipoFiltro,
                bairro: bairroFiltro
            }, function(imoveis) {
                let container = $('#imoveisContainer');
                
                if (imoveis.length === 0) {
                    container.html('<div class="col-span-full text-center py-16"><i class="fas fa-home text-5xl text-gray-300 mb-4"></i><p class="text-gray-400">Nenhum imóvel encontrado.</p></div>');
                    return;
                }
                
                let html = '';
                for (let imovel of imoveis) {
                    let imagemUrl = imovel.primeira_imagem || 'https://via.placeholder.com/400x300?text=Sem+Imagem';
                    
                    html += `
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover-lift cursor-pointer" onclick="abrirDetalhes(${imovel.id})">
                            <div class="card-imagem">
                                <img src="${imagemUrl}" alt="${imovel.titulo}" onerror="this.src='https://via.placeholder.com/400x300?text=Erro+Imagem'">
                            </div>
                            <div class="p-5">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-bold text-gray-800">${imovel.titulo}</h3>
                                    <span class="text-xs font-bold px-2 py-1 rounded-full ${imovel.status === 'venda' ? 'bg-gray-800 text-white' : 'bg-gray-600 text-white'}">
                                        ${imovel.status === 'venda' ? 'VENDA' : 'ALUGUEL'}
                                    </span>
                                </div>
                                <p class="text-gray-500 text-sm"><i class="fas fa-map-pin mr-1"></i> ${imovel.bairro.nome}</p>
                                <p class="text-2xl font-bold text-gray-800 my-3">R$ ${parseFloat(imovel.valor).toLocaleString()}${imovel.status === 'aluguel' ? '/mês' : ''}</p>
                                <div class="flex justify-between text-gray-500 text-sm border-t pt-3">
                                    <span><i class="fas fa-bed"></i> ${imovel.quartos} quartos</span>
                                    <span><i class="fas fa-bath"></i> ${imovel.banheiros} banhos</span>
                                    <span><i class="fas fa-ruler-combined"></i> ${imovel.area} m²</span>
                                </div>
                            </div>
                        </div>
                    `;
                }
                container.html(html);
            });
        }

        // Eventos dos filtros
        $('#filterTipo, #filterBairro').on('change', carregarImoveis);
        
        $('.tab-btn').on('click', function() {
            $('.tab-btn').removeClass('active bg-gray-800 text-white').addClass('bg-white text-gray-600');
            $(this).addClass('active bg-gray-800 text-white');
            currentTab = $(this).data('tab');
            carregarImoveis();
        });

        // Inicializar
        carregarImoveis();
    </script>
</body>
</html>