<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\categoriaItem;
use App\Models\inventario;

class inventarioController extends Controller
{
    public function index(){
        $inventario = inventario::orderByDesc('id')->get();
        return response()->json($inventario, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo'             => 'nullable|string|max:255',
            'medida'             => 'required|string|max:255',
            'nombre'             => 'required|string|max:255',
            'cantidad'           => 'required|integer',
            'costo'              => 'required|numeric',
            'venta1'             => 'required|numeric',
            'venta2'             => 'required|numeric',
            'venta3'             => '',
            'venta4'             => '',
            'stock_minimo'       => 'required|integer',
            'stock_maximo'       => 'required|integer',
            'descripcion'        => 'nullable|string',
            'categoria_item_id'  => 'required|exists:categoria_item,id',
            'proveedor_id'       => 'required|exists:proveedor,id',
        ]);

        $categoria = categoriaItem::find($request->input('categoria_item_id'));
        $codigoProducto = $this->resolveCodigoProducto($request->input('codigo'), $categoria);

        inventario::create([
            'codigo'             => $codigoProducto,
            'medida'             => $request->input('medida'),
            'nombre'             => $request->input('nombre'),
            'descripcion'        => $request->input('descripcion'),
            'cantidad'           => $request->input('cantidad'),
            'costo'              => $request->input('costo'),
            'venta1'             => $request->input('venta1'),
            'venta2'             => $request->input('venta2'),
            'venta3'             => $request->input('venta3'),
            'venta4'             => $request->input('venta4'),
            'stock_minimo'       => $request->input('stock_minimo'),
            'stock_maximo'       => $request->input('stock_maximo'),
            'categoria_item_id'  => $request->input('categoria_item_id'),
            'proveedor_id'       => $request->input('proveedor_id')
        ]);

        return response()->json([
            'status'  => 201,
            'message' => 'Inventario creado exitosamente'
        ], 201);
    }

    private function resolveCodigoProducto(?string $codigo, ?categoriaItem $categoria): string
    {
        $codigoIngresado = trim((string) $codigo);

        if ($categoria) {
            $prefijoCategoria = strtoupper(trim((string) $categoria->codigo));

            if ($codigoIngresado === '' || $codigoIngresado === $prefijoCategoria) {
                $prefijoCategoria = $prefijoCategoria !== '' ? $prefijoCategoria : 'ITEM';

                $ultimoNumero = inventario::where('categoria_item_id', $categoria->id)
                    ->whereNotNull('codigo')
                    ->get(['codigo'])
                    ->reduce(function (?int $maximo, $producto) use ($prefijoCategoria): ?int {
                        if (preg_match('/^' . preg_quote($prefijoCategoria, '/') . '-?(\d+)$/', strtoupper((string) $producto->codigo), $coincidencias)) {
                            $numero = (int) $coincidencias[1];
                            return $maximo === null || $numero > $maximo ? $numero : $maximo;
                        }

                        return $maximo;
                    }, 0);

                $nextNumber = $ultimoNumero + 1;
                $padded = str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
                return $prefijoCategoria . '-' . $padded;
            }
        }

        return $codigoIngresado !== '' ? $codigoIngresado : 'ITEM';
    }

    public function ajuste (Request $request, $id)
    {        
        // 1. Validar los datos que vienen del formulario
        $request->validate([
            'cantidad'           => 'required|integer',
            'costo'              => 'required|numeric',
            'venta'              => 'required|numeric',
            'stock_minimo'       => 'required|integer',
            'stock_maximo'       => 'required|integer',
        ]);

        // 2. Guardar el cliente en la base de datos
        // (Ajusta esto según cómo se llame tu Modelo o si usas DB::table)
        $producto = inventario::findOrFail($id);
        $producto->update([
            'cantidad'           => $request->input('cantidad'),
            'costo'              => $request->input('costo'),
            'venta'              => $request->input('venta'),
            'stock_minimo'       => $request->input('stock_minimo'),
            'stock_maximo'       => $request->input('stock_maximo'),
        ]);

        return response()->json([
            'status'  => 200,
            'message' => 'Inventario actualizado exitosamente'
        ], 200);
    }

    public function update(Request $request)
{
    $request->validate([
        'id'                 => 'required|exists:inventario,id',
        'codigo'             => 'required|string|max:255',
        'medida'             => 'required|string|max:255',
        'nombre'             => 'required|string|max:255',
        'cantidad'           => 'required|integer',
        'costo'              => 'required|numeric',
        'venta1'             => 'required|numeric',
        'venta2'             => 'required|numeric',
        'venta3'             => 'required|numeric',
        'venta4'             => 'required|numeric',
        'stock_minimo'       => 'required|integer',
        'stock_maximo'       => 'required|integer',
        'descripcion'        => 'nullable|string',
        'categoria_item_id'  => 'required|exists:categoria_item,id',
        'proveedor_id'       => 'required|exists:proveedor,id',
    ]);

    $producto = inventario::findOrFail($request->input('id'));

    $producto->update([
        'codigo'             => $request->input('codigo'),
        'medida'             => $request->input('medida'),
        'nombre'             => $request->input('nombre'),
        'descripcion'        => $request->input('descripcion'),
        'cantidad'           => $request->input('cantidad'),
        'costo'              => $request->input('costo'),
        'venta1'             => $request->input('venta1'),
        'venta2'             => $request->input('venta2'),
        'venta3'             => $request->input('venta3'),
        'venta4'             => $request->input('venta4'),
        'stock_minimo'       => $request->input('stock_minimo'),
        'stock_maximo'       => $request->input('stock_maximo'),
        'categoria_item_id'  => $request->input('categoria_item_id'),
        'proveedor_id'       => $request->input('proveedor_id'),
    ]);

    return response()->json([
        'status'  => 200,
        'message' => 'Inventario actualizado exitosamente'
    ], 200);
}

    public function storeCategoria(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:255',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $categoria = categoriaItem::create([
            'nombre' => $request->input('nombre'),
            'codigo' => $request->input('codigo'),
            'descripcion' => $request->input('descripcion'),
        ]);

        return response()->json([
            'status' => 201,
            'message' => 'Categoría creada exitosamente',
            'categoria' => $categoria,
        ], 201);
    }

    public function destroy($id)
    {
        $producto = inventario::findOrFail($id);
        $producto->delete();

        return response()->json([
            'status'  => 200,
            'message' => 'Producto eliminado exitosamente'
        ], 200);
    }
};
