<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Varflex</title>
    @vite(['resources/css/app.css'])
    <style>
        /* Ocultar el ojo por defecto para que solo se active con JS */
        .toggle-password { display: none; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-varflex-blue/90 to-varflex-green/90 p-4 font-sans relative overflow-hidden">

      <!-- 🌟 MARCA DE AGUA (Fondo) -->
    <div class="absolute inset-0 z-0 flex items-center justify-center pointer-events-none">
        <img src="{{ asset('marca-agua.png') }}" 
             alt="Marca de agua Varflex" 
             class="w-[100%] h-full object-cover opacity-40 select-none"
             onerror="this.style.display='none';">
    </div>

    <!-- 🌟 CONTENIDO (Tarjeta de Login) -->
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md relative z-10">
        
                <!-- Logo y Marca -->
        <div class="text-center mb-10">
            <!-- Contenedor redondo -->
            <div class="bg-white w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4 overflow-hidden shadow-md border border-gray-100">
                <img src="{{ asset('logo.png') }}" alt="Varflex" class="w-full h-full object-cover" 
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                
                <!-- Ícono de Fábrica (reemplaza a Factory de lucide-react) -->
                <svg class="text-varflex-blue w-10 h-10 hidden mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-800">VARFLEX</h1>
            <p class="text-gray-500 mt-2 text-lg">Sistema de Operaciones</p>
        </div>

        <!-- Mensajes de error de Laravel -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm p-4 rounded-xl mb-6">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Usuario / Email -->
            <div>
                <label for="email" class="block text-gray-700 font-medium mb-2 text-lg">Usuario / Correo</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <!-- Ícono de Usuario -->
                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                           class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-varflex-green focus:border-transparent text-lg"
                           placeholder="Ingrese su correo">
                </div>
            </div>

            <!-- Contraseña -->
            <div>
                <label for="password" class="block text-gray-700 font-medium mb-2 text-lg">Contraseña</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <!-- Ícono de Candado -->
                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <input type="password" name="password" id="password" required
                           class="block w-full pl-10 pr-12 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-varflex-green focus:border-transparent text-lg"
                           placeholder="••••••••">
                    
                    <!-- Botón Ver/Ocultar Contraseña -->
                    <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center focus:outline-none">
                        <!-- Ojo cerrado (por defecto) -->
                        <svg id="eyeIcon" class="h-6 w-6 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Recordarme (Opcional, lo agregué para que sea profesional) -->
            <div class="flex items-center justify-between mt-4">
                <label class="flex items-center text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-varflex-blue shadow-sm focus:border-varflex-blue focus:ring-varflex-blue">
                    <span class="ml-2">Recordarme</span>
                </label>
            </div>

            <!-- Botón de Ingreso -->
            <button type="submit"
                    class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-xl font-bold text-white bg-varflex-blue hover:bg-varflex-blue-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-varflex-blue transition-colors mt-8">
                INICIAR SESIÓN
            </button>
        </form>

        <div class="mt-8 text-center text-gray-500">
            <p>Varflex Empaques Flexibles &copy; {{ date('Y') }}</p>
        </div>
    </div>

    <!-- Script para el botón de Ver/Ocultar Contraseña -->
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Cambia el ícono (simula el Ojo abierto/cerrado de lucide-react)
            this.classList.toggle('text-varflex-blue');
        });
    </script>
</body>
</html>