<section class="pre-alertas-resumen">
    <h2 style="margin-left: 20px;" class="tittle">MIS ÚLTIMAS PRE-ALERTAS ({{ $preAlertas->count() }})</h2><br>
    @if ($preAlertas->isEmpty())
        <p class="tracking-page__vacio" role="status">Aún no has realizado pre-alertas.</p>
    @else
        <div class="pre-alertas-grid">
            @foreach ($preAlertas as $preAlerta)
                @php
                    $compresor = $preAlerta->compresor;
                @endphp
                <article class="pre-alerta-card">
                    <h3 class="pre-alerta-card__titulo">PRE-ALERTA #{{ $preAlerta->id }}</h3>
                    <h4 class="pre-alerta-card__subtitulo">DATOS DEL EQUIPO</h4>

                    <dl class="pre-alerta-card__datos">
                        <div>
                            <dt>Marca / modelo</dt>
                            <dd>{{ $compresor->marca?->marca ?? 'Sin marca' }} {{ $compresor->modelo }}</dd>
                        </div>
                        <div>
                            <dt>Potencia</dt>
                            <dd>{{ $compresor->potencia }}</dd>
                        </div>
                        <div>
                            <dt>Necesidad</dt>
                            <dd>{{ \Illuminate\Support\Str::headline($preAlerta->necesidad) }}</dd>
                        </div>
                        <div>
                            <dt>Descripción</dt>
                            <dd>{{ $preAlerta->descripcion }}</dd>
                        </div>
                        <div>
                            <dt>Ingreso</dt>
                            <dd>{{ $preAlerta->created_at?->format('d/m/Y') ?? 'No disponible' }}</dd>
                        </div>
                        <div>
                            <dt>Fecha estimada</dt>
                            <dd>{{ $preAlerta->fecha_llegada?->format('d/m/Y') ?? 'Pendiente de definir' }}</dd>
                        </div>
                        <div>
                            <dt>Modo de retiro</dt>
                            <dd>{{ $preAlerta->modo_retiro === 'retiro' ? 'Solicitar retiro' : 'Entrega en taller' }}</dd>
                        </div>
                    </dl>

                    @if ($preAlerta->image)
                        <div class="pre-alerta-card__imagenes">
                            @foreach ($preAlerta->image as $image)
                                <img
                                    src="{{ is_file(public_path($image)) ? asset($image) : asset('storage/'.$image) }}"
                                    alt="Imagen del compresor de la pre-alerta {{ $preAlerta->id }}"
                                >
                            @endforeach
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</section>
