<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\compresor;
use Illuminate\Http\Request;

class compresorController extends Controller
{
    public function index()
    {
        $compresor = compresor::orderByDesc('id')->get();

        return response()->json($compresor, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'modelo' => 'required|string|max:255',
            'potencia' => 'required|string|max:255',
            'marca_id' => 'required|exists:marca_com,id',
        ]);

        $compresor = compresor::create([
            'modelo' => $validated['modelo'],
            'potencia' => $validated['potencia'],
            'marca_id' => $validated['marca_id'],
            'cliente_id' => $request->user()->getAuthIdentifier(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 201,
                'message' => 'Compresor vinculado exitosamente',
                'compresor' => $compresor,
            ], 201);
        }

        return redirect()->route('tracking')->with('success', 'Compresor vinculado exitosamente');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:compresor,id',
            'modelo' => 'required|string|max:255',
            'potencia' => 'required|string|max:255',
            'marca_id' => 'required|exists:marca_com,id',
        ]);

        $compresor = compresor::findOrFail($request->input('id'));
        $compresor->update($request->only(['modelo', 'potencia', 'marca_id']));

        return response()->json([
            'status' => 200,
            'message' => 'Compresor actualizado exitosamente',
            'compresor' => $compresor,
        ], 200);
    }
}
