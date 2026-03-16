$(document).ready(function() {
    // Función para obtener los dígitos y mostrarlos en el input
    function obtenerDigitos() {
        $.ajax({
            url: '/unidades_amb/obtener', // Ruta configurada en web.php
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data && data.seccion_inicial) {
                    // Asignar el valor al campo de entrada
                    $('#seccionInicial').val(data.seccion_inicial);
                } else {
                    console.error('No se pudo obtener el número inicial.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error al obtener los dígitos:', error);
            }
        });
    }

    // Llamar a la función al cargar la página
    obtenerDigitos();
});
