<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreAlerta extends Model
{
    protected $table = 'pre_alertas';

    protected $fillable = [
        'cliente_id',
        'compresor_id',
        'necesidad',
        'descripcion',
        'image',
        'fecha_llegada',
        'modo_retiro',
    ];

    protected function casts(): array
    {
        return [
            'image' => 'array',
            'fecha_llegada' => 'date',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(cliente::class, 'cliente_id');
    }

    public function compresor(): BelongsTo
    {
        return $this->belongsTo(compresor::class, 'compresor_id');
    }
}
