<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Raphael Imóveis</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        .sidebar { background: linear-gradient(180deg, #1a1a1a 0%, #0d0d0d 100%); }
        .nav-item { transition: all 0.3s ease; }
        .nav-item:hover { background: rgba(255, 255, 255, 0.1); transform: translateX(5px); }
        .card { transition: all 0.3s ease; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1); }
        input:focus, select:focus, textarea:focus { border-color: #1a1a1a; outline: none; box-shadow: 0 0 0 2px rgba(26, 26, 26, 0.1); }
        input[type="file"] { padding: 10px; background: #f9fafb; }
        input[type="file"]:hover { background: #f3f4f6; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 text-white p-6 flex flex-col shadow-xl">
            <div class="flex items-center gap-3 mb-10 pb-4 border-b border-white/20">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-building text-xl"></i>
                </div>
                <div>
                    <span class="font-bold text-lg">RAPHAEL</span>
                    <span class="text-xs block text-white/60">Admin Panel</span>
                </div>
            </div>
            
            <nav class="flex-1 space-y-2">
                <a href="#" onclick="showSection('dashboard')" class="nav-item flex items-center gap-3 p-3 rounded-xl">
                    <i class="fas fa-chart-line w-5"></i> Dashboard
                </a>
                <a href="#" onclick="showSection('imoveis')" class="nav-item flex items-center gap-3 p-3 rounded-xl">
                    <i class="fas fa-home w-5"></i> Imóveis
                </a>
                <a href="#" onclick="showSection('novo')" class="nav-item flex items-center gap-3 p-3 rounded-xl">
                    <i class="fas fa-plus-circle w-5"></i> Novo Imóvel
                </a>
                <a href="#" onclick="showSection('bairros')" class="nav-item flex items-center gap-3 p-3 rounded-xl">
                    <i class="fas fa-map-marker-alt w-5"></i> Bairros
                </a>
            </nav>
            
            <!-- Botão Sair corrigido com formulário POST -->
            <form method="POST" action="/logout" class="mt-4">
                @csrf
                <button type="submit" class="nav-item w-full flex items-center gap-3 p-3 rounded-xl text-red-400 hover:bg-red-500/20 transition-all">
                    <i class="fas fa-sign-out-alt w-5"></i> Sair
                </button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-y-auto">
            <div class="bg-white shadow-sm px-8 py-4 flex justify-between items-center sticky top-0 z-10">
                <h1 id="pageTitle" class="text-2xl font-bold text-gray-800">Dashboard</h1>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-gray-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold">Administrador</p>
                        <p class="text-xs text-gray-500">admin@raphael.com</p>
                    </div>
                </div>
            </div>
            
            <div class="p-8">
                <!-- Dashboard -->
                <div id="dashboardSection">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="card bg-white p-6 rounded-2xl shadow-lg border">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-home text-blue-600 text-xl"></i>
                                </div>
                                <span class="text-3xl font-bold">{{ $totalImoveis }}</span>
                            </div>
                            <h3 class="text-gray-600">Total de Imóveis</h3>
                        </div>
                        
                        <div class="card bg-white p-6 rounded-2xl shadow-lg border">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                </div>
                                <span class="text-3xl font-bold">{{ $imoveisAtivos }}</span>
                            </div>
                            <h3 class="text-gray-600">Imóveis Ativos</h3>
                        </div>
                        
                        <div class="card bg-white p-6 rounded-2xl shadow-lg border">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-dollar-sign text-yellow-600 text-xl"></i>
                                </div>
                                <span class="text-3xl font-bold">R$ {{ number_format($valorTotalVenda, 0, ',', '.') }}</span>
                            </div>
                            <h3 class="text-gray-600">Valor em Venda</h3>
                        </div>
                    </div>
                </div>

                <!-- Lista Imóveis -->
                <div id="imoveisSection" style="display:none;">
                    <div class="bg-white rounded-2xl shadow-lg border">
                        <div class="p-6 border-b">
                            <h2 class="text-xl font-bold"><i class="fas fa-list-ul mr-2"></i> Gerenciar Imóveis</h2>
                        </div>
                        <div id="imoveisList" class="divide-y"></div>
                    </div>
                </div>

                <!-- Novo Imóvel com Upload de Imagens -->
                <div id="novoSection" style="display:none;">
                    <div class="bg-white rounded-2xl shadow-lg border p-6">
                        <h2 class="text-xl font-bold mb-6"><i class="fas fa-plus-circle mr-2"></i> Cadastrar Imóvel</h2>
                        
                        <form id="formImovel" enctype="multipart/form-data">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Título</label>
                                    <input type="text" id="titulo" name="titulo" required class="w-full border rounded-xl p-3">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Valor (R$)</label>
                                    <input type="number" id="valor" name="valor" required class="w-full border rounded-xl p-3">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Bairro</label>
                                    <select id="bairro_id" name="bairro_id" required class="w-full border rounded-xl p-3">
                                        <option value="">Selecione</option>
                                        @foreach($bairros as $bairro)
                                            <option value="{{ $bairro->id }}">{{ $bairro->nome }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipo</label>
                                    <select id="tipo" name="tipo" class="w-full border rounded-xl p-3">
                                        <option value="casa">Casa</option>
                                        <option value="apartamento">Apartamento</option>
                                        <option value="condominio">Condomínio</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                                    <select id="status" name="status" class="w-full border rounded-xl p-3">
                                        <option value="venda">Venda</option>
                                        <option value="aluguel">Aluguel</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Quartos</label>
                                    <input type="number" id="quartos" name="quartos" value="1" class="w-full border rounded-xl p-3">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Banheiros</label>
                                    <input type="number" id="banheiros" name="banheiros" value="1" class="w-full border rounded-xl p-3">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Área (m²)</label>
                                    <input type="number" id="area" name="area" value="50" class="w-full border rounded-xl p-3">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Descrição</label>
                                <textarea id="descricao" name="descricao" rows="4" class="w-full border rounded-xl p-3"></textarea>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Imagens do Imóvel</label>
                                <input type="file" id="imagens" name="imagens[]" multiple accept="image/*" class="w-full border rounded-xl p-3">
                                <p class="text-xs text-gray-500 mt-1">Você pode selecionar várias imagens (JPG, PNG, GIF)</p>
                            </div>
                            
                            <button type="submit" class="bg-black text-white px-6 py-3 rounded-xl font-bold w-full md:w-auto">
                                <i class="fas fa-save mr-2"></i> Salvar Imóvel
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Bairros -->
                <div id="bairrosSection" style="display:none;">
                    <div class="bg-white rounded-2xl shadow-lg border p-6">
                        <h2 class="text-xl font-bold mb-6"><i class="fas fa-map-marker-alt mr-2"></i> Gerenciar Bairros</h2>
                        <div id="bairrosList" class="space-y-3 mb-6"></div>
                        <form id="formBairro" class="flex gap-3">
                            <input type="text" id="novoBairro" placeholder="Novo bairro" class="flex-1 border rounded-xl p-3">
                            <button type="submit" class="bg-black text-white px-6 py-3 rounded-xl font-bold">Adicionar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });

        function showSection(section) {
            $('#dashboardSection, #imoveisSection, #novoSection, #bairrosSection').hide();
            $('#' + section + 'Section').show();
            
            var titles = {
                dashboard: 'Dashboard',
                imoveis: 'Imóveis',
                novo: 'Novo Imóvel',
                bairros: 'Bairros'
            };
            $('#pageTitle').text(titles[section]);
            
            if (section === 'imoveis') carregarImoveis();
            if (section === 'bairros') carregarBairros();
        }

        function carregarImoveis() {
            $.get('/admin/imoveis', function(imoveis) {
                var html = '';
                if (imoveis.length === 0) {
                    html = '<div class="p-8 text-center text-gray-500">Nenhum imóvel cadastrado</div>';
                } else {
                    imoveis.forEach(function(imovel) {
                        html += '<div class="p-4 flex justify-between items-center hover:bg-gray-50">';
                        html += '<div><h3 class="font-bold">' + imovel.titulo + '</h3>';
                        html += '<p class="text-sm text-gray-500">' + imovel.bairro.nome + ' | R$ ' + parseFloat(imovel.valor).toLocaleString() + '</p>';
                        html += '<p class="text-xs text-gray-400">' + (imovel.descricao ? imovel.descricao.substring(0, 80) : '') + '...</p></div>';
                        html += '<div class="flex gap-2">';
                        html += '<button onclick="toggleStatus(' + imovel.id + ')" class="bg-gray-100 p-2 rounded-lg"><i class="fas ' + (imovel.ativo ? 'fa-eye text-green-600' : 'fa-eye-slash text-red-600') + '"></i></button>';
                        html += '<button onclick="deletarImovel(' + imovel.id + ')" class="bg-red-100 p-2 rounded-lg"><i class="fas fa-trash text-red-600"></i></button>';
                        html += '</div></div>';
                    });
                }
                $('#imoveisList').html(html);
            });
        }

        function carregarBairros() {
            $.get('/admin/bairros', function(bairros) {
                var html = '';
                bairros.forEach(function(bairro) {
                    html += '<div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">';
                    html += '<span>' + bairro.nome + '</span>';
                    html += '<button onclick="deletarBairro(' + bairro.id + ')" class="text-red-500"><i class="fas fa-trash"></i></button>';
                    html += '</div>';
                });
                $('#bairrosList').html(html);
            });
        }

        // Formulário de Imóvel com Upload de Imagens
        $('#formImovel').on('submit', function(e) {
            e.preventDefault();
            
            var formData = new FormData(this);
            
            $.ajax({
                url: '/admin/imovel',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    alert(response.message);
                    if (response.success) {
                        $('#formImovel')[0].reset();
                        carregarImoveis();
                        showSection('imoveis');
                    }
                },
                error: function(xhr) {
                    alert('Erro: ' + (xhr.responseJSON?.message || 'Erro ao cadastrar'));
                }
            });
        });

        $('#formBairro').on('submit', function(e) {
            e.preventDefault();
            $.post('/admin/bairro', {nome: $('#novoBairro').val()}, function(response) {
                alert(response.message);
                if (response.success) {
                    $('#novoBairro').val('');
                    carregarBairros();
                }
            });
        });

        function toggleStatus(id) {
            $.post('/admin/imovel/' + id + '/toggle', function(response) {
                if (response.success) carregarImoveis();
            });
        }

        function deletarImovel(id) {
            if (confirm('Tem certeza que deseja excluir este imóvel?')) {
                $.ajax({
                    url: '/admin/imovel/' + id,
                    type: 'DELETE',
                    success: function(response) {
                        alert(response.message);
                        if (response.success) carregarImoveis();
                    }
                });
            }
        }

        function deletarBairro(id) {
            if (confirm('Tem certeza que deseja excluir este bairro?')) {
                $.ajax({
                    url: '/admin/bairro/' + id,
                    type: 'DELETE',
                    success: function(response) {
                        alert(response.message);
                        if (response.success) carregarBairros();
                    }
                });
            }
        }

        showSection('dashboard');
    </script>
</body>
</html>