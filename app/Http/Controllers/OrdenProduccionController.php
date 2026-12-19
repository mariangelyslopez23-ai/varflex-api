<?php

namespace App\Http\Controllers;

use App\Models\OrdenProduccion;
use App\Models\Maquina;
use App\Models\Operador;
use App\Models\Cliente;
use App\Models\TipoProducto;
use Illuminate\Http\Request;

class OrdenProduccionController extends Controller
{
    public function index()
    {
        $ordenes = OrdenProduccion::with(['maquina', 'cliente', 'tipoProducto'])->orderBy('id', 'desc')->paginate(10);
        return view('ordenes.index', compact('ordenes'));
    }

    public function create()
    {
        $maquinas = Maquina::where('estado', 'operativa')->get();
        $clientes = Cliente::where('activo', true)->get();
        $tipos_productos = TipoProducto::where('activo', true)->get();
        
        // 🔥 CALCULAMOS EL PRÓXIMO FOLIO Y SOLICITUD 🔥
        $mesAnio = date('my');
        
        $ultimaOrden = OrdenProduccion::where('folio', 'LIKE', "OP_E_{$mesAnio}_%")->orderBy('id', 'desc')->first();
        $consecutivoOrden = $ultimaOrden ? intval(substr($ultimaOrden->folio, -4)) + 1 : 1;
        $proximoFolio = "OP_E_{$mesAnio}_" . str_pad($consecutivoOrden, 4, '0', STR_PAD_LEFT);

        $ultimaSolicitud = OrdenProduccion::orderBy('id', 'desc')->first();
        $consecutivoSol = 1;
        if ($ultimaSolicitud && str_starts_with($ultimaSolicitud->solicitud_pedido, 'SOL_')) {
            $consecutivoSol = intval(substr($ultimaSolicitud->solicitud_pedido, 4)) + 1;
        }
        $proximaSolicitud = "SOL_" . str_pad($consecutivoSol, 4, '0', STR_PAD_LEFT);

        return view('ordenes.create', compact('maquinas', 'clientes', 'tipos_productos', 'proximoFolio', 'proximaSolicitud'));
    }

    public function store(Request $request)
    {
        // Validamos los campos críticos
        $request->validate([
            'maquina_id' => 'required|exists:maquinas,id',
            'cliente_id' => 'required|exists:clientes,id',
            'tipo_producto_id' => 'required|exists:tipo_productos,id',
            'cantidad_programada_kg' => 'required|numeric|min:1',
        ]);

        // Guardamos la orden (los campos de folio y solicitud ya vienen ocultos del formulario)
        $orden = OrdenProduccion::create(array_merge($request->all(), [
            'estado' => 'pendiente',
            'cantidad_producida_kg' => 0
        ]));

        return redirect()->route('ordenes.index')->with('success', "Orden {$orden->folio} generada exitosamente.");
    }

    public function edit(OrdenProduccion $ordene)
    {
        $maquinas = Maquina::where('estado', 'operativa')->orWhere('id', $ordene->maquina_id)->get();
        $clientes = Cliente::where('activo', true)->get();
        $tipos_productos = TipoProducto::where('activo', true)->get();
        
        return view('ordenes.edit', compact('ordene', 'maquinas', 'clientes', 'tipos_productos'));
    }

    public function update(Request $request, OrdenProduccion $ordene)
    {
        $request->validate([
            'tipo_producto_id' => 'required|exists:tipo_productos,id',
            'cliente_id' => 'required|exists:clientes,id',
            'maquina_id' => 'required|exists:maquinas,id',
            'cantidad_programada_kg' => 'required|numeric|min:1',
            'cantidad_producida_kg' => 'required|numeric|min:0',
            'estado' => 'required|in:pendiente,en_proceso,pausada,completada',
        ]);

        $ordene->update($request->except(['folio', 'solicitud_pedido']));

        return redirect()->route('ordenes.index')->with('success', 'Orden actualizada correctamente.');
    }

    public function destroy(OrdenProduccion $ordene)
    {
        $ordene->delete();
        return back()->with('success', 'Orden eliminada.');
    }
}