<?php

namespace App\Http\Controllers;

use App\Models\compresor;
use App\Models\tecnico;
use App\Models\visita_tecnica;
use Illuminate\Http\Request;

class visitasViewController extends Controller
{
    public function index(Request $request)
    {
        $clienteId = $request->user()->getAuthIdentifier();
        $visitas = visita_tecnica::with(['compresor', 'tecnico'])
            ->where('cliente_id', $clienteId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
        $tecnicos = tecnico::all();
        $compresores = compresor::query()
            ->where('cliente_id', $clienteId)
            ->orderByDesc('id')
            ->get();

        return view('visitas', compact('visitas', 'tecnicos', 'compresores'));
    }
}
