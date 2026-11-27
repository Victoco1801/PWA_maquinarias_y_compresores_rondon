<!DOCTYPE html>
<html>
<head>

    <link rel="icon" type="image/png" href="{{ asset('img/logo1.png') }}?v=1">
    @include('head')
</head>
<body>

<div id="loader-wrapper" style="display:none;">
    <div class="img-loader">
    <img id="loader-logo" src="{{ asset('img/logo.png') }}" alt="logo" />
    </div>
</div>

<div class="container-login">

    <div class="encabezado-login">
        <h1>MAQUINARIAS Y COMPRESORES</h1>
        <h3>RONDÓN, C.A.</h3>
        <small style="color: #C9D4E6;">Venta, mantenimiento y reparacion de compresores</small>
        <div class="info">
            <div style="display: flex; align-items:center; gap:15px;">
                <div class="icono"><i class="fa-solid fa-id-card"></i></div>
                <div style="display: flex; flex-direction:column; color: white">
                    <span for="cedula">Seguimiento de reparaciones</span>
                    <span id="cedula">Conoce el estado de tu compresor paso a paso</span>
                </div>
            </div>
            <div style="display: flex; align-items:center; gap:15px;">
                <div class="icono"><i class="fa-solid fa-id-card"></i></div>
                <div style="display: flex; flex-direction:column; color: white">
                    <span for="cedula">Seguimiento de reparaciones</span>
                    <span id="cedula">Conoce el estado de tu compresor paso a paso</span>
                </div>
            </div>
            <div style="display: flex; align-items:center; gap:15px;">
                <div class="icono"><i class="fa-solid fa-id-card"></i></div>
                <div style="display: flex; flex-direction:column; color: white">
                    <span for="cedula">Seguimiento de reparaciones</span>
                    <span id="cedula">Conoce el estado de tu compresor paso a paso</span>
                </div>
            </div>
        </div>
        <footer class="pata">
            © Maquinarias y Compresores Rondón, C.A. <span id="anio"></span>
        </footer>
    </div>
    <div class="container-form">
        <form id="login-form" class="form-login" method="POST" style="display: flex; flex-direction: column; align-items: center;" action="{{ route('login') }}">
            @csrf

            <div style="display: flex; justify-content: center; align-items: center;">
                <h1 style="color: #0A1F44; margin:0">BIENVENIDO</h1>
            </div><br>
            <div style="width: 100%;">
                <span style="color: #4A5568;">Correo electronico</span>
                <input type="email" name="email" placeholder="Correo electrónico" value="{{ old('email') }}" class="input-login" required>
            </div>
            
            <div style="width: 100%;">
                <span style="color: #4A5568;">Contraseña</span>
                <input type="password" placeholder="Contraseña" name="password" class="input-login" required>
                <a href="#" class="contraseña">¿Olvidaste tu contraseña?</a>
            </div><br>
            <div class="botones-login">
                <button type="submit" class="btn-login">
                    Entrar
                </button>
                @error('email')
                    <small role="alert">{{ $message }}</small>
                @enderror
                <div class="separador">o</div>
                <div class="btn-down-phone">
                    <a href="/register" class="btn-register" style="text-decoration: none; color: #0B6BCB; font-size: 14px; margin-bottom: 10px">¿No tienes cuenta? Registrate.</a>
                    <a class="btn-ws" href="https://wa.me/584128205357?text=Hola,%20me%20gustaría%20más%20información%20sobre%20sus%20servicios." target="_blank" rel="noopener noreferrer" aria-label="Chatear por WhatsApp">Contactanos por whastapp <i class="fa-brands fa-whatsapp"></i></a>
                </div>
                <div class="btn-down">
                    <a href="/register" class="btn-register" style="text-decoration: none; color: #0B6BCB; font-size: 14px">Registrate</a>
                    <a class="btn-ws" href="https://wa.me/584128205357?text=Hola,%20me%20gustaría%20más%20información%20sobre%20sus%20servicios." target="_blank" rel="noopener noreferrer" aria-label="Chatear por WhatsApp"> Whastapp <i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>   
        </form>
    </div>
    <footer class="pie">
        © Maquinarias y Compresores Rondón, C.A. <span id="anio"></span>
    </footer>
</div>    
<script>
  document.getElementById("anio").textContent = new Date().getFullYear();
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginForm = document.getElementById('login-form');
        const loader = document.getElementById('loader-wrapper');
        if (!loginForm || !loader) {
            return;
        }

        loginForm.addEventListener('submit', function() {
            loader.style.display = 'flex';
        });
    });
</script>
</body>
</html>