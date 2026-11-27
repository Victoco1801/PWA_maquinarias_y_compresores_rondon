<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('recibos', 'cotizacion_id')) {
            Schema::table('recibos', function (Blueprint $table) {
                $table->foreignId('cotizacion_id')
                    ->nullable()
                    ->after('cliente_id')
                    ->constrained('cotizaciones')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('recibos', 'cotizacion_id')) {
            Schema::table('recibos', function (Blueprint $table) {
                $table->dropForeign(['cotizacion_id']);
                $table->dropColumn('cotizacion_id');
            });
        }
    }
};
