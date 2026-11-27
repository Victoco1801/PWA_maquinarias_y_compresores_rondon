<?php

namespace App\Services;

use App\Models\visita_tecnica;
use App\Notifications\PanelNotification;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

class VisitReminderService
{
    private const TIMEZONE = 'America/Caracas';

    public function sendDueNotifications(): void
    {
        $now = CarbonImmutable::now(self::TIMEZONE);
        $today = $now->toDateString();
        $tomorrow = $now->addDay()->toDateString();

        visita_tecnica::query()
            ->whereNotIn('estado', ['Cancelada'])
            ->where(function (Builder $query) use ($today, $tomorrow): void {
                $query->whereDate('fecha_visita', $today)
                    ->orWhereDate('fecha_visita', $tomorrow);
            })
            ->with('cliente')
            ->chunkById(100, function ($visitas) use ($now, $today, $tomorrow): void {
                foreach ($visitas as $visita) {
                    $fechaVisita = CarbonImmutable::parse(
                        $visita->fecha_visita,
                        self::TIMEZONE,
                    );
                    if (
                        $fechaVisita->toDateString() === $tomorrow
                        && ! $visita->notificacion_enviada
                    ) {
                        $visita->cliente?->notify(new PanelNotification(
                            'visita_un_dia_'.$visita->id,
                            'Visita mañana',
                            "Te recordamos que tienes una visita técnica mañana a las {$visita->hora_visita}.",
                            route('visitas'),
                            PanelNotification::VISIT_REMINDERS,
                        ));

                        $visita->forceFill(['notificacion_enviada' => true])->save();
                    }

                    $horaRecordatorio = $fechaVisita->setTime(8, 0);

                    if (
                        $fechaVisita->toDateString() === $today
                        && ! $visita->notificacion_dia_visita_enviada
                        && $now->greaterThanOrEqualTo($horaRecordatorio)
                    ) {
                        $visita->cliente?->notify(new PanelNotification(
                            'visita_hoy_'.$visita->id,
                            'Visita hoy',
                            "Hoy tienes una visita técnica programada para las {$visita->hora_visita}.",
                            route('visitas'),
                            PanelNotification::VISIT_REMINDERS,
                        ));

                        $visita->forceFill(['notificacion_dia_visita_enviada' => true])->save();
                    }
                }
            });
    }
}
