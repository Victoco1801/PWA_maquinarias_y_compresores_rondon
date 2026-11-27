<?php

namespace Database\Seeders;

use App\Models\rol;
use App\Models\usuarios;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $role = rol::firstOrCreate(
            ['nombre' => 'administrador'],
            ['descripcion' => 'Rol administrador principal']
        );

        usuarios::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('Admin1234@'),
                'rol_id' => 1,
            ]
        );
    }
}
