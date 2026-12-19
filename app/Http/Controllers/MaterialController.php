<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index()
    {
        $materiales = Material::orderBy('marca')->orderBy('codigo')->paginate(10);
        return view('catalogo.materiales.index', compact('materiales'));
    }

    public function create()
    {
        // Traemos las marcas registradas para el select
        $marcas = Marca::where('activo', true)->orderBy('nombre')->get();
        return view('catalogo.materiales.create', compact('marcas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:50|unique:materiales,codigo',
            'nombre' => 'required|string|max:150',
            'marca' => 'required|string|max:100',
            'tipo' => 'required|string|max:50',
        ]);

        Material::create($request->all());
        return redirect()->route('catalogo.materiales.index')->with('success', 'Código de material registrado exitosamente.');
    }

    public function edit(Material $materiale)
    {
        $marcas = Marca::where('activo', true)->orderBy('nombre')->get();
        return view('catalogo.materiales.edit', compact('materiale', 'marcas'));
    }

    public function update(Request $request, Material $materiale)
    {
        $request->validate([
            'codigo' => ['required', 'string', 'max:50', Rule::unique('materiales')->ignore($materiale->id)],
            'nombre' => 'required|string|max:150',
            'marca' => 'required|string|max:100',
            'tipo' => 'required|string|max:50',
        ]);

        $materiale->update($request->all());
        return redirect()->route('catalogo.materiales.index')->with('success', 'Código de material actualizado.');
    }

    public function toggleStatus(Material $materiale)
    {
        $materiale->update(['activo' => !$materiale->activo]);
        return back()->with('success', 'Estado del material actualizado.');
    }
}