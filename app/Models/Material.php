<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $table = 'materiales'; // <-- Le decimos el nombre exacto de la tabla

    protected $fillable = [
        'codigo', 
        'nombre', 
        'marca', 
        'tipo', 
        'activo'
    ];
}