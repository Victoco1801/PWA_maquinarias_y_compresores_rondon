<?php

namespace App\Http\Controllers;

use App\Models\cliente;
use App\Models\compresor;
use App\Models\orden_servicio;
use App\Models\PreAlerta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class trackingViewController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
        ]);
        $codigoBuscado = trim($validated['q'] ?? '');
        $clienteId = $request->user()->getAuthIdentifier();

        $consultaOrdenes = orden_servicio::query()
            ->with(['compresor', 'ultimoHistorial'])
            ->whereHas('compresor', function (Builder $query) use ($clienteId): void {
                $query->where('cliente_id', $clienteId);
            });

        if ($codigoBuscado !== '') {
            $consultaOrdenes->where('codigo', $codigoBuscado);
        }

        $avancePorEstado = [
            'recibido' => 10,
            'diagnostico' => 20,
            'esperando_aprobacion' => 35,
            'en_proceso' => 60,
            'pruebas' => 80,
            'listo_para_retirar' => 100,
            'entregado' => 100,
        ];

        $ordenes = $consultaOrdenes
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(static function (orden_servicio $orden) use ($avancePorEstado): array {
                $estadoActual = $orden->ultimoHistorial?->estado_nuevo ?? $orden->estado;
                $estaLista = in_array($estadoActual, ['listo_para_retirar', 'entregado'], true);
                $estaEnReparacion = in_array($estadoActual, ['en_proceso', 'pruebas'], true);

                return [
                    'orden' => $orden,
                    'estadoActual' => $estadoActual,
                    'avance' => $avancePorEstado[$estadoActual] ?? null,
                    'claseTarjeta' => $estaLista
                        ? 'equipo-card--listo'
                        : ($estaEnReparacion ? 'equipo-card--en-reparacion' : 'equipo-card--en-diagnostico'),
                    'claseEstado' => $estaLista
                        ? 'estado--listo'
                        : ($estaEnReparacion ? 'estado--en-reparacion' : 'estado--en-diagnostico'),
                ];
            });

        $preAlertas = PreAlerta::query()
            ->with(['compresor.marca'])
            ->where('cliente_id', $clienteId)
            ->latest()
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $compresores = compresor::query()
            ->with('marca')
            ->where('cliente_id', $clienteId)
            ->orderBy('modelo')
            ->get();

        return view('tracking', compact('ordenes', 'compresores', 'codigoBuscado', 'preAlertas'));
    }

    public function buscar(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
        ]);
        $codigoBuscado = trim($validated['q'] ?? '');
        $clienteId = $request->user()->getAuthIdentifier();

        $consultaOrdenes = orden_servicio::query()
            ->with(['compresor', 'historial'])
            ->whereHas('compresor', function (Builder $query) use ($clienteId): void {
                $query->where('cliente_id', $clienteId);
            });

        if ($codigoBuscado !== '') {
            $consultaOrdenes->where('codigo', $codigoBuscado);
        } else {
            $consultaOrdenes->where('estado', '!=', 'entregado');
        }

        $avancePorEstado = [
            'recibido' => 10,
            'diagnostico' => 20,
            'esperando_aprobacion' => 35,
            'en_proceso' => 60,
            'pruebas' => 80,
            'listo_para_retirar' => 100,
            'entregado' => 100,
        ];

        $ordenes = $consultaOrdenes
            ->orderByDesc('id')
            ->get()
            ->map(static function (orden_servicio $orden) use ($avancePorEstado): array {
                $estadoActual = $orden->historial->last()?->estado_nuevo ?? $orden->estado;
                $estaLista = in_array($estadoActual, ['listo_para_retirar', 'entregado'], true);
                $estaEnReparacion = in_array($estadoActual, ['en_proceso', 'pruebas'], true);

                return [
                    'orden' => $orden,
                    'estadoActual' => $estadoActual,
                    'avance' => $avancePorEstado[$estadoActual] ?? null,
                    'claseTarjeta' => $estaLista
                        ? 'equipo-card--listo'
                        : ($estaEnReparacion ? 'equipo-card--en-reparacion' : 'equipo-card--en-diagnostico'),
                    'claseEstado' => $estaLista
                        ? 'estado--listo'
                        : ($estaEnReparacion ? 'estado--en-reparacion' : 'estado--en-diagnostico'),
                ];
            });

        return view('seguimiento.tracking', compact('ordenes', 'codigoBuscado'));
    }

    public function create(Request $request): View
    {
        return $this->index($request)->with('showPreAlertForm', true);
    }

    public function store(Request $request): RedirectResponse
    {
        $cliente = cliente::query()->findOrFail($request->user()->getAuthIdentifier());
        $validated = $request->validate([
            'compresor_id' => [
                'required',
                Rule::exists('compresor', 'id')->where('cliente_id', $cliente->getKey()),
            ],
            'necesidad' => ['required', Rule::in(['reparacion', 'mantenimiento', 'diagnostico'])],
            'descripcion' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', 'array', 'max:4'],
            'image.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'fecha_llegada' => ['nullable', 'date'],
            'modo_retiro' => ['required', Rule::in(['taller', 'retiro'])],
        ]);

        $imagePaths = [];

        try {
            $imageDirectory = public_path('pre-alertas');
            File::ensureDirectoryExists($imageDirectory);

            foreach ($request->file('image', []) as $image) {
                $imageName = $image->hashName();
                $image->move($imageDirectory, $imageName);

                $imagePaths[] = 'pre-alertas/'.$imageName;
            }

            PreAlerta::query()->create([
                'cliente_id' => $cliente->getKey(),
                'compresor_id' => $validated['compresor_id'],
                'necesidad' => $validated['necesidad'],
                'descripcion' => $validated['descripcion'],
                'image' => $imagePaths === [] ? null : $imagePaths,
                'fecha_llegada' => $validated['fecha_llegada'] ?? null,
                'modo_retiro' => $validated['modo_retiro'],
            ]);
        } catch (Throwable $exception) {
            if ($imagePaths !== []) {
                File::delete(array_map(
                    static fn (string $imagePath): string => public_path($imagePath),
                    $imagePaths,
                ));
            }

            throw $exception;
        }

        return redirect()
            ->route('tracking')
            ->with('prealerta_success', 'Tu pre-alerta fue registrada correctamente.');
    }
}
