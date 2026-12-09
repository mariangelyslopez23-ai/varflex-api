<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenProduccion extends Model
{
    use HasFactory;

    protected $table = 'ordenes_produccion';

    protected $fillable = [
        'folio', 'producto', 'maquina_id', 'cantidad_programada_kg', 'cantidad_producida_kg', 'estado',
        'solicitud_pedido', 'cliente', 'tipo_producto', 'medida_cm', 'avance', 'estatus_hoja', 'cantidad_bolsas',
        'ancho', 'fuelle', 'espesor', 'protector_uv', 'colorante', 'tratamiento', 'ancho_bobina', 'peso_millar',
        'porcentaje_virgen', 'porcentaje_transparente', 'porcentaje_blanca', 'porcentaje_negra', 
        'porcentaje_carbonato', 'porcentaje_colorante', 'porcentaje_repasado', 'aprobado_por'
    ];

    // Relación: Una orden pertenece a una máquina
    public function maquina()
    {
        return $this->belongsTo(Maquina::class);
    }

    // Relación: Una orden tiene muchos operadores
    public function operadores()
    {
        return $this->belongsToMany(Operador::class, 'operador_orden', 'orden_id', 'operador_id')
                    ->withTimestamps();
    }
}