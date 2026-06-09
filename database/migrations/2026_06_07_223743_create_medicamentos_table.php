<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('medicamentos', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->string('dosis');
        $table->string('frecuencia');
        $table->string('duracion');
        $table->foreignId('tratamiento_id')->constrained('tratamientos')->onDelete('cascade');
        $table->string('Proveedor');
        $table->string('Efectos_secundarios')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicamentos');
    }
};
