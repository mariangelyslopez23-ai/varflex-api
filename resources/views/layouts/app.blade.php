<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Varflex') - Sistema</title>
    
    <!-- Fuente Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased flex h-screen overflow-hidden text-gray-800">

    @include('layouts.sidebar')

    <!-- Contenido Principal -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative min-w-0">

        <!-- 🌟 MARCA DE AGUA GLOBAL 🌟 -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <img src="{{ asset('marca-agua.png') }}"
                 alt="Marca de agua Varflex"
                 class="w-full h-full object-cover opacity-20 md:opacity-50"
                 onerror="this.style.display='none';">
        </div>

        @include('layouts.header')

        <!-- Área de Trabajo -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-3 sm:p-4 md:p-8 z-10 bg-transparent">
            @yield('content')
        </main>
    </div>

    <!-- Overlay móvil para el sidebar -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-30 hidden md:hidden" onclick="toggleSidebar()"></div>

    <!-- Script para el sidebar responsive -->
    <script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (!sidebar) return;

        // Si está oculto → lo mostramos como panel deslizable
        if (sidebar.classList.contains('hidden')) {
            sidebar.classList.remove('hidden');
            sidebar.classList.add('flex');
        } else {
            sidebar.classList.add('hidden');
            sidebar.classList.remove('flex');
        }
    }

    // En escritorio, mostrar el sidebar siempre al cargar
    document.addEventListener('DOMContentLoaded', () => {
        if (window.innerWidth >= 768) {
            const sidebar = document.getElementById('sidebar');
            if (sidebar) {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('flex', 'md:relative', 'md:inset-auto', 'md:z-auto');
            }
        }
    });
</script>

</body>
</html>