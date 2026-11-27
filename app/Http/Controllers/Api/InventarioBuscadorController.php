<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\inventario;

class InventarioBuscadorController extends Controller
{
    // Buscar items del inventario por nombre o código
    public function buscar(Request $request)
    {
        $query = $request->input('query');
        try {
            $items = inventario::where('nombre', 'like', "%$query%")
                ->orWhere('codigo', 'like', "%$query%")
                ->orderByDesc('id')
                ->get(['id', 'nombre', 'cantidad', 'venta1', 'venta2', 'venta3', 'venta4', 'codigo', 'medida']);
            return response()->json($items, 200);
        } catch (\Exception $e) {
            return response()->json([], 200);
        }
    }
}
