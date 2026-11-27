<!DOCTYPE html>
<html lang="es">
<head>
    <title>Mi bolsa</title>
    @include('head')
</head>
<body>
    @include('navbar')

    <main class="carrito-checkout">
        <section class="carrito-checkout-lista" aria-labelledby="titulo-bolsa">
            <h1 id="titulo-bolsa">Mi bolsa</h1>
            @if ($productosCarrito->isNotEmpty())
                <p class="carrito-pendiente-pago">Los productos de tu bolsa están pendientes de pago.</p>
            @endif
            @forelse ($productosCarrito as $item)
                <div
                    class="carrito-item"
                    data-product-id="{{ $item->id }}"
                    data-unit-price="{{ (float) $item->venta1 }}"
                    data-quantity="{{ $cantidadesCarrito[$item->id] }}"
                >
                    <label class="carrito-seleccion" aria-label="Incluir {{ $item->nombre }} en el total">
                        <input
                            type="checkbox"
                            class="carrito-checkbox"
                            data-update-url="{{ route('carrito.seleccion', $item->id) }}"
                            @checked($seleccionadosCarrito[$item->id] ?? true)
                        >
                    </label>
                    <div class="carrito-item-imagen">
                        <img
                            src="{{ asset('img/' . ($item->imagen ?: 'logo1.png')) }}"
                            alt="{{ $item->nombre }}"
                            class="img-fluid"
                        >
                    </div>
                    <div class="carrito-item-detalles">
                        <p class="carrito-item-nombre" title="{{ $item->nombre }}"><strong>{{ $item->nombre }}</strong></p>
                        <p class="carrito-item-precio">{{ number_format((float) $item->venta1, 2) }} $ c/u</p>
                        <p>Cantidad: {{ $cantidadesCarrito[$item->id] }}</p>
                        <p>Subtotal: {{ number_format((float) $item->venta1 * $cantidadesCarrito[$item->id], 2) }} $</p>
                        <form action="{{ route('carrito.eliminar', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="carrito-eliminar" aria-label="Eliminar {{ $item->nombre }} del carrito">
                                <i class="fa-solid fa-trash" aria-hidden="true"></i> Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="carrito-vacio">Tu carrito está vacío.</p>
            @endforelse
        </section>
        <aside class="carrito-checkout-resumen">
            <div class="carrito-resumen-productos" aria-label="Productos seleccionados">
                @foreach ($productosCarrito as $item)
                    <div
                        @class([
                            'carrito-resumen-producto',
                            'is-hidden' => !($seleccionadosCarrito[$item->id] ?? true),
                        ])
                        data-product-id="{{ $item->id }}"
                    >
                        <img src="{{ asset('img/' . ($item->imagen ?: 'logo1.png')) }}" alt="{{ $item->nombre }}" title="{{ $item->nombre }}">
                    </div>
                @endforeach
            </div>
            <p class="carrito-total">
                <span>Total:</span>
                <strong class="carrito-total-valor">{{ number_format($productosCarrito->sum(fn ($item) => ($seleccionadosCarrito[$item->id] ?? true) ? (float) $item->venta1 * $cantidadesCarrito[$item->id] : 0), 2) }} $</strong>
            </p>
            @if ($productosCarrito->isNotEmpty())
                <p class="carrito-pendiente-pago">
                    Pago pendiente (<span class="carrito-cantidad-seleccionada">{{ $productosCarrito->sum(fn ($item) => ($seleccionadosCarrito[$item->id] ?? true) ? $cantidadesCarrito[$item->id] : 0) }}</span> productos seleccionados)
                </p>
            @endif
            <button
                type="button"
                id="btn-ir-a-pagar"
                class="btn-carrito btn-ir-a-pagar"
                @disabled($productosCarrito->sum(fn ($item) => ($seleccionadosCarrito[$item->id] ?? true) ? $cantidadesCarrito[$item->id] : 0) === 0)
            >
                Ir a pagar
            </button>
            <div style="display: flex;" class="carrito-resumen-productos" aria-label="Productos seleccionados">
                <h1>ACEPTAMOS</h1>
            </div>
        </aside>
    </main>
    <div id="overlay-checkout-online" class="overlay" style="display: none;">
        <div class="overlay-backdrop"></div>
        <section class="overlay-card checkout-online-modal" role="dialog" aria-modal="true" aria-labelledby="checkout-online-title">
            <header class="overlay-header">
                <h2 id="checkout-online-title">Completar pedido</h2>
                <button type="button" class="btn-close" data-close-checkout aria-label="Cerrar">&times;</button>
            </header>
            <form id="checkout-online-form" action="{{ route('carrito.checkout-online') }}" method="POST">
                @csrf
                <div class="checkout-online-fields">
                    <label for="checkout-nombre">Nombre</label>
                    <input id="checkout-nombre" name="razon_social" type="text" value="{{ $cliente->razon_social }}" readonly>

                    <label for="checkout-email">Correo electrónico</label>
                    <input id="checkout-email" name="email" type="email" value="{{ $cliente->email }}" readonly>

                    <label for="checkout-tipo">Tipo de identificación</label>
                    <select id="checkout-tipo" name="tipo" required>
                        <option value="V" @selected(old('tipo', $cliente->tipo) === 'V')>V</option>
                        <option value="E" @selected(old('tipo', $cliente->tipo) === 'E')>E</option>
                        <option value="J" @selected(old('tipo', $cliente->tipo) === 'J')>J</option>
                        <option value="G" @selected(old('tipo', $cliente->tipo) === 'G')>G</option>
                    </select>

                    <label for="checkout-identificacion">Identificación</label>
                    <input id="checkout-identificacion" name="identificacion" type="text" inputmode="numeric" maxlength="8" value="{{ old('identificacion', $cliente->identificacion) }}" required>

                    <label for="checkout-telefono">Teléfono</label>
                    <input id="checkout-telefono" name="telefono" type="tel" inputmode="numeric" pattern="0[0-9]{10}" maxlength="11" placeholder="04121234567" value="{{ old('telefono', $cliente->telefono) }}" required>

                    <label for="checkout-metodo-pago">Método de pago</label>
                    <select id="checkout-metodo-pago" name="metodo_pago" required>
                        <option value="pago movil">Pago móvil</option>
                        <option value="transferencia">Transferencia</option>
                    </select>

                    <label for="checkout-entrega">Método de entrega</label>
                    <select id="checkout-entrega" name="entrega" required>
                        <option value="delivery">Delivery</option>
                        <option value="retiro en local">Retiro en local</option>
                    </select>

                    <div id="checkout-direccion-wrapper">
                        <label for="checkout-direccion">Dirección de entrega</label>
                        <textarea id="checkout-direccion" name="direccion" maxlength="255" rows="3" required>{{ old('direccion', $cliente->direccion) }}</textarea>
                    </div>
                </div>
                <div class="checkout-online-actions">
                    <button type="button" class="btn-close-checkout" data-close-checkout>Cancelar</button>
                    <button type="submit" class="btn-carrito" id="checkout-online-submit">Aceptar</button>
                </div>
            </form>
        </section>
    </div>
    @if (session('status'))
        <span id="cart-success-message" data-message="{{ session('status') }}" hidden></span>
        <script>
            const cartSuccessMessage = document.getElementById('cart-success-message');

            Swal.fire({
                icon: 'success',
                title: '¡Carrito actualizado!',
                text: cartSuccessMessage.dataset.message,
                confirmButtonText: 'Aceptar'
            });
        </script>
    @endif
    <script src="{{ asset('js/formQuery.js') }}"></script>
</body>
</html>
