<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ordenes_produccion', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 50)->unique();
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('maquina_id')->constrained('maquinas')->onDelete('cascade');
            $table->string('solicitud_pedido')->nullable();
            $table->string('producto', 150);
            $table->string('medida_cm')->nullable();
            $table->decimal('cantidad_programada_kg', 10, 2);
            $table->decimal('cantidad_producida_kg', 10, 2)->default(0);
            $table->string('avance')->default('0%');
            $table->string('estatus_hoja')->default('ABIERTA');
            $table->integer('cantidad_bolsas')->nullable();
            $table->string('ancho')->nullable();
            $table->string('fuelle')->nullable();
            $table->string('espesor')->nullable();
            $table->string('protector_uv')->default('NO');
            $table->string('colorante')->default('BLANCO');
            $table->string('tratamiento')->default('NO');
            $table->string('ancho_bobina')->nullable();
            $table->string('peso_millar')->nullable();
            $table->decimal('porcentaje_virgen', 5, 2)->default(0);
            $table->decimal('porcentaje_transparente', 5, 2)->default(0);
            $table->decimal('porcentaje_blanca', 5, 2)->default(0);
            $table->decimal('porcentaje_negra', 5, 2)->default(0);
            $table->decimal('porcentaje_carbonato', 5, 2)->default(0);
            $table->decimal('porcentaje_colorante', 5, 2)->default(0);
            $table->decimal('porcentaje_repasado', 5, 2)->default(0);
            $table->string('aprobado_por')->nullable();
            $table->string('estado', 30)->default('pendiente');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ordenes_produccion'); }
};