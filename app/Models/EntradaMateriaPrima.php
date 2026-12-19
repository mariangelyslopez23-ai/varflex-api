<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntradaMateriaPrima extends Model
{
    use HasFactory;

    protected $table = 'entradas_materia_prima';

    protected $fillable = [
        'material_id', 'cantidad_kg', 'proveedor', 'lote', 'fecha_recepcion'
    ];

    public function material()
    {
        return $this->belongsTo(Material::class, 'material_id');
    }
}