<?php

namespace App\Http\Controllers;

use App\Models\OrdenProduccion;
use App\Models\EntradaMateriaPrima;
use App\Models\Operador;
use App\Models\Maquina;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Producción del Mes (suma de cantidad_producida_kg del mes actual)
        $produccionMes = OrdenProduccion::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('cantidad_producida_kg');

        // 2. Kg en Stock (suma de todas las entradas de materia prima)
        $kgEnStock = EntradaMateriaPrima::sum('cantidad_kg');

        // 3. Eficiencia (producido / programado del mes actual * 100)
        $totalProgramado = OrdenProduccion::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('cantidad_programada_kg');
        $eficiencia = $totalProgramado > 0 ? round(($produccionMes / $totalProgramado) * 100, 1) : 0;

        // 4. Órdenes en proceso / pendientes (últimas 5)
        $ordenesRecientes = OrdenProduccion::with(['cliente', 'tipoProducto'])
            ->whereIn('estado', ['pendiente', 'en_proceso', 'pausada'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        // 5. Operadores activos
        $operadoresActivos = Operador::where('activo', true)->count();

        // 6. Máquinas operativas
        $maquinasOperativas = Maquina::where('estado', 'operativa')->count();

        // 7. Producción de la semana (últimos 6 días para simular las barras)
        $produccionSemana = [];
        for ($i = 5; $i >= 0; $i--) {
            $fecha = now()->subDays($i);
            $totalDia = OrdenProduccion::whereDate('created_at', $fecha)->sum('cantidad_producida_kg');
            $produccionSemana[] = [
                'dia' => $fecha->translatedFormat('D'),
                'kg' => $totalDia,
            ];
        }

        return view('dashboard', compact(
            'produccionMes',
            'kgEnStock',
            'eficiencia',
            'ordenesRecientes',
            'operadoresActivos',
            'maquinasOperativas',
            'produccionSemana'
        ));
    }
}