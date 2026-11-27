<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class perfilViewController extends Controller
{
    public function index(Request $request): View
    {
        $cliente = $request->user();
        $cliente->loadCount(['visitasTecnicas', 'compresores', 'ordenesServicio']);
        $notificationPreferences = array_replace([
            'visit_reminders' => true,
            'tracking_updates' => true,
        ], $cliente->notification_preferences ?? []);

        return view('perfil', compact('cliente', 'notificationPreferences'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Ingresa tu contraseña actual.',
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.required' => 'Ingresa una nueva contraseña.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('perfil')
            ->with('password_updated', 'Tu contraseña fue actualizada correctamente.');
    }

    public function updateNotificationPreferences(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'preferences' => ['required', 'array:visit_reminders,tracking_updates'],
            'preferences.visit_reminders' => ['required', 'boolean'],
            'preferences.tracking_updates' => ['required', 'boolean'],
        ], [
            'preferences.required' => 'Selecciona tus preferencias de notificaciones.',
            'preferences.visit_reminders.required' => 'Indica si deseas recibir recordatorios de visitas.',
            'preferences.tracking_updates.required' => 'Indica si deseas recibir actualizaciones del tracking.',
        ]);

        $request->user()->update([
            'notification_preferences' => [
                'visit_reminders' => in_array($validated['preferences']['visit_reminders'], [true, 1, '1'], true),
                'tracking_updates' => in_array($validated['preferences']['tracking_updates'], [true, 1, '1'], true),
            ],
        ]);

        return redirect()
            ->route('perfil')
            ->with('notification_preferences_updated', 'Tus preferencias de notificaciones fueron guardadas.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $cliente = $request->user();
        $validated = $request->validate([
            'razon_social' => ['required', 'string', 'min:3', 'max:100'],
            'tipo' => ['required', Rule::in(['V', 'E', 'J', 'G'])],
            'identificacion' => [
                'required',
                'regex:/^\d{1,8}$/',
                Rule::unique('clientes', 'identificacion')->ignore($cliente->getKey()),
            ],
            'telefono' => [
                'required',
                'regex:/^(0412|0422|0414|0424|0416|0426)\d{7}$/',
                Rule::unique('clientes', 'telefono')->ignore($cliente->getKey()),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('clientes', 'email')->ignore($cliente->getKey()),
            ],
            'direccion' => ['required', 'string', 'max:255'],
        ], [
            'identificacion.regex' => 'La identificación debe tener máximo 8 dígitos.',
            'telefono.regex' => 'Ingresa un teléfono válido de 11 dígitos.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'identificacion.unique' => 'Esta identificación ya está registrada.',
            'telefono.unique' => 'Este teléfono ya está registrado.',
        ]);

        $cliente->update([
            ...$validated,
            'linea' => substr($validated['telefono'], 0, 4),
        ]);

        return redirect()
            ->route('perfil')
            ->with('profile_updated', 'Tus datos personales fueron actualizados correctamente.');
    }
}
