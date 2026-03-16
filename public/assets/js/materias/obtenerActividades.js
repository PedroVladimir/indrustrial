document.addEventListener('DOMContentLoaded', function () {
    const actividadSelect = document.querySelector('#actividad');

    // Realizar la solicitud AJAX para obtener las actividades
    fetch('/materias/obtener')
        .then(response => response.json())
        .then(data => {
            // Limpiar las opciones anteriores
            actividadSelect.innerHTML = '<option value="">Seleccione una actividad</option>';

            // Agregar las nuevas opciones al select
            data.forEach(actividad => {
                const option = document.createElement('option');
                option.value = actividad.descripcion; // Usar el ID como valor
                option.textContent = actividad.descripcion; // Mostrar la descripción
                actividadSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error al obtener las actividades:', error);
        });
});
