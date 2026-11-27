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
        Schema::create('orden_servicio', function (Blueprint $table) {
            $table->id();
            $table->string('codigo');
            $table->foreignId('compresor_id')->constrained('compresor')->onDelete('cascade');
            $table->foreignId('recibido_por')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('tecnico_id')->constrained('tecnico')->onDelete('cascade')->nullable();
            $table->dateTime('fecha_recepcion');
            $table->string('motivo');
            $table->string('diagnostico')->nullable();
            $table->string('estado');
            $table->string('prioridad')->nullable();
            $table->decimal('costo_estimado', 12, 2)->nullable();
            $table->decimal('costo_final', 12, 2)->nullable();
            $table->dateTime('fecha_prometida')->nullable();
            $table->dateTime('fecha_finalizacion')->nullable();
            $table->dateTime('fecha_entrega')->nullable();
            $table->string('observaciones');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orden_servicio');
    }
};
