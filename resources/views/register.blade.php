<!DOCTYPE html>
<html>
<head>
    <title>Crear cuenta</title>
    @include('head')
    
</head>
<body>
<div class="container-login" >
    <div class="encabezado-login">
        <a href="/" style="color: white; text-decoration: none; ">< Volver</a>
        <h1>MAQUINARIAS Y COMPRESORES</h1>
        <h3>RONDÓN, C.A.</h3>
        <div class="phone register-description">
            <small style="color: #C9D4E6;">Venta, mantenimiento y reparacion de compresores</small>
        </div>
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
                <div style="display: flex; flex-direction:column; color: white"">
                    <span for="cedula">Seguimiento de reparaciones</span>
                    <span id="cedula">Conoce el estado de tu compresor paso a paso</span>
                </div>
            </div>
            <div style="display: flex; align-items:center; gap:15px;">
                <div class="icono"><i class="fa-solid fa-id-card"></i></div>
                <div style="display: flex; flex-direction:column; color: white"">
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

        <form id="form-registro-usuario" class="form-register" action="/api/usuario/crear" method="POST">
            @csrf
            <h1 style="margin: 0;">Crear Cuenta</h1>
            <small style="color: black;">Registrate para gestionar tus equipos y servicios</small>
            <div class="form-field">
                <label for="name">Nombre completo</label>
                <input id="name" type="text" name="name" class="input-login" placeholder="Nombre y apellido" minlength="3" maxlength="100" required>
            </div>
            <div class="form-field">
                <label for="email">Correo electrónico</label>
                <input id="email" type="email" name="email" class="input-login" placeholder="correo@empresa.com" maxlength="255" required>
            </div>
            <div class="form-grid">
                <div>
                    <label for="tipo">Tipo de ID</label>
                    <select id="tipo" name="tipo" class="input-login" required>
                        <option value="">Selecciona el tipo</option>
                        <option value="V">V</option>
                        <option value="E">E</option>
                        <option value="J">J</option>
                        <option value="G">G</option>
                    </select>
                </div>
                <div>
                    <label for="identificacion">Identificación</label>
                    <input id="identificacion" type="text" name="identificacion" class="input-login" inputmode="numeric" pattern="[0-9]{1,8}" maxlength="8" placeholder="12345678" required>
                </div>
                <div>
                    <label for="linea">Línea</label>
                    <select id="linea" name="linea" class="input-login" required>
                        <option value="">Selecciona la línea</option>
                        <option value="0412">0412 - Digitel</option>
                        <option value="0422">0422 - Digitel</option>
                        <option value="0414">0414 - Movistar</option>
                        <option value="0424">0424 - Movistar</option>
                        <option value="0416">0416 - Movilnet</option>
                        <option value="0426">0426 - Movilnet</option>
                    </select>
                </div>
                <div>
                    <label for="telefono">Número de teléfono</label>
                    <input id="telefono" type="tel" name="telefono" class="input-login" inputmode="numeric" pattern="[0-9]{7}" maxlength="7" placeholder="1234567" required>
                </div>
            </div>
            <div class="form-field">
                <label for="direccion">Dirección</label>
                <textarea id="direccion" name="direccion" class="input-login" maxlength="255" placeholder="Calle, sector, ciudad" required></textarea>
            </div>

            <div class="form-field">
                <label for="password">Contraseña</label>
                <input id="password" type="password" name="password" class="input-login" placeholder="Mínimo 8 caracteres" minlength="8" required>
            </div>
            <div class="form-field">
                <label for="confirm_password">Confirmar contraseña</label>
                <input id="confirm_password" type="password" name="password_confirmation" class="input-login" minlength="8" required>
            </div>

            <button type="submit" class="btn-login">
                Crear
            </button>
            <br>
            <small style="display:flex; justify-content: center; align-items:center; color: #5B6678;">¿Ya tienes cuenta?<a href="/" style="color: #0B5FC4; text-decoration: none"> inicia sesion</a></small>
        </form>
    </div>
    <footer class="pie">
        © Maquinarias y Compresores Rondón, C.A. <span id="anio"></span>
    </footer>
    <script>
        document.getElementById("anio").textContent = new Date().getFullYear();
    </script>
    <script>
            document.getElementById('form-registro-usuario').addEventListener('submit', async function(event) {
                event.preventDefault();

                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        headers: {
                            Accept: 'application/json',
                        },
                        body: new FormData(this),
                    });
                    const result = await response.json();

                    if (!response.ok) {
                        const errors = Object.values(result.errors || {}).flat();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errors.join(' ') || result.message || 'No se pudo crear la cuenta.',
                        });
                        return;
                    }

                    mostrarAlertaSwal('success', result.message);
                    setTimeout(function() {
                        window.location.href = '/login';
                    }, 1200);
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No fue posible completar el registro. Inténtalo de nuevo.',
                    });
                }
            });
    </script>
</div> 
<script src="{{ asset('js/validaciones.js') }}"></script>
<script src="{{ asset('js/swal.js') }}"></script>
</body>
</html>