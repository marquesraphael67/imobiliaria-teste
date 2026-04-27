<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Raphael Imóveis</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: #0a0a0a;
            min-height: 100vh;
        }
        
        .login-card {
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        input {
            transition: all 0.3s ease;
            background: #1a1a1a;
            border: 1px solid #333;
            color: white;
        }
        
        input:focus {
            transform: scale(1.02);
            border-color: white;
            outline: none;
            background: #222;
        }
        
        input::placeholder {
            color: #666;
        }
        
        .btn-login {
            background: white;
            color: black;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 255, 255, 0.1);
            background: #e0e0e0;
        }
        
        .checkbox-custom {
            accent-color: black;
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo e título -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fas fa-building text-3xl text-black"></i>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2">RAPHAEL</h1>
            <p class="text-gray-400 text-sm">Imóveis - Sua casa está aqui</p>
        </div>
        
        <!-- Card de Login -->
        <div class="login-card bg-[#0d0d0d] rounded-2xl shadow-2xl p-8 border border-gray-800">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-white">Bem-vindo</h2>
                <p class="text-gray-500 text-sm mt-1">Acesse sua conta administrativa</p>
            </div>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-gray-300 text-sm font-bold mb-2">
                        <i class="fas fa-envelope mr-2"></i> E-mail
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 rounded-xl"
                           placeholder="">
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Senha -->
                <div class="mb-6">
                    <label class="block text-gray-300 text-sm font-bold mb-2">
                        <i class="fas fa-lock mr-2"></i> Senha
                    </label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 rounded-xl"
                           placeholder="••••••••">
                    @error('password')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Lembrar-me (sem esqueceu senha) -->
                <div class="flex items-center justify-between mb-8">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="checkbox-custom rounded w-4 h-4">
                        <span class="ml-2 text-sm text-gray-400">Lembrar-me</span>
                    </label>
                </div>
                
                <!-- Botão Login -->
                <button type="submit" class="btn-login w-full py-3 rounded-xl transition-all">
                    <i class="fas fa-sign-in-alt mr-2"></i> Entrar
                </button>
            </form>
            
            <!-- Divisor -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-800"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-[#0d0d0d] text-gray-500">Área restrita</span>
                </div>
            </div>
            
            <!-- Acesso restrito -->
            <div class="text-center">
                <p class="text-xs text-gray-600">
                    <i class="fas fa-shield-alt mr-1"></i> 
                    Acesso exclusivo para administradores
                </p>
            </div>
        </div>
        
        <!-- Rodapé -->
        <div class="text-center mt-6">
            <p class="text-gray-600 text-xs">
                &copy; 2025 Raphael Imóveis - Todos os direitos reservados
            </p>
        </div>
    </div>
</body>
</html>