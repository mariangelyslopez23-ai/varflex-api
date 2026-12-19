<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::orderBy('nombre')->paginate(10);
        return view('catalogo.marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('catalogo.marcas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:marcas,nombre',
        ]);

        Marca::create($request->only('nombre'));
        return redirect()->route('catalogo.marcas.index')->with('success', 'Marca registrada exitosamente.');
    }

    public function edit(Marca $marca)
    {
        return view('catalogo.marcas.edit', compact('marca'));
    }

    public function update(Request $request, Marca $marca)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('marcas')->ignore($marca->id)],
        ]);

        $marca->update($request->all());
        return redirect()->route('catalogo.marcas.index')->with('success', 'Marca actualizada correctamente.');
    }

    public function toggleStatus(Marca $marca)
    {
        $marca->update(['activo' => !$marca->activo]);
        return back()->with('success', 'Estado de marca actualizado.');
    }
}