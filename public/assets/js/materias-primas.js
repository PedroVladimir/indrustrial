
    // obtener de datos de consumo
    function obtenerConsumoServicios() {
        $.ajax({
            url: '/consumos_servicios/obtener', // Ruta para obtener los datos de la tabla consumo_servicios
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                const consumos = data.consumo; // Aquí accedemos a la propiedad 'consumo'

                if (consumos && consumos.length > 0) {
                    $('#tablaConsumoServicios tbody').empty();

                    consumos.forEach(function(item) {
                        $('#tablaConsumoServicios tbody').append(`
                            <tr>
                                <td style="text-align:center;">
                                    <div class="form-check">
                                        <input class="form-check-input consumo-checkbox" type="checkbox" id="check_${item.descripcion}" value="${item.descripcion}">
                                        <label class="form-check-label" for="check_${item.descripcion}">
                                            ${item.descripcion}
                                        </label>
                                    </div>
                                </td>
                                <td><input type="number" class="form-control cantidad-input" placeholder="Ingrese Cantidad" disabled></td>
                                <td>${item.unidad}</td>
                            </tr>
                        `);
                    });

                    // Agregar evento para habilitar/deshabilitar el input de cantidad
                    $('.consumo-checkbox').on('change', function () {
                        const cantidadInput = $(this).closest('tr').find('.cantidad-input');
                        if ($(this).is(':checked')) {
                            cantidadInput.prop('disabled', false); // Habilitar input
                        } else {
                            cantidadInput.prop('disabled', true); // Deshabilitar input
                            cantidadInput.val(''); // Limpiar el valor del input
                        }
                    });
                } else {
                    $('#tablaConsumoServicios tbody').html(`
                        <tr>
                            <td colspan="3" class="text-center">No se encontraron datos de consumo de servicios.</td>
                        </tr>
                    `);

                }
            },
            error: function(xhr, status, error) {
                console.error('Error al obtener los datos de consumo_servicios:', error);
            }
        });
    }

    obtenerConsumoServicios();


