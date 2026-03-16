$(document).ready(function() {
    // Función para manejar el input y select dinámico
    function handleRubroInput(inputId, selectId) {
        $(`#${inputId}`).on("input", function() {
            var query = $(this).val();

            if (query.length > 0) {
                // Mostrar el select y ocultar el input
                $(`#${selectId}`).show();
                $(`#${inputId}`).hide();

                $.ajax({
                    url: '/productos/getRubro', // Ruta al controlador
                    dataType: "json",
                    data: { query: query },
                    success: function(data) {
                        var select = $(`#${selectId}`);
                        select.empty(); // Limpiar los resultados anteriores

                        // Agregar la opción de "Seleccione"
                        select.append('<option value="" disabled selected>Seleccione</option>');

                        // Agregar las opciones obtenidas del servidor
                        $.each(data, function(index, item) {
                            select.append('<option value="' + item.id_rubro + '">' + item.id_rubro + '</option>');
                        });
                    }
                });
            } else {
                // Si no hay texto, ocultar el select y mostrar el input
                $(`#${selectId}`).hide();
                $(`#${inputId}`).show();
            }
        });

        // Cuando se selecciona una opción del select
        $(`#${selectId}`).on('change', function() {
            var selectedValue = $(this).val();

            // Si no se seleccionó una opción válida
            if (selectedValue === "") {
                alert("Por favor, seleccione una opción.");
                return;
            }

            // Poner el valor seleccionado en el campo de texto original
            $(`#${inputId}`).val(selectedValue);

            // Ocultar el select y mostrar el input
            $(`#${selectId}`).hide();
            $(`#${inputId}`).show();
        });
    }

    // Manejar el input y select para creación
    handleRubroInput("id_rubro_producto", "rubro_select");

    // Manejar el input y select para edición
    handleRubroInput("edit_id_rubro_producto", "edit_rubro_select");
});
