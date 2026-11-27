<?php

namespace Tests\Feature;

use App\Models\cliente;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardViewControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_the_six_most_recently_registered_spare_parts(): void
    {
        $cliente = cliente::query()->firstOrFail();
        $now = now();
        $proveedorId = DB::table('proveedor')->insertGetId([
            'razon_social' => 'Proveedor dashboard',
            'linea' => '0412',
            'contacto' => '04120000001',
            'identificacion' => 'J1234567',
            'email' => 'proveedor-dashboard@example.com',
            'direccion' => 'Dirección de prueba',
            'nombre' => 'Proveedor dashboard',
            'cargo' => 'Ventas',
            'movil' => '0412',
            'telefono' => '04120000002',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $categoriaId = DB::table('categoria_item')->insertGetId([
            'codigo' => 'DASH-CAT',
            'nombre' => 'Categoría dashboard',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        foreach (range(1, 7) as $number) {
            $createdAt = sprintf('2026-01-%02d 12:00:00', $number);

            DB::table('inventario')->insert([
                'codigo' => sprintf('DASH-%03d', $number),
                'medida' => 'Unidad',
                'nombre' => sprintf('Repuesto %d', $number),
                'cantidad' => 10,
                'costo' => 2,
                'venta1' => 3,
                'venta2' => 4,
                'stock_minimo' => 1,
                'stock_maximo' => 20,
                'proveedor_id' => $proveedorId,
                'categoria_item_id' => $categoriaId,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $response = $this->actingAs($cliente)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('repuestosDestacados', function ($repuestos): bool {
            return $repuestos->pluck('nombre')->all() === [
                'Repuesto 7',
                'Repuesto 6',
                'Repuesto 5',
                'Repuesto 4',
                'Repuesto 3',
                'Repuesto 2',
            ];
        });
        $response->assertSee('Repuesto 7');
        $response->assertDontSee('Repuesto 1');
    }
}
