<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       DB::table('clientes')->updateOrInsert(
            [
                'razon_social' => 'Cliente Natural',
                'tipo' => 'V',
                'identificacion' => '1',
                'linea' => '1234',
                'telefono' => '04124871982',
                'email' => 'personanatural@gmail.com',
                'direccion' => 'maracay, santa rita',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('default_cliente');
    }
};
