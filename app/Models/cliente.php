<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class cliente extends Authenticatable
{
    use Notifiable;

    protected $table = 'clientes';

    protected $primaryKey = 'id';

    protected $fillable = [
        'razon_social',
        'tipo',
        'identificacion',
        'telefono',
        'linea',
        'email',
        'direccion',
        'password',
        'notification_preferences',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'notification_preferences' => 'array',
        ];
    }

    public function receivesNotification(string $category): bool
    {
        return (bool) ($this->notification_preferences[$category] ?? true);
    }

    public function cotizaciones()
    {
        return $this->hasMany(cotizaciones::class, 'cliente_id');
    }

    public function prestamos()
    {
        return $this->hasMany(prestamos::class, 'cliente_id');
    }

    public function visitasTecnicas()
    {
        return $this->hasMany(visita_tecnica::class, 'cliente_id');
    }

    public function compresores()
    {
        return $this->hasMany(compresor::class, 'cliente_id');
    }

    public function ordenesServicio(): HasManyThrough
    {
        return $this->hasManyThrough(orden_servicio::class, compresor::class, 'cliente_id', 'compresor_id');
    }

    public function preAlertas(): HasMany
    {
        return $this->hasMany(PreAlerta::class, 'cliente_id');
    }
}
