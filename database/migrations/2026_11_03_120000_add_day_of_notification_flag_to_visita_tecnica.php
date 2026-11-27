<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visita_tecnica', function (Blueprint $table): void {
            $table->boolean('notificacion_dia_visita_enviada')->default(false)->after('notificacion_enviada');
        });
    }

    public function down(): void
    {
        Schema::table('visita_tecnica', function (Blueprint $table): void {
            $table->dropColumn('notificacion_dia_visita_enviada');
        });
    }
};
