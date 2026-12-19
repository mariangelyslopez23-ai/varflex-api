<!-- Sidebar -->
<aside id="sidebar" class="hidden w-64 bg-varflex-blue text-white flex-col shadow-2xl overflow-hidden transition-all duration-300 ease-in-out fixed inset-y-0 left-0 z-50">
    <!-- Detalle Gráfico de Fondo -->
    <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M30 0l30 60H0z\' fill=\'%23ffffff\' fill-opacity=\'0.4\' fill-rule=\'evenodd\'/%3E%3C/svg%3E');"></div>

    <!-- Logo de Varflex -->
    <div class="h-20 flex items-center justify-center border-b border-white/10 z-10 whitespace-nowrap overflow-hidden">
        <h1 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
            <span class="sidebar-text">varflex</span>
            <span class="w-6 h-1 bg-varflex-green rounded-full mt-3 sidebar-text"></span>
        </h1>
    </div>
    
    <nav class="flex-1 px-2 py-6 space-y-2 overflow-y-auto overflow-x-hidden z-10">
        <p class="px-3 text-xs font-semibold text-blue-200 uppercase tracking-wider mb-2 whitespace-nowrap sidebar-text">Menú Principal</p>
        
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 whitespace-nowrap {{ request()->routeIs('dashboard') ? 'bg-white/10 font-medium border-l-4 border-varflex-green' : 'hover:bg-white/5 text-blue-100 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="sidebar-text">Inicio</span>
        </a>

        <a href="{{ route('ordenes.menu') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 whitespace-nowrap {{ request()->routeIs('ordenes.*') ? 'bg-white/10 font-medium border-l-4 border-varflex-green' : 'hover:bg-white/5 text-blue-100 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            <span class="sidebar-text">Producción (OPE)</span>
        </a>

        <a href="{{ route('almacen.menu') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 whitespace-nowrap {{ request()->routeIs('almacen.*') ? 'bg-white/10 font-medium border-l-4 border-varflex-green' : 'hover:bg-white/5 text-blue-100 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
            <span class="sidebar-text">Almacén</span>
        </a>

        <a href="{{ route('catalogo.menu') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 whitespace-nowrap {{ request()->routeIs('catalogo.*') || request()->routeIs('tipos_productos.*') ? 'bg-white/10 font-medium border-l-4 border-varflex-green' : 'hover:bg-white/5 text-blue-100 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            <span class="sidebar-text">Catálogo</span>
        </a>

        <a href="{{ route('terceros.menu') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 whitespace-nowrap {{ request()->routeIs('terceros.*') || request()->routeIs('clientes.*') || request()->routeIs('operadores.*') || request()->routeIs('maquinas.*') ? 'bg-white/10 font-medium border-l-4 border-varflex-green' : 'hover:bg-white/5 text-blue-100 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            <span class="sidebar-text">Terceros</span>
        </a>

        @role('Administrador')
        <a href="{{ route('admin.menu') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 whitespace-nowrap {{ request()->routeIs('admin.*') || request()->routeIs('users.*') ? 'bg-white/10 font-medium border-l-4 border-varflex-green' : 'hover:bg-white/5 text-blue-100 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            <span class="sidebar-text">Administrador</span>
        </a>
        @endrole
    </nav>

    <!-- Perfil de Usuario -->
    <div class="p-4 border-t border-white/10 z-10 bg-black/10 whitespace-nowrap overflow-hidden">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-full bg-varflex-green flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="overflow-hidden sidebar-text">
                <div class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</div>
                <div class="text-xs text-blue-200 truncate">{{ auth()->user()->getRoleNames()->first() ?? 'Sin rol' }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex justify-center items-center gap-2 bg-white/10 hover:bg-white/20 text-white py-2 rounded-lg text-sm font-medium transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span class="sidebar-text">Cerrar Sesión</span>
            </button>
        </form>
    </div>
</aside>