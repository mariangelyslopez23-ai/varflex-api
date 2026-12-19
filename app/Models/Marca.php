<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    use HasFactory;

    // Nombre exacto de la tabla en PostgreSQL
    protected $table = 'marcas';

    // Campos que se pueden guardar masivamente
    protected $fillable = [
        'nombre',
        'activo'
    ];
}