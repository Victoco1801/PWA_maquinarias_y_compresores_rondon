<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsuariosControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_accepts_an_unused_0422_number_with_an_existing_0412_suffix(): void
    {
        $this->postJson('/api/usuario/crear', $this->registrationData([
            'name' => 'Cliente linea 0412',
            'identificacion' => '7654321',
            'linea' => '0412',
            'telefono' => '1234567',
            'email' => 'cliente-0412@example.com',
        ]))->assertCreated();

        $response = $this->postJson('/api/usuario/crear', $this->registrationData([
            'name' => 'Cliente linea 0422',
            'identificacion' => '7654322',
            'linea' => '0422',
            'telefono' => '1234567',
            'email' => 'cliente-0422@example.com',
        ]));

        $response->assertCreated();
        $this->assertDatabaseHas('clientes', [
            'linea' => '0422',
            'telefono' => '04221234567',
        ]);
    }

    public function test_registration_returns_a_spanish_message_for_an_existing_email(): void
    {
        $this->postJson('/api/usuario/crear', $this->registrationData())
            ->assertCreated();

        $response = $this->postJson('/api/usuario/crear', $this->registrationData([
            'name' => 'Otro cliente',
            'identificacion' => '7654323',
            'linea' => '0424',
            'telefono' => '7654321',
        ]));

        $response->assertUnprocessable()
            ->assertJsonPath('errors.email.0', 'Este correo electrónico ya está registrado.');
    }

    public function test_registration_form_uses_the_0422_line_value(): void
    {
        $response = $this->get('/register');

        $response->assertOk()
            ->assertSee('<option value="0422">0422 - Digitel</option>', false);
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function registrationData(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Cliente de prueba',
            'email' => 'cliente@example.com',
            'tipo' => 'V',
            'identificacion' => '1234567',
            'linea' => '0412',
            'telefono' => '7654321',
            'direccion' => 'Dirección de prueba',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ], $overrides);
    }
}
