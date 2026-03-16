document.addEventListener('DOMContentLoaded', function () {
    const razonSocialInput = document.querySelector('#razon_social'); // Input de Razón Social
    const representanteSwitch = document.querySelector('#representante'); // Switch de Representante
    const nombreRepresentanteInput = document.querySelector('#nombre_representante'); // Input de Nombre del Representante

    const domicilioLegalInput = document.querySelector('#domicilio_l'); // Input de Domicilio Legal
    const unidadSwitch = document.querySelector('#switch_domicilio'); // Switch de Domicilio Unidad
    const direccionUnidadInput = document.querySelector('#domicilio_unidad'); // Input de Dirección de la Unidad Industrial

    // Escucha el evento de cambio en el switch de Representante
    representanteSwitch.addEventListener('change', function () {
        if (this.checked) {
            // Si el switch está activado, copia el valor de Razón Social al Nombre del Representante
            nombreRepresentanteInput.value = razonSocialInput.value;
        } else {
            // Si el switch está desactivado, limpia el campo de Nombre del Representante
            nombreRepresentanteInput.value = '';
        }
    });

    // Escucha el evento de entrada en el input de Razón Social
    razonSocialInput.addEventListener('input', function () {
        if (representanteSwitch.checked) {
            // Si el switch está activado, actualiza el valor del Nombre del Representante
            nombreRepresentanteInput.value = this.value;
        }
    });

    // Escucha el evento de cambio en el switch de Domicilio Unidad
    unidadSwitch.addEventListener('change', function () {
        if (this.checked) {
            // Si el switch está activado, copia el valor de Domicilio Legal a Dirección de la Unidad Industrial
            direccionUnidadInput.value = domicilioLegalInput.value;
        } else {
            // Si el switch está desactivado, limpia el campo de Dirección de la Unidad Industrial
            direccionUnidadInput.value = '';
        }
    });

    // Escucha el evento de entrada en el input de Domicilio Legal
    domicilioLegalInput.addEventListener('input', function () {
        if (unidadSwitch.checked) {
            // Si el switch está activado, actualiza el valor de Dirección de la Unidad Industrial
            direccionUnidadInput.value = this.value;
        }
    });
});
