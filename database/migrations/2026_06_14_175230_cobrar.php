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
        Schema::create('cobrar', function (Blueprint $table) {
            $table->id();
            $table->integer('codigo')->nullable();
            $table->string('metodo_pago', 50)->nullable();
            $table->date('fecha_factura')->required();
            $table->decimal('total', 8, 2)->required();
            $table->text('observaciones')->nullable();
            $table->foreignId('facturacion_id')->constrained('recibos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cobrar');
    }
};
