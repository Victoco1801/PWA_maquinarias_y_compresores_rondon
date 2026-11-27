document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-cliente-buscador]').forEach(function (buscador) {
        const form = buscador.closest('form');
        const resultsBox = form.querySelector('[data-clientes-resultados]');
        const nombre = form.querySelector('[data-cliente-nombre]');
        const identificacion = form.querySelector('[data-cliente-identificacion]');
        const tipoField = form.querySelector('[data-cliente-tipo]');
        const clienteId = form.querySelector('[data-cliente-id]');
        const selectCompresor = form.querySelector('[data-cliente-compresor]');
        let requestNumber = 0;

        if (!resultsBox) return;

        function formatDisplay(cliente) {
            const displayName = cliente.razon_social || `${cliente.nombre || ''} ${cliente.apellido || ''}`.trim();
            const tipo = cliente.tipo ? ` (${cliente.tipo.toUpperCase()})` : '';
            return `${displayName}${tipo} - ${cliente.identificacion || ''}`;
        }

        function showMessage(message) {
            resultsBox.replaceChildren();
            const item = document.createElement('div');
            item.className = 'autocomplete-item';
            item.textContent = message;
            resultsBox.appendChild(item);
            resultsBox.style.display = 'block';
        }

        function clearFields() {
            if (nombre) nombre.value = '';
            if (identificacion) identificacion.value = '';
            if (tipoField) tipoField.value = '';
            if (clienteId) clienteId.value = '';
            if (selectCompresor) {
                selectCompresor.innerHTML = '<option value="">Selecciona un compresor</option>';
            }
        }

        function selectCliente(cliente) {
            buscador.value = formatDisplay(cliente);
            if (nombre) nombre.value = cliente.razon_social || cliente.nombre || '';
            if (identificacion) identificacion.value = cliente.identificacion || '';
            if (tipoField) tipoField.value = cliente.tipo || '';
            if (clienteId) clienteId.value = cliente.id || '';

            if (selectCompresor) {
                selectCompresor.innerHTML = '<option value="">Selecciona un compresor</option>';
                if (cliente.compresores && cliente.compresores.length > 0) {
                    cliente.compresores.forEach(function (compresor) {
                        const option = document.createElement('option');
                        option.value = compresor.id;
                        option.textContent = `${compresor.modelo} (${compresor.potencia})`;
                        selectCompresor.appendChild(option);
                    });
                } else {
                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'Este cliente no tiene compresores vinculados';
                    option.disabled = true;
                    selectCompresor.appendChild(option);
                }
            }

            resultsBox.replaceChildren();
            resultsBox.style.display = 'none';
        }

        function renderResults(items) {
            resultsBox.replaceChildren();
            if (!items.length) {
                showMessage('No se encontraron clientes.');
                return;
            }

            items.slice(0, 12).forEach(function (cliente) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'autocomplete-item';
                button.style.width = '100%';
                button.style.textAlign = 'left';
                const title = document.createElement('strong');
                title.textContent = formatDisplay(cliente);
                button.appendChild(title);
                button.addEventListener('click', function () {
                    selectCliente(cliente);
                });
                resultsBox.appendChild(button);
            });
            resultsBox.style.display = 'block';
        }

        buscador.addEventListener('input', async function () {
            const query = buscador.value.trim();
            const currentRequest = ++requestNumber;
            clearFields();

            if (!query) {
                resultsBox.replaceChildren();
                resultsBox.style.display = 'none';
                return;
            }

            try {
                const response = await fetch(`/api/buscador/cliente-compresores?query=${encodeURIComponent(query)}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok && response.status !== 404) {
                    throw new Error('No fue posible buscar clientes.');
                }
                const data = await response.json();
                if (currentRequest !== requestNumber) return;
                const items = Array.isArray(data) ? data : [];
                renderResults(items);
            } catch (error) {
                if (currentRequest === requestNumber) {
                    showMessage('Ocurrió un error al buscar clientes. Intenta de nuevo.');
                }
            }
        });

        document.addEventListener('click', function (event) {
            if (!resultsBox.contains(event.target) && event.target !== buscador) {
                resultsBox.style.display = 'none';
            }
        });
    });
});
