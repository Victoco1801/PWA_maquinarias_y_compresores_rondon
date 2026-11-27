<?php

namespace App\Http\Controllers;

use App\Models\categoriaItem;
use App\Models\inventario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class publicaController extends Controller
{
    public function index()
    {
        $productos = inventario::with(['proveedor', 'categoriaItem'])->orderByDesc('id')->get();
        $categorias = categoriaItem::orderByDesc('id')->get();

        return view('comerce.e-commerce', compact('productos', 'categorias'));
    }

    public function categoria()
    {
        $categorias = categoriaItem::orderByDesc('id')->get();
        $productos = inventario::with(['proveedor', 'categoriaItem'])->orderByDesc('id')->get();

        return view('comerce.categorias', compact('categorias', 'productos'));
    }

    public function ofertas()
    {
        $categorias = categoriaItem::orderByDesc('id')->get();
        $productos = inventario::with(['proveedor', 'categoriaItem'])->orderByDesc('id')->get();

        return view('comerce.ofertas', compact('categorias', 'productos'));
    }

    public function producto(int $id)
    {
        $producto = inventario::with(['proveedor', 'categoriaItem'])->findOrFail($id);

        return view('comerce.producto_view', compact('producto'));
    }

    public function pagar(Request $request): View
    {
        $cliente = $request->user();
        $cantidadesCarrito = $request->session()->get('carrito', []);
        $seleccionadosCarrito = $request->session()->get('carrito_seleccionados', []);
        $productosCarrito = inventario::query()
            ->whereIn('id', array_keys($cantidadesCarrito))
            ->orderByDesc('id')
            ->get()
            ->keyBy('id');

        return view('pagar', compact('cantidadesCarrito', 'seleccionadosCarrito', 'productosCarrito', 'cliente'));
    }

    public function agregarAlCarrito(Request $request, int $id): RedirectResponse
    {
        $producto = inventario::findOrFail($id);
        $validated = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $carrito = $request->session()->get('carrito', []);
        $cantidadActual = (int) ($carrito[$producto->id] ?? 0);
        $cantidadSolicitada = (int) $validated['cantidad'];

        if ($producto->cantidad < 1 || $cantidadActual + $cantidadSolicitada > $producto->cantidad) {
            throw ValidationException::withMessages([
                'cantidad' => 'La cantidad solicitada supera las unidades disponibles.',
            ]);
        }

        $carrito[$producto->id] = $cantidadActual + $cantidadSolicitada;
        $request->session()->put('carrito', $carrito);

        $seleccionados = $request->session()->get('carrito_seleccionados', []);
        $seleccionados[$producto->id] ??= true;
        $request->session()->put('carrito_seleccionados', $seleccionados);

        return back()->with('status', 'Producto agregado a tu bolsa y pendiente de pago.');
    }

    public function actualizarSeleccionCarrito(Request $request, int $id)
    {
        $validated = $request->validate([
            'seleccionado' => ['required', 'boolean'],
        ]);
        $carrito = $request->session()->get('carrito', []);

        abort_unless(array_key_exists($id, $carrito), 404);

        $seleccionados = $request->session()->get('carrito_seleccionados', []);
        $seleccionados[$id] = (bool) $validated['seleccionado'];
        $request->session()->put('carrito_seleccionados', $seleccionados);

        return response()->json(['seleccionado' => $seleccionados[$id]]);
    }

    public function eliminarDelCarrito(Request $request, int $id)
    {
        $carrito = $request->session()->get('carrito', []);
        abort_unless(array_key_exists($id, $carrito), 404);

        unset($carrito[$id]);
        $request->session()->put('carrito', $carrito);

        $seleccionados = $request->session()->get('carrito_seleccionados', []);
        unset($seleccionados[$id]);
        $request->session()->put('carrito_seleccionados', $seleccionados);

        return back()->with('status', 'Producto eliminado del carrito.');
    }
}
