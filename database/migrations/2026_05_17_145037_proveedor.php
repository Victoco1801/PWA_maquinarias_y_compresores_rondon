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
        Schema::create('proveedor', function(Blueprint $table){
            $table->id();
            $table->string('razon_social')->unique();
            $table->string('linea', 4);
            $table->string('contacto', 11)->unique();
            $table->string('identificacion', 8)->unique();
            $table->string('email')->unique();
            $table->string('direccion', 255);
            $table->string('alias')->nullable();
            $table->string('nombre', 100);
            $table->string('cargo', 50);
            $table->string('cedula', 8)->unique()->nullable();
            $table->string('movil', 4);
            $table->string('telefono', 11)->unique();
            $table->string('comprobante', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proveedor');
    }
};
