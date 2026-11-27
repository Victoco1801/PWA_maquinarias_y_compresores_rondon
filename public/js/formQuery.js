// --------USUARIOS---------
// document.addEventListener('DOMContentLoaded', function() {
//     const openCreateButton = document.getElementById('btn-agregar-usuario');
//     const overlay = document.getElementById('overlay-create-usuario');
//     const closeButtons = [
//         document.getElementById('close-create-usuario'),
//         document.getElementById('close-create-usuario-bottom')
//     ];

//     if (!openCreateButton || !overlay) {
//         return;
//     }

//     function toggleOverlay(show) {
//         overlay.style.display = show ? 'flex' : 'none';
//     }

//     openCreateButton.addEventListener('click', function() {
//         toggleOverlay(true);
//     });

//     closeButtons.forEach(function(button) {
//         if (button) {
//             button.addEventListener('click', function() {
//                 toggleOverlay(false);
//             });
//         }
//     });

//     overlay.addEventListener('click', function(event) {
//         if (event.target === overlay || event.target.classList.contains('overlay-backdrop')) {
//             toggleOverlay(false);
//         }
//     });

// });

document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('overlay-cambiar-contrasena');

    if (!overlay) {
        return;
    }

    document.querySelectorAll('[data-open-password-modal]').forEach(function(button) {
        button.addEventListener('click', function() {
            overlay.style.display = 'flex';
            overlay.querySelector('#current_password').focus();
        });
    });

    overlay.querySelectorAll('[data-close-password-modal]').forEach(function(element) {
        element.addEventListener('click', function() {
            overlay.style.display = 'none';
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('overlay-preferencias-notificaciones');

    if (!overlay) {
        return;
    }

    document.querySelectorAll('[data-open-notification-preferences]').forEach(function(button) {
        button.addEventListener('click', function() {
            overlay.style.display = 'flex';
        });
    });

    overlay.querySelectorAll('[data-close-notification-preferences]').forEach(function(element) {
        element.addEventListener('click', function() {
            overlay.style.display = 'none';
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('overlay-editar-perfil');

    if (!overlay) {
        return;
    }

    document.querySelectorAll('[data-open-profile-modal]').forEach(function(button) {
        button.addEventListener('click', function() {
            overlay.style.display = 'flex';
            overlay.querySelector('#profile-razon-social').focus();
        });
    });

    overlay.querySelectorAll('[data-close-profile-modal]').forEach(function(element) {
        element.addEventListener('click', function() {
            overlay.style.display = 'none';
        });
    });
});

// --------TRACKING---------
document.addEventListener('DOMContentLoaded', function() {
    const openCreateButton = document.getElementById('btn-tracking');
    const overlay = document.getElementById('overlay-tracking');
    const closeButtons = [
        document.getElementById('close-tracking'),
        document.getElementById('close-tracking-bottom')
    ];

    if (!openCreateButton || !overlay) {
        return;
    }

    function toggleOverlay(show) {
        overlay.style.display = show ? 'flex' : 'none';
    }

    openCreateButton.addEventListener('click', function() {
        toggleOverlay(true);
    });

    closeButtons.forEach(function(button) {
        if (button) {
            button.addEventListener('click', function() {
                toggleOverlay(false);
            });
        }
    });

    overlay.addEventListener('click', function(event) {
        if (event.target === overlay || event.target.classList.contains('overlay-backdrop')) {
            toggleOverlay(false);
        }
    });

});
// --------EQUIPOS---------
document.addEventListener('DOMContentLoaded', function() {
    const openButtons = [
        document.getElementById('btn-agregar-equipos'),
        document.getElementById('btn-agregar-equipo')
    ];
    
    const overlay = document.getElementById('overlay-agregar-equipos');
    const closeButtons = [
        document.getElementById('close-create-equipos'),
        document.getElementById('close-create-equipos-bottom')
    ];

    const validOpenButtons = openButtons.filter(button => button !== null);

    if (validOpenButtons.length === 0 || !overlay) {
        return;
    }

    function toggleOverlay(show) {
        overlay.style.display = show ? 'flex' : 'none';
    }

    validOpenButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            toggleOverlay(true);
        });
    });

    closeButtons.forEach(function(button) {
        if (button) {
            button.addEventListener('click', function() {
                toggleOverlay(false);
            });
        }
    });

    overlay.addEventListener('click', function(event) {
        if (event.target === overlay || event.target.classList.contains('overlay-backdrop')) {
            toggleOverlay(false);
        }
    });
});
// --------VISITA TECNICA---------
document.addEventListener('DOMContentLoaded', function() {
    const openButtons = [
        document.getElementById('btn-agregar-visita'),
        document.getElementById('btn-agregar-visitas'),
    ];
    
    const overlay = document.getElementById('overlay-agregar-visitas');
    const closeButtons = [
        document.getElementById('close-create-visitas'),
        document.getElementById('close-create-visitas-bottom')
    ];

    const validOpenButtons = openButtons.filter(button => button !== null);

    if (validOpenButtons.length === 0 || !overlay) {
        return;
    }

    function toggleOverlay(show) {
        overlay.style.display = show ? 'flex' : 'none';
    }

    validOpenButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            toggleOverlay(true);
        });
    });

    closeButtons.forEach(function(button) {
        if (button) {
            button.addEventListener('click', function() {
                toggleOverlay(false);
            });
        }
    });

    overlay.addEventListener('click', function(event) {
        if (event.target === overlay || event.target.classList.contains('overlay-backdrop')) {
            toggleOverlay(false);
        }
    });
});
// --------EQUIPOS---------
document.addEventListener('DOMContentLoaded', function() {
    const openCreateButton = document.getElementById('btn-agregar-equipos');
    const overlay = document.getElementById('overlay-agregar-equipos');
    const closeButtons = [
        document.getElementById('close-create-equipos'),
        document.getElementById('close-create-equipos-bottom')
    ];

    if (!openCreateButton || !overlay) {
        return;
    }

    function toggleOverlay(show) {
        overlay.style.display = show ? 'flex' : 'none';
    }

    openCreateButton.addEventListener('click', function() {
        toggleOverlay(true);
    });

    closeButtons.forEach(function(button) {
        if (button) {
            button.addEventListener('click', function() {
                toggleOverlay(false);
            });
        }
    });

    overlay.addEventListener('click', function(event) {
        if (event.target === overlay || event.target.classList.contains('overlay-backdrop')) {
            toggleOverlay(false);
        }
    });

});
// --------PRE ALERTAR---------
document.addEventListener('DOMContentLoaded', function() {
    const openButtons = document.querySelectorAll('[data-pre-alerta-toggle]');
    const overlay = document.getElementById('overlay-agregar-pre-alerta');
    const closeButtons = [
        document.getElementById('close-create-pre-alertar'),
        document.getElementById('close-create-pre-alertar-bottom')
    ];

    if (openButtons.length === 0 || !overlay) {
        return;
    }

    function toggleOverlay(show) {
        overlay.style.display = show ? 'flex' : 'none';
    }

    openButtons.forEach(function(button) {
        button.addEventListener('click', function(event) {
            event.preventDefault();
            toggleOverlay(true);
        });
    });

    closeButtons.forEach(function(button) {
        if (button) {
            button.addEventListener('click', function() {
                toggleOverlay(false);
            });
        }
    });

    overlay.addEventListener('click', function(event) {
        if (event.target === overlay || event.target.classList.contains('overlay-backdrop')) {
            toggleOverlay(false);
        }
    });
});
// --------PRODUCTO CARRITO---------
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-comerce-carrito').forEach(function(button) {
        const productCard = button.closest('.producto-card');
        const overlay = productCard && productCard.querySelector('.overlay-producto-carrito');

        if (!overlay) {
            return;
        }

        function toggleOverlay(show) {
            overlay.style.display = show ? 'flex' : 'none';
        }

        button.addEventListener('click', function() {
            toggleOverlay(true);
        });

        overlay.querySelectorAll('.close-producto-carrito').forEach(function(closeButton) {
            closeButton.addEventListener('click', function() {
                toggleOverlay(false);
            });
        });

        overlay.addEventListener('click', function(event) {
            if (event.target === overlay || event.target.classList.contains('overlay-backdrop')) {
                toggleOverlay(false);
            }
        });
    });
});
// --------CARRITO---------
document.addEventListener('DOMContentLoaded', function() {
    const cartButtons = document.querySelectorAll('[data-cart-toggle]');
    const overlay = document.getElementById('overlay-carrito');
    const overlayCard = overlay && overlay.querySelector('.overlay-card-navbar');
    const closeButtons = [
        document.getElementById('close-carrito'),
        document.getElementById('close-carrito-bottom')
    ];

    if (cartButtons.length === 0 || !overlay || !overlayCard) {
        return;
    }

    let closeTimer;
    const mobileViewport = window.matchMedia('(max-width: 767px)');

    function toggleOverlay(show) {
        window.clearTimeout(closeTimer);
        overlay.style.display = show ? 'flex' : 'none';
    }

    function scheduleClose() {
        window.clearTimeout(closeTimer);
        closeTimer = window.setTimeout(function() {
            const pointerOnButton = Array.from(cartButtons).some(function(button) {
                return button.matches(':hover');
            });
            const pointerOnPanel = overlayCard.matches(':hover');

            if (!pointerOnButton && !pointerOnPanel) {
                toggleOverlay(false);
            }
        }, 150);
    }

    cartButtons.forEach(function(button) {
        button.addEventListener('click', function(event) {
            if (mobileViewport.matches) {
                event.preventDefault();
            }

            toggleOverlay(true);
        });

        button.addEventListener('pointerenter', function(event) {
            if (!mobileViewport.matches && event.pointerType === 'mouse') {
                toggleOverlay(true);
            }
        });

        button.addEventListener('pointerleave', function(event) {
            if (!mobileViewport.matches && event.pointerType === 'mouse') {
                scheduleClose();
            }
        });
    });
    overlayCard.addEventListener('pointerenter', function(event) {
        if (!mobileViewport.matches && event.pointerType === 'mouse') {
            window.clearTimeout(closeTimer);
        }
    });
    overlayCard.addEventListener('pointerleave', function(event) {
        if (!mobileViewport.matches && event.pointerType === 'mouse') {
            scheduleClose();
        }
    });

    closeButtons.forEach(function(button) {
        if (button) {
            button.addEventListener('click', function() {
                toggleOverlay(false);
            });
        }
    });

    overlay.addEventListener('click', function(event) {
        if (
            event.target === overlay ||
            event.target.classList.contains('overlay-backdrop') ||
            event.target.classList.contains('overlay-backdrop-navbar')
        ) {
            toggleOverlay(false);
        }
    });

});

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.carrito-checkbox').forEach(function(checkbox) {
        const container = checkbox.closest('#overlay-carrito, .carrito-checkout');

        if (!container) {
            return;
        }

        function updateCartSummary() {
            let total = 0;
            let selectedCount = 0;

            container.querySelectorAll('.carrito-item').forEach(function(item) {
                const itemCheckbox = item.querySelector('.carrito-checkbox');
                const preview = container.querySelector(
                    `.carrito-resumen-producto[data-product-id="${item.dataset.productId}"]`
                );

                if (itemCheckbox && itemCheckbox.checked) {
                    total += Number(item.dataset.unitPrice) * Number(item.dataset.quantity);
                    selectedCount += Number(item.dataset.quantity);
                }

                if (preview) {
                    preview.classList.toggle('is-hidden', !(itemCheckbox && itemCheckbox.checked));
                }
            });

            const totalElement = container.querySelector('.carrito-total-valor');
            const countElements = container.querySelectorAll('.carrito-cantidad-seleccionada, #carrito-cantidad-seleccionada');

            if (totalElement) {
                totalElement.textContent = `${total.toFixed(2)} $`;
            }
            countElements.forEach(function(element) {
                element.textContent = String(selectedCount);
            });

            const checkoutButton = container.querySelector('#btn-ir-a-pagar');
            if (checkoutButton) {
                checkoutButton.disabled = selectedCount === 0;
            }
        }

        checkbox.addEventListener('change', async function() {
            updateCartSummary();

            try {
                const response = await fetch(checkbox.dataset.updateUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ seleccionado: checkbox.checked })
                });

                if (!response.ok) {
                    throw new Error('No se pudo actualizar la selección del carrito.');
                }
            } catch (error) {
                checkbox.checked = !checkbox.checked;
                updateCartSummary();
                Swal.fire('Error', error.message, 'error');
            }
        });

        updateCartSummary();
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const openButton = document.getElementById('btn-ir-a-pagar');
    const overlay = document.getElementById('overlay-checkout-online');
    const checkoutForm = document.getElementById('checkout-online-form');
    const deliveryMethod = document.getElementById('checkout-entrega');
    const addressWrapper = document.getElementById('checkout-direccion-wrapper');
    const addressField = document.getElementById('checkout-direccion');

    if (!openButton || !overlay || !checkoutForm || !deliveryMethod || !addressWrapper || !addressField) {
        return;
    }

    function updateDeliveryFields() {
        const needsDeliveryAddress = deliveryMethod.value === 'delivery';
        addressWrapper.hidden = !needsDeliveryAddress;
        addressField.required = needsDeliveryAddress;
    }

    function closeCheckout() {
        overlay.style.display = 'none';
    }

    openButton.addEventListener('click', function() {
        overlay.style.display = 'flex';
    });
    deliveryMethod.addEventListener('change', updateDeliveryFields);
    overlay.querySelectorAll('[data-close-checkout]').forEach(function(button) {
        button.addEventListener('click', closeCheckout);
    });
    overlay.querySelector('.overlay-backdrop').addEventListener('click', closeCheckout);
    updateDeliveryFields();

    checkoutForm.addEventListener('submit', async function(event) {
        event.preventDefault();

        const whatsappWindow = window.open('about:blank', '_blank');
        if (!whatsappWindow) {
            Swal.fire('Permite las ventanas emergentes', 'Para continuar y abrir WhatsApp, habilita las ventanas emergentes para este sitio.', 'warning');
            return;
        }

        const submitButton = checkoutForm.querySelector('[type="submit"]');
        submitButton.disabled = true;

        try {
            const response = await fetch(checkoutForm.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: new FormData(checkoutForm)
            });
            const result = await response.json();

            if (!response.ok) {
                const message = result.message || Object.values(result.errors || {}).flat()[0] || 'No se pudo crear el pedido.';
                throw new Error(message);
            }

            whatsappWindow.location.href = result.whatsapp_url;
            window.location.reload();
        } catch (error) {
            whatsappWindow.close();
            Swal.fire('No se pudo completar el pedido', error.message, 'error');
        } finally {
            submitButton.disabled = false;
        }
    });
});