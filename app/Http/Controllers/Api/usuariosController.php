<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\cliente;
use App\Models\usuarios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class usuariosController extends Controller
{
    public function index()
    {
        $usuarios = usuarios::orderByDesc('id')->get();

        return response()->json($usuarios, 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:3', 'max:100', 'unique:clientes,razon_social'],
            'email' => ['required', 'email', 'max:255', 'unique:clientes,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'tipo' => ['required', Rule::in(['V', 'E', 'J', 'G'])],
            'identificacion' => ['required', 'regex:/^\d{1,8}$/', 'unique:clientes,identificacion'],
            'linea' => ['required', Rule::in(['0412', '0422', '0414', '0424', '0416', '0426'])],
            'telefono' => [
                'bail',
                'required',
                'regex:/^\d{7}$/',
                function (string $attribute, mixed $value, \Closure $fail) use ($request): void {
                    $telefonoCompleto = (string) $request->input('linea').(string) $value;

                    if (cliente::query()->where('telefono', $telefonoCompleto)->exists()) {
                        $fail('Este número de teléfono ya está registrado.');
                    }
                },
            ],
            'direccion' => ['required', 'string', 'max:255'],
        ], [
            'name.unique' => 'Este nombre o razón social ya está registrado.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'identificacion.unique' => 'Esta identificación ya está registrada.',
        ]);

        if ($validator->fails()) {
            $data = [
                'message' => 'Error en la validación de los datos',
                'errors' => $validator->errors(),
                'status' => 422,
            ];

            return response()->json($data, 422);
        }

        $cliente = cliente::create([
            'razon_social' => $request->name,
            'tipo' => $request->tipo,
            'identificacion' => $request->identificacion,
            'linea' => $request->linea,
            'telefono' => $request->linea.$request->telefono,
            'email' => $request->email,
            'direccion' => $request->direccion,
            'password' => $request->password,
        ]);

        if (! $cliente) {
            $data = [
                'message' => 'Error al crear el cliente',
                'status' => 500,
            ];

            return response()->json($data, 500);
        }

        $data = [
            'message' => 'Cliente creado exitosamente',
            'cliente' => $cliente,
            'status' => 201,
        ];

        return response()->json($data, 201);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:usuarios,id',
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:usuarios,email,'.$request->id,
            'rol_id' => 'required|exists:rol,id',
            'password' => 'nullable|string|min:8|confirmed',
            'ping' => 'nullable|string|min:4',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error en la validación de los datos',
                'errors' => $validator->errors(),
                'status' => 400,
            ], 400);
        }

        $usuario = usuarios::find($request->id);
        if (! $usuario) {
            return response()->json([
                'message' => 'Usuario no encontrado',
                'status' => 404,
            ], 404);
        }

        $usuario->name = $request->name;
        $usuario->email = $request->email;
        if (strtolower((string) optional($usuario->rol)->nombre) !== 'administrador') {
            $usuario->rol_id = $request->rol_id;
        }
        if ($request->filled('password')) {
            $usuario->password = bcrypt($request->password);
        }
        if ($request->filled('ping')) {
            $usuario->ping = $request->ping;
        }
        $usuario->save();

        return response()->json([
            'message' => 'Usuario actualizado exitosamente',
            'status' => 201,
            'usuario' => $usuario,
        ], 201);
    }

    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:usuarios,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error en la validación de los datos',
                'errors' => $validator->errors(),
                'status' => 400,
            ], 400);
        }

        $usuario = usuarios::find($request->id);
        if (! $usuario) {
            return response()->json([
                'message' => 'Usuario no encontrado',
                'status' => 404,
            ], 404);
        }

        $usuario->delete();

        return response()->json([
            'message' => 'Usuario eliminado exitosamente',
            'status' => 200,
        ], 200);
    }
}
