<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('maquinas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 100);
            $table->string('modelo', 80)->nullable();
            $table->string('marca', 80)->nullable();
            $table->decimal('capacidad_kg_h', 10, 2)->default(0);
            $table->string('estado', 30)->default('operativa');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('maquinas'); }
};