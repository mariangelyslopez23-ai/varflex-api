<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class ReporteExtrusion extends Model implements Auditable
{
    use HasFactory;
    use AuditableTrait;

    protected $table = 'reportes_extrusion';

    protected $fillable = [
        'orden_id', 
        'operador_nombre', // 👈 AGREGADO
        'fecha', 
        'turno', 
        'hora_inicio', 
        'hora_finalizacion', 
        'horas_efectivas',
        'material_baja_id', 
        'material_lineal_id', 
        'colorante_codigo',
        'mezclas_adicionales', 
        'kg_mezcladora', 
        'kg_extrusora', 
        'kg_bobinas',
        'kg_polietileno_baja_total', 
        'sacos_baja_total', 
        'kg_polietileno_lineal_total', 
        'sacos_lineal_total',
        'kg_por_hora', 
        'kg_mezcla_mezclador_total', 
        'kg_mezcla_extrusora_total',
        'total_bobinas' // por si lo guardas directo
    ];

    // Relación con la Orden de Producción
    public function orden() 
    { 
        return $this->belongsTo(OrdenProduccion::class, 'orden_id'); 
    }

    // Relación con el Operador (por ID, si lo usas)
    public function operador() 
    { 
        return $this->belongsTo(Operador::class); 
    }
}