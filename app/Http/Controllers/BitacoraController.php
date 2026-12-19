<?php

namespace App\Http\Controllers;

use OwenIt\Auditing\Models\Audit;
use Illuminate\Http\Request;

class BitacoraController extends Controller
{
    public function index(Request $request)
    {
        $query = Audit::with('user')->orderBy('id', 'desc');

        // Filtro por evento (created, updated, deleted)
        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        // Filtro por usuario
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filtro por modelo (auditable_type)
        if ($request->filled('modelo')) {
            $query->where('auditable_type', 'like', '%' . $request->modelo . '%');
        }

        $registros = $query->paginate(20);
        $usuarios = \App\Models\User::orderBy('name')->get();
        $eventos = ['created', 'updated', 'deleted'];

        return view('admin.bitacora.index', compact('registros', 'usuarios', 'eventos'));
    }
}