<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes_produccion', function (Blueprint $table) {
            // Agregamos la llave foránea
            $table->foreignId('tipo_producto_id')->nullable()->constrained('tipo_productos')->nullOnDelete();
            // Eliminamos la columna de texto 'producto'
            $table->dropColumn('producto');
        });
    }

    public function down(): void
    {
        Schema::table('ordenes_produccion', function (Blueprint $table) {
            $table->dropForeign(['tipo_producto_id']);
            $table->dropColumn('tipo_producto_id');
            $table->string('producto', 150)->nullable();
        });
    }
};