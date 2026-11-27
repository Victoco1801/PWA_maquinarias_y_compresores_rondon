// Limitar a 8 dígitos el campo de identificación-------------------------------------
function limitarCedula(id) {
    const input = document.getElementById(id);
    if (!input) return;

    input.addEventListener('input', function() {
        let value = String(this.value).replace(/\D/g, '');
        if (value.length > 8) {
            value = value.slice(0, 8);
        }
        this.value = value;
    });
}

['identificacion', 'cedula']
    .forEach(limitarCedula);

// limitar a 4 dígitos el campo de ping------------------------------------------
function limitarPing(id) {
    const input = document.getElementById(id);
    if (!input) return;

    input.addEventListener('input', function() {
        let value = String(this.value).replace(/\D/g, '');
        if (value.length > 4) {
            value = value.slice(0, 4);
        }
        this.value = value;
    });
}

['ping', 'editar-usuario-ping']
    .forEach(limitarPing);

// limitar a 7 dígitos el campo de teléfono------------------------------------------
function limitarTelefono(id) {
    const input = document.getElementById(id);
    if (!input) return;

    input.addEventListener('input', function() {
        let value = String(this.value).replace(/\D/g, '');
        if (value.length > 7) {
            value = value.slice(0, 7);
        }
        this.value = value;
    });
}

['telefono', 'contacto', 'telefono-proveedor', 'contacto-proveedor', 'telefono-proveedor-editar', 'contacto-proveedor-editar', 'editar-telefono']
    .forEach(limitarTelefono);


// sugerencia de autocompletado para el campo de correo electronico-------------------
const emailInput = document.getElementById('email');
const datalist = document.getElementById('email-sugerencias');
const dominios = ['gmail.com', 'hotmail.com', 'yahoo.com', 'outlook.com', 'icloud.com'];

if (emailInput && datalist) {
    let bloqueado = false;
    let ultimaSugerencia = '';
    emailInput.addEventListener('input', function(e) {
        if (bloqueado) return;
        let valor = emailInput.value;
        // No permitir espacios antes del arroba
        if (/\s@/.test(valor) || valor.startsWith(' ')) {
            valor = valor.replace(/\s+@/, '@').replace(/^\s+/, '');
            emailInput.value = valor;
        }
        const atIndex = valor.indexOf('@');
        datalist.innerHTML = '';
        if (atIndex !== -1) {
            // Si el valor coincide con una sugerencia, permitirlo y desbloquear escritura
            const parteLocal = valor.slice(0, atIndex);
            const match = dominios.find(dom => valor === parteLocal + '@' + dom);
            if (match) {
                bloqueado = false;
                ultimaSugerencia = valor;
                // Permitir seguir escribiendo después del dominio
                setTimeout(() => {
                    emailInput.setSelectionRange(valor.length, valor.length);
                }, 0);
                return;
            }
            // Bloquear escritura después del arroba
            emailInput.value = valor.slice(0, atIndex + 1);
            dominios.forEach(dom => {
                const sugerencia = valor.slice(0, atIndex) + '@' + dom;
                const option = document.createElement('option');
                option.value = sugerencia;
                datalist.appendChild(option);
            });
        }
    });
    // Forzar selección de dominio al elegir una opción del datalist
    emailInput.addEventListener('change', function(e) {
        const valor = emailInput.value;
        const atIndex = valor.indexOf('@');
        if (atIndex !== -1) {
            const parteLocal = valor.slice(0, atIndex);
            // Si el valor no es exactamente una de las sugerencias, limpiar
            const valido = dominios.some(dom => valor === parteLocal + '@' + dom);
            if (!valido) {
                emailInput.value = parteLocal + '@';
            } else {
                // Si selecciona una sugerencia, desbloquear y permitir seguir escribiendo
                bloqueado = false;
                ultimaSugerencia = valor;
                setTimeout(() => {
                    emailInput.setSelectionRange(valor.length, valor.length);
                }, 0);
            }
        }
    });
    // Si borra algo después del arroba, borra todo hasta el arroba
    emailInput.addEventListener('keydown', function(e) {
        const valor = emailInput.value;
        const atIndex = valor.indexOf('@');
        if (atIndex !== -1 && emailInput.selectionStart > atIndex) {
            // Si intenta escribir o borrar después del arroba
            if (e.key !== 'Tab' && e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') {
                // Si es backspace o delete, borra todo después del arroba
                if (e.key === 'Backspace' || e.key === 'Delete') {
                    emailInput.value = valor.slice(0, atIndex + 1);
                    e.preventDefault();
                } else if (!['Unidentified'].includes(e.key)) {
                    // Bloquea cualquier otra tecla
                    e.preventDefault();
                }
            }
        }
    });
    // Validar al enviar que el correo sea uno de la lista
    emailInput.form.addEventListener('submit', function(e) {
        const valor = emailInput.value;
        const atIndex = valor.indexOf('@');
        const parteLocal = valor.slice(0, atIndex);
        const valido = dominios.some(dom => valor === parteLocal + '@' + dom);
        if (!valido) {
            e.preventDefault();
            alert('Debes seleccionar un correo electrónico de la lista sugerida.');
            emailInput.focus();
        }
    });
}

// ---------confirmacion de contraseña----------------------
const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('confirm_password');

if (passwordInput && confirmPasswordInput) {
    function validarContraseñas() {
        const contraseñasCoinciden = !confirmPasswordInput.value || passwordInput.value === confirmPasswordInput.value;
        confirmPasswordInput.setCustomValidity(contraseñasCoinciden ? '' : 'Las contraseñas no coinciden.');
    }

    passwordInput.addEventListener('input', validarContraseñas);
    confirmPasswordInput.addEventListener('input', validarContraseñas);
}
// --------INVENTARIO STOCk---------
document.addEventListener('DOMContentLoaded', function() {
                const form = document.querySelector('#form-registro-producto');
                if (form) {
                    form.addEventListener('submit', function(event) {
                        const stockMinimo = Number(document.querySelector('#stock_minimo').value);
                        const stockMaximo = Number(document.querySelector('#stock_maximo').value);
                        const cantidad = Number(document.querySelector('#cantidad').value);
                        const costo = Number(document.querySelector('#costo').value);
                        const venta = Number(document.querySelector('#venta').value);

                        if (stockMinimo > stockMaximo) {
                            event.preventDefault();
                            event.stopImmediatePropagation();
                            mostrarAlertaSwal('error', 'El stock mínimo no puede ser mayor que el stock máximo.');
                            return;
                        }

                        if (cantidad > stockMaximo) {
                            event.preventDefault();
                            event.stopImmediatePropagation();
                            mostrarAlertaSwal('error', 'La cantidad no puede ser mayor que el stock máximo.');
                            return;
                        }

                        if (costo < 0 || venta < 0) {
                            event.preventDefault();
                            event.stopImmediatePropagation();
                            mostrarAlertaSwal('error', 'El costo y la venta no pueden ser negativos.');
                            return;
                        }

                        if (venta < costo) {
                            event.preventDefault();
                            event.stopImmediatePropagation();
                            mostrarAlertaSwal('error', 'El precio de venta no puede ser menor que el costo.');
                            return;
                        }
                    });
                }
            });

// --------Validacion metodo de pago---------
document.addEventListener('DOMContentLoaded', function() {
    const paymentSelect = document.getElementById('pago');
    const imageContainer = document.getElementById('imagen-container');

    if (!paymentSelect || !imageContainer) {
        return;
    }

    function toggleImageInput() {
        const shouldShow = ['PG', 'Z', 'BNC', 'T'].includes(paymentSelect.value);
        imageContainer.style.display = shouldShow ? 'flex' : 'none';
    }

    paymentSelect.addEventListener('change', toggleImageInput);
    toggleImageInput();
});

// --------Validacion metodo de pago---------
document.addEventListener('DOMContentLoaded', function() {
    const paymentSelect = document.getElementById('pago_crear');
    const imageContainer = document.getElementById('comprobante-container');

    if (!paymentSelect || !imageContainer) {
        return;
    }

    function toggleImageInput() {
        const shouldShow = ['PG', 'Z', 'BNC', 'T'].includes(paymentSelect.value);
        imageContainer.style.display = shouldShow ? 'flex' : 'none';
    }

    paymentSelect.addEventListener('change', toggleImageInput);
    toggleImageInput();
});
// --------condicinal al input de las tasas-----------------
document.querySelectorAll('.input-dolar').forEach(function (input) {
    input.addEventListener('input', function () {
        let v = this.value.replace(',', '.').replace(/[^0-9.]/g, '');

        // Solo un punto decimal
        const i = v.indexOf('.');
        if (i !== -1) {
            v = v.substring(0, i + 1) + v.substring(i + 1).replace(/\./g, '');
        }

        // Máximo 5 enteros y 2 decimales
        const m = v.match(/^(\d{0,5})(\.\d{0,2})?/);
        v = m ? (m[1] + (m[2] || '')) : '';

        if (this.value !== v) this.value = v;
    });
});