<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reportes_extrusion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->constrained('ordenes_produccion')->onDelete('cascade');
            
            // Cabecera
            $table->date('fecha');
            $table->string('turno', 50);
            $table->time('hora_inicio')->nullable();
            $table->time('hora_finalizacion')->nullable();
            $table->string('operador_nombre', 150);
            
            // Consumo de Materia Prima
            $table->foreignId('material_baja_id')->nullable()->constrained('materiales');
            $table->foreignId('material_lineal_id')->nullable()->constrained('materiales');
            
            $table->string('colorante_codigo')->nullable();
            $table->decimal('mezclas_adicionales', 10, 2)->default(0);
            $table->decimal('kg_mezcladora', 10, 2)->default(0);
            $table->decimal('kg_extrusora', 10, 2)->default(0);
            $table->decimal('kg_bobinas', 10, 2)->default(0);
            
            // Totales del turno
            $table->decimal('kg_polietileno_baja_total', 10, 2)->default(0);
            $table->decimal('sacos_baja_total', 10, 2)->default(0);
            $table->decimal('kg_polietileno_lineal_total', 10, 2)->default(0);
            $table->decimal('sacos_lineal_total', 10, 2)->default(0);
            $table->decimal('kg_por_hora', 10, 2)->default(0);
            $table->decimal('kg_mezcla_mezclador_total', 10, 2)->default(0);
            $table->decimal('kg_mezcla_extrusora_total', 10, 2)->default(0);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes_extrusion');
    }
};