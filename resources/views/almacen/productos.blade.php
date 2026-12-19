@extends('layouts.app')

@section('title', 'Producto Terminado')
@section('header', 'Producto Terminado')

@section('content')
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-md p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Inventario de Producto Terminado</h2>
        <p class="text-gray-500 mb-6">Próximamente: Listado de bobinas y bolsas terminadas para despacho.</p>
        <a href="{{ route('almacen.menu') }}" class="text-varflex-blue hover:underline font-bold">← Volver al Menú de Almacén</a>
    </div>
@endsection