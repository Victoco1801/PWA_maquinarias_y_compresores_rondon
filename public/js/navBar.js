let ultimoScroll = 0;
// Como en tu HTML usas class="navbar" en lugar de id="navbar", la seleccionamos así:
const navbar = document.querySelector('.navbar');
const umbralScroll = 30; // Margen mínimo de scroll para activar el efecto

window.addEventListener('scroll', () => {
    let scrollActual = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollActual < 0) return; // Evita rebotes en móviles

    if (scrollActual > ultimoScroll && scrollActual > umbralScroll) {
        // Scrolleando hacia ABAJO -> Ocultar navbar hacia abajo
        navbar.classList.add('oculto');
    } else if (scrollActual < ultimoScroll) {
        // Scrolleando hacia ARRIBA -> Mostrar navbar
        navbar.classList.remove('oculto');
    }

    ultimoScroll = scrollActual;
}, { passive: true });

const overlayNotificaciones = document.querySelector('#overlay-notificaciones');

if (overlayNotificaciones) {
    const botonesNotificaciones = document.querySelectorAll('.btn-notificaciones');
    const listaNotificaciones = overlayNotificaciones.querySelector('.notificaciones-lista');
    const botonLeerTodas = overlayNotificaciones.querySelector('.notificaciones-leer-todas');
    const panelNotificaciones = overlayNotificaciones.querySelector('.overlay-card-navbar');
    const overlayCarrito = document.querySelector('#overlay-carrito');
    const panelCarrito = overlayCarrito?.querySelector('.overlay-card-navbar');
    const botonesCarrito = document.querySelectorAll(
        '[data-cart-toggle], .encabezado-btn .nav-navbar[href]'
    );
    const urlNotificaciones = '/notificaciones';
    const tokenCsrf = document.querySelector('meta[name="csrf-token"]')?.content;

    const actualizarContadores = (cantidad) => {
        botonesNotificaciones.forEach((boton) => {
            const contador = boton.querySelector('.notificaciones-contador');
            contador.textContent = cantidad > 99 ? '99+' : String(cantidad);
            contador.hidden = cantidad === 0;
            boton.setAttribute('aria-label', cantidad > 0
                ? `Notificaciones, ${cantidad} sin leer`
                : 'Notificaciones');
        });
        botonLeerTodas.disabled = cantidad === 0;
    };

    const crearElemento = (tag, className, text) => {
        const elemento = document.createElement(tag);
        elemento.className = className;
        elemento.textContent = text;
        return elemento;
    };

    const cargarNotificaciones = async () => {
        listaNotificaciones.setAttribute('aria-busy', 'true');

        try {
            const respuesta = await fetch(urlNotificaciones, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!respuesta.ok) {
                throw new Error('No se pudieron cargar las notificaciones.');
            }

            const datos = await respuesta.json();
            listaNotificaciones.replaceChildren();
            actualizarContadores(datos.unread_count);

            if (datos.notifications.length === 0) {
                listaNotificaciones.append(crearElemento('p', 'notificaciones-vacias', 'No tienes notificaciones.'));
                return;
            }

            datos.notifications.forEach((notificacion) => {
                const item = document.createElement('a');
                item.className = `notificacion-item${notificacion.read_at ? '' : ' notificacion-item--unread'}`;
                item.href = notificacion.url || '#';

                const contenido = document.createElement('span');
                contenido.className = 'notificacion-contenido';
                contenido.append(
                    crearElemento('strong', 'notificacion-titulo', notificacion.title),
                    crearElemento('span', 'notificacion-mensaje', notificacion.message),
                    crearElemento('time', 'notificacion-fecha', new Date(notificacion.created_at).toLocaleString()),
                );
                item.append(contenido);
                item.addEventListener('click', async (event) => {
                    if (notificacion.read_at) {
                        return;
                    }

                    event.preventDefault();
                    try {
                        await fetch(`${urlNotificaciones}/${encodeURIComponent(notificacion.id)}/leer`, {
                            method: 'PATCH',
                            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': tokenCsrf },
                            credentials: 'same-origin',
                        });
                    } finally {
                        window.location.assign(item.href);
                    }
                });
                listaNotificaciones.append(item);
            });
        } catch (error) {
            listaNotificaciones.replaceChildren(crearElemento(
                'p',
                'notificaciones-vacias',
                'No fue posible cargar las notificaciones. Intenta nuevamente.',
            ));
        } finally {
            listaNotificaciones.setAttribute('aria-busy', 'false');
        }
    };

    const cerrarNotificaciones = () => {
        overlayNotificaciones.style.display = 'none';
        botonesNotificaciones.forEach((boton) => boton.setAttribute('aria-expanded', 'false'));
    };

    botonesNotificaciones.forEach((boton) => {
        boton.addEventListener('click', () => {
            const estaAbierto = overlayNotificaciones.style.display !== 'none';
            overlayNotificaciones.style.display = estaAbierto ? 'none' : 'flex';
            botonesNotificaciones.forEach((otroBoton) => otroBoton.setAttribute('aria-expanded', String(!estaAbierto)));

            if (!estaAbierto) {
                cargarNotificaciones();
            }
        });
    });

    overlayNotificaciones.querySelector('.overlay-backdrop-navbar').addEventListener('click', cerrarNotificaciones);

    document.addEventListener('click', (event) => {
        const target = event.target;
        const clickEnPanelCarrito = panelCarrito?.contains(target)
            || Array.from(botonesCarrito).some((boton) => boton.contains(target));
        const clickEnPanelNotificaciones = panelNotificaciones.contains(target)
            || Array.from(botonesNotificaciones).some((boton) => boton.contains(target));

        if (clickEnPanelCarrito || clickEnPanelNotificaciones) {
            return;
        }

        if (overlayCarrito) {
            overlayCarrito.style.display = 'none';
        }

        cerrarNotificaciones();
    });

    botonLeerTodas.addEventListener('click', async () => {
        try {
            const respuesta = await fetch(`${urlNotificaciones}/leer-todas`, {
                method: 'PATCH',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': tokenCsrf },
                credentials: 'same-origin',
            });

            if (respuesta.ok) {
                await cargarNotificaciones();
            }
        } catch (error) {
            listaNotificaciones.setAttribute('aria-busy', 'false');
        }
    });

    cargarNotificaciones();
}