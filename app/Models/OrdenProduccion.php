<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class OrdenProduccion extends Model implements Auditable
{
    use HasFactory;
    use AuditableTrait;

    protected $table = 'ordenes_produccion';

    protected $fillable = [
        'folio', 'cliente_id', 'maquina_id', 'solicitud_pedido', 'tipo_producto_id',
        'largo',
        'medida_cm', 'cantidad_programada_kg', 'cantidad_producida_kg', 'avance', 
        'estatus_hoja', 'cantidad_bolsas', 'ancho', 'fuelle', 'espesor', 
        'protector_uv', 'colorante', 'tratamiento', 'ancho_bobina', 'peso_millar',
        'porcentaje_virgen', 'porcentaje_virgen_lineal',
        'porcentaje_carbonato', 'porcentaje_colorante', 'porcentaje_repasado', 
        'aprobado_por', 'estado',
        'densidad_aplicar', 'colorante_mezcla' // <-- Agregados por si los envías desde el form
    ];

    // Relación: Una orden tiene un tipo de producto
    public function tipoProducto()
    {
        return $this->belongsTo(TipoProducto::class, 'tipo_producto_id');
    }

    // Relación: Una orden pertenece a una máquina
    public function maquina()
    {
        return $this->belongsTo(Maquina::class, 'maquina_id');
    }

    // Relación: Una orden pertenece a un cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    // Relación: Una orden tiene muchos operadores
    public function operadores()
    {
        return $this->belongsToMany(Operador::class, 'operador_orden', 'orden_id', 'operador_id')
                    ->withTimestamps();
    }
}