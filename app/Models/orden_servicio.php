<?php

namespace App\Models;

use App\Notifications\PanelNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class orden_servicio extends Model
{
    protected $table = 'orden_servicio';

    protected $primaryKey = 'id';

    protected $fillable = [
        'codigo',
        'compresor_id',
        'recibido_por',
        'tecnico_id',
        'fecha_recepcion',
        'motivo',
        'diagnostico',
        'estado',
        'prioridad',
        'costo_estimado',
        'costo_final',
        'fecha_prometida',
        'fecha_finalizacion',
        'fecha_entrega',
        'observaciones',
    ];

    public function compresor()
    {
        return $this->belongsTo(compresor::class, 'compresor_id');
    }

    public function tecnico()
    {
        return $this->belongsTo(tecnico::class, 'tecnico_id');
    }

    public function detalles()
    {
        return $this->hasMany(detalles_orden::class);
    }

    public function historial()
    {
        return $this->hasMany(historial_estado::class)
            ->orderBy('created_at');
    }

    public function ultimoHistorial(): HasOne
    {
        return $this->hasOne(historial_estado::class)->latestOfMany();
    }

    protected static function booted(): void
    {
        static::created(function (orden_servicio $orden): void {
            $orden->notificarCliente(
                'tracking_recibido_'.$orden->id,
                'Compresor recibido',
                "Recibimos tu compresor en el tracking {$orden->codigo}.",
                PanelNotification::TRACKING_UPDATES,
            );
        });

        static::updated(function (orden_servicio $orden): void {
            if (! $orden->wasChanged('estado')) {
                return;
            }

            $estado = (string) $orden->estado;
            $estadoLegible = ucfirst(str_replace('_', ' ', $estado));
            $marcaTiempo = $orden->updated_at?->timestamp ?? now()->timestamp;

            $orden->notificarCliente(
                "tracking_estado_{$orden->id}_{$marcaTiempo}",
                'Tracking actualizado',
                "El tracking {$orden->codigo} cambió a: {$estadoLegible}.",
                PanelNotification::TRACKING_UPDATES,
            );

            if (in_array($estado, ['listo_para_retirar', 'entregado'], true)) {
                $mensajeFinalizacion = $estado === 'listo_para_retirar'
                    ? "El servicio del tracking {$orden->codigo} terminó y está listo para retirar."
                    : "El servicio del tracking {$orden->codigo} fue completado y entregado.";

                $orden->notificarCliente(
                    "tracking_finalizado_{$orden->id}_{$estado}",
                    'Tracking finalizado',
                    $mensajeFinalizacion,
                    PanelNotification::TRACKING_UPDATES,
                );
            }
        });
    }

    private function notificarCliente(string $key, string $title, string $message, string $category): void
    {
        $cliente = $this->compresor()->with('cliente')->first()?->cliente;

        $cliente?->notify(new PanelNotification(
            $key,
            $title,
            $message,
            route('tracking'),
            $category,
        ));
    }

    public function repuestos()
    {
        return $this->hasMany(repuestos_orden::class);
    }
}
