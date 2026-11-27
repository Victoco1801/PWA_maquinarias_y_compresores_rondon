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
<div class="container">

    @if($visita)
        <div class="visitas-dashboard">
            @php
                $estadoVisible = strtolower(trim($visita->estado)) === 'validada' ? 'Pendiente' : $visita->estado;
            @endphp
            <a href="#" class="visita visita--inicio visita--{{ Str::slug($estadoVisible) }}">
                <div class="visita__info">
                    <span class="visita__etiqueta">Próxima visita</span>
                    <span class="visita__equipo">{{ $visita->compresor->modelo }}</span>
                    <span class="visita__fecha">
                        {{ \Carbon\Carbon::parse($visita->fecha_visita)->translatedFormat('d M Y') }}
                    </span>
                </div>
                <span class="estado estado--{{ Str::slug($estadoVisible) }}">
                    {{ $estadoVisible }}
                </span>
            </a>
        </div>
    @endif
        <p class="titulo" >ACCESOS RAPIDOS</p>
    <div class="content-container" >
        <a href="/tracking" class="card_content">
            <div>
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            TRACKING
            <small style="color: black">Sigue tus envios</small>
        </a>
        <a href="/repuestos" class="card_content">
            <div>
                <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
            REPUESTOS
            <small style="color: black">Realiza una compra</small>
        </a>
        <a href="/equipos" class="card_content">
            <div>
                <i class="fa-solid fa-gears"></i>
            </div>
            EQUIPOS
            <small style="color: black">Control de equipos</small>
        </a>
        <a href="/visitas" class="card_content">
            <div>
                <i class="fa-solid fa-id-badge"></i>
            </div>  
            VISITAS
            <small style="color: black">Agenda una visita</small>
        </a>
    </div><br>
    <div class="ws">
        <a class="btn-ws" href="https://wa.me/584128205357?text=Hola,%20me%20gustaría%20más%20información%20sobre%20sus%20servicios." target="_blank" rel="noopener noreferrer" aria-label="Chatear por WhatsApp"><i class="fa-brands fa-whatsapp"></i> ¿Necesitas ayuda? Escribenos</a>
    </div>

</div>  
<!-- ----------------------------------- -->
<div class="container-pc" style="flex-direction:column;">
    <div class="encabezado-dashboard">
        <div style="width: 50%;">
            <h3>Taller especializado</h3>
            <h1>REPARACIÓN Y VENTA DE COMPRESORES</h1>
            <small>Venta, mantenimiento y reparación de compresores, con seguimiento paso a paso de tu equipo.</small><br>
            <br><div style="display: flex; gap: 10px" >
                <a href="/repuestos" class="btn-login">VER REPUESTOS</a>
                <a href="{{ route('pre-alertar') }}" class="btn-register"> Pre-alertar mi equipo</a>
            </div>
        </div>
        <div style="width: 40%; display:flex; justify-content: center; align-items:center;">
        @if($visita)
            <div class="visitas-dashboard">
                @php
                    $estadoVisible = strtolower(trim($visita->estado)) === 'validada' ? 'Pendiente' : $visita->estado;
                @endphp
                <a href="..." class="visita visita--inicio visita--{{ Str::slug($estadoVisible) }}">
                    <div class="visita__info">
                        <span class="visita__etiqueta">Próxima visita</span>
                        <span class="visita__equipo">{{ $visita->compresor->modelo }}</span>
                        <span class="visita__fecha">
                            {{ \Carbon\Carbon::parse($visita->fecha_visita)->translatedFormat('d M Y') }}
                        </span>
                    </div>
                    <span class="estado estado--{{ Str::slug($estadoVisible) }}">
                        {{ $estadoVisible }}
                    </span>
                </a>
            </div>
        @endif
        </div>
    </div><br>
    <div style="padding-left: 40px;"><h2 class="tittle">NUESTROS SERVICIOS</h2></div><br>
    <div class="content-servicios">
        <div class="card-servicio">
            <div class="icono-pc"><i class="fa-solid fa-map-location-dot"></i></div>
            <h3>VENTA DE COMPRESORES</h3>
            <div>
                <small>Equipos nuevos y repuestos para tu taller o industria.</small><br>
                <a href="/repuestos">Ver repuestos ></a>
            </div>
        </div>
        <div class="card-servicio">
            <div class="icono-pc"><i class="fa-solid fa-map-location-dot"></i></div>
            <h3>MANTENIMIENTO</h3>
            <div>
                <small>Revisiones preventivas para evitar paradas inesperadas.</small><br>
                <a href="/visitas">Agendar visita ></a>
            </div>
        </div>
        <div class="card-servicio">
            <div class="icono-pc"><i class="fa-solid fa-map-location-dot"></i></div>
            <h3>REPARACIÓN</h3>
            <div>
                <small>Diagnóstico y reparación con seguimiento en linea.</small><br>
                <a href="/repuestos">Pre-alertar equipo ></a>
            </div>
        </div>
    
    </div>
         @include('dashboard-contenido', ['sufijo' => 'escritorio'])

    <div class="ws" >
        <div>
            <a class="btn-login" style="width: 90%;">¿TIENES DUDAS? ESCRIBENOS <button class="btn-ws">WhastAPP</button></a>  
        </div>
    </div><br>

    <footer class="none">
        @include('footer')
    </footer>
    
</div>
</body>
</html>