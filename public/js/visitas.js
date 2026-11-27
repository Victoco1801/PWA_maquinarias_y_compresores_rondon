document.addEventListener('DOMContentLoaded', function () {
    const overlay = document.getElementById('overlay-detalle-visita');
    const details = document.getElementById('detalle-visita-datos');
    const editForm = document.getElementById('form-editar-visita');
    const postponeForm = document.getElementById('form-posponer-visita');
    const detailActions = document.getElementById('acciones-detalle-visita');
    const closeButton = document.getElementById('close-detalle-visita');
    const editButton = document.getElementById('editar-visita');
    const backButton = document.getElementById('volver-detalle-visita');
    const postponeButton = document.getElementById('posponer-visita');
    const backFromPostponeButton = document.getElementById('volver-posponer-visita');
    const cancelButton = document.getElementById('cancelar-visita');
    let activeVisit = null;

    if (!overlay || !editForm || !postponeForm || !details || !detailActions) {
        return;
    }

    function showDetails() {
        details.style.display = '';
        const status = activeVisit && activeVisit.dataset.visitaEstado.trim().toLocaleLowerCase();
        detailActions.style.display = ['pendiente', 'validada'].includes(status)
            ? 'flex'
            : 'none';
        editForm.style.display = 'none';
        postponeForm.style.display = 'none';
    }

    function closeOverlay() {
        overlay.style.display = 'none';
        activeVisit = null;
        editForm.reset();
        postponeForm.reset();
        showDetails();
    }

    function showVisit(visit) {
        activeVisit = visit;
        document.getElementById('detalle-visita-equipo').textContent = visit.dataset.visitaEquipoNombre;
        document.getElementById('detalle-visita-tecnico').textContent = visit.dataset.visitaTecnicoNombre;
        document.getElementById('detalle-visita-fecha').textContent = new Intl.DateTimeFormat('es-ES', {
            dateStyle: 'long',
        }).format(new Date(`${visit.dataset.visitaFecha}T00:00:00`));
        document.getElementById('detalle-visita-hora').textContent = visit.dataset.visitaHora;
        document.getElementById('detalle-visita-direccion').textContent = visit.dataset.visitaDireccion;
        document.getElementById('detalle-visita-motivo').textContent = visit.dataset.visitaMotivo;
        const status = visit.dataset.visitaEstado.trim().toLocaleLowerCase();
        document.getElementById('detalle-visita-estado').textContent = status === 'validada'
            ? 'Pendiente'
            : visit.dataset.visitaEstado;
        editForm.elements.compresor_id.value = visit.dataset.visitaCompresor;
        editForm.elements.direcion.value = visit.dataset.visitaDireccion;
        editForm.elements.motivo.value = visit.dataset.visitaMotivo;
        postponeForm.elements.fecha_visita.value = visit.dataset.visitaFecha;
        postponeForm.elements.hora_visita.value = visit.dataset.visitaHora;

        showDetails();
        overlay.style.display = 'flex';
    }

    async function sendVisitRequest(url, method, data) {
        const response = await fetch(url, {
            method,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: data ? JSON.stringify(data) : undefined,
        });
        const result = await response.json();

        if (!response.ok) {
            const validationErrors = Object.values(result.errors || {}).flat().join(' ');
            throw new Error(validationErrors || result.message || `No se pudo completar la operación (${response.status}).`);
        }

        return result;
    }

    async function showRequestError(error) {
        await Swal.fire({
            icon: 'error',
            title: 'No se pudo guardar',
            text: error instanceof Error ? error.message : 'Ocurrió un error inesperado.',
        });
    }

    document.querySelectorAll('.visita[data-visita-id]').forEach(function (visit) {
        visit.addEventListener('click', function () {
            showVisit(visit);
        });
    });

    closeButton.addEventListener('click', closeOverlay);
    overlay.addEventListener('click', function (event) {
        if (event.target === overlay || event.target.classList.contains('overlay-backdrop')) {
            closeOverlay();
        }
    });

    editButton.addEventListener('click', function () {
        details.style.display = 'none';
        detailActions.style.display = 'none';
        editForm.style.display = '';
    });

    backButton.addEventListener('click', showDetails);

    postponeButton.addEventListener('click', function () {
        details.style.display = 'none';
        detailActions.style.display = 'none';
        postponeForm.style.display = '';
    });

    backFromPostponeButton.addEventListener('click', showDetails);

    async function submitVisitForm(event, form, url, successTitle) {
        event.preventDefault();

        if (!activeVisit) {
            return;
        }

        const submitButton = form.querySelector('button[type="submit"]');
        const data = Object.fromEntries(new FormData(form).entries());
        delete data._token;
        submitButton.disabled = true;

        try {
            const result = await sendVisitRequest(url, 'PATCH', data);
            await Swal.fire({
                icon: 'success',
                title: successTitle,
                text: result.message,
            });
            window.location.reload();
        } catch (error) {
            await showRequestError(error);
        } finally {
            submitButton.disabled = false;
        }
    }

    editForm.addEventListener('submit', function (event) {
        submitVisitForm(event, editForm, activeVisit && activeVisit.dataset.visitaUpdateUrl, 'Visita actualizada');
    });

    postponeForm.addEventListener('submit', function (event) {
        submitVisitForm(event, postponeForm, activeVisit && activeVisit.dataset.visitaPostponeUrl, 'Visita pospuesta');
    });

    cancelButton.addEventListener('click', async function () {
        if (!activeVisit) {
            return;
        }

        const confirmation = await Swal.fire({
            icon: 'warning',
            title: '¿Cancelar esta visita?',
            text: 'La visita quedará marcada como cancelada.',
            showCancelButton: true,
            confirmButtonText: 'Sí, cancelar',
            cancelButtonText: 'Volver',
        });

        if (!confirmation.isConfirmed) {
            return;
        }

        cancelButton.disabled = true;

        try {
            const result = await sendVisitRequest(activeVisit.dataset.visitaCancelUrl, 'PATCH');
            await Swal.fire({
                icon: 'success',
                title: 'Visita cancelada',
                text: result.message,
            });
            window.location.reload();
        } catch (error) {
            await showRequestError(error);
        } finally {
            cancelButton.disabled = false;
        }
    });
});
