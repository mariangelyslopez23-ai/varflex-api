<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entradas_materia_prima', function (Blueprint $table) {
            $table->id();
            
            // Relación con el maestro de materiales
            $table->foreignId('material_id')->constrained('materiales')->onDelete('cascade');
            
            // Datos del ingreso
            $table->decimal('cantidad_kg', 10, 2); // Ej: 1500.50
            $table->string('proveedor')->nullable();
            $table->string('lote')->nullable();
            $table->date('fecha_recepcion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entradas_materia_prima');
    }
};