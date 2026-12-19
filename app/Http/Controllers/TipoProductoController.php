<?php

namespace App\Http\Controllers;

use App\Models\TipoProducto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipoProductoController extends Controller
{
    public function index()
    {
        $tipos = TipoProducto::orderBy('nombre')->paginate(10);
        return view('tipos_productos.index', compact('tipos'));
    }

    public function create()
    {
        return view('tipos_productos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150|unique:tipo_productos,nombre',
            'descripcion' => 'nullable|string',
        ]);

        TipoProducto::create($request->all());

        return redirect()->route('tipos_productos.index')->with('success', 'Tipo de producto registrado exitosamente.');
    }

    public function edit(TipoProducto $tipos_producto)
    {
        return view('tipos_productos.edit', compact('tipos_producto'));
    }

    public function update(Request $request, TipoProducto $tipos_producto)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:150', Rule::unique('tipo_productos')->ignore($tipos_producto->id)],
            'descripcion' => 'nullable|string',
        ]);

        $tipos_producto->update($request->all());

        return redirect()->route('tipos_productos.index')->with('success', 'Tipo de producto actualizado correctamente.');
    }

    public function toggleStatus(TipoProducto $tipos_producto)
    {
        $tipos_producto->update(['activo' => !$tipos_producto->activo]);
        $estado = $tipos_producto->activo ? 'activado' : 'inhabilitado';
        
        return back()->with('success', "Tipo de producto {$estado} correctamente.");
    }
}