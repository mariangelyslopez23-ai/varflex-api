<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 'rif', 'telefono', 'email', 'direccion', 'activo'
    ];

    // Relación: Un cliente tiene muchas órdenes
    public function ordenes()
    {
        return $this->hasMany(OrdenProduccion::class);
    }
}