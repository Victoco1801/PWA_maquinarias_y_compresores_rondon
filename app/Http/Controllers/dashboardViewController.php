<?php

namespace App\Http\Controllers;

use App\Models\inventario;
use App\Models\visita_tecnica;
use Illuminate\Http\Request;

class dashboardViewController extends Controller
{
    public function index(Request $request)
    {
        $clienteId = $request->user()->getAuthIdentifier();
        $visita = visita_tecnica::with('compresor')
            ->where('cliente_id', $clienteId)
            ->whereIn('estado', ['Pendiente', 'Validada'])
            ->orderByDesc('fecha_visita')
            ->first();
        $repuestosDestacados = inventario::query()
            ->latest('created_at')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('dashboard', compact('visita', 'repuestosDestacados'));
    }
}
