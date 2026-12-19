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
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- 🌟 MARCA DE AGUA GLOBAL 🌟 -->
        <div class="absolute inset-0 z-0 pointer-events-none">
            <img src="{{ asset('marca-agua.png') }}" 
                 alt="Marca de agua Varflex" 
                 class="w-full h-full object-cover opacity-50"
                 onerror="this.style.display='none';">
        </div>

        @include('layouts.header')

        <!-- Área de Trabajo -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-8 z-10 bg-transparent">
            @yield('content')
        </main>
    </div>

  <script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (!sidebar) return;

        const collapsed = sidebar.classList.toggle('w-20');
        sidebar.classList.toggle('w-64', !collapsed);

        // Ocultar/mostrar textos directamente
        document.querySelectorAll('.sidebar-text').forEach(el => {
            el.style.display = collapsed ? 'none' : '';
        });
    }
</script>

</body>
</html>