<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\cliente;

class CompresorBuscadorController extends Controller
{
    // Buscar cliente y compresores vinculados
    public function buscar(Request $request)
    {
        $query = $request->input('query');
        $clientes = cliente::where('identificacion', 'like', "%$query%")
            ->orWhere('razon_social', 'like', "%$query%")
            ->orWhere('email', 'like', "%$query%")
            ->with(['compresores' => function ($query) {
                $query->orderByDesc('id');
            }])
            ->orderByDesc('id')
            ->get();

        if ($clientes->isEmpty()) {
            return response()->json(['error' => 'No se encontró el cliente'], 404);
        }

        return response()->json($clientes->map(function ($cliente) {
            return [
                'id' => $cliente->id,
                'razon_social' => $cliente->razon_social,
                'nombre' => $cliente->razon_social ?? $cliente->nombre,
                'apellido' => $cliente->apellido ?? '',
                'tipo' => $cliente->tipo,
                'identificacion' => $cliente->identificacion,
                'compresores' => $cliente->compresores->map(function ($c) {
                    return [
                        'id' => $c->id,
                        'modelo' => $c->modelo,
                        'potencia' => $c->potencia,
                    ];
                }),
            ];
        }));
    }
}
