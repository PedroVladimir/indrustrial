document.addEventListener('DOMContentLoaded', function () {
    const switchSi = document.querySelector('#efluentes_si'); // Switch "Sí"
    const switchNo = document.querySelector('#efluentes_no'); // Switch "No"
    const switchSigas = document.querySelector('#conexiones_gas_si'); // Switch "Sí" para conexiones de gas
    const switchNogas = document.querySelector('#conexiones_gas_no'); // Switch "No" para conexiones de gas
    const switchServicios_residuos_si = document.querySelector('#servicios_residuos_si'); // Switch "Sí" para servicios de residuos
    const switchServicios_residuos_no = document.querySelector('#servicios_residuos_no'); // Switch "No" para servicios de residuos

    // Evento para el switch "Sí" (efluentes)
    switchSi.addEventListener('change', function () {
        if (this.checked) {
            switchNo.checked = false; // Desmarcar el switch "No"

        }
    });

    // Evento para el switch "No" (efluentes)
    switchNo.addEventListener('change', function () {
        if (this.checked) {
            switchSi.checked = false; // Desmarcar el switch "Sí"

        }
    });

    // Evento para el switch "Sí" (conexiones de gas)
    switchSigas.addEventListener('change', function () {
        if (this.checked) {
            switchNogas.checked = false; // Desmarcar el switch "No" de conexiones de gas
        }
    });

    // Evento para el switch "No" (conexiones de gas)
    switchNogas.addEventListener('change', function () {
        if (this.checked) {
            switchSigas.checked = false; // Desmarcar el switch "Sí" de conexiones de gas
        }
    });

    // Evento para el switch "Sí" (servicios de residuos)
    switchServicios_residuos_si.addEventListener('change', function () {
        if (this.checked) {
            switchServicios_residuos_no.checked = false; // Desmarcar el switch "No" de servicios de residuos
        }
    });

    // Evento para el switch "No" (servicios de residuos)
    switchServicios_residuos_no.addEventListener('change', function () {
        if (this.checked) {
            switchServicios_residuos_si.checked = false; // Desmarcar el switch "Sí" de servicios de residuos
        }
    });
});
