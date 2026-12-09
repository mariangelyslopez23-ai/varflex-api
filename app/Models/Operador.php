<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operador extends Model
{
    use HasFactory;

    protected $table = 'operadores';

    protected $fillable = [
        'user_id', 'nombre', 'apellido', 'cedula', 'turno_id', 'telefono', 'activo'
    ];

    // Relación: Un operador puede estar vinculado a un Usuario (para login)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con la tabla Turnos
    public function turno()
    {
        return $this->belongsTo(Turno::class);
    }

        // Relación: Un operador tiene muchas órdenes
    public function ordenes()
    {
        return $this->belongsToMany(OrdenProduccion::class, 'operador_orden', 'operador_id', 'orden_id')
                    ->withTimestamps();
    }
}