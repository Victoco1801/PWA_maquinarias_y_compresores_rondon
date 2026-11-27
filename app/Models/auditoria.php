<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class auditoria extends Model
{
    protected $table = 'auditorias';
    protected $primaryKey = 'id';
    protected $fillable = [
        'usuario_id',
        'accion',
        'entidad',
        'descripcion',
        'cantidad',
    ];

    public function usuario()
    {
        return $this->belongsTo(usuarios::class, 'usuario_id');
    }

    public function getUsuarioNombreAttribute(): string
    {
        return $this->usuario->name ?? (string) $this->usuario_id;
    }

    public function getDescripcionLegibleAttribute(): string
    {
        $descripcion = stripslashes((string) $this->descripcion);

        if (preg_match('/^(.*?a:\s*)(\d+)(.*)$/', $descripcion, $coincidencias)) {
            $nombre = null;
            $id = (int) $coincidencias[2];

            if ($this->entidad === 'inventario') {
                $nombre = inventario::find($id)?->nombre;
            } elseif ($this->entidad === 'cargo_inventario') {
                $nombre = CargoInventario::with('inventario')->find($id)?->inventario?->nombre;
            }

            if ($nombre) {
                $descripcion = $coincidencias[1] . $nombre . $coincidencias[3];
            }
        }

        return preg_replace_callback('/Cambios:\s*(\{.*\})$/', function ($coincidencias) {
            $cambios = json_decode(stripslashes($coincidencias[1]), true);

            if (!is_array($cambios)) {
                return 'Cambios: ' . trim($coincidencias[1], '{}');
            }

            $valores = [];
            foreach ($cambios as $campo => $valor) {
                $valores[] = $campo . ': ' . (is_scalar($valor) ? $valor : json_encode($valor));
            }

            return 'Cambios: ' . implode(', ', $valores);
        }, $descripcion) ?? $descripcion;
    }
}
