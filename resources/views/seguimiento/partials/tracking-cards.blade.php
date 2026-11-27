<section>
    <h2 style="margin-left: 20px;" class="tittle">MIS ÚLTIMOS {{ $ordenes->count() }} TRACKINGS</h2><br>
    @if ($ordenes->isEmpty())
        <p class="tracking-page__vacio" role="status">Aún no tienes órdenes de servicio para mostrar.</p>
    @else
        <div class="equipos-grid">
            @foreach ($ordenes as $seguimiento)
                @php
                    $orden = $seguimiento['orden'];
                @endphp
                <article class="equipo-card {{ $seguimiento['claseTarjeta'] }}">
                    <div class="equipo-card__encabezado">
                        <div>
                            <span class="equipo-card__orden">Orden N.º {{ $orden->codigo }}</span>
                            <h3 class="equipo-card__nombre">
                                Compresor {{ $orden->compresor->modelo }} · {{ $orden->compresor->potencia }}
                            </h3>
                        </div>
                        <span class="estado {{ $seguimiento['claseEstado'] }}">
                            {{ \Illuminate\Support\Str::headline($seguimiento['estadoActual']) }}
                        </span>
                    </div>

                    @if ($seguimiento['avance'] !== null)
                        <div class="equipo-card__avance">
                            <div class="equipo-card__avance-texto">
                                <span>Avance</span>
                                <strong>{{ $seguimiento['avance'] }}%</strong>
                            </div>
                            <div
                                class="barra"
                                role="progressbar"
                                aria-valuenow="{{ $seguimiento['avance'] }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            >
                                <div class="barra__relleno" style="width: {{ $seguimiento['avance'] }}%"></div>
                            </div>
                        </div>
                    @endif

                    <div class="equipo-card__entrega">
                        <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                        <span>Entrega estimada:
                            <strong>
                                {{ $orden->fecha_prometida
                                    ? \Illuminate\Support\Carbon::parse($orden->fecha_prometida)->format('d/m/Y')
                                    : 'Pendiente de definir' }}
                            </strong>
                        </span>
                    </div>

                    <a href="{{ route('tracking.buscar', ['q' => $orden->codigo]) }}" class="equipo-card__boton">
                        Ver tracking
                    </a>
                </article>
            @endforeach
        </div>
    @endif
</section>
