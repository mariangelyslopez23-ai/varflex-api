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
        $operadores = Operador::with(['user', 'turno'])->orderBy('id', 'desc')->paginate(10);
        return view('operadores.index', compact('operadores'));
    }

    public function create()
    {
        $usuarios = User::whereDoesntHave('operador')->get();
        $turnos = Turno::all();
        return view('operadores.create', compact('usuarios', 'turnos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'operadores' => 'required|array|min:1',
            'operadores.*.nombre' => 'required|string|max:100',
            'operadores.*.apellido' => 'required|string|max:100',
            'operadores.*.cedula' => 'required|string|max:20|unique:operadores,cedula',
            'operadores.*.telefono' => 'nullable|string|max:20',
        ]);

        foreach ($request->operadores as $op) {
            Operador::create([
                'nombre'   => $op['nombre'],
                'apellido' => $op['apellido'],
                'cedula'   => $op['cedula'],
                'telefono' => $op['telefono'] ?? null,
                'turno_id' => 1, // Turno por defecto; puedes ajustarlo si quieres pedirlo en el form
                'activo'   => true,
            ]);
        }

        return redirect()->route('operadores.index')->with('success', 'Operadores registrados exitosamente.');
    }

    public function edit(Operador $operador)
    {
        $usuarios = User::whereDoesntHave('operador')
                        ->orWhere('id', $operador->user_id)
                        ->get();
        $turnos = Turno::all();
        return view('operadores.edit', compact('operador', 'usuarios', 'turnos'));
    }

    public function update(Request $request, Operador $operador)
    {
        $request->validate([
            'nombre'   => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'cedula'   => ['required', 'string', 'max:20', Rule::unique('operadores')->ignore($operador->id)],
            'turno_id' => 'required|exists:turnos,id',
            'telefono' => 'nullable|string|max:20',
            'user_id'  => 'nullable|exists:users,id'
        ]);

        $operador->update([
            'user_id'  => $request->user_id,
            'nombre'   => $request->nombre,
            'apellido' => $request->apellido,
            'cedula'   => $request->cedula,
            'turno_id' => $request->turno_id,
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