<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\visita_tecnica;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class visitasController extends Controller
{
    public function index()
    {
        $visita = visita_tecnica::orderByDesc('id')->get();

        return response()->json($visita, 200);
    }

    public function store(Request $request)
    {
        $clienteId = $request->user()->getAuthIdentifier();
        $validated = $request->validate([
            'compresor_id' => [
                'required',
                Rule::exists('compresor', 'id')->where(
                    fn (Builder $query) => $query->where('cliente_id', $clienteId)
                ),
            ],
            'hora_visita' => ['required', 'date_format:H:i'],
            'fecha_visita' => ['required', 'date'],
            'observaciones' => ['nullable', 'string', 'max:255'],
            'motivo' => ['required', 'string', 'max:255'],
            'direcion' => ['required', 'string', 'max:255'],
            'tecnico_id' => ['required', 'exists:tecnico,id'],
        ]);

        $visita = visita_tecnica::create([
            ...$validated,
            'cliente_id' => $clienteId,
            'estado' => 'En espera',
            'modalidad' => 'Presencial',
            'user_id' => null,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 201,
                'message' => 'Visita técnica creada exitosamente',
                'data' => $visita,
            ], 201);
        }

        return redirect()->route('visitas')->with('success', 'Visita técnica creada exitosamente');
    }

    public function update(Request $request, visita_tecnica $visita): JsonResponse
    {
        $clienteId = $request->user()->getAuthIdentifier();
        abort_unless((int) $visita->cliente_id === (int) $clienteId, 404);

        $validated = $request->validate([
            'compresor_id' => [
                'required',
                Rule::exists('compresor', 'id')->where(
                    fn (Builder $query) => $query->where('cliente_id', $clienteId)
                ),
            ],
            'direcion' => ['required', 'string', 'max:255'],
            'motivo' => ['required', 'string', 'max:255'],
        ]);

        $visita->update($validated);

        return response()->json([
            'status' => 200,
            'message' => 'Visita técnica actualizada exitosamente',
            'data' => $visita,
        ]);
    }

    public function postpone(Request $request, visita_tecnica $visita): JsonResponse
    {
        $clienteId = $request->user()->getAuthIdentifier();
        abort_unless((int) $visita->cliente_id === (int) $clienteId, 404);

        $validated = $request->validate([
            'fecha_visita' => ['required', 'date'],
            'hora_visita' => ['required', 'date_format:H:i'],
        ]);

        $visita->update([
            ...$validated,
            'estado' => 'Pospuesta',
            'notificacion_enviada' => false,
            'notificacion_dia_visita_enviada' => false,
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Visita técnica pospuesta exitosamente',
            'data' => $visita,
        ]);
    }

    public function cancel(Request $request, visita_tecnica $visita): JsonResponse
    {
        $clienteId = $request->user()->getAuthIdentifier();
        abort_unless((int) $visita->cliente_id === (int) $clienteId, 404);

        $visita->update(['estado' => 'Cancelada']);

        return response()->json([
            'status' => 200,
            'message' => 'Visita técnica cancelada exitosamente',
            'data' => $visita,
        ]);
    }
}
