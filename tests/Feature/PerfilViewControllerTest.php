<?php

namespace Tests\Feature;

use App\Models\cliente;
use App\Notifications\PanelNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PerfilViewControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_displays_only_the_authenticated_clients_real_counts(): void
    {
        $cliente = cliente::query()->firstOrFail();
        $otroClienteId = DB::table('clientes')->insertGetId([
            'razon_social' => 'Otro cliente del perfil',
            'tipo' => 'V',
            'identificacion' => '7654321',
            'linea' => '0412',
            'telefono' => '04127654321',
            'email' => 'otro-perfil@example.com',
            'direccion' => 'Otra dirección',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $marcaId = DB::table('marca_com')->insertGetId([
            'marca' => 'Marca del perfil',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $equiposIds = [];

        foreach ([
            [$cliente->getKey(), 'Equipo cliente uno'],
            [$cliente->getKey(), 'Equipo cliente dos'],
            [$otroClienteId, 'Equipo otro cliente'],
        ] as [$clienteId, $modelo]) {
            $equiposIds[] = DB::table('compresor')->insertGetId([
                'modelo' => $modelo,
                'potencia' => '5 HP',
                'marca_id' => $marcaId,
                'cliente_id' => $clienteId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $usuarioId = DB::table('usuarios')->value('id');
        $tecnicoId = DB::table('tecnico')->insertGetId([
            'nombre' => 'Técnico del perfil',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ([
            [$cliente->getKey(), $equiposIds[0]],
            [$cliente->getKey(), $equiposIds[1]],
            [$otroClienteId, $equiposIds[2]],
        ] as [$clienteId, $compresorId]) {
            DB::table('visita_tecnica')->insert([
                'fecha_visita' => '2026-11-06',
                'hora_visita' => '10:00',
                'motivo' => 'Mantenimiento',
                'direcion' => 'Dirección de prueba',
                'estado' => 'Pendiente',
                'modalidad' => 'Presencial',
                'user_id' => $usuarioId,
                'tecnico_id' => $tecnicoId,
                'cliente_id' => $clienteId,
                'compresor_id' => $compresorId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ([
            [$equiposIds[0], 'ORD-PERFIL-1'],
            [$equiposIds[2], 'ORD-PERFIL-2'],
        ] as [$compresorId, $codigo]) {
            DB::table('orden_servicio')->insert([
                'codigo' => $codigo,
                'compresor_id' => $compresorId,
                'recibido_por' => $usuarioId,
                'tecnico_id' => $tecnicoId,
                'fecha_recepcion' => '2026-11-06 10:00:00',
                'motivo' => 'Revisión',
                'estado' => 'recibido',
                'observaciones' => 'Orden de prueba',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $response = $this->actingAs($cliente)->get(route('perfil'));

        $response->assertOk()
            ->assertViewHas('cliente', function (cliente $clienteVista): bool {
                return $clienteVista->visitas_tecnicas_count === 2
                    && $clienteVista->compresores_count === 2
                    && $clienteVista->ordenes_servicio_count === 1;
            })
            ->assertSee('<span style="font-weight: 600; font-size: 26px">2</span>', false)
            ->assertSee('<span style="font-weight: 600; font-size: 36px">1</span>', false)
            ->assertSee('data-open-password-modal', false)
            ->assertSee('name="current_password"', false)
            ->assertSee('data-open-notification-preferences', false)
            ->assertSee('data-open-profile-modal', false)
            ->assertSee('Recordatorios de visitas técnicas')
            ->assertSee('Actualizaciones del estado de mis equipos (tracking)')
            ->assertSee('name="razon_social"', false);
    }

    public function test_customer_can_change_password_with_their_current_password(): void
    {
        $cliente = $this->customerWithPassword();

        $response = $this->actingAs($cliente)->put(route('perfil.password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertRedirect(route('perfil'))
            ->assertSessionHas('password_updated', 'Tu contraseña fue actualizada correctamente.');
        $this->assertTrue(Hash::check('new-password', $cliente->fresh()->password));
    }

    public function test_customer_cannot_change_password_with_an_incorrect_current_password(): void
    {
        $cliente = $this->customerWithPassword();
        $oldPasswordHash = $cliente->password;

        $response = $this->actingAs($cliente)->put(route('perfil.password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertSessionHasErrors([
            'current_password' => 'La contraseña actual no es correcta.',
        ]);
        $this->assertSame($oldPasswordHash, $cliente->fresh()->password);
    }

    public function test_customer_cannot_change_password_when_confirmation_does_not_match(): void
    {
        $cliente = $this->customerWithPassword();
        $oldPasswordHash = $cliente->password;

        $response = $this->actingAs($cliente)->put(route('perfil.password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'different-password',
        ]);

        $response->assertSessionHasErrors([
            'password' => 'La confirmación de la nueva contraseña no coincide.',
        ]);
        $this->assertSame($oldPasswordHash, $cliente->fresh()->password);
    }

    public function test_guest_is_redirected_to_login_when_changing_password(): void
    {
        $response = $this->put(route('perfil.password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_customer_can_save_notification_preferences(): void
    {
        $cliente = $this->customerWithPassword();

        $response = $this->actingAs($cliente)->put(route('perfil.notifications.update'), [
            'preferences' => [
                'visit_reminders' => '0',
                'tracking_updates' => '1',
            ],
        ]);

        $response->assertRedirect(route('perfil'))
            ->assertSessionHas('notification_preferences_updated', 'Tus preferencias de notificaciones fueron guardadas.');
        $this->assertSame([
            'visit_reminders' => false,
            'tracking_updates' => true,
        ], $cliente->fresh()->notification_preferences);
    }

    public function test_disabled_notification_categories_are_not_delivered(): void
    {
        $cliente = $this->customerWithPassword();
        $cliente->forceFill([
            'notification_preferences' => [
                'visit_reminders' => false,
                'tracking_updates' => true,
            ],
        ])->save();

        $cliente->notify(new PanelNotification(
            'visita-test',
            'Visita mañana',
            'Recordatorio de prueba',
            route('visitas'),
            PanelNotification::VISIT_REMINDERS,
        ));
        $cliente->notify(new PanelNotification(
            'tracking-test',
            'Tracking actualizado',
            'Actualización de prueba',
            route('tracking'),
            PanelNotification::TRACKING_UPDATES,
        ));

        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $cliente->getKey(),
            'data->key' => 'tracking-test',
        ]);
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $cliente->getKey(),
            'data->key' => 'visita-test',
        ]);
    }

    public function test_guest_is_redirected_to_login_when_updating_notification_preferences(): void
    {
        $response = $this->put(route('perfil.notifications.update'), [
            'preferences' => [
                'visit_reminders' => '1',
                'tracking_updates' => '1',
            ],
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_customer_can_update_personal_profile_data(): void
    {
        $cliente = $this->customerWithPassword();

        $response = $this->actingAs($cliente)->put(route('perfil.update'), [
            'razon_social' => 'Nombre actualizado',
            'tipo' => 'E',
            'identificacion' => '7654321',
            'email' => 'actualizado@example.com',
            'telefono' => '04261234567',
            'direccion' => 'Nueva dirección',
        ]);

        $response->assertRedirect(route('perfil'))
            ->assertSessionHas('profile_updated', 'Tus datos personales fueron actualizados correctamente.');
        $this->assertDatabaseHas('clientes', [
            'id' => $cliente->getKey(),
            'razon_social' => 'Nombre actualizado',
            'tipo' => 'E',
            'identificacion' => '7654321',
            'email' => 'actualizado@example.com',
            'linea' => '0426',
            'telefono' => '04261234567',
            'direccion' => 'Nueva dirección',
        ]);
    }

    public function test_customer_cannot_update_profile_with_another_customers_email(): void
    {
        $cliente = $this->customerWithPassword();
        $originalName = $cliente->razon_social;
        $otherCliente = cliente::query()->create([
            'razon_social' => 'Otro cliente para editar',
            'tipo' => 'V',
            'identificacion' => '7654322',
            'linea' => '0412',
            'telefono' => '04127654322',
            'email' => 'otro-cliente@example.com',
            'direccion' => 'Otra dirección',
        ]);

        $response = $this->actingAs($cliente)->put(route('perfil.update'), [
            'razon_social' => 'Nombre que no debe guardarse',
            'tipo' => $cliente->tipo,
            'identificacion' => $cliente->identificacion,
            'email' => $otherCliente->email,
            'telefono' => $cliente->telefono,
            'direccion' => $cliente->direccion,
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Este correo electrónico ya está registrado.',
        ]);
        $this->assertSame($originalName, $cliente->fresh()->razon_social);
    }

    public function test_guest_is_redirected_to_login_when_updating_profile_data(): void
    {
        $response = $this->put(route('perfil.update'), [
            'razon_social' => 'Nombre actualizado',
            'tipo' => 'V',
            'identificacion' => '7654321',
            'email' => 'actualizado@example.com',
            'telefono' => '04261234567',
            'direccion' => 'Nueva dirección',
        ]);

        $response->assertRedirect(route('login'));
    }

    private function customerWithPassword(): cliente
    {
        $cliente = cliente::query()->firstOrFail();
        $cliente->forceFill([
            'password' => Hash::make('old-password'),
        ])->save();

        return $cliente;
    }
}
