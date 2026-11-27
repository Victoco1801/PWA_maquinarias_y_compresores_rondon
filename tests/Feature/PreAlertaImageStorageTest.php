<?php

namespace Tests\Feature;

use App\Models\cliente;
use App\Models\PreAlerta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PreAlertaImageStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_pre_alerta_images_are_saved_in_the_public_pre_alertas_directory(): void
    {
        $cliente = cliente::query()->firstOrFail();
        $marcaId = DB::table('marca_com')->insertGetId([
            'marca' => 'Marca de prueba',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $compresorId = DB::table('compresor')->insertGetId([
            'modelo' => 'Compresor de prueba',
            'potencia' => '5 HP',
            'marca_id' => $marcaId,
            'cliente_id' => $cliente->getKey(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $imageDirectory = public_path('pre-alertas');
        $directoryExisted = File::isDirectory($imageDirectory);
        $imagePath = null;

        try {
            $response = $this->actingAs($cliente)->post(route('pre-alertas.store'), [
                'compresor_id' => $compresorId,
                'necesidad' => 'reparacion',
                'descripcion' => 'El equipo necesita revisión.',
                'modo_retiro' => 'taller',
                'image' => [UploadedFile::fake()->image('compresor.png')],
            ]);

            $response->assertRedirect(route('tracking'));
            $preAlerta = PreAlerta::query()->firstOrFail();
            $this->assertCount(1, $preAlerta->image);

            $imagePath = $preAlerta->image[0];
            $this->assertStringStartsWith('pre-alertas/', $imagePath);
            $this->assertFileExists(public_path($imagePath));

            $trackingResponse = $this->actingAs($cliente)->get(route('tracking'));
            $trackingResponse->assertOk();
            $trackingResponse->assertSee(asset($imagePath), false);
        } finally {
            if ($imagePath !== null) {
                File::delete(public_path($imagePath));
            }

            if (! $directoryExisted && File::isDirectory($imageDirectory) && File::isEmptyDirectory($imageDirectory)) {
                File::deleteDirectory($imageDirectory);
            }
        }
    }
}
