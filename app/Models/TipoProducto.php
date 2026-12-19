<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoProducto extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'activo'];

    // Relación: Un tipo de producto tiene muchas órdenes
    public function ordenes()
    {
        return $this->hasMany(OrdenProduccion::class);
    }
}