<!DOCTYPE html>
<html lang="es">
<head>
    <title>Visitas</title>
    @include('head')
</head>
<body>
    @include('navbar')
<div class="container">
    <div class="visitas-page" style="width: 85%;">
        <div class="visitas-header">
            <div>
                <h1 class="tittle">VISITAS</h1>
            </div>
            <button type="button" class="btn-nueva-visita" id="btn-agregar-visita">
                <i class="fa-solid fa-plus"></i>
                <span>Nueva</span>
            </button>
        </div>

        <label class="visitas-search" aria-label="Buscar visitas">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="buscador_visita" autocomplete="off" placeholder="Buscar por nombre o equipo">
        </label>

        <div class="chips-wrap">
            <nav class="chips" id="chips" aria-label="Categorías">
                <a href="#" class="chip chip--activo">Todos</a>
                <a href="#" class="chip">Pendientes</a>
                <a href="#" class="chip">Completadas</a>
            </nav>
        </div>

        <div class="visitas-list">
            @forelse($visitas as $visita)
                @php
                    $estadoVisible = strtolower(trim($visita->estado)) === 'validada' ? 'Pendiente' : $visita->estado;
                    $estadoKey = Str::slug($estadoVisible, '-');
                    $equipo = optional($visita->compresor)->modelo ?? 'Equipo';
                    $fecha = \Carbon\Carbon::parse($visita->fecha_visita)->translatedFormat('d M Y');
                @endphp
                <button
                    type="button"
                    class="visita visita--{{ $estadoKey }}"
                    data-visita-id="{{ $visita->id }}"
                    data-visita-compresor="{{ $visita->compresor_id }}"
                    data-visita-tecnico="{{ $visita->tecnico_id }}"
                    data-visita-fecha="{{ \Carbon\Carbon::parse($visita->fecha_visita)->format('Y-m-d') }}"
                    data-visita-hora="{{ substr($visita->hora_visita, 0, 5) }}"
                    data-visita-direccion="{{ $visita->direcion }}"
                    data-visita-motivo="{{ $visita->motivo }}"
                    data-visita-estado="{{ $visita->estado }}"
                    data-visita-equipo-nombre="{{ $equipo }}"
                    data-visita-tecnico-nombre="{{ optional($visita->tecnico)->nombre ?? 'Sin técnico asignado' }}"
                    data-visita-update-url="{{ route('visita.update', $visita) }}"
                    data-visita-postpone-url="{{ route('visita.postpone', $visita) }}"
                    data-visita-cancel-url="{{ route('visita.cancel', $visita) }}"
                >
                    <div class="visita__info">
                        <span class="visita__etiqueta">Equipo</span>
                        <span class="visita__equipo">{{ $equipo }}</span>
                        <span class="visita__fecha">
                            <i class="fa-regular fa-calendar"></i>
                            {{ $fecha }}
                        </span>
                    </div>
                    <span class="estado estado--{{ $estadoKey }}">
                        {{ ucfirst($estadoVisible) }}
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>
                </button>
            @empty
                <p class="visitas_vacio">No hay visitas registradas</p>
            @endforelse
        </div>
    </div>
</div>
<!-- ------------------------------ -->
<div class="container-pc" style="flex-direction:column; padding-top: 20px">
    
    <div class="chips-wrap">
        <h1 class="tittle">MIS VISITAS</h1>
        <small style="color:#4A5568">Visitas técnicas programadas e historial</small>
        <nav class="chips" id="chips" aria-label="Categorías">
            <a href="#" class="chip chip--activo">Todos</a>
            <a href="#" class="chip">Pendientes</a>
            <a href="#" class="chip">Completadas</a>
        </nav>
    </div>
</div>
<div class="container-pc" style="justify-content:center; gap:20px">
    <div class="tabla-visitas">
        <table class="table">
            <thead>
                <tr >
                    <th>Equipo</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($visitas as $visita)
                @php
                    $estadoVisible = strtolower(trim($visita->estado)) === 'validada' ? 'Pendiente' : $visita->estado;
                    $estadoKey = Str::slug($estadoVisible, '-');
                    $equipo = optional($visita->compresor)->modelo ?? 'Equipo';
                    $fecha = \Carbon\Carbon::parse($visita->fecha_visita)->translatedFormat('d M Y');
                @endphp
                <tr
                    class="fila-visita"
                    tabindex="0"
                    role="button"
                    data-visita-id="{{ $visita->id }}"
                    data-visita-compresor="{{ $visita->compresor_id }}"
                    data-visita-tecnico="{{ $visita->tecnico_id }}"
                    data-visita-fecha="{{ \Carbon\Carbon::parse($visita->fecha_visita)->format('Y-m-d') }}"
                    data-visita-hora="{{ substr($visita->hora_visita, 0, 5) }}"
                    data-visita-direccion="{{ $visita->direcion }}"
                    data-visita-motivo="{{ $visita->motivo }}"
                    data-visita-estado="{{ $visita->estado }}"
                    data-visita-equipo-nombre="{{ $equipo }}"
                    data-visita-tecnico-nombre="{{ optional($visita->tecnico)->nombre ?? 'Sin técnico asignado' }}"
                    data-visita-update-url="{{ route('visita.update', $visita) }}"
                    data-visita-postpone-url="{{ route('visita.postpone', $visita) }}"
                    data-visita-cancel-url="{{ route('visita.cancel', $visita) }}"
                >
                    <td class="col-equipo">{{ $equipo }}</td>
                    <td class="col-fecha">
                    <i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ $fecha }}
                    </td>
                    <td><span class="estado estado--{{ $estadoKey }}">{{ ucfirst($estadoVisible) }}</span></td>
                    <td class="col-flecha"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="agendar">
        <h2 style="color: white; font-size: 30px">¿NECESITAS UNA VISITA TECNICA?</h2>
        <small style="color: white;  font-size: 16px">Agenda una revisión o mantenimiento para tu compresor.</small><br>
        <button type="button" class="btn-login" id="btn-agregar-visitas">
                <i class="fa-solid fa-plus"></i>
                <span>Agendar visita</span>
        </button>
    </div>
    
</div><br><br>

<div id="overlay-agregar-visitas" class="overlay" style="display: none;">
    <div class="overlay-backdrop"></div>
    <div class="overlay-card">
        <div class="overlay-header">
            <h2>Crear visita</h2>
            <button type="button" class="btn-close" id="close-create-visitas" aria-label="Cerrar">x</button>
        </div>
        <form id="form-registro-visita" class="formulario" action="{{ url('/api/visita/crear') }}" method="POST">
            @csrf

            <div class="form-row-horizontal">
                <div class="input-group-horizontal">
                    <select class="input_text" id="compresor_id_compresor" data-cliente-compresor name="compresor_id" required>
                        <option value="">Selecciona compresor</option>
                        @forelse($compresores as $compresor)
                            <option value="{{ $compresor->id }}">{{ $compresor->modelo }} ({{ $compresor->potencia }})</option>
                        @empty
                            <option value="" disabled>No tienes compresores registrados</option>
                        @endforelse
                    </select>
                    <select class="input_text" name="tecnico_id" id="tecnico_id" required>
                        <option value="">Seleccionar tecnico</option>
                        @foreach($tecnicos as $tecnico)
                            <option value="{{ $tecnico->id }}">{{ $tecnico->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group-horizontal">
                    <input class="input_text" type="text" id="direcion" name="direcion" placeholder="Dirección" required>
                </div>
            </div>

            <div class="form-row-horizontal">

                <div class="input-group-horizontal">
                    <input class="input_text" type="date" id="fecha_visita" name="fecha_visita" required>
                    <input class="input_text" type="time" id="hora_visita" name="hora_visita" required>
                </div>
                <div class="input-group-horizontal">
                    <input class="input_text" type="text" id="motivo" name="motivo" placeholder="Motivo" required>
                </div>
                
            </div>
            <div style="display: flex; justify-content: flex-end; margin-top: 24px;">
                <button type="submit" class="btn">Crear</button>
            </div>
        </form>
        @if (session('success'))
            <div id="visita-success-message" data-message="{{ session('success') }}" hidden></div>
        @endif
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const successMessage = document.getElementById('visita-success-message');

                if (successMessage) {
                    mostrarAlertaSwal('success', successMessage.dataset.message);
                }
            });
        </script>
    </div>
</div>

<div id="overlay-detalle-visita" class="overlay" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="titulo-detalle-visita">
    <div class="overlay-backdrop"></div>
    <div class="overlay-card overlay-card-visita">
        <div class="overlay-header">
            <h2 id="titulo-detalle-visita">Detalle de la visita</h2>
            <button type="button" class="btn-close" id="close-detalle-visita" aria-label="Cerrar">x</button>
        </div>

        <dl id="detalle-visita-datos" class="detalle-visita-datos">
            <div><dt>Equipo</dt><dd id="detalle-visita-equipo"></dd></div>
            <div><dt>Técnico</dt><dd id="detalle-visita-tecnico"></dd></div>
            <div><dt>Fecha</dt><dd id="detalle-visita-fecha"></dd></div>
            <div><dt>Hora</dt><dd id="detalle-visita-hora"></dd></div>
            <div><dt>Dirección</dt><dd id="detalle-visita-direccion"></dd></div>
            <div><dt>Motivo</dt><dd id="detalle-visita-motivo"></dd></div>
            <div><dt>Estado</dt><dd id="detalle-visita-estado"></dd></div>
        </dl>

        <form id="form-editar-visita" class="formulario" style="display: none;">
            @csrf
            <div class="input-group-horizontal">
                <select class="input_text" name="compresor_id" required>
                    <option value="">Selecciona compresor</option>
                    @foreach($compresores as $compresor)
                        <option value="{{ $compresor->id }}">{{ $compresor->modelo }} ({{ $compresor->potencia }})</option>
                    @endforeach
                </select>
            </div>
            <div class="input-group-horizontal">
                <input class="input_text" type="text" name="direcion" placeholder="Dirección" required>
            </div>
            <div class="input-group-horizontal">
                <input class="input_text" type="text" name="motivo" placeholder="Motivo" required>
            </div>
            <div class="acciones-visita">
                <button type="button" class="btn-accion-visita btn-secundario-visita" id="volver-detalle-visita">Volver</button>
                <button type="submit" class="btn-accion-visita">Guardar cambios</button>
            </div>
        </form>

        <form id="form-posponer-visita" class="formulario" style="display: none;">
            @csrf
            <div class="input-group-horizontal">
                <input class="input_text" type="date" name="fecha_visita" required>
                <input class="input_text" type="time" name="hora_visita" required>
            </div>
            <div class="acciones-visita">
                <button type="button" class="btn-accion-visita btn-secundario-visita" id="volver-posponer-visita">Volver</button>
                <button type="submit" class="btn-accion-visita">Guardar nueva fecha</button>
            </div>
        </form>

        <div id="acciones-detalle-visita" class="acciones-visita">
            <button type="button" class="btn-accion-visita btn-secundario-visita" id="editar-visita">Editar</button>
            <button type="button" class="btn-accion-visita" id="posponer-visita">Posponer</button>
            <button type="button" class="btn-accion-visita btn-cancelar-visita" id="cancelar-visita">Cancelar visita</button>
        </div>
    </div>
</div>
<!-- --------------------------------------------- -->
<script src="{{ asset('js/visitas.js') }}"></script>
<script>
  // Arrastrar con el mouse (en el teléfono el dedo ya funciona solo)
  let abajo = false, inicioX = 0, inicioScroll = 0, movido = false;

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
</body>
</html>
