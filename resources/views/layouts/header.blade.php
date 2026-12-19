<!-- Header Transparente sobre la imagen -->
<header class="h-20 bg-transparent flex items-center justify-between px-4 md:px-8 z-10">
    <div class="flex items-center gap-4">
        <!-- Botón de hamburguesa (siempre visible) -->
<button onclick="toggleSidebar()" class="text-white bg-white/10 hover:bg-white/20 p-2 rounded-lg transition shadow-md">
    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
    </svg>
</button>
        <div>
            <h2 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight drop-shadow-md">
                @yield('header')
            </h2>
            <div class="w-12 h-1 bg-varflex-green rounded-full mt-1"></div>
        </div>
    </div>
    
    <div class="flex items-center gap-6">
        <div class="text-sm text-white font-medium bg-black/30 px-3 py-1.5 rounded-lg backdrop-blur-sm">
            {{ now()->translatedFormat('d M, Y') }}
        </div>
    </div>
</header>