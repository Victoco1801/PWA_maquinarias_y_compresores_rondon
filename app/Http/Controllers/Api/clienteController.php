<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\cliente;

class clienteController extends Controller
{
   public function buscar(Request $request)
    {
        $query = trim($request->input('query'));

        if (empty($query)) {
            return response()->json([]);
        }

        $clientes = cliente::where('identificacion', 'like', "%{$query}%")
            ->orWhere('razon_social', 'like', "%{$query}%")
            ->orderByDesc('id')
            ->take(12)
            ->get();

        return response()->json($clientes, 200);
    }
    
    public function index(){
        $cliente = cliente::orderByDesc('id')->get();
        return response()->json($cliente, 200);
    }

    public function store(Request $request)
    {
        // 1. Validar los datos que vienen del formulario
        $request->validate([
            'razon_social'   => 'required|string|max:255',
            'tipo'           => 'required|string|max:255',
            'identificacion' => 'required|string|max:255',
            'linea'          => 'required|string|max:255',
            'telefono'       => 'required|string|max:255',
            'email'          => 'required|email|max:255',
            'direccion'      => 'required|string|max:255',
        ]);

        // 2. Guardar el cliente en la base de datos
        // (Ajusta esto según cómo se llame tu Modelo o si usas DB::table)
        $cliente = cliente::create([
            'razon_social'   => $request->input('razon_social'),
            'tipo'           => $request->input('tipo'),
            'identificacion' => $request->input('identificacion'),
            'linea'          => $request->input('linea'),
            'telefono'       => $request->input('telefono'),
            'email'          => $request->input('email'),
            'direccion'      => $request->input('direccion'),
        ]);

        if (!$request->wantsJson()) {
            return redirect()->back()->with('status', 'Cliente creado exitosamente');
        }

        return response()->json([
            'status'  => 201,
            'message' => 'Cliente creado exitosamente',
            'cliente' => $cliente,
        ], 201);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'             => 'required|integer|exists:clientes,id',
            'razon_social'   => 'required|string|max:255',
            'tipo'           => 'required|string|max:255',
            'identificacion' => 'required|string|max:255',
            'linea'          => 'required|string|max:255',
            'telefono'       => 'nullable|string|max:255',
            'email'          => 'required|email|max:255',
            'direccion'      => 'nullable|string|max:255',
        ]);

        $cliente = cliente::find($request->input('id'));
        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $cliente->razon_social = $request->input('razon_social');
        $cliente->tipo = $request->input('tipo');
        $cliente->identificacion = $request->input('identificacion');
        $cliente->linea = $request->input('linea');
        $cliente->telefono = $request->input('telefono');
        $cliente->email = $request->input('email');
        $cliente->direccion = $request->input('direccion');
        $cliente->save();

        if (!$request->wantsJson()) {
            return redirect()->back()->with('status', 'Cliente actualizado exitosamente');
        }

        return response()->json([
            'status' => 200,
            'message' => 'Cliente actualizado exitosamente',
            'cliente' => $cliente,
        ], 200);
    }
}
