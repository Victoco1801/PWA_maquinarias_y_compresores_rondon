<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/png" href="{{ asset('img/logo1.png') }}?v=1">
    @include('head')
</head>
<body>
<nav>
    @include('navbar')
</nav>
<div class="container"><br>
    <div class="buscador-repuestos">
        <input class="input_text" type="search" id="buscador_productos_categoria" autocomplete="off" placeholder="Buscar producto por nombre o código" aria-label="Buscar producto por nombre o código">
    </div>
    <div class="chips-wrap">
        <nav class="chips" id="chips" aria-label="Categorías de repuestos">
            <button type="button" class="chip chip--activo" data-category-filter="all" aria-pressed="true">Todos</button>
            @foreach ($categorias as $categoria)
                <button type="button" class="chip" data-category-filter="{{ $categoria->id }}" aria-pressed="false">{{ $categoria->nombre }}</button>
            @endforeach
        </nav>
    </div>
    <div class="repuestos-grid-container">
        @foreach ($productos as $item)
            @php
                $cantidadDisponible = max(0, (int) $item->cantidad - (int) ($cantidadesCarrito[$item->id] ?? 0));
            @endphp
            <div class="producto-card" data-category-id="{{ $item->categoria_item_id ?? '' }}" data-product-name="{{ $item->nombre }}" data-product-code="{{ $item->codigo }}">
                <div type="button" class="repuestos-link" aria-haspopup="dialog" aria-label="Ver detalles de {{ $item->nombre }}">
                    <img style="margin-bottom: 10px; width: 100%; height: 100%;" src="{{ asset('img/logo1.png') }}" class="comerce-foto" alt="{{ $item->nombre }}">
                    <div style="width: 100%;">
                        <p style="margin: 0 0 7px 0; font-size: 14px;">{{ $item->nombre }}</p>
                        <div style="display: flex; flex-direction: column; margin-bottom:0; font-size: 12px;">
                            <small style="color: black;">disp: {{ $item->cantidad }}</small>
                            <span style="font-size: 22px; font-weight: 800;">${{ $item->venta1 }}</span>
                        </div>
                        <div>
                            <button class="btn-agregar btn-comerce-carrito"> Agregar</button>

                        </div>
                    </div>
                </div>
                <div class="overlay-producto-carrito" style="display: none;">
                    <div class="overlay-backdrop"></div>
                    <section class="overlay-card producto-detalles-modal" role="dialog" aria-modal="true" aria-labelledby="producto-titulo-{{ $item->id }}">
                        <header class="overlay-header">
                            <h2 id="producto-titulo-{{ $item->id }}">{{ $item->nombre }}</h2>
                            <button type="button" class="btn-close close-producto-carrito" aria-label="Cerrar detalles">&times;</button>
                        </header>
                        <p><strong>Código:</strong> {{ $item->codigo }}</p>
                        <p><strong>Medida:</strong> {{ $item->medida }}</p>
                        <p><strong>Descripción:</strong> {{ $item->descripcion ?: 'Sin descripción disponible.' }}</p>
                        <p><strong>Precio:</strong> ${{ number_format((float) $item->venta1, 2) }}</p>
                        <p><strong>Disponible para agregar:</strong> {{ $cantidadDisponible }}</p>
                        <form action="{{ route('carrito.agregar', $item->id) }}" method="POST" class="producto-detalles-form">
                            @csrf
                            <label for="cantidad-producto-{{ $item->id }}">Cantidad que desea comprar</label>
                            <input
                                id="cantidad-producto-{{ $item->id }}"
                                type="number"
                                name="cantidad"
                                min="1"
                                max="{{ $cantidadDisponible }}"
                                value="{{ $cantidadDisponible > 0 ? 1 : 0 }}"
                                required
                                @disabled($cantidadDisponible < 1)
                            >
                            <button type="submit" class="btn-carrito" @disabled($cantidadDisponible < 1)>
                                Añadir al carrito
                            </button>
                        </form>
                    </section>
                </div>
            </div>
        @endforeach
        <p class="categorias-sin-resultados" hidden>No hay productos en esta categoría.</p>
    </div>
</div>
<!-- --------------------------- -->
<div class="container-pc" style="flex-direction:row; justify-content:space-evenly; padding-top: 20px;">
    <div class="chips-wrap">
        <h1 class="tittle">REPUESTOS</h1>
        <small style="color:#4A5568">Productos disponibles para la venta</small>
    </div>
</div>
<div class="container-pc">
    <div class="categorias">
        <div class="categorias-repuestos">
            <h2>CATEGORÍAS</h2>
            <button type="button" data-category-filter="all" aria-pressed="true">Todos</button>
            @foreach ($categorias as $categoria)
                <button type="button" data-category-filter="{{ $categoria->id }}" aria-pressed="false">{{ $categoria->nombre }}</button>
            @endforeach
        </div>
    </div>
    <div class="repuestos">
        @foreach ($productos as $item)
            @php
                $cantidadDisponible = max(0, (int) $item->cantidad - (int) ($cantidadesCarrito[$item->id] ?? 0));
            @endphp
            <div class="producto-card" data-category-id="{{ $item->categoria_item_id ?? '' }}" data-product-name="{{ $item->nombre }}" data-product-code="{{ $item->codigo }}">
                <div type="button" class="repuestos-link" aria-haspopup="dialog" aria-label="Ver detalles de {{ $item->nombre }}">
                    <img style="margin-bottom: 10px; width: 100%; height: 100%;" src="{{ asset('img/logo1.png') }}" class="comerce-foto" alt="{{ $item->nombre }}">
                    <div style="width: 100%;">
                        <p style="margin: 0 0 7px 0; font-size: 14px;">{{ $item->nombre }}</p>
                        <div style="display: flex; flex-direction: column; margin-bottom:0; font-size: 12px;">
                            <small style="color: black;">disp: {{ $item->cantidad }}</small>
                            <span style="font-size: 22px; font-weight: 800;">${{ $item->venta1 }}</span>
                        </div>
                        <div>
                            <button class="btn-agregar btn-comerce-carrito"> Agregar</button>

                        </div>
                    </div>
                </div>
                <div class="overlay-producto-carrito" style="display: none;">
                    <div class="overlay-backdrop"></div>
                    <section class="overlay-card producto-detalles-modal" role="dialog" aria-modal="true" aria-labelledby="producto-titulo-{{ $item->id }}">
                        <header class="overlay-header">
                            <h2 id="producto-titulo-{{ $item->id }}">{{ $item->nombre }}</h2>
                            <button type="button" class="btn-close close-producto-carrito" aria-label="Cerrar detalles">&times;</button>
                        </header>
                        <p><strong>Código:</strong> {{ $item->codigo }}</p>
                        <p><strong>Medida:</strong> {{ $item->medida }}</p>
                        <p><strong>Descripción:</strong> {{ $item->descripcion ?: 'Sin descripción disponible.' }}</p>
                        <p><strong>Precio:</strong> ${{ number_format((float) $item->venta1, 2) }}</p>
                        <p><strong>Disponible para agregar:</strong> {{ $cantidadDisponible }}</p>
                        <form action="{{ route('carrito.agregar', $item->id) }}" method="POST" class="producto-detalles-form">
                            @csrf
                            <label for="cantidad-producto-{{ $item->id }}">Cantidad que desea comprar</label>
                            <input
                                id="cantidad-producto-{{ $item->id }}"
                                type="number"
                                name="cantidad"
                                min="1"
                                max="{{ $cantidadDisponible }}"
                                value="{{ $cantidadDisponible > 0 ? 1 : 0 }}"
                                required
                                @disabled($cantidadDisponible < 1)
                            >
                            <button type="submit" class="btn-carrito" @disabled($cantidadDisponible < 1)>
                                Añadir al carrito
                            </button>
                        </form>
                    </section>
                </div>
            </div>
        @endforeach
        <p class="categorias-sin-resultados" hidden>No hay productos en esta categoría.</p>
    </div>
</div><br><br>

<!-- ------------------------ -->
<script>
  // Arrastrar con el mouse (en el teléfono el dedo ya funciona solo)
  let abajo = false, inicioX = 0, inicioScroll = 0, movido = false;
  const chips = document.getElementById('chips');
  const categoryFilters = document.querySelectorAll('[data-category-filter]');
  const productCards = document.querySelectorAll('.producto-card');
  const noResultsMessages = document.querySelectorAll('.categorias-sin-resultados');

  function filterProducts(categoryId) {
    categoryFilters.forEach((filter) => {
      const isActive = filter.dataset.categoryFilter === categoryId;
      filter.classList.toggle('chip--activo', isActive);
      filter.setAttribute('aria-pressed', String(isActive));
    });

    productCards.forEach((card) => {
      const matchesCategory = categoryId === 'all' || card.dataset.categoryId === categoryId;
      card.style.display = matchesCategory ? '' : 'none';
    });

    noResultsMessages.forEach((message) => {
      const productGrid = message.closest('.repuestos, .repuestos-grid-container')
        || message.previousElementSibling;
      const hasVisibleProducts = productGrid
        && Array.from(productGrid.querySelectorAll('.producto-card'))
          .some((card) => card.style.display !== 'none');

      message.hidden = Boolean(hasVisibleProducts);
    });
  }

  categoryFilters.forEach((filter) => {
    filter.addEventListener('click', () => {
      filterProducts(filter.dataset.categoryFilter);
    });
  });

  chips.addEventListener('pointerdown', (e) => {
    if (e.pointerType !== 'mouse') return;
    abajo = true;
    movido = false;
    inicioX = e.clientX;
    inicioScroll = chips.scrollLeft;
    chips.classList.add('arrastrando');
  });

  window.addEventListener('pointermove', (e) => {
    if (!abajo) return;
    const dx = e.clientX - inicioX;
    if (Math.abs(dx) > 4) movido = true;
    chips.scrollLeft = inicioScroll - dx;
  });

  window.addEventListener('pointerup', () => {
    abajo = false;
    chips.classList.remove('arrastrando');
  });

  // Si arrastraste, no abras el enlace del chip
  chips.addEventListener('click', (e) => {
    if (movido) { e.preventDefault(); movido = false; }
  }, true);

  chips.addEventListener('dragstart', (e) => e.preventDefault());

  // Rueda del mouse: mueve la fila de lado en lugar de la página
  chips.addEventListener('wheel', (e) => {
    if (chips.scrollWidth <= chips.clientWidth) return;
    if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
      chips.scrollLeft += e.deltaY;
      e.preventDefault();
    }
  }, { passive: false });
</script>
<!-- ------------------------ -->
@if ($errors->has('cantidad'))
    <span id="cart-validation-message" data-message="{{ $errors->first('cantidad') }}" hidden></span>
    <script>
        const cartValidationMessage = document.getElementById('cart-validation-message');

        Swal.fire({
            icon: 'error',
            title: 'No se pudo agregar el producto',
            text: cartValidationMessage.dataset.message,
            confirmButtonText: 'Aceptar'
        });
    </script>
@elseif (session('status'))
    <span id="cart-success-message" data-message="{{ session('status') }}" hidden></span>
    <script>
        const cartSuccessMessage = document.getElementById('cart-success-message');

        Swal.fire({
            icon: 'success',
            title: '¡Producto agregado!',
            text: cartSuccessMessage.dataset.message,
            confirmButtonText: 'Aceptar'
        });
    </script>
@endif
</body>
</html>