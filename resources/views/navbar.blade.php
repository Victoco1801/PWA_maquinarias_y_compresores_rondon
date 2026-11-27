<div class="encabezado">
    <div>
        <h1>MAQUINARIAS Y COMPRESORES</h1>
        <h3>RONDÓN, C.A.</h3>
    </div>
    <div class="encabezado-btn">
        <a class="nav-navbar" data-cart-toggle href="{{ route('carrito.index') }}" aria-label="Ir al carrito">
            <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
        </a>
        <a type="button" class="nav-navbar btn-notificaciones" aria-label="Notificaciones" aria-expanded="false">
            <i class="fa-solid fa-bell" aria-hidden="true"></i>
            <span class="notificaciones-contador" hidden></span>
        </a>
        <a href="/perfil" class="nav-carrito">
            <i class="fa-solid fa-user"></i>
        </a>
    </div>
</div>
<nav class="navbar">
    <div class="navbar-menu">
        <div class="img-navbar">
            <img src="{{ asset('img/logo.png')}}" alt="">
        </div>
        <ul class="nav">
            <a href="/repuestos"
                class="nav-link {{ request()->is('repuestos*') ? 'active' : '' }}">
                <div class="none1">
                    Repuestos
                </div>
                <div class="none">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    <p style="font-size: 8px; margin: 0;">Repuestos</p>
                </div>
            </a>
            <a href="/tracking"
                class="nav-link {{ request()->is('tracking*') ? 'active' : '' }}">
                <div class="none1">
                    Tracking
                </div>
                <div class="none">
                    <i class="fa-solid fa-truck-fast"></i>
                    <p style="font-size: 8px; margin: 0;">Tracking</p>
                </div>
            </a>
            
            <a href="/dashboard" class="nav-link nav-link-inicio {{ request()->is('dashboard*') ? 'active' : '' }}">
                <div class="none1">
                    Inicio
                </div>
                <div class="none ini">
                    <i class="fa-solid fa-house"></i>
                    <p style="font-size: 8px; margin: 0;">inicio</p>
                </div>
            </a>

            <a href="/equipos"
                class="nav-link {{ request()->is('ubicaciones*') ? 'active' : '' }}">
                <div class="none1">
                    Equipos
                </div>
                <div class="none">
                    <i class="fa-solid fa-gears"></i>
                    <p style="font-size: 8px; margin: 0;">Equipos</p>
                </div>
            </a>
            <a href="/visitas"
                class="nav-link {{ request()->is('ubicaciones*') ? 'active' : '' }}">
                <div class="none1">
                    Visitas
                </div>
                <div class="none">
                    <i class="fa-solid fa-id-badge"></i>
                    <p style="font-size: 8px; margin: 0;">Visitas</p>
                </div>
            </a>
        </ul>
        <div class="encabezado-btn-pc">
            <a class="nav-navbar" data-cart-toggle href="{{ route('carrito.index') }}" aria-label="Ir al carrito">
                <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
            </a>
            <a type="button" class="nav-navbar btn-notificaciones" aria-label="Notificaciones" aria-expanded="false">
                <i class="fa-solid fa-bell" aria-hidden="true"></i>
                <span class="notificaciones-contador" hidden></span>
            </a>
            <a href="/perfil" class="nav-carrito ">
                <div class="none1">
                    <i class="fa-solid fa-user"></i>
                </div>
            </a>
        </div>
    </div>
</nav>
<div id="overlay-carrito" class="contenedor-navbar" style="display: none;">
    <div class="overlay-backdrop-navbar"></div>
    <div class="overlay-card-navbar">
        <div class="navbar-body carrito-lista">
            @forelse ($productosCarrito as $item)
                <div class="carrito-item" data-unit-price="{{ (float) $item->venta1 }}" data-quantity="{{ $cantidadesCarrito[$item->id] }}">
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
                        <div style="display: flex; gap: 5px">
                            <p>Cant.: {{ $cantidadesCarrito[$item->id] }}</p>
                            <p >{{ number_format((float) $item->venta1, 2) }} $ c/u</p>
                        </div>
                        <p class="carrito-item-precio" style="font-weight: 800; font-size:18px"> {{ number_format((float) $item->venta1 * $cantidadesCarrito[$item->id], 2) }}</p>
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
        </div>
        <div class="carrito-resumen" data-currency="$">
            <p class="carrito-total">
                <span>Total:</span>
                <strong class="carrito-total-valor">{{ number_format($productosCarrito->sum(fn ($item) => ($seleccionadosCarrito[$item->id] ?? true) ? (float) $item->venta1 * $cantidadesCarrito[$item->id] : 0), 2) }} $</strong>
            </p>
            <a href="{{ route('carrito.index') }}" class="btn-login" @class(['disabled' => $productosCarrito->isEmpty()]) @if ($productosCarrito->isEmpty()) aria-disabled="true" tabindex="-1" @endif>
                PAGAR AHORA (<span id="carrito-cantidad-seleccionada">{{ $productosCarrito->sum(fn ($item) => ($seleccionadosCarrito[$item->id] ?? true) ? $cantidadesCarrito[$item->id] : 0) }}</span>)
            </a><br>
            <a href="{{ route('carrito.index') }}" class="btn-register">
                VER BOLSA 
            </a>
        </div>
    </div>
</div>
<div id="overlay-notificaciones" class="contenedor-navbar" style="display: none;">
    <div class="overlay-backdrop-navbar"></div>
    <div class="overlay-card-navbar overlay-card-navbar--notifications" role="dialog" aria-modal="true" aria-labelledby="notificaciones-titulo">
        <div class="notificaciones-encabezado">
            <h2 id="notificaciones-titulo">Notificaciones</h2>
            <button type="button" class="notificaciones-leer-todas" disabled>Marcar todas como leídas</button>
        </div>
        <div class="notificaciones-lista" aria-live="polite" aria-busy="false">
            <p class="notificaciones-vacias">Cargando notificaciones...</p>
        </div>
    </div>
</div>
<script src="{{ asset('js/navBar.js') }}"></script>
