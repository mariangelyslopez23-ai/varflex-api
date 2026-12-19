<?php

namespace App\Http\Controllers;

use App\Models\OrdenProduccion;
use Illuminate\Http\Request;

class BobinaController extends Controller
{
    public function index()
    {
        // Traemos todas las órdenes con sus relaciones
        $ordenes = OrdenProduccion::with(['maquina', 'cliente', 'tipoProducto'])
            ->whereIn('estado', ['en_proceso', 'completada'])
            ->orderBy('id', 'desc')
            ->paginate(10);

        // Estadísticas generales
        $totalKgProducidos = OrdenProduccion::sum('cantidad_producida_kg');
        $totalOrdenes = OrdenProduccion::count();
        $promedioKgPorOrden = $totalOrdenes > 0 ? $totalKgProducidos / $totalOrdenes : 0;

        return view('bobinas.index', compact('ordenes', 'totalKgProducidos', 'totalOrdenes', 'promedioKgPorOrden'));
    }
}