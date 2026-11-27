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
        Schema::create('visita_tecnica', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_visita');
            $table->string('hora_visita');
            $table->string('motivo');
            $table->string('direcion');
            $table->string('estado', 50);
            $table->string('modalidad', 50);
            $table->boolean('notificacion_enviada')->default(false);
            $table->text('observaciones')->nullable();
            $table->foreignId('user_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('tecnico_id')->constrained('tecnico')->onDelete('cascade');
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('compresor_id')->constrained('compresor')->onDelete('cascade')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visita_tecnica');
    }
};
