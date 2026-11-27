<?php

namespace App\Providers;

use App\Models\inventario;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('navbar', function (ViewInstance $view): void {
            $cantidadesCarrito = request()->session()->get('carrito', []);
            $seleccionadosCarrito = request()->session()->get('carrito_seleccionados', []);
            $productosCarrito = inventario::query()
                ->whereIn('id', array_keys($cantidadesCarrito))
                ->orderByDesc('id')
                ->get()
                ->keyBy('id');

            $view->with(compact('cantidadesCarrito', 'seleccionadosCarrito', 'productosCarrito'));
        });
    }
}
