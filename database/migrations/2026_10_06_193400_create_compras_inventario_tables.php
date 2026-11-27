<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compras_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proveedor_id')->constrained('proveedor')->cascadeOnDelete();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->decimal('monto_total', 12, 2);
            $table->decimal('monto_pagado', 12, 2);
            $table->string('estado', 30);
            $table->string('nota_entrega')->nullable();
            $table->text('nota')->nullable();
            $table->timestamps();
        });

        Schema::table('cargo_inventario', function (Blueprint $table) {
            $table->foreignId('compra_id')
                ->nullable()
                ->after('id')
                ->constrained('compras_inventario')
                ->cascadeOnDelete();
            $table->unsignedInteger('cantidad')->nullable()->after('item_id');
            $table->decimal('costo_unitario', 10, 2)->nullable()->after('cantidad');
        });
    }

    public function down(): void
    {
        Schema::table('cargo_inventario', function (Blueprint $table) {
            $table->dropConstrainedForeignId('compra_id');
            $table->dropColumn(['cantidad', 'costo_unitario']);
        });

        Schema::dropIfExists('compras_inventario');
    }
};
