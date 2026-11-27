<section class="dashboard-seccion" aria-labelledby="repuestos-destacados-titulo-{{ $sufijo }}">
    <div class="dashboard-seccion__encabezado">
        <h2 id="repuestos-destacados-titulo-{{ $sufijo }}" class="tittle">REPUESTOS DESTACADOS</h2>
        <a href="{{ route('repuestos') }}">Ver todos <span aria-hidden="true">&rarr;</span></a>
    </div>
    <div class="dashboard-productos">
        @forelse ($repuestosDestacados as $item)
            <article class="dashboard-producto">
                <div class="dashboard-producto__imagen">
                    <img
                        src="{{ asset('img/' . ($item->imagen ?: 'logo1.png')) }}"
                        alt="{{ $item->nombre }}"
                        loading="lazy"
                    >
                </div>
                <div class="dashboard-producto__detalles">
                    <small class="dashboard-producto__codigo">Código: {{ $item->codigo }}</small>
                    <h3>{{ $item->nombre }}</h3>
                    <span class="dashboard-producto__stock">Disponible: {{ $item->cantidad }}</span>
                    <strong>${{ number_format((float) $item->venta1, 2) }}</strong>
                </div>
            </article>
        @empty
            <p class="dashboard-vacio">Aún no hay repuestos registrados.</p>
        @endforelse
    </div>
</section>

<section class="dashboard-seccion dashboard-seccion--funciona" aria-labelledby="asi-funciona-titulo-{{ $sufijo }}">
    <h2 id="asi-funciona-titulo-{{ $sufijo }}" class="tittle">ASÍ FUNCIONA</h2>
    <div class="dashboard-pasos">
        <article class="dashboard-paso">
            <span class="dashboard-paso__numero">1</span>
            <h3>Pre-alerta</h3>
            <p>Avísanos que traerás tu equipo.</p>
        </article>
        <article class="dashboard-paso">
            <span class="dashboard-paso__numero">2</span>
            <h3>Recepción</h3>
            <p>Lo recibimos y hacemos el diagnóstico.</p>
        </article>
        <article class="dashboard-paso">
            <span class="dashboard-paso__numero">3</span>
            <h3>Reparación</h3>
            <p>Sigue cada paso desde tu cuenta.</p>
        </article>
        <article class="dashboard-paso">
            <span class="dashboard-paso__numero">4</span>
            <h3>Retiro</h3>
            <p>Te avisamos cuando esté listo.</p>
        </article>
    </div>
</section>
