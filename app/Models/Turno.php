<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 'hora_inicio', 'hora_fin'
    ];

    // Relación: Un turno tiene muchos operadores
    public function operadores()
    {
        return $this->hasMany(Operador::class);
    }
}