<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('repuestos_orden', 'precio_key')) {
            Schema::table('repuestos_orden', function (Blueprint $table) {
                $table->string('precio_key', 10)->default('venta1')->after('costo_unitario');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('repuestos_orden', 'precio_key')) {
            Schema::table('repuestos_orden', function (Blueprint $table) {
                $table->dropColumn('precio_key');
            });
        }
    }
};
