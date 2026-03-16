document.addEventListener('DOMContentLoaded', function () {
    const buscarMateriaInput = document.querySelector('#buscarMateria');
    const resultadosMaterias = document.querySelector('#resultadosMaterias');
    const tablaSeleccionados = document.querySelector('#tablaSeleccionados tbody');
    const tablaSeleccionadosContainer = document.querySelector('#tablaSeleccionados');
    const tablaInsumos = document.querySelector('#tablamateriasInsumosSeleccionadas tbody');
    const contenedorInsumos = document.querySelector('#materiasInsumosSeleccionadas');

    const idRubrosSeleccionados = [];

    function debounce(func, delay) {
        let timeout;
        return function (...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), delay);
        };
    }

    buscarMateriaInput.addEventListener('input', debounce(function () {
        const query = this.value;

        if (query.trim().length < 2) {
            resultadosMaterias.innerHTML = '<li class="list-group-item text-center">Ingrese al menos 2 caracteres.</li>';
            return;
        }

        $.ajax({
            url: `/materias/lista?query=${query}`,
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                console.log(response);  // Verifica la respuesta completa del servidor
                const materias = response.materias;

                resultadosMaterias.innerHTML = '';

                if (!materias || materias.length === 0) {
                    resultadosMaterias.innerHTML = '<li class="list-group-item text-center">No se encontraron resultados</li>';
                    return;
                }

                materias.forEach(materia => {
                    const li = document.createElement('li');
                    li.classList.add('list-group-item', 'list-group-item-action');
                    li.textContent = `${materia.id_rubro} - ${materia.actividad}`;
                    li.dataset.idRubro = materia.id_rubro;
                    li.dataset.actividad = materia.actividad;

                    li.addEventListener('click', function () {
                        console.log('Detalles:', response.detalles);  // Verifica que se estén enviando detalles
                        agregarFilaATablas(materia.id_rubro, materia.actividad, response.detalles);
                        resultadosMaterias.innerHTML = '';
                        buscarMateriaInput.value = '';
                        tablaSeleccionadosContainer.style.display = 'table';
                        contenedorInsumos.style.display = 'block';
                    });

                    resultadosMaterias.appendChild(li);
                });
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Hubo un problema al obtener los datos.',
                });
            }
        });

    }, 300));

    function agregarFilaATablas(idRubro, actividad, detalles) {
        const idRubroStr = String(idRubro).trim();

        const yaExiste = Array.from(tablaSeleccionados.querySelectorAll('tr')).some(tr => {
            return tr.querySelector('td:nth-child(2)').textContent.trim() === idRubroStr;
        });

        if (yaExiste) {
            Swal.fire({
                icon: 'warning',
                title: 'Rubro duplicado',
                text: 'Ya agregaste este rubro.',
            });
            return;
        }

        const fila = document.createElement('tr');
        fila.innerHTML = `
            <td style ="font-size:14px;">${actividad}</td>
            <td style ="text-align:center;">${idRubro}</td>
            <td><button class="btn text-danger-600 radius-8 px-20 py-11 eliminar-fila"><iconify-icon icon="mdi:trash-can-outline" width="24" height="24" class="menu-icon"></iconify-icon></button></td>
        `;

        fila.querySelector('.eliminar-fila').addEventListener('click', function () {
            fila.remove();

            // Eliminar filas relacionadas en tabla de insumos
            const filasRelacionadas = tablaInsumos.querySelectorAll(`tr[data-rubro="${idRubroStr}"]`);
            filasRelacionadas.forEach(tr => tr.remove());

            if (!tablaSeleccionados.querySelector('tr')) {
                tablaSeleccionadosContainer.style.display = 'none';
            }

            if (!tablaInsumos.querySelector('tr')) {
                contenedorInsumos.style.display = 'none';
            }
        });

        tablaSeleccionados.appendChild(fila);

        // Mostrar insumos (detalles)
        const insumosDelRubro = detalles.filter(d => String(d.id_rubro).trim() === idRubroStr);

        if (insumosDelRubro.length === 0) {
            const filaVacia = document.createElement('tr');
            filaVacia.dataset.rubro = idRubroStr;
            filaVacia.innerHTML = `<td colspan="4" class="text-center">Sin insumos registrados.</td>`;
            tablaInsumos.appendChild(filaVacia);
            return;
        }

        insumosDelRubro.forEach(insumo => {
            const filaInsumo = document.createElement('tr');
            filaInsumo.dataset.rubro = idRubroStr;
            filaInsumo.innerHTML = `
                <td style="font-size: 14px;text-align:center">${insumo.id_rubro}</td>
                <td style="font-size: 14px;text-align:center">${insumo.descripcion}</td>
                <td><input type="number" class="form-control form-control-sm" value="0" min="0"></td>
                <td style="font-size: 14px;text-align:center">${insumo.unidad}</td>
            `;
            tablaInsumos.appendChild(filaInsumo);
        });
    }
});
