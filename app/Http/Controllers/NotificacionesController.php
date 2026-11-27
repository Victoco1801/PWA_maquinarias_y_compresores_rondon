<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificacionesController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $usuario = $request->user();
        $notificaciones = $usuario->notifications()
            ->latest()
            ->limit(20)
            ->get()
            ->map(static fn (DatabaseNotification $notificacion): array => [
                'id' => $notificacion->id,
                'title' => $notificacion->data['title'] ?? 'Notificación',
                'message' => $notificacion->data['message'] ?? '',
                'url' => $notificacion->data['url'] ?? null,
                'read_at' => $notificacion->read_at?->toIso8601String(),
                'created_at' => $notificacion->created_at?->toIso8601String(),
            ]);

        return response()->json([
            'notifications' => $notificaciones,
            'unread_count' => $usuario->unreadNotifications()->count(),
        ]);
    }

    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $notificacion = $request->user()->notifications()->findOrFail($id);
        $notificacion->markAsRead();

        return response()->json(['status' => 'ok']);
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['status' => 'ok']);
    }
}
