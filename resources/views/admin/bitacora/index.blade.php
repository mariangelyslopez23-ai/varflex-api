@extends('layouts.app')

@section('title', 'Bitácora del Sistema')
@section('header', 'Bitácora del Sistema')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">
        
        <!-- Filtros -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <form action="{{ route('admin.bitacora.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Evento</label>
                    <select name="event" class="w-full border border-gray-300 rounded-xl px-4 py-2">
                        <option value="">Todos</option>
                        @foreach($eventos as $ev)
                            <option value="{{ $ev }}" {{ request('event') == $ev ? 'selected' : '' }}>
                                {{ ucfirst($ev) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Usuario</label>
                    <select name="user_id" class="w-full border border-gray-300 rounded-xl px-4 py-2">
                        <option value="">Todos</option>
                        @foreach($usuarios as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Modelo</label>
                    <input type="text" name="modelo" value="{{ request('modelo') }}" placeholder="Ej: User, OrdenProduccion" class="w-full border border-gray-300 rounded-xl px-4 py-2">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="bg-varflex-blue hover:bg-varflex-blue-dark text-white px-4 py-2 rounded-xl font-bold">Filtrar</button>
                    <a href="{{ route('admin.bitacora.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-xl font-bold">Limpiar</a>
                </div>
            </form>
        </div>

        <!-- Tabla de Bitácora -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 text-sm">
                            <th class="py-4 px-6 font-semibold">Fecha / Hora</th>
                            <th class="py-4 px-6 font-semibold">Usuario</th>
                            <th class="py-4 px-6 font-semibold">Evento</th>
                            <th class="py-4 px-6 font-semibold">Modelo</th>
                            <th class="py-4 px-6 font-semibold">Cambios</th>
                            <th class="py-4 px-6 font-semibold">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($registros as $audit)
                            <tr class="hover:bg-gray-50">
                                <td class="py-4 px-6 text-sm text-gray-600">
                                    {{ $audit->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="py-4 px-6 text-sm">
                                    <span class="font-bold text-gray-800">
                                        {{ $audit->user->name ?? 'Sistema' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    @if($audit->event === 'created')
                                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Creado</span>
                                    @elseif($audit->event === 'updated')
                                        <span class="bg-blue-100 text-varflex-blue text-xs font-bold px-2.5 py-1 rounded-full">Editado</span>
                                    @elseif($audit->event === 'deleted')
                                        <span class="bg-red-100 text-red-600 text-xs font-bold px-2.5 py-1 rounded-full">Eliminado</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2.5 py-1 rounded-full">{{ $audit->event }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-600">
                                    {{ class_basename($audit->auditable_type) }} #{{ $audit->auditable_id }}
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-500">
                                    @php
                                        $modificados = $audit->getModified();
                                    @endphp
                                    @if(!empty($modificados))
                                        @foreach($modificados as $campo => $valores)
                                            <div class="mb-1">
                                                <span class="font-bold">{{ $campo }}:</span>
                                                @if(isset($valores['old']))
                                                    <span class="text-red-500 line-through">{{ is_array($valores['old']) ? json_encode($valores['old']) : $valores['old'] }}</span>
                                                @endif
                                                @if(isset($valores['new']))
                                                    <span class="text-green-600">{{ is_array($valores['new']) ? json_encode($valores['new']) : $valores['new'] }}</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-400 font-mono">
                                    {{ $audit->ip_address ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">
                                    No hay registros en la bitácora.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $registros->links() }}
        </div>
    </div>
@endsection