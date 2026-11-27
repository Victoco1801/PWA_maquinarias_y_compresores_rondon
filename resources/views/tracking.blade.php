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
<br><div class="container">

    <div class="content-container">
        <a href="/tracking/ver" id="btn-tracking" class="card_content">
            <div>
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            TRACKING
        </a>
        <a href="#" class="card_content" data-pre-alerta-toggle>
            <div>
                <i class="fa-solid fa-box"></i>
            </div>
            PRE-ALERTAR
        </a>
    </div>

</div> 
<div class="container" style="flex-direction:column; padding-top:20px">
    @include('seguimiento.partials.tracking-cards')
    @include('seguimiento.partials.pre-alerta-cards')
</div>
<!-- ------------------------------ -->
<div class="container-pc" style="flex-direction:column;">
    <div class="chips-wrap">
        <h1 class="tittle">MIS SEGUIMIENTOS</h1>
        <small style="color:#4A5568">Sigue la reparación de tus compresores desde aquí</small>
    </div>
</div><br>
<div class="container-pc" style="flex-direction: column;">
    <div class="content-container">
        <li id="btn-tracking" class="card_content">
            <i class="fa-solid fa-truck-fast"></i>
            <div>
                <p style="margin: 0;">TRACKING</p>
                <small style="color:#4A5568">Consulta el estado de cada orden</small>
            </div>
            <a  href="/tracking/ver" class="btn-login" style="width:30%;">Ver tracking</a>
        </li>
        <li class="card_content">
            <i class="fa-solid fa-box"></i>
            <div>
                <p style="margin: 0;">PRE-ALERTAR</p>
                <small style="color:#4A5568">Avisa que llevarás un equipo al taller</small>
            </div>
            <button type="button" class="btn-register" data-pre-alerta-toggle style="width:30%">Pre-alertar</button>
        </li>
    </div><br>
    @include('seguimiento.partials.tracking-cards')
    @include('seguimiento.partials.pre-alerta-cards')

</div><br><br>
<div id="overlay-agregar-pre-alerta" class="overlay" style="display: none;">
    <div class="overlay-backdrop"></div>
    <div class="overlay-card">
        <div class="overlay-header">
            <h2 class="tittle">Pre Alertar</h2>
            <button type="button" class="btn-close" id="close-create-pre-alertar" aria-label="Cerrar">x</button>
        </div>
        <form class="prealerta" action="{{ route('pre-alertas.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if (session('status'))
                <div class="prealerta__aviso" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="prealerta__aviso" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="prealerta__aviso">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <span>Con estos datos preparamos tu recepción y agilizamos el diagnóstico.</span>
            </div>

            <!-- 1. Datos del equipo -->
            <section class="pa-card">
                <h2 class="pa-titulo"><span class="pa-titulo__num">1</span>Datos del equipo</h2>

                <div class="campo">
                    <label for="compresor-desktop">Compresor</label>
                    <select id="compresor-desktop" name="compresor_id" required>
                        <option value="">Selecciona el compresor</option>
                        @foreach ($compresores as $compresor)
                            <option value="{{ $compresor->id }}" @selected((string) old('compresor_id') === (string) $compresor->id)>
                                {{ $compresor->marca?->marca ?? 'Marca no especificada' }} - {{ $compresor->modelo }} ({{ $compresor->potencia }})
                            </option>
                        @endforeach
                    </select>
                    @error('compresor_id')
                        <small>{{ $message }}</small>
                    @enderror
                </div>
                @if ($compresores->isEmpty())
                    <small>No tienes compresores registrados para asociar a esta pre-alerta.</small>
                @endif

            <!-- 2. Qué necesita -->
                <h2 class="pa-titulo"><span class="pa-titulo__num">2</span>¿Qué necesita?</h2>

                <div class="servicios" role="radiogroup" aria-label="Tipo de servicio">
                <label class="chip-radio">
                    <input type="radio" name="necesidad" value="reparacion" @checked(old('necesidad', 'reparacion') === 'reparacion')>
                    <span>Reparación</span>
                </label>
                <label class="chip-radio">
                    <input type="radio" name="necesidad" value="mantenimiento" @checked(old('necesidad') === 'mantenimiento')>
                    <span>Mantenimiento</span>
                </label>
                <label class="chip-radio">
                    <input type="radio" name="necesidad" value="diagnostico" @checked(old('necesidad') === 'diagnostico')>
                    <span>Diagnóstico</span>
                </label>
                </div>

                <div class="campo">
                <label for="falla-desktop">Describe lo que ocurre</label>
                <textarea id="falla-desktop" name="descripcion" rows="4"
                    placeholder="Ej. No levanta presión y hace ruido al arrancar">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <small>{{ $message }}</small>
                @enderror
                </div>

                <label class="fotos">
                <input type="file" name="image[]" accept="image/jpeg,image/png,image/webp" multiple>
                <i class="fa-solid fa-camera" aria-hidden="true"></i>
                <strong>Agregar fotos</strong>
                <small>Opcional · hasta 4 imágenes</small>
                </label>

            <!-- 3. Entrega -->
                <h2 class="pa-titulo"><span class="pa-titulo__num">3</span>Entrega</h2>

                <div class="campo">
                <label for="fecha-desktop">Fecha estimada de llegada</label>
                <input id="fecha-desktop" name="fecha_llegada" type="date" value="{{ old('fecha_llegada') }}" require after_or_equal:today>
                </div>

                <label class="opcion">
                <input type="radio" name="modo_retiro" value="taller" @checked(old('modo_retiro', 'taller') === 'taller')>
                <span class="opcion__caja">
                    <span class="opcion__icono"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                    <span class="opcion__texto">
                    <strong>Lo llevo al taller</strong>
                    <small>Lo entrego en las instalaciones</small>
                    </span>
                    <span class="opcion__marca"></span>
                </span>
                </label>

                <label class="opcion">
                <input type="radio" name="modo_retiro" value="retiro" @checked(old('modo_retiro') === 'retiro')>
                <span class="opcion__caja">
                    <span class="opcion__icono"><i class="fa-solid fa-truck" aria-hidden="true"></i></span>
                    <span class="opcion__texto">
                    <strong>Solicitar retiro</strong>
                    <small>Pasan a buscarlo a tu dirección</small>
                    </span>
                    <span class="opcion__marca"></span>
                </span>
                </label>
            </section>

            <button type="submit" class="prealerta__enviar" @disabled($compresores->isEmpty())>Enviar pre-alerta</button>
            <a href="/equipos" class="prealerta__cancelar">Cancelar</a>
        </form>
        
    </div>
</div>
 
@if (session('prealerta_success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Pre-alerta registrada!',
            text: @json(session('prealerta_success')),
            timer: 2000,
            showConfirmButton: false,
        });
    </script>
@endif
@if (($showPreAlertForm ?? false) || $errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const preAlertOverlay = document.getElementById('overlay-agregar-pre-alerta');

            if (preAlertOverlay) {
                preAlertOverlay.style.display = 'flex';
            }
        });
    </script>
@endif
</body>
</html>
