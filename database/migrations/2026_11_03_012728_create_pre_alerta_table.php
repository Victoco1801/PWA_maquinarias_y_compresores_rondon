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
        Schema::create('pre_alertas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('compresor_id')->constrained('compresor')->cascadeOnDelete();
            $table->string('necesidad', 30);
            $table->text('descripcion');
            $table->json('image')->nullable();
            $table->date('fecha_llegada')->nullable();
            $table->string('modo_retiro', 20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pre_alertas');
    }
};
