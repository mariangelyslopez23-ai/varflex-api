<?php

namespace App\Http\Controllers;

use App\Models\Maquina;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaquinaController extends Controller
{
    public function index()
    {
        $maquinas = Maquina::orderBy('id', 'desc')->paginate(10);
        return view('maquinas.index', compact('maquinas'));
    }

    public function create()
    {
        return view('maquinas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:30|unique:maquinas,codigo',
            'nombre' => 'required|string|max:100',
            'modelo' => 'nullable|string|max:80',
            'marca' => 'nullable|string|max:80',
            'capacidad_kg_h' => 'required|numeric|min:0',
            'estado' => 'required|in:operativa,mantenimiento,parada',
        ]);

        Maquina::create($request->all());

        return redirect()->route('maquinas.index')->with('success', 'Máquina registrada exitosamente.');
    }

    public function edit(Maquina $maquina)
    {
        return view('maquinas.edit', compact('maquina'));
    }

    public function update(Request $request, Maquina $maquina)
    {
        $request->validate([
            'codigo' => ['required', 'string', 'max:30', Rule::unique('maquinas')->ignore($maquina->id)],
            'nombre' => 'required|string|max:100',
            'modelo' => 'nullable|string|max:80',
            'marca' => 'nullable|string|max:80',
            'capacidad_kg_h' => 'required|numeric|min:0',
            'estado' => 'required|in:operativa,mantenimiento,parada',
        ]);

        $maquina->update($request->all());

        return redirect()->route('maquinas.index')->with('success', 'Máquina actualizada correctamente.');
    }

    public function toggleStatus(Maquina $maquina)
    {
        // Lógica simple para cambiar estado entre operativa y parada
        $nuevoEstado = $maquina->estado === 'operativa' ? 'parada' : 'operativa';
        $maquina->update(['estado' => $nuevoEstado]);
        
        return back()->with('success', "Máquina marcada como {$nuevoEstado}.");
    }
}