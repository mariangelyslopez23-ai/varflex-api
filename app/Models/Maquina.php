<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maquina extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo', 'nombre', 'modelo', 'marca', 'capacidad_kg_h', 'estado'
    ];

        // Relación: Una máquina tiene muchas órdenes
    public function ordenes()
    {
        return $this->hasMany(OrdenProduccion::class, 'maquina_id');
    }
}

