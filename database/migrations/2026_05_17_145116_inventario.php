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
        Schema::create('inventario', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 100)->unique();
            $table->string('medida', 200);
            $table->string('nombre', 100);
            $table->string('imagen')->nullable();
            $table->integer('cantidad');
            $table->decimal('costo', 10, 2);
            $table->decimal('venta1', 10, 2);
            $table->decimal('venta2', 10, 2);
            $table->decimal('venta3', 10, 2)->nullable();
            $table->decimal('venta4', 10, 2)->nullable();
            $table->integer('stock_minimo');
            $table->integer('stock_maximo');
            $table->string('status', 20)->default('1');
            $table->string('descripcion', 200)->nullable();
            $table->foreignId('proveedor_id')->constrained('proveedor')->onDelete('cascade');
            $table->foreignId('categoria_item_id')->constrained('categoria_item')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventario');
    }
};
