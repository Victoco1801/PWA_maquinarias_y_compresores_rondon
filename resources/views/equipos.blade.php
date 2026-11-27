<!DOCTYPE html>
<html lang="es">
<head>
    <title>Equipos</title>
    @include('head')
</head>
<body>
    @include('navbar')
<div class="container">
    <div class="visitas-page" style="width: 85%;">
        <div class="visitas-header">
            <div>
                <h1 class="tittle">EQUIPOS</h1>
            </div>
            <button type="button" class="btn-nueva-visita" id="btn-agregar-equipos">
                <i class="fa-solid fa-plus"></i>
                <span>Nueva</span>
            </button>
        </div>
        <div class="visitas-list">
            <div class="visitas">
                @forelse($compresores as $compresor)
                    <a href="#" class="visita">
                        <div class="visita__info">
                            <span class="visita__etiqueta">Equipo</span>
                            <span class="visita__equipo">{{ $compresor->modelo }}</span>
                            <span class="visita__fecha">
                                {{ $compresor->marca->marca }}
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="visitas_vacio">No hay equipos registrados</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
<!-- -------------------------- -->
<div class="container-pc" style="flex-direction:column; padding-top: 20px">
    <div class="chips-wrap">
        <h1 class="tittle">MIS EQUIPOS</h1>
        <small style="color:#4A5568">Gestiona tus equipos desde aqui</small>
    </div>
</div><br>
<div class="container-pc" style="justify-content:center; gap:20px">
    <div class="tabla-visitas">
        <table class="table">
            <thead>
                <tr >
                    <th>NOMBRE</th>
                    <th>MARCA</th>
                    <th>POTENCIA</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($compresores as $compresor)
                <tr>
                    <td class="col-equipo">{{ $compresor->modelo }}</td>
                    <td class="col-fecha">{{ $compresor->marca->marca }}</td>
                    <td>{{ $compresor->potencia }}</span></td>
                    <td class="col-flecha"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="agendar">
        <h2 style="color: white; font-size: 30px">¿Equipos nuevos?</h2>
        <button type="button" class="btn-login" id="btn-agregar-equipo">
                <i class="fa-solid fa-plus"></i>
                <span>Agregar equipo</span>
        </button>
    </div>
   
</div>

<!-- AGREGAR COMPRESORES -->
<div id="overlay-agregar-equipos" class="overlay" style="display: none;">
    <div class="overlay-backdrop"></div>
    <div class="overlay-card">
        <div class="overlay-header">
            <h2>Agregar compresor</h2>
            <button type="button" class="btn-close" id="close-create-equipos" aria-label="Cerrar">x</button>
        </div>

        <form action="/api/compresor/crear"  id="form-registro-compresor-overlay" class="formulario" method="POST">
            @csrf

            <div class="form-group-horizontal">
                <div class="input-group-horizontal">
                    <select class="input_text" name="marca_id" id="marca_id" placeholder="Marca" required>
                        <option value="">Seleccionar marca</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca->id }}">{{ $marca->marca }}</option>
                        @endforeach
                    </select>
                    <input class="input_text" type="text" id="modelo" name="modelo" placeholder="Modelo" required>
                </div>
                <br>
                <div class="input-group-horizontal">
                    <input class="input_text" type="text" id="potencia" name="potencia" placeholder="Potencia" required>
                </div>
            </div>
            <div style="display: flex; justify-content: flex-end; margin-top: 24px; gap: 8px;">
                <button type="button" class="btn btn-secondary" id="close-create-equipos-bottom">Cancelar</button>
                <button type="submit" class="btn">Vincular</button>
            </div>
        </form>
       
    </div>
</div>
<!-- -------------------------- -->
@if (session('success'))
    <div id="tracking-success-message" data-message="{{ session('success') }}" hidden></div>
@endif
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const successMessage = document.getElementById('tracking-success-message');

        if (successMessage) {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: successMessage.dataset.message,
            });
        }
    });
</script>
<script src="{{ asset('js/formQuery.js') }}"></script>
</body>
</html>