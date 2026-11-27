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
        Schema::create('detalles_orden', function(Blueprint $table){
            $table->id();
            $table->foreignId('orden_servicio_id')->constrained('orden_servicio')->onDelete('cascade');
            $table->string('tipo_servicio');
            $table->string('descripcion');
            $table->foreignId('tecnico_id')->constrained('tecnico')->onDelete('cascade')->nullable();
            $table->string('estado');
            $table->decimal('costo', 12, 2)->nullable();
            $table->dateTime('fecha_inicio')->nullable();
            $table->dateTime('fecha_fin')->nullable();
            $table->string('observaciones')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalles_orden');
    }
};
