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
@if (session('password_updated'))
    <div role="status" style="max-width: 520px; margin: 16px auto; padding: 12px 16px; border-radius: 8px; background: #e8f5e9; color: #1b5e20;">
        {{ session('password_updated') }}
    </div>
@endif
@if (session('notification_preferences_updated'))
    <div role="status" style="max-width: 520px; margin: 16px auto; padding: 12px 16px; border-radius: 8px; background: #e8f5e9; color: #1b5e20;">
        {{ session('notification_preferences_updated') }}
    </div>
@endif
@if (session('profile_updated'))
    <div role="status" style="max-width: 520px; margin: 16px auto; padding: 12px 16px; border-radius: 8px; background: #e8f5e9; color: #1b5e20;">
        {{ session('profile_updated') }}
    </div>
@endif
<div class="container">
    <div class="card_perfil">
        <a href="#" class="card">
            <img src="{{ asset('img/logo1.png') }}" alt="" style="width: 70px">
            <div class="card_info">
                <span class="card_nombre">{{ auth()->user()->razon_social }}</span>
                <span class="card_email">
                    {{ auth()->user()->email }}
                </span>
            </div>
        </a>
    </div>
    <div style="display: flex; justify-content: center; align-items: center; gap:10px">
        <div class="card_content_perfil">
            <div style="display:flex; flex-direction:column; justify-content:center; align-items:center">
                <span style="font-weight: 600; font-size: 26px">{{ $cliente->visitas_tecnicas_count }}</span>
                <small style="color: #4A5568;;  font-size: 14px">Visitas</small>
            </div>
        </div>
        <div class="card_content_perfil">
            <div style="display:flex; flex-direction:column; justify-content:center; align-items:center">
                <span style="font-weight: 600; font-size: 26px">{{ $cliente->compresores_count }}</span>
                <small style="color: #4A5568;;  font-size: 14px">Equipos</small>
            </div>   
        </div>
        <div class="card_content_perfil">
            <div style="display:flex; flex-direction:column; justify-content:center; align-items:center">
                <span style="font-weight: 600; font-size: 26px">{{ $cliente->ordenes_servicio_count }}</span>
                <small style="color: #4A5568;;  font-size: 14px">Pedidos</small>
            </div>
        </div>
    </div><br>

    <div style="display:flex; flex-direction:column; justify-content:center; align-items:center" >
        <div class="content-perfil">
             <h3 style="margin: 0; color:black;">DATOS PERSONALES</h3>
            <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                <div class="icono"><i class="fa-solid fa-user"></i></div>
                <div style="display: flex; flex-direction:column">
                    <label for="nombre">NOMBRE</label>
                    <span id="nombre">{{ auth()->user()->razon_social }}</span>
                </div>
            </div>
            <!-- ---------------------------- -->
            <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                <div class="icono"><i class="fa-solid fa-envelope"></i></div>
                <div style="display: flex; flex-direction:column">
                    <label for="email">CORREO ELECTRONICO</label>
                    <span id="email">{{ auth()->user()->email }}</span>
                </div>
            </div>
            <!-- ---------------------------- -->
            <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                <div class="icono"><i class="fa-solid fa-id-card"></i></div>
                <div style="display: flex; flex-direction:column">
                    <label for="cedula">IDENTIFICACION</label>
                    <span id="cedula">{{ auth()->user()->identificacion }}</span>
                </div>
            </div>
            <!-- ---------------------------- -->
            <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                <div class="icono"><i class="fa-solid fa-phone"></i></div>
                <div style="display: flex; flex-direction:column">
                    <label for="telefono">TELEFONO</label>
                    <span id="telefono">{{ $cliente->telefono }}</span>
                </div>
            </div>
            <!-- ---------------------------- -->
            <div style="display: flex; align-items:center; gap:15px;">
                <div class="icono"><i class="fa-solid fa-map-location-dot"></i></div>
                <div style="display: flex; flex-direction:column">
                    <label for="direccion">DIRECCION</label>
                    <span id="direccion">{{ auth()->user()->direccion }}</span>
                </div>
            </div>
            <!-- ---------------------------- -->
            <button type="button" class="btn-login" data-open-profile-modal>EDITAR DATOS</button>
        </div><br>

        <div class="content-opciones">
            <button type="button" data-open-password-modal style="width: 100%; padding: 0; border: 0; background: transparent; text-align: left; cursor: pointer;">
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                    <div class="icono"><i class="fa-solid fa-map-location-dot"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <p>Cambiar contraseña</p>
                    </div>
                </div>
            </button>
            <button type="button" data-open-notification-preferences style="width: 100%; padding: 0; border: 0; background: transparent; text-align: left; cursor: pointer;">
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                    <div class="icono"><i class="fa-solid fa-map-location-dot"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <p>Preferencias de notificaciones</p>
                    </div>
                </div>
            </button>
            <a href="#">
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                    <div class="icono"><i class="fa-solid fa-map-location-dot"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <p>Ayuda por whatsapp</p>
                    </div>
                </div>
                
            </a>
            
        </div><br>
    </div>

    <div style="display: flex; align-items: center; justify-content: center;">
        <a class="btn_close" href="/logout" aria-label="Cerrar sesion"> Cerrar sesión</a>
    </div><br><br>
</div>
<!-- ------------------------------------ -->
<div class="container-pc" style="flex-direction:column; padding-left:55px; padding-top: 20px">
    <h1 style="margin: 0">MI CUENTA</h1>
    <small style="color:#4A5568">Administra tus datos personales</small>
</div><br>
    <div class="container-pc" style="justify-content:center; gap:20px">

    <div class="content-perfil-pc" style="display: flex; flex-direction:column">
        <div style="display: flex; flex-direction:column; justify-content:center; align-items:center">
            <img src="{{ asset('img/logo1.png') }}" alt="" style="width: 90px">
            <div style="display: flex; flex-direction:column; justify-content:center; align-items:center; margin-top:10px">
                <span style="font-size: 24px; font-weight: 700;">{{ auth()->user()->razon_social }}</span>
                <span>
                    {{ auth()->user()->email }}
                </span>
            </div>    
        </div><br>
        <div class="content-opciones">
            <button type="button" data-open-password-modal style="width: 100%; padding: 0; border: 0; background: transparent; text-align: left; cursor: pointer;">
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                    <div class="icono-pc"><i class="fa-solid fa-map-location-dot"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <p>Cambiar contraseña</p>
                    </div>
                </div>
            </button>
            <button type="button" data-open-notification-preferences style="width: 100%; padding: 0; border: 0; background: transparent; text-align: left; cursor: pointer;">
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                    <div class="icono-pc"><i class="fa-solid fa-map-location-dot"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <p>Preferencias de notificaciones</p>
                    </div>
                </div>
            </button>
            <a href="https://wa.me/584128205357?text=Hola,%20me%20tengo%20una%20duda%20con%20" target="_blank">
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                    <div class="icono-pc"><i class="fa-solid fa-map-location-dot"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <p>Ayuda por whatsapp</p>
                    </div>
                </div>
            </a>
            <div style="display: flex; align-items: center; justify-content: center;">
                <a class="btn_close" style="color: #cb0b0b" href="/logout" aria-label="Cerrar sesion"> Cerrar sesión</a>
            </div>
        </div>   
    </div>

    <div>
        <div style="display: flex; justify-content:center; align-items:center; gap:20px">
            <div class="card_content_perfil">
                <div style="display:flex;">
                    <span style="font-weight: 600; font-size: 36px">{{ $cliente->visitas_tecnicas_count }}</span>
                    <small style="color: #4A5568;;  font-size: 16px">Visitas</small>
                </div>
            </div>
            <!-- ---------------------------- -->
            <div class="card_content_perfil">
                <div style="display:flex;">
                    <span style="font-weight: 600; font-size: 36px">{{ $cliente->compresores_count }}</span>
                    <small style="color: #4A5568;;  font-size: 16px">Equipos</small>
                </div>   
            </div>
            <!-- ---------------------------- -->
            <div class="card_content_perfil">
                <div style="display:flex;">
                    <span style="font-weight: 600; font-size: 36px">{{ $cliente->ordenes_servicio_count }}</span>
                    <small style="color: #4A5568;;  font-size: 16px">Pedidos</small>
                </div>
            </div>
        </div><br>
        <div class="content-datos">
            <div class="tittle-datos" style="display: flex; justify-content:space-between; align-items:center">
                <h2 >DATOS PERSONALES</h2>
                <button type="button" class="btn-login" data-open-profile-modal style="width: 30%; height: 45px">EDITAR DATOS</button>
            </div>
            <div class="grid-datos">
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                    <div class="icono-pc"><i class="fa-solid fa-user"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <label for="nombre">NOMBRE</label>
                        <span id="nombre">{{ auth()->user()->razon_social }}</span>
                    </div>
                </div>
                <!-- ---------------------------- -->
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                    <div class="icono-pc"><i class="fa-solid fa-envelope"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <label for="email">CORREO ELECTRONICO</label>
                        <span id="email">{{ auth()->user()->email }}</span>
                    </div>
                </div>
                <!-- ---------------------------- -->
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                    <div class="icono-pc"><i class="fa-solid fa-id-card"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <label for="cedula">IDENTIFICACION</label>
                        <span id="cedula">{{ auth()->user()->identificacion }}</span>
                    </div>
                </div>
                <!-- ---------------------------- -->
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF;">
                    <div class="icono-pc"><i class="fa-solid fa-phone"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <label for="telefono">TELEFONO</label>
                        <span id="telefono">{{ $cliente->telefono }}</span>
                    </div>
                </div>
                <!-- ---------------------------- -->
                <div style="display: flex; align-items:center; gap:15px; border-bottom: 1px solid #E3E8EF">
                    <div class="icono-pc"><i class="fa-solid fa-map-location-dot"></i></div>
                    <div style="display: flex; flex-direction:column">
                        <label for="direccion">DIRECCION</label>
                        <span id="direccion">{{ auth()->user()->direccion }}</span>
                    </div>
                </div>
                <!-- ---------------------------- -->
            </div>
        </div>
    </div>

    </div><br><br>

@php
    $passwordFormHasErrors = $errors->has('current_password')
        || $errors->has('password')
        || $errors->has('password_confirmation');
    $notificationPreferencesFormHasErrors = $errors->has('preferences')
        || $errors->has('preferences.visit_reminders')
        || $errors->has('preferences.tracking_updates');
    $profileFormHasErrors = $errors->has('razon_social')
        || $errors->has('tipo')
        || $errors->has('identificacion')
        || $errors->has('telefono')
        || $errors->has('email')
        || $errors->has('direccion');
@endphp
<div id="overlay-cambiar-contrasena" class="overlay" style="display: {{ $passwordFormHasErrors ? 'flex' : 'none' }};" role="dialog" aria-modal="true" aria-labelledby="titulo-cambiar-contrasena">
    <div class="overlay-backdrop" data-close-password-modal></div>
    <section class="overlay-card" style="width: min(460px, calc(100% - 32px));">
        <div class="overlay-header">
            <h2 id="titulo-cambiar-contrasena">Cambiar contraseña</h2>
            <button type="button" class="btn-close" data-close-password-modal aria-label="Cerrar">×</button>
        </div>
        <form action="{{ route('perfil.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-field">
                <label for="current_password">Contraseña actual</label>
                <input id="current_password" name="current_password" type="password" class="input-login" autocomplete="current-password" required>
                @error('current_password')
                    <small role="alert" style="display: block; color: #b91c1c; margin: -6px 0 10px;">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-field">
                <label for="password">Nueva contraseña</label>
                <input id="password" name="password" type="password" class="input-login" minlength="8" autocomplete="new-password" required>
                @error('password')
                    <small role="alert" style="display: block; color: #b91c1c; margin: -6px 0 10px;">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-field">
                <label for="password_confirmation">Confirmar nueva contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="input-login" minlength="8" autocomplete="new-password" required>
                @error('password_confirmation')
                    <small role="alert" style="display: block; color: #b91c1c; margin: -6px 0 10px;">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn-login">Guardar contraseña</button>
        </form>
    </section>
</div>
<div id="overlay-preferencias-notificaciones" class="overlay" style="display: {{ $notificationPreferencesFormHasErrors ? 'flex' : 'none' }};" role="dialog" aria-modal="true" aria-labelledby="titulo-preferencias-notificaciones">
    <div class="overlay-backdrop" data-close-notification-preferences></div>
    <section class="overlay-card" style="width: min(460px, calc(100% - 32px));">
        <div class="overlay-header">
            <h2 id="titulo-preferencias-notificaciones">Preferencias de notificaciones</h2>
            <button type="button" class="btn-close" data-close-notification-preferences aria-label="Cerrar">×</button>
        </div>
        <p>Elige qué avisos quieres recibir en esta aplicación.</p>
        <form action="{{ route('perfil.notifications.update') }}" method="POST">
            @csrf
            @method('PUT')

            <label style="display: flex; align-items: center; gap: 10px; margin: 16px 0;">
                <input type="hidden" name="preferences[visit_reminders]" value="0">
                <input
                    type="checkbox"
                    name="preferences[visit_reminders]"
                    value="1"
                    @checked((bool) old('preferences.visit_reminders', $notificationPreferences['visit_reminders']))
                >
                <span>Recordatorios de visitas técnicas</span>
            </label>
            @error('preferences.visit_reminders')
                <small role="alert" style="display: block; color: #b91c1c; margin-top: -12px;">{{ $message }}</small>
            @enderror
            <label style="display: flex; align-items: center; gap: 10px; margin: 16px 0;">
                <input type="hidden" name="preferences[tracking_updates]" value="0">
                <input
                    type="checkbox"
                    name="preferences[tracking_updates]"
                    value="1"
                    @checked((bool) old('preferences.tracking_updates', $notificationPreferences['tracking_updates']))
                >
                <span>Actualizaciones del estado de mis equipos (tracking)</span>
            </label>
            @error('preferences.tracking_updates')
                <small role="alert" style="display: block; color: #b91c1c; margin-top: -12px;">{{ $message }}</small>
            @enderror
            @error('preferences')
                <small role="alert" style="display: block; color: #b91c1c; margin-bottom: 10px;">{{ $message }}</small>
            @enderror
            <button type="submit" class="btn-login">Guardar preferencias</button>
        </form>
    </section>
</div>
<div id="overlay-editar-perfil" class="overlay" style="display: {{ $profileFormHasErrors ? 'flex' : 'none' }};" role="dialog" aria-modal="true" aria-labelledby="titulo-editar-perfil">
    <div class="overlay-backdrop" data-close-profile-modal></div>
    <section class="overlay-card" style="width: min(520px, calc(100% - 32px));">
        <div class="overlay-header">
            <h2 id="titulo-editar-perfil">Editar datos personales</h2>
            <button type="button" class="btn-close" data-close-profile-modal aria-label="Cerrar">×</button>
        </div>
        <form action="{{ route('perfil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-field">
                <label for="profile-razon-social">Nombre completo</label>
                <input id="profile-razon-social" name="razon_social" type="text" class="input-login" maxlength="100" value="{{ old('razon_social', $cliente->razon_social) }}" required>
                @error('razon_social')
                    <small role="alert" style="display: block; color: #b91c1c; margin: -6px 0 10px;">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-grid">
                <div>
                    <label for="profile-tipo">Tipo de identificación</label>
                    <select id="profile-tipo" name="tipo" class="input-login" required>
                        @foreach (['V', 'E', 'J', 'G'] as $tipo)
                            <option value="{{ $tipo }}" @selected(old('tipo', $cliente->tipo) === $tipo)>{{ $tipo }}</option>
                        @endforeach
                    </select>
                    @error('tipo')
                        <small role="alert" style="display: block; color: #b91c1c; margin: -6px 0 10px;">{{ $message }}</small>
                    @enderror
                </div>
                <div>
                    <label for="profile-identificacion">Identificación</label>
                    <input id="profile-identificacion" name="identificacion" type="text" class="input-login" inputmode="numeric" pattern="[0-9]{1,8}" maxlength="8" value="{{ old('identificacion', $cliente->identificacion) }}" required>
                    @error('identificacion')
                        <small role="alert" style="display: block; color: #b91c1c; margin: -6px 0 10px;">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="form-field">
                <label for="profile-email">Correo electrónico</label>
                <input id="profile-email" name="email" type="email" class="input-login" maxlength="255" value="{{ old('email', $cliente->email) }}" required>
                @error('email')
                    <small role="alert" style="display: block; color: #b91c1c; margin: -6px 0 10px;">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-field">
                <label for="profile-telefono">Teléfono (11 dígitos)</label>
                <input id="profile-telefono" name="telefono" type="tel" class="input-login" inputmode="numeric" pattern="(0412|0422|0414|0424|0416|0426)[0-9]{7}" maxlength="11" value="{{ old('telefono', $cliente->telefono) }}" placeholder="04121234567" required>
                @error('telefono')
                    <small role="alert" style="display: block; color: #b91c1c; margin: -6px 0 10px;">{{ $message }}</small>
                @enderror
            </div>
            <div class="form-field">
                <label for="profile-direccion">Dirección</label>
                <textarea id="profile-direccion" name="direccion" class="input-login" maxlength="255" required>{{ old('direccion', $cliente->direccion) }}</textarea>
                @error('direccion')
                    <small role="alert" style="display: block; color: #b91c1c; margin: -6px 0 10px;">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn-login">Guardar datos</button>
        </form>
    </section>
</div>
</body>
</html>