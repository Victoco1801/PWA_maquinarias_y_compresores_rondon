// Archivo para mostrar alertas SweetAlert2
function mostrarAlertaSwal(tipo, mensaje) {
    Swal.fire({
        icon: tipo,
        title: tipo === 'success' ? '¡Éxito!' : 'Error',
        html: mensaje,
        timer: 3000,
        customClass: {
            popup: 'alerta-redondeada',
        },
        backdrop: 'rgba(0, 0, 0, 0.4) blur(8px)',
    });
}
