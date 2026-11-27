<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/png" href="{{ asset('img/logo1.png') }}?v=1">
    @include('head')
</head>
<body>
<nav>
    @include('navbar')
</nav>

<div class="container" style=" padding-top: 20px">
    <div class="content-tittle">
        <div class="chips-wrap">
            <h1 class="tittle">SEGUIMIENTOS</h1>
            <small style="color:#4A5568">Sigue la reparación de tus compresores desde aquí</small>
        </div>
        <div style="padding-right: 20px;">
            <a href="/tracking" class="btn-nueva-visita">Volver</a>
        </div>
    </div>
</div>
<div class="container" style=" gap: 20px; flex-direction:column;">

    <div style="display: flex; justify-content: center; align-items:center;">
        <form class="buscador" action="{{ route('tracking.buscar') }}" method="GET" role="search">
            <label class="buscador__etiqueta" for="q">Código de orden</label>

            <div class="buscador__fila">
                <div class="buscador__campo">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input id="q" name="q" type="search" class="buscador__input"
                        value="{{ request('q') }}"
                        placeholder="Ej. 0457 o IR-884217" autocomplete="off">
                </div>

                <button type="submit" class="btn-login">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Buscar
                </button>
            </div>

            <p class="buscador__ayuda">Encuentras el código en tu comprobante de recepción.</p>
        </form>
    </div>
    <div style="display: flex; justify-content: center; align-items:center;">
        @if ($codigoBuscado !== '')
            @forelse ($ordenes as $seguimiento)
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
                        <span>
                            Entrega estimada:
                            <strong>
                                {{ $orden->fecha_prometida
                                    ? \Illuminate\Support\Carbon::parse($orden->fecha_prometida)->format('d/m/Y')
                                    : 'Pendiente de definir' }}
                            </strong>
                        </span>
                    </div>

                    <section class="tracking-historial" aria-label="Historial de la orden {{ $orden->codigo }}">
                        <h4>Historial de seguimiento</h4>
                        @forelse ($orden->historial as $evento)
                            <article class="tracking-historial__evento">
                                <div class="tracking-historial__encabezado">
                                    <strong>{{ \Illuminate\Support\Str::headline($evento->estado_nuevo) }}</strong>
                                    <time datetime="{{ $evento->created_at?->toIso8601String() }}">
                                        {{ $evento->created_at?->format('d/m/Y H:i') }}
                                    </time>
                                </div>
                                @if ($evento->estado_anterior !== '')
                                    <p>Estado anterior: {{ \Illuminate\Support\Str::headline($evento->estado_anterior) }}</p>
                                @endif
                                @if ($evento->observaciones !== '')
                                    <p>{{ $evento->observaciones }}</p>
                                @endif
                            </article>
                        @empty
                            <p>Aún no hay actualizaciones registradas para esta orden.</p>
                        @endforelse
                    </section>
                </article>
            @empty
                <p class="tracking-page__vacio" role="status">
                    No se encontró ninguna orden asociada a ese código.
                </p>
            @endforelse
        @endif
    </div>
</div>
<!-- ------------------------------ -->
<div class="container-pc" style="padding-top: 20px;">
    <div class="content-tittle">
        <div>
            <h1 class="tittle">MIS SEGUIMIENTOS</h1>
            <small style="color:#4A5568">Sigue la reparación de tus compresores desde aquí</small>
        </div>
        <div>
            <a href="/tracking" class="btn-register">Volver a equipos</a>
        </div>
    </div>
</div><br>
<div class="container-pc" style=" gap: 20px; flex-direction:column;">

    <div style="display: flex; justify-content: center; align-items:center;">
        <form class="buscador" action="{{ route('tracking.buscar') }}" method="GET" role="search">
            <label class="buscador__etiqueta" for="q">Código de orden</label>

            <div class="buscador__fila">
                <div class="buscador__campo">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input id="q" name="q" type="search" class="buscador__input"
                        value="{{ request('q') }}"
                        placeholder="Ej. 0457 o IR-884217" autocomplete="off">
                </div>

                <button type="submit" class="btn-login">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Buscar
                </button>
            </div>

            <p class="buscador__ayuda">Encuentras el código en tu comprobante de recepción.</p>
        </form>
    </div>
    <div style="display: flex; justify-content: center; align-items:center;">
        @if ($codigoBuscado !== '')
            @forelse ($ordenes as $seguimiento)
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
                        <span>
                            Entrega estimada:
                            <strong>
                                {{ $orden->fecha_prometida
                                    ? \Illuminate\Support\Carbon::parse($orden->fecha_prometida)->format('d/m/Y')
                                    : 'Pendiente de definir' }}
                            </strong>
                        </span>
                    </div>

                    <section class="tracking-historial" aria-label="Historial de la orden {{ $orden->codigo }}">
                        <h4>Historial de seguimiento</h4>
                        @forelse ($orden->historial as $evento)
                            <article class="tracking-historial__evento">
                                <div class="tracking-historial__encabezado">
                                    <strong>{{ \Illuminate\Support\Str::headline($evento->estado_nuevo) }}</strong>
                                    <time datetime="{{ $evento->created_at?->toIso8601String() }}">
                                        {{ $evento->created_at?->format('d/m/Y H:i') }}
                                    </time>
                                </div>
                                @if ($evento->estado_anterior !== '')
                                    <p>Estado anterior: {{ \Illuminate\Support\Str::headline($evento->estado_anterior) }}</p>
                                @endif
                                @if ($evento->observaciones !== '')
                                    <p>{{ $evento->observaciones }}</p>
                                @endif
                            </article>
                        @empty
                            <p>Aún no hay actualizaciones registradas para esta orden.</p>
                        @endforelse
                    </section>
                </article>
            @empty
                <p class="tracking-page__vacio" role="status">
                    No se encontró ninguna orden asociada a ese código.
                </p>
            @endforelse
        @endif
    </div>
</div>
</body>
</html>
