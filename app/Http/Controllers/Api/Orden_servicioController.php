<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OrdenServicioService;
use App\Models\orden_servicio;
use App\Models\inventario;
use App\Mail\ComprobanteSeguimiento;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Orden_servicioController extends Controller
{

    public function store(Request $request)
    {
        $datos = $request->validate([
            'compresor_id' => ['required', 'exists:compresor,id'],
            'tecnico_id' => ['required', 'exists:tecnico,id'],
            'motivo' => ['required', 'string', 'max:255'],
        ]);

        $fechaRecepcion = now();
        $seguimiento = orden_servicio::create([
            'codigo' => 'MCR' . random_int(100000, 999999) . '-' . $fechaRecepcion->format('dmy'),
            'compresor_id' => $datos['compresor_id'],
            'recibido_por' => $request->user()->id,
            'tecnico_id' => $datos['tecnico_id'],
            'fecha_recepcion' => $fechaRecepcion,
            'motivo' => $datos['motivo'],
            'estado' => 'recibido',
            'observaciones' => '',
        ]);

        if (!$request->wantsJson()) {
            return redirect()->back()->with('status', 'Seguimiento creado exitosamente');
        }

        return response()->json([
            'status'  => 201,
            'message' => 'Seguimiento creado exitosamente',
            'seguimiento' => $seguimiento,
        ], 201);
    }

    public function cambiarEstado(
        Request $request,
        int $id,
        OrdenServicioService $service
    ) {
        $datos = $request->validate([
            'estado' => ['required', 'in:diagnostico,esperando_aprobacion,en_proceso,pruebas,listo_para_retirar,entregado'],
            'observacion' => ['nullable', 'string', 'max:2000'],
            'diagnostico' => ['required_if:estado,esperando_aprobacion', 'nullable', 'string', 'max:255'],
            'fecha_prometida' => ['required_if:estado,esperando_aprobacion', 'nullable', 'date', 'after_or_equal:today'],
            'items' => ['required_if:estado,esperando_aprobacion,en_proceso', 'array', 'min:1'],
            'items.*.id' => ['required_with:items', 'integer', 'exists:inventario,id'],
            'items.*.cantidad' => ['required_with:items', 'integer', 'min:1'],
            'items.*.precio_key' => ['required_with:items', 'in:venta1,venta2,venta3,venta4'],
            'costo_final' => ['required_if:estado,en_proceso', 'nullable', 'numeric', 'min:0'],
            'ping_autorizacion' => ['nullable', 'string', 'max:4'],
            'monto_pagado' => ['required_if:estado,entregado', 'nullable', 'numeric', 'min:0'],
            'metodo_pago' => ['required_if:estado,entregado', 'nullable', 'string', 'max:50'],
        ]);

        $orden = $service->cambiarEstado(
            $id,
            $datos,
            $request->user()->id,
            $datos['ping_autorizacion'] ?? null
        );

        return response()->json([
            'status' => 200,
            'message' => 'El seguimiento se actualizó correctamente.',
            'seguimiento' => $orden,
        ]);
    }

    public function show(int $id)
    {
        $orden = orden_servicio::with(['compresor.cliente', 'tecnico', 'repuestos.inventario'])
            ->findOrFail($id);

        return response()->json($orden);
    }

    public function imprimirComprobante(int $id)
    {
        $seguimiento = orden_servicio::with([
            'compresor.cliente',
            'compresor.marca',
            'tecnico',
            'repuestos.inventario',
            'historial',
        ])->findOrFail($id);

        return Pdf::loadView('pdf.compresor-pdf', compact('seguimiento'))
            ->stream('Comprobante-' . $seguimiento->codigo . '.pdf');
    }

    public function enviarComprobante(int $id)
    {
        $seguimiento = orden_servicio::with(['compresor.cliente', 'compresor.marca', 'tecnico', 'repuestos.inventario'])
            ->findOrFail($id);
        $cliente = $seguimiento->compresor?->cliente;

        if (!$cliente || !$cliente->email) {
            return response()->json([
                'message' => 'El cliente de este seguimiento no tiene un correo registrado.',
            ], 422);
        }

        try {
            Mail::to($cliente->email)->send(new ComprobanteSeguimiento($seguimiento));
        } catch (\Throwable $exception) {
            Log::error('No se pudo enviar el comprobante del seguimiento.', [
                'seguimiento_id' => $seguimiento->id,
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'No se pudo enviar el comprobante por correo. Intenta nuevamente.',
            ], 500);
        }

        return response()->json([
            'message' => 'El comprobante se envió al correo del cliente.',
        ]);
    }

    public function buscarInventario(Request $request)
    {
        $datos = $request->validate([
            'query' => ['required', 'string', 'min:1', 'max:100'],
        ]);

        $items = inventario::query()
            ->where(function ($query) use ($datos) {
                $query->where('nombre', 'like', '%' . $datos['query'] . '%')
                    ->orWhere('codigo', 'like', '%' . $datos['query'] . '%');
            })
            ->orderByDesc('id')
            ->limit(12)
            ->get(['id', 'codigo', 'nombre', 'medida', 'cantidad', 'venta1', 'venta2', 'venta3', 'venta4']);

        return response()->json($items);
    }
}
