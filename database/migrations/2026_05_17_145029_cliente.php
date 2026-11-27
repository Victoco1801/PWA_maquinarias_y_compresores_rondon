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
        Schema::create('clientes', function (Blueprint $table){
            $table->id();
            $table->string('razon_social', 100)->unique();
            $table->string('tipo', 20);
            $table->string('identificacion', 8)->unique();
            $table->string('linea', 4);
            $table->string('telefono', 11)->unique();
            $table->string('email', 255)->unique();
            $table->string('direccion', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
