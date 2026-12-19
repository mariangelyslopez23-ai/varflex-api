<?php

namespace App\Http\Controllers;

use App\Models\EntradaMateriaPrima;
use App\Models\Material;
use Illuminate\Http\Request;

class EntradaMateriaPrimaController extends Controller
{
    public function index()
    {
        $entradas = EntradaMateriaPrima::with('material')->orderBy('id', 'desc')->paginate(10);
        return view('almacen.listado', compact('entradas'));
    }
    public function create()
    {
        $materiales = Material::where('activo', true)->orderBy('marca')->orderBy('codigo')->get();
        $tipos = Material::where('activo', true)->distinct()->pluck('tipo');
        $marcas = Material::where('activo', true)->distinct()->pluck('marca');

        // 🔥 GENERAMOS EL PRÓXIMO LOTE AUTOMÁTICO 🔥
        $fechaHoy = date('Ymd'); // Ej: 20261214
        $ultimoLote = EntradaMateriaPrima::where('lote', 'LIKE', "LOT-{$fechaHoy}-%")->orderBy('id', 'desc')->first();
        
        if ($ultimoLote) {
            $consecutivo = intval(substr($ultimoLote->lote, -3)) + 1;
        } else {
            $consecutivo = 1;
        }
        $proximoLote = "LOT-{$fechaHoy}-" . str_pad($consecutivo, 3, '0', STR_PAD_LEFT);
        
        return view('almacen.registro', compact('materiales', 'tipos', 'marcas', 'proximoLote'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'material_id' => 'required|exists:materiales,id',
            'cantidad_kg' => 'required|numeric|min:0.01',
            'proveedor' => 'nullable|string|max:150',
            'lote' => 'required|string|max:50', // El lote viene oculto del formulario
            'fecha_recepcion' => 'required|date',
        ]);

        EntradaMateriaPrima::create($request->all());

        return redirect()->route('almacen.listado')->with('success', "Entrada registrada con lote {$request->lote} correctamente.");
    }
}