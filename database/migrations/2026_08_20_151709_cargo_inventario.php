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
        Schema::create('cargo_inventario', function (Blueprint $table){
            $table->id();
            $table->string('nota_entrega');
            $table->string('nota')->nullable();
            $table->foreignId('proveedor_id')->constrained('proveedor')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('inventario')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cargo_inventario');
    }
};
