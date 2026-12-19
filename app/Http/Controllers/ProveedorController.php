<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::orderBy('nombre')->paginate(10);
        return view('terceros.proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('terceros.proveedores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'rif' => 'nullable|string|max:20|unique:proveedores,rif',
            'telefono' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'direccion' => 'nullable|string',
            'contacto_nombre' => 'nullable|string|max:150',
        ]);

        Proveedor::create($request->all());

        return redirect()->route('proveedores.index')->with('success', 'Proveedor registrado exitosamente.');
    }

    public function edit(Proveedor $proveedore)
    {
        return view('terceros.proveedores.edit', compact('proveedore'));
    }

    public function update(Request $request, Proveedor $proveedore)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'rif' => ['nullable', 'string', 'max:20', Rule::unique('proveedores')->ignore($proveedore->id)],
            'telefono' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'direccion' => 'nullable|string',
            'contacto_nombre' => 'nullable|string|max:150',
        ]);

        $proveedore->update($request->all());

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado correctamente.');
    }

    public function toggleStatus(Proveedor $proveedore)
    {
        $proveedore->update(['activo' => !$proveedore->activo]);
        $estado = $proveedore->activo ? 'activado' : 'inhabilitado';
        return back()->with('success', "Proveedor {$estado} correctamente.");
    }
}