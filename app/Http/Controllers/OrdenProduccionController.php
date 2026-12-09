<?php

namespace App\Http\Controllers;

use App\Models\OrdenProduccion;
use App\Models\Maquina;
use App\Models\Operador;
use App\Models\Cliente;
use Illuminate\Http\Request;

class OrdenProduccionController extends Controller
{
    public function index()
    {
        $ordenes = OrdenProduccion::with(['maquina', 'operadores', 'cliente'])->orderBy('id', 'desc')->paginate(10);
        return view('ordenes.index', compact('ordenes'));
    }

        public function create()
    {
        $maquinas = Maquina::where('estado', 'operativa')->get();
        $operadores = Operador::where('activo', true)->with('turno')->get();
        $clientes = Cliente::where('activo', true)->get();
        
        // 🔥 CALCULAMOS EL PRÓXIMO FOLIO Y SOLICITUD 🔥
        $mesAnio = date('my');
        
        // Calcular siguiente folio (OP_E_2611_0001)
        $ultimaOrden = OrdenProduccion::where('folio', 'LIKE', "OP_E_{$mesAnio}_%")->orderBy('id', 'desc')->first();
        $consecutivoOrden = $ultimaOrden ? intval(substr($ultimaOrden->folio, -4)) + 1 : 1;
        $proximoFolio = "OP_E_{$mesAnio}_" . str_pad($consecutivoOrden, 4, '0', STR_PAD_LEFT);

        // Calcular siguiente solicitud (SOL_0001)
        $ultimaSolicitud = OrdenProduccion::orderBy('id', 'desc')->first();
        $consecutivoSol = 1;
        if ($ultimaSolicitud && str_starts_with($ultimaSolicitud->solicitud_pedido, 'SOL_')) {
            $consecutivoSol = intval(substr($ultimaSolicitud->solicitud_pedido, 4)) + 1;
        }
        $proximaSolicitud = "SOL_" . str_pad($consecutivoSol, 4, '0', STR_PAD_LEFT);

        return view('ordenes.create', compact('maquinas', 'operadores', 'clientes', 'proximoFolio', 'proximaSolicitud'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'maquina_id' => 'required|exists:maquinas,id',
            'cliente_id' => 'required|exists:clientes,id',
            'producto' => 'required|string|max:150',
            'cantidad_programada_kg' => 'required|numeric|min:1',
            'operadores' => 'required|array|min:1|max:2',
            'operadores.*' => 'exists:operadores,id',
        ]);

        // 🔥 GENERACIÓN DE FOLIO Y SOLICITUD AUTOMÁTICA 🔥
        
        // 1. Generar Folio de la Orden (OP_E_2611_0001)
        $mesAnio = date('my'); // Ejemplo: 2611
        $ultimaOrden = OrdenProduccion::where('folio', 'LIKE', "OP_E_{$mesAnio}_%")->orderBy('id', 'desc')->first();
        $consecutivoOrden = $ultimaOrden ? intval(substr($ultimaOrden->folio, -4)) + 1 : 1;
        $folioGenerado = "OP_E_{$mesAnio}_" . str_pad($consecutivoOrden, 4, '0', STR_PAD_LEFT);

        // 2. Generar No. Solicitud ascendente (SOL_0001)
        $ultimaSolicitud = OrdenProduccion::orderBy('id', 'desc')->first();
        $consecutivoSol = 1;
        if ($ultimaSolicitud && str_starts_with($ultimaSolicitud->solicitud_pedido, 'SOL_')) {
            $consecutivoSol = intval(substr($ultimaSolicitud->solicitud_pedido, 4)) + 1;
        }
        $solicitudGenerada = "SOL_" . str_pad($consecutivoSol, 4, '0', STR_PAD_LEFT);

        // Guardar la orden
        $orden = OrdenProduccion::create(array_merge($request->all(), [
            'folio' => $folioGenerado,
            'solicitud_pedido' => $solicitudGenerada,
            'estado' => 'pendiente',
            'avance' => '0%',
            'estatus_hoja' => 'ABIERTA',
            'cantidad_producida_kg' => 0
        ]));

        // Asignar operadores
        $orden->operadores()->attach($request->operadores);

        return redirect()->route('ordenes.index')->with('success', "Orden {$folioGenerado} (Solicitud: {$solicitudGenerada}) generada exitosamente.");
    }

    public function edit(OrdenProduccion $ordene)
    {
        $maquinas = Maquina::where('estado', 'operativa')->orWhere('id', $ordene->maquina_id)->get();
        $operadores = Operador::where('activo', true)->with('turno')->get();
        $clientes = Cliente::where('activo', true)->get();
        
        // IDs de operadores actualmente asignados
        $operadoresAsignados = $ordene->operadores->pluck('id')->toArray();

        return view('ordenes.edit', compact('ordene', 'maquinas', 'operadores', 'clientes', 'operadoresAsignados'));
    }

    public function update(Request $request, OrdenProduccion $ordene)
    {
        $request->validate([
            'producto' => 'required|string|max:150',
            'cliente_id' => 'required|exists:clientes,id',
            'maquina_id' => 'required|exists:maquinas,id',
            'cantidad_programada_kg' => 'required|numeric|min:1',
            'cantidad_producida_kg' => 'required|numeric|min:0',
            'estado' => 'required|in:pendiente,en_proceso,pausada,completada',
            'operadores' => 'required|array|min:1|max:2',
            'operadores.*' => 'exists:operadores,id'
        ]);

        // Actualizamos todos los campos (excepto el folio y solicitud que no deberían cambiar)
        $ordene->update($request->except(['folio', 'solicitud_pedido']));

        // Sincronizar operadores
        $ordene->operadores()->sync($request->operadores);

        return redirect()->route('ordenes.index')->with('success', 'Orden actualizada correctamente.');
    }

    public function destroy(OrdenProduccion $ordene)
    {
        $ordene->delete();
        return back()->with('success', 'Orden eliminada.');
    }
}