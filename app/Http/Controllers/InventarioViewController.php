<?php

namespace App\Http\Controllers;

use App\Models\CargoInventario;
use App\Models\categoriaItem;
use App\Models\CompraInventario;
use App\Models\inventario;
use App\Models\proveedor;
use Illuminate\View\View;

class InventarioViewController extends Controller
{
    public function index(): View
    {
        $productos = inventario::with(['proveedor', 'categoriaItem'])
            ->orderByDesc('id')
            ->get();
        $categorias = categoriaItem::orderByDesc('id')->get();
        $proveedores = proveedor::orderByDesc('id')->get();
        $cargos = CargoInventario::with(['inventario', 'usuario'])
            ->whereNull('compra_id')
            ->orderByDesc('id')
            ->get();
        $compras = CompraInventario::with(['proveedor', 'usuario', 'cargos.inventario'])
            ->orderByDesc('id')
            ->get();

        return view('repuestos', compact('productos', 'categorias', 'proveedores', 'cargos', 'compras'));
    }

    public function productos()
    {
        $productos = inventario::with(['proveedor', 'categoriaItem'])
            ->orderByDesc('id')
            ->get();
        $categorias = categoriaItem::orderByDesc('id')->get();

        return view('admin.inventario.ajuste', compact('productos', 'categorias'));
    }
}
