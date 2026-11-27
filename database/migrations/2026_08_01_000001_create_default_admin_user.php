<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('rol') || !Schema::hasTable('usuarios')) {
            return;
        }

        $roleId = DB::table('rol')->where('nombre', 'administrador')->value('id');

        if (!$roleId) {
            $roleId = DB::table('rol')->insertGetId([
                'nombre' => 'administrador',
                'descripcion' => 'Rol administrador principal',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('usuarios')->updateOrInsert(
            ['email' => 'yaimarbolivar10@gmail.com'],
            [
                'name' => 'Yaimar Bolivar',
                'password' => Hash::make('yai1994bolivar'),
                'rol_id' => $roleId,
                'ping' => '1010',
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
        if (Schema::hasTable('usuarios')) {
            DB::table('usuarios')->where('email', 'yaimarbolivar10@gmail.com')->delete();
        }

        if (Schema::hasTable('rol')) {
            DB::table('rol')->where('nombre', 'administrador')->delete();
        }
    }
};
