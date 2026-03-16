$(document).ready(function(){
    $('#productos').DataTable({
        processing: true,
        serverSide: true,
        ajax:'/productos',
        type:'GET',
        columns:[
            { data: 'id', name: 'id' },
            { data: 'id_rubro', name: 'id_rubro' },
            { data: 'descripcion', name: 'descripcion' },
            { data: 'unidad', name: 'unidad' },
            {
                data: 'id',
                name: 'acciones',
                orderable: false,
                searchable: false,
                render:function(data,type,row){
                    return  `
                    <button type="button" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center btn-edit" data-id="${row.id}" data-bs-toggle="modal" data-bs-target="#editModal">
                        <iconify-icon icon="lucide:edit"></iconify-icon>
                    </button>
                    <button type="button" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center btn-delete" data-id="${row.id}">
                        <iconify-icon icon="lucide:trash-2"></iconify-icon>
                    </button>

                `;
                }
            }
        ]
    });

    //guardar datos de productos
    $('#create_productos').on('submit',function(e){
        e.preventDefault();
    let formData = $(this).serialize();
        $.ajax({
            url:'/productos',
            type:'POST',
            data:formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Enviar CSRF Token
            },
            success:function(response){
                Toastify({
                    text: response.message,
                    duration: 3000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "green",
                }).showToast();
                $('#create_productos')[0].reset();

                // Redireccionar si es necesario
                if (response.redirect) {
                    setTimeout(() => {
                        window.location.href = response.redirect;
                    }, 2000);
                }

                // Recargar la tabla si usas DataTables
                $('#productosTable').DataTable().ajax.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = '';

                    $.each(errors, function (key, value) {
                        errorMessage += value[0] + "\n";
                    });

                    Toastify({
                        text: errorMessage,
                        duration: 4000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "red",
                    }).showToast();
                } else {
                    Toastify({
                        text: "Hubo un error en el servidor",
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "red",
                    }).showToast();
                }
            }
        });
    });

    // editar producto
    $(document).on('click','.btn-edit',function(){
        var productoId = $(this).data('id');
        $.ajax({
            url: `/productos/${productoId}`,
            type:'GET',
            success:function(response){
                $('#edit_id').val(response.id);
                $('#edit_id_rubro_producto').val(response.id_rubro);
                $('#edit_descripcion').val(response.descripcion);
                $('#edit_unidad').val(response.unidad);
                $('#editModal').modal('show');
            },
            error:function(){
                alert('error en obtener datos del producto');
            }
        })
    })
//actualizar los datos de productos
    $('#edit_productos').on('submit',function(e){
        e.preventDefault();
        let formData = $(this).serialize();
        let id = $('#edit_id').val();

        $.ajax({
            url:`/productos/${id}`,
            type:'PUT',
            data:formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Incluir CSRF Token
            },
            success:function(response){
                alert(response.message);
                window.location.href = response.redirect;  // Redirigir después de la edición
            },
            error:function(xhr){
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = 'Errores de validación:\n';
                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '\n';
                    });
                    alert(errorMessage);
                } else {
                    alert('Hubo un error en el servidor');
                }
            }
        });
    });

    // boton de eliminacion

    $(document).on('click', '.btn-delete', function () {
        let productoId = $(this).data('id'); // Obtener ID del producto
        let formAction = `/productos/${productoId}`; // URL de eliminación

        $('#deleteForm').attr('action', formAction); // Establecer la acción del formulario
        $('#deleteModal').modal('show'); // Mostrar el modal
    });
    $('#confirmDelete').on('click', function () {
        let productoId = $(this).data('id'); // Obtener el ID del producto

        if (productoId) {
            $.ajax({
                url: `/productos/${productoId}`,
                type: 'POST', // Laravel no acepta DELETE directo, usamos POST
                data: {
                    _method: 'DELETE', // Simulamos DELETE
                    _token: $('meta[name="csrf-token"]').attr('content') // CSRF Token
                },
                success: function (response) {
                    alert(response.message); // Mostrar mensaje de éxito
                    window.location.href = response.redirect; // Redirigir a productos.index
                },
                error: function () {
                    alert('Hubo un error al intentar eliminar el producto.');
                    $('#deleteModal').modal('hide'); // Ocultar el modal en caso de error
                }
            });
        }
    });

});
