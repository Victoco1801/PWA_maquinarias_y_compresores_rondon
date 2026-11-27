<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ComprobanteRecibo;
use App\Models\facturacion;
use App\Models\inventario as InventarioModel;
use App\Models\ReciboItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Validation\ValidationException;

class reciboController extends Controller
{
    public function crearPedidoOnline(Request $request): JsonResponse
    {
        $email = (string) $request->user()->email;
        $clienteExistente = DB::table('clientes')->where('email', $email)->first();
        $clienteId = $clienteExistente?->id;
        $uniqueClienteField = static function (string $field) use ($clienteId): Unique {
            $rule = Rule::unique('clientes', $field);

            if ($clienteId !== null) {
                $rule->ignore($clienteId);
            }

            return $rule;
        };

        $request->merge([
            'razon_social' => $request->user()->razon_social ?? $request->user()->name,
        ]);
        $validated = $request->validate([
            'razon_social' => ['required', 'string', 'max:100', $uniqueClienteField('razon_social')],
            'tipo' => ['required', Rule::in(['V', 'E', 'J', 'G'])],
            'identificacion' => ['required', 'string', 'regex:/^\d{1,8}$/', $uniqueClienteField('identificacion')],
            'telefono' => ['required', 'string', 'regex:/^0\d{10}$/', $uniqueClienteField('telefono')],
            'metodo_pago' => ['required', Rule::in(['pago movil', 'transferencia'])],
            'entrega' => ['required', Rule::in(['delivery', 'retiro en local'])],
            'direccion' => ['required_if:entrega,delivery', 'nullable', 'string', 'max:255'],
        ], [
            'telefono.regex' => 'Ingresa el teléfono completo con 11 dígitos, por ejemplo 04121234567.',
            'identificacion.regex' => 'La identificación debe contener únicamente números y tener máximo 8 dígitos.',
            'direccion.required_if' => 'Indica la dirección para realizar el delivery.',
        ]);

        $carrito = $request->session()->get('carrito', []);
        $seleccionados = $request->session()->get('carrito_seleccionados', []);
        $itemsSeleccionados = [];

        foreach ($carrito as $inventarioId => $cantidad) {
            if (! ($seleccionados[$inventarioId] ?? true)) {
                continue;
            }

            if (! is_numeric($inventarioId) || ! is_numeric($cantidad) || (int) $cantidad < 1) {
                throw ValidationException::withMessages([
                    'checkout' => 'El carrito contiene un producto o una cantidad no válida.',
                ]);
            }

            $itemsSeleccionados[(int) $inventarioId] = (int) $cantidad;
        }

        if ($itemsSeleccionados === []) {
            throw ValidationException::withMessages([
                'checkout' => 'Selecciona al menos un producto antes de continuar.',
            ]);
        }

        ksort($itemsSeleccionados);

        $resultado = DB::transaction(function () use ($validated, $email, $clienteExistente, $itemsSeleccionados): array {
            $items = [];
            $total = 0.0;

            foreach ($itemsSeleccionados as $inventarioId => $cantidad) {
                $producto = DB::table('inventario')
                    ->where('id', $inventarioId)
                    ->lockForUpdate()
                    ->first();

                if ($producto === null) {
                    throw ValidationException::withMessages([
                        'checkout' => 'Uno de los productos seleccionados ya no está disponible.',
                    ]);
                }

                if ((int) $producto->cantidad < $cantidad) {
                    throw ValidationException::withMessages([
                        'checkout' => "No hay suficiente inventario de {$producto->nombre} para completar el pedido.",
                    ]);
                }

                $precio = (float) $producto->venta1;
                $items[] = [
                    'id' => (int) $producto->id,
                    'nombre' => (string) $producto->nombre,
                    'codigo' => (string) $producto->codigo,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                ];
                $total += $precio * $cantidad;
            }

            $total = round($total, 2);
            $direccion = $validated['entrega'] === 'delivery'
                ? $validated['direccion']
                : ($clienteExistente->direccion ?? 'Retiro en local');
            $datosCliente = [
                'razon_social' => $validated['razon_social'],
                'tipo' => $validated['tipo'],
                'identificacion' => $validated['identificacion'],
                'linea' => substr($validated['telefono'], 0, 4),
                'telefono' => $validated['telefono'],
                'email' => $email,
                'direccion' => $direccion,
                'updated_at' => now(),
            ];

            if ($clienteExistente !== null) {
                DB::table('clientes')->where('id', $clienteExistente->id)->update($datosCliente);
                $clienteId = (int) $clienteExistente->id;
            } else {
                $datosCliente['created_at'] = now();
                $clienteId = (int) DB::table('clientes')->insertGetId($datosCliente);
            }

            $ultimoCodigo = DB::table('recibos')->whereNotNull('codigo')->max('codigo');
            $codigo = max(100, ((int) $ultimoCodigo) + 1);
            $observaciones = 'Método de entrega: '.$validated['entrega'];

            if ($validated['entrega'] === 'delivery') {
                $observaciones .= '. Dirección: '.$validated['direccion'];
            }

            $reciboId = DB::table('recibos')->insertGetId([
                'cliente_id' => $clienteId,
                'cotizacion_id' => null,
                'codigo' => $codigo,
                'total' => $total,
                'metodo_pago' => $validated['metodo_pago'],
                'monto_pendiente' => $total,
                'comprobante' => null,
                'observaciones' => $observaciones,
                'estado' => 'online',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($items as $item) {
                DB::table('recibo_items')->insert([
                    'recibo_id' => $reciboId,
                    'inventario_id' => $item['id'],
                    'cantidad' => $item['cantidad'],
                    'precio' => $item['precio'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('inventario')
                    ->where('id', $item['id'])
                    ->decrement('cantidad', $item['cantidad']);
            }

            return [
                'codigo' => str_pad((string) $codigo, 6, '0', STR_PAD_LEFT),
                'items' => $items,
                'total' => $total,
            ];
        });

        $horaLocal = now('America/Caracas')->hour;
        $saludo = $horaLocal < 12 ? 'Buenos días' : 'Buenas tardes';
        $lineasItems = array_map(
            fn (array $item): string => "- {$item['nombre']} ({$item['codigo']}) x {$item['cantidad']} - $".number_format($item['precio'] * $item['cantidad'], 2),
            $resultado['items'],
        );
        $lineasMensaje = [
            $saludo.',',
            '',
            'Nombre: '.$validated['razon_social'],
            'Identificación: '.$validated['tipo'].'-'.$validated['identificacion'],
            'Teléfono: '.$validated['telefono'],
            'Pedido: '.$resultado['codigo'],
            'Items:',
            ...$lineasItems,
            'Total: $'.number_format($resultado['total'], 2),
            'Forma de pago: '.$validated['metodo_pago'],
            'Forma de entrega: '.$validated['entrega'],
        ];

        if ($validated['entrega'] === 'delivery') {
            $lineasMensaje[] = 'Dirección: '.$validated['direccion'];
        }

        $whatsappUrl = 'https://wa.me/584124860828?text='.rawurlencode(implode("\n", $lineasMensaje));
        $idsComprados = array_keys($itemsSeleccionados);
        $carritoRestante = array_diff_key($carrito, array_fill_keys($idsComprados, true));
        $seleccionesRestantes = array_diff_key($seleccionados, array_fill_keys($idsComprados, true));
        $request->session()->put('carrito', $carritoRestante);
        $request->session()->put('carrito_seleccionados', $seleccionesRestantes);

        return response()->json([
            'codigo' => $resultado['codigo'],
            'whatsapp_url' => $whatsappUrl,
        ], 201);
    }

    public function store(Request $request)
    {
        $request->merge([
            'monto_pagado' => $request->input('monto_pagado', $request->input('monto_pago')),
        ]);

        $request->validate([
            'codigo' => 'nullable|numeric',
            'estado' => 'required|string|max:50',
            'metodo_pago' => 'required|string|max:50',
            'monto_pendiente' => 'required|numeric|min:0',
            'monto_base' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'monto_pagado' => 'required|numeric|min:0',
            'ping_autorizacion' => 'nullable|string|max:4',
            'observaciones' => '',
            'comprobante' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'cliente_id' => 'required|exists:clientes,id',
            'cotizacion_id' => 'nullable|integer|exists:cotizaciones,id',
            'recibo_id' => 'nullable|integer|exists:recibos,id',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:inventario,id',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio' => 'required|numeric|min:0',
        ]);

        $montoPagado = (float) $request->input('monto_pagado');
        $total = (float) $request->input('total');
        $reciboExistente = $request->filled('recibo_id')
            ? facturacion::findOrFail($request->input('recibo_id'))
            : null;
        $montoBase = (float) $request->input('monto_base', $total);

        if ($reciboExistente) {
            $montoBase = (float) $reciboExistente->monto_pendiente;
        }

        if ($montoBase <= 0) {
            $montoBase = $total;
        }

        if ($montoPagado > $montoBase) {
            return response()->json([
                'status' => 422,
                'message' => 'El monto a pagar excede el total. Por favor rectifique el monto.',
            ], 422);
        }

        if ($montoPagado < $montoBase) {
            if (! $this->pingValido($request->input('ping_autorizacion'))) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Se requiere un ping correcto para registrar un monto menor.',
                ], 422);
            }

            $request->merge([
                'estado' => 'cuenta por cobrar',
                'monto_pendiente' => number_format($montoBase - $montoPagado, 2, '.', ''),
            ]);
        } else {
            $request->merge(['estado' => 'pagado', 'monto_pendiente' => '0.00']);
        }

        $items = $request->input('items', []);

        $calculatedTotal = 0;
        foreach ($items as $item) {
            $cantidad = isset($item['cantidad']) ? intval($item['cantidad']) : 0;
            $precio = isset($item['precio']) ? floatval($item['precio']) : 0;
            $calculatedTotal += $cantidad * $precio;
        }

        if (round($calculatedTotal, 2) !== round(floatval($request->input('total')), 2)) {
            return response()->json([
                'status' => 422,
                'message' => 'El total enviado no coincide con el total calculado de los items.',
            ], 422);
        }

        if ($reciboExistente) {
            $comprobante = $reciboExistente->comprobante;
            if ($request->hasFile('comprobante')) {
                $nombre = $request->file('comprobante')->hashName();
                $request->file('comprobante')->move(public_path('comprobante-pago'), $nombre);
                $comprobante = 'comprobante-pago/'.$nombre;
            }

            $reciboExistente->update([
                'estado' => $request->input('estado'),
                'monto_pendiente' => $request->input('monto_pendiente', 0),
                'metodo_pago' => $request->input('metodo_pago'),
                'comprobante' => $comprobante,
                'observaciones' => $request->input('observaciones'),
            ]);

            return response()->json([
                'status' => 201,
                'message' => 'Recibo actualizado exitosamente',
                'codigo' => str_pad($reciboExistente->codigo, 6, '0', STR_PAD_LEFT),
                'data' => $reciboExistente->load('items'),
            ], 201);
        }

        $recibo = null;
        DB::beginTransaction();

        try {
            $comprobante = $request->hasFile('comprobante')
                ? tap($request->file('comprobante')->hashName(), function ($nombre) use ($request) {
                    $request->file('comprobante')->move(public_path('comprobante-pago'), $nombre);
                })
                : null;
            if ($comprobante !== null) {
                $comprobante = 'comprobante-pago/'.$comprobante;
            }
            $ultimoCodigo = facturacion::whereNotNull('codigo')->max('codigo');
            $codigo = max(100, ((int) $ultimoCodigo) + 1);

            $recibo = facturacion::create([
                'cliente_id' => $request->input('cliente_id'),
                'cotizacion_id' => $request->input('cotizacion_id') ?: null,
                'codigo' => $codigo,
                'total' => $request->input('total'),
                'metodo_pago' => $request->input('metodo_pago'),
                'monto_pendiente' => $request->input('monto_pendiente', 0),
                'comprobante' => $comprobante,
                'observaciones' => $request->input('observaciones'),
                'estado' => $request->input('estado'),
            ]);

            foreach ($items as $item) {
                $inventarioId = $item['id'];
                $cantidad = intval($item['cantidad']);
                $precio = floatval($item['precio']);

                $producto = InventarioModel::lockForUpdate()->findOrFail($inventarioId);

                if ($producto->cantidad < $cantidad) {
                    DB::rollBack();

                    return response()->json([
                        'status' => 422,
                        'message' => "No hay suficiente stock para el item: {$producto->nombre}.",
                    ], 422);
                }

                ReciboItem::create([
                    'recibo_id' => $recibo->id,
                    'inventario_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                ]);

                $producto->decrement('cantidad', $cantidad);
            }

            DB::commit();

            return response()->json([
                'status' => 201,
                'message' => 'Recibo creado exitosamente',
                'codigo' => str_pad($recibo->codigo, 6, '0', STR_PAD_LEFT),
                'data' => $recibo->load('items'),
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'message' => 'Error al crear la recibo: '.$e->getMessage(),
            ], 500);
        }
    }

    public function enviarCorreo(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:recibos,id',
        ]);

        $recibo = facturacion::with(['cliente', 'items.inventario'])->findOrFail($request->input('id'));
        $cliente = $recibo->cliente;

        if (! $cliente || empty($cliente->email)) {
            return response()->json([
                'status' => 422,
                'message' => 'No hay un correo asociado para este cliente.',
            ], 422);
        }

        try {
            Mail::to($cliente->email)->send(new ComprobanteRecibo($recibo));

            return response()->json([
                'status' => 200,
                'message' => 'Nota de entrega enviada por correo correctamente.',
            ], 200);
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar la nota de entrega por correo.', [
                'recibo_id' => $recibo->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 500,
                'message' => 'No se pudo enviar la nota de entrega por correo.',
            ], 500);
        }
    }

    private function pingValido(?string $ping): bool
    {
        return Auth::check() && $ping !== null && hash_equals((string) Auth::user()->ping, (string) $ping);
    }
}
