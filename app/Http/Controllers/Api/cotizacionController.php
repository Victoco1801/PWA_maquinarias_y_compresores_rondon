<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\cotizaciones;
use App\Models\inventario as InventarioModel;
use App\Models\CotizacionItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Mail\ComprobanteCotizacion;

class cotizacionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id'    => 'required|integer|exists:clientes,id',
            'total'         => 'required|numeric|min:0',
            'observaciones' => 'nullable|string',
            'estado'        => 'required|string|max:50',
            'items'         => 'required|array|min:1',
            'items.*.id'    => 'required|integer|exists:inventario,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio'    => 'required|numeric|min:0',
            'items.*.precio_key' => 'nullable|in:venta1,venta2,venta3,venta4',
            'ping_autorizacion' => 'nullable|string|max:4',
        ]);

        $items = $request->input('items', []);

        $calculatedTotal = 0;
        foreach ($items as $item) {
            $cantidad = isset($item['cantidad']) ? intval($item['cantidad']) : 0;
            $precio = isset($item['precio']) ? floatval($item['precio']) : 0;
            $producto = InventarioModel::find($item['id']);
            $precioKey = $item['precio_key'] ?? 'venta1';
            $precioOriginal = (float) $producto->{$precioKey};

            if (round($precio, 2) !== round($precioOriginal, 2) && !$this->pingValido($request->input('ping_autorizacion'))) {
                return response()->json([
                    'status' => 422,
                    'message' => 'El ping no es correcto para modificar el precio del item.',
                ], 422);
            }
            $calculatedTotal += $cantidad * $precio;
        }

        if (round($calculatedTotal, 2) !== round(floatval($request->input('total')), 2)) {
            if (!$this->pingValido($request->input('ping_autorizacion'))) {
                return response()->json([
                    'status' => 422,
                    'message' => 'El ping no es correcto para modificar el monto total.',
                ], 422);
            }

            $totalAutorizado = true;
        } else {
            $totalAutorizado = false;
        }

        if ($totalAutorizado && $request->input('total') < 0) {
            return response()->json([
                'status' => 422,
                'message' => 'El total de la cotización no puede ser negativo.'
            ], 422);
        }

        $cotizacion = null;
        DB::beginTransaction();

        try {
            $cotizacion = cotizaciones::create([
                'cliente_id'    => $request->input('cliente_id'),
                'total'         => $request->input('total'),
                'observaciones' => $request->input('observaciones'),
                'estado'        => $request->input('estado'),
            ]);

            foreach ($items as $item) {
                CotizacionItem::create([
                    'cotizacion_id' => $cotizacion->id,
                    'inventario_id' => $item['id'],
                    'cantidad'      => intval($item['cantidad']),
                    'precio'        => floatval($item['precio']),
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => 201,
                'message' => 'Cotización creada exitosamente',
                'data'    => $cotizacion->load('items'),
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'message' => 'Error al crear la cotización: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function verificarPing(Request $request)
    {
        $request->validate([
            'ping' => 'required|string|max:4',
        ]);

        return response()->json([
            'status' => 200,
            'correcto' => $this->pingValido($request->input('ping')),
        ]);
    }

    private function pingValido(?string $ping): bool
    {
        return Auth::check() && $ping !== null && hash_equals((string) Auth::user()->ping, (string) $ping);
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'id'            => 'required|integer|exists:cotizaciones,id',
            'cliente_id'    => 'required|integer|exists:clientes,id',
            'total'         => 'required|numeric|min:0',
            'observaciones' => 'nullable|string',
            'estado'        => 'required|string|max:50',
            'items'         => 'required|array|min:1',
            'items.*.id'    => 'required|integer|exists:inventario,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio'    => 'required|numeric|min:0',
            'ping_autorizacion' => 'nullable|string|max:4',
        ]);

        $cotizaciones = cotizaciones::findOrFail($request->input('id'));

        if (strtolower($cotizaciones->estado) === 'validada') {
            return response()->json([
                'status' => 422,
                'message' => 'No se puede editar una cotización ya validada.',
            ], 422);
        }

        $pingAutorizado = $this->pingValido($request->input('ping_autorizacion'));
        $itemsOriginales = $cotizaciones->items()->get()->keyBy('inventario_id');
        $totalCalculado = 0;

        foreach ($request->input('items') as $item) {
            $totalCalculado += (int) $item['cantidad'] * (float) $item['precio'];
            $itemOriginal = $itemsOriginales->get($item['id']);

            if ($itemOriginal && (
                (int) $item['cantidad'] !== (int) $itemOriginal->cantidad
                || round((float) $item['precio'], 2) !== round((float) $itemOriginal->precio, 2)
            ) && !$pingAutorizado) {
                return response()->json([
                    'status' => 422,
                    'message' => 'El ping no es correcto para modificar la cantidad o el precio del item.',
                ], 422);
            }
        }

        if (round($totalCalculado, 2) !== round((float) $request->input('total'), 2) && !$pingAutorizado) {
            return response()->json([
                'status' => 422,
                'message' => 'El ping no es correcto para modificar el monto total.',
            ], 422);
        }

        DB::transaction(function () use ($request, $cotizaciones) {
            $cotizaciones->update([
                'cliente_id' => $request->input('cliente_id'),
                'total' => $request->input('total'),
                'observaciones' => $request->input('observaciones'),
                'estado' => $request->input('estado'),
            ]);

            $itemsActuales = $cotizaciones->items()->get()->keyBy('inventario_id');
            $idsRecibidos = [];

            foreach ($request->input('items') as $item) {
                $cantidadNueva = (int) $item['cantidad'];
                $cotizaciones->items()->updateOrCreate(
                    ['inventario_id' => $item['id']],
                    ['cantidad' => $cantidadNueva, 'precio' => $item['precio']]
                );
                $idsRecibidos[] = $item['id'];
            }

            $cotizaciones->items()->whereNotIn('inventario_id', $idsRecibidos)->get()->each(function ($item) {
                $item->delete();
            });
        });

        if (!$request->wantsJson()) {
            return redirect()->back()->with('status', 'Cotización actualizada exitosamente');
        }

        return response()->json([
            'status' => 200,
            'message' => 'Cotización actualizada exitosamente',
            'cotizacion' => $cotizaciones,
        ], 200);
    }

    public function validar(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:cotizaciones,id',
            'enviar_correo' => 'nullable|boolean',
        ]);

        $cotizacion = cotizaciones::with('cliente', 'items.inventario')->find($request->input('id'));

        if (!$cotizacion) {
            return response()->json(['message' => 'Cotización no encontrada'], 404);
        }

        try {
            if (strtolower($cotizacion->estado) === 'validada' && $cotizacion->codigo !== null) {
                return response()->json([
                    'status' => 422,
                    'message' => 'La cotización ya está validada con el código ' . str_pad($cotizacion->codigo, 6, '0', STR_PAD_LEFT) . '.',
                ], 422);
            }

            $ultimoCodigo = cotizaciones::whereNotNull('codigo')->max('codigo');
            $cotizacion->codigo = max(100, ((int) $ultimoCodigo) + 1);
            $cotizacion->estado = 'Validada';
            $cotizacion->save();

            $enviarCorreo = $request->boolean('enviar_correo', false);
            $correoEnviado = false;
            $cliente = $cotizacion->cliente;

            if ($enviarCorreo && $cliente && !empty($cliente->email)) {
                try {
                    Mail::to($cliente->email)->send(new ComprobanteCotizacion($cotizacion));
                    $correoEnviado = true;
                } catch (\Throwable $mailException) {
                    Log::warning('No se pudo enviar el comprobante de cotización.', [
                        'cotizacion_id' => $cotizacion->id,
                        'error' => $mailException->getMessage(),
                    ]);
                }
            }

            if ($enviarCorreo && !$correoEnviado) {
                $mensaje = 'Cotización validada. No fue posible enviar el correo.';
            } elseif ($enviarCorreo) {
                $mensaje = 'Cotización validada y correo enviado.';
            } else {
                $mensaje = 'Cotización validada.';
            }

            return response()->json([
                'status' => 200,
                'message' => $mensaje,
                'codigo' => str_pad($cotizacion->codigo, 6, '0', STR_PAD_LEFT),
                'cotizacion' => $cotizacion,
            ], 200);
            
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error al validar la cotización: ' . $e->getMessage(),
            ], 500);
        }
    }
};

