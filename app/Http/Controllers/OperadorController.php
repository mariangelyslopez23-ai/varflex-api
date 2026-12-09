<?php

namespace App\Http\Controllers;

use App\Models\Operador;
use App\Models\User;
use App\Models\Turno;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OperadorController extends Controller
{
    public function index()
    {
        // Agregamos 'turno' al with para que cargue la relación y no de error en la tabla
        $operadores = Operador::with(['user', 'turno'])->orderBy('id', 'desc')->paginate(10);
        return view('operadores.index', compact('operadores'));
    }

    public function create()
    {
        $usuarios = User::whereDoesntHave('operador')->get(); 
        $turnos = Turno::all(); // 👈 Traemos los turnos
        return view('operadores.create', compact('usuarios', 'turnos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'cedula' => 'required|string|max:20|unique:operadores,cedula',
            'turno_id' => 'required|exists:turnos,id', // 👈 Validamos el ID del turno
            'telefono' => 'nullable|string|max:20',
            'user_id' => 'nullable|exists:users,id'
        ]);

        Operador::create([
            'user_id' => $request->user_id,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'cedula' => $request->cedula,
            'turno_id' => $request->turno_id, // 👈 Guardamos el ID
            'telefono' => $request->telefono,
            'activo' => true
        ]);

        return redirect()->route('operadores.index')->with('success', 'Operador registrado exitosamente.');
    }

    public function edit(Operador $operador)
    {
        $usuarios = User::whereDoesntHave('operador')
                        ->orWhere('id', $operador->user_id)
                        ->get();
        $turnos = Turno::all(); // 👈 Traemos los turnos
        return view('operadores.edit', compact('operador', 'usuarios', 'turnos'));
    }

    public function update(Request $request, Operador $operador)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'cedula' => ['required', 'string', 'max:20', Rule::unique('operadores')->ignore($operador->id)],
            'turno_id' => 'required|exists:turnos,id', // 👈 Validamos el ID del turno
            'telefono' => 'nullable|string|max:20',
            'user_id' => 'nullable|exists:users,id'
        ]);

        $operador->update([
            'user_id' => $request->user_id,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'cedula' => $request->cedula,
            'turno_id' => $request->turno_id, // 👈 Actualizamos el ID
            'telefono' => $request->telefono,
        ]);

        return redirect()->route('operadores.index')->with('success', 'Operador actualizado correctamente.');
    }

    public function toggleStatus(Operador $operador)
    {
        $operador->update(['activo' => !$operador->activo]);
        $estado = $operador->activo ? 'activado' : 'inhabilitado';
        
        return back()->with('success', "Operador {$estado} correctamente.");
    }
}