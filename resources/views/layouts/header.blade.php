<!-- Header Transparente -->
<header class="h-16 md:h-20 bg-transparent flex items-center justify-between px-3 md:px-8 z-10 gap-2">
    <div class="flex items-center gap-2 md:gap-4 min-w-0">
        <!-- Botón de hamburguesa -->
        <button onclick="toggleSidebar()" class="text-white bg-white/10 hover:bg-white/20 p-2 rounded-lg transition shadow-md flex-shrink-0">
            <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
        <div class="min-w-0">
            <h2 class="text-lg sm:text-xl md:text-3xl font-extrabold text-white tracking-tight truncate drop-shadow-md">
                @yield('header')
            </h2>
            <div class="w-10 md:w-12 h-1 bg-varflex-green rounded-full mt-1"></div>
        </div>
    </div>
    <div class="flex items-center gap-2 md:gap-6 flex-shrink-0">
        <div class="text-[10px] md:text-sm text-white font-medium bg-black/30 px-2 py-1 md:px-3 md:py-1.5 rounded-lg backdrop-blur-sm">
            {{ now()->translatedFormat('d M, Y') }}
        </div>
    </div>
</header>