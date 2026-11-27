<?php

namespace App\Http\Controllers;

use App\Models\compresor;
use App\Models\marca;
use Illuminate\Http\Request;

class equiposViewController extends Controller
{
    public function index(Request $request)
    {
        $compresores = compresor::with('marca')
            ->where('cliente_id', $request->user()->getAuthIdentifier())
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
        $marcas = marca::all();

        return view('equipos', compact('compresores', 'marcas'));
    }
}
