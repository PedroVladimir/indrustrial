$(document).ready(function () {
    // Inicializar DataTable
    $('#usuarios').DataTable({
        processing: true,
        serverSide: true,
        ajax: '/usuarios',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'rol', name: 'rol' },
            {
                data: 'acciones',
                name: 'acciones',
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return `
                    <button type="button" class="w-32-px h-32-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center btn-role" data-id="${row.id}" data-bs-toggle="modal" data-bs-target="#roleUserModal">
                        <iconify-icon icon="lucide:contact"></iconify-icon>
                    </button>
                    <button type="button" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center btn-edit" data-id="${row.id}" data-bs-toggle="modal" data-bs-target="#editUserModal">
                        <iconify-icon icon="lucide:edit"></iconify-icon>
                    </button>
                    <button type="button" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center btn-delete" data-id="${row.id}">
                        <iconify-icon icon="lucide:trash-2"></iconify-icon>
                    </button>
                `;
                }
            }
        ],
    });
    $('#registerUserForm').on('submit', function (e) {
        e.preventDefault(); // Evita el envío normal del formulario

        const formData = $(this).serialize(); // Serializa los datos del formulario

        $.ajax({
            url: '/usuarios', // Nueva ruta configurada en web.php
            type: 'POST',
            data: formData,
            success: function (response) {
                alert(response.success); // Muestra el mensaje de éxito

                // Cerrar el modal
                $('#registerUserModal').modal('hide');

                // Limpiar el formulario
                $('#registerUserForm')[0].reset();

                // Recargar la tabla
                $('#usuarios').DataTable().ajax.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    // Mostrar errores de validación
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = '';
                    for (const key in errors) {
                        errorMessage += `${errors[key][0]}\n`;
                    }
                    alert(errorMessage);
                } else {
                    alert('Ocurrió un error al registrar el usuario.');
                }
            }
        });
    });
    // llamamos los datos del boton de edicion
        $(document).on('click', '.btn-edit', function () {
            const userId = $(this).data('id'); // Obtiene el ID del usuario

            // Realiza una solicitud AJAX para obtener los datos del usuario
            $.ajax({
                url: `/usuarios/${userId}`, // Ruta para obtener los datos del usuario
                type: 'GET',
                success: function (response) {
                    if (response) { // Verifica que la respuesta no esté vacía
                        $('#editid').val(response.id);
                        $('#editname').val(response.name);
                        $('#editemail').val(response.email);

                        // Limpia los campos de contraseña para evitar confusión
                        $('#passwordedit').val('');
                        $('#password_confirmationedit').val('');

                        // Abre el modal
                        $('#editUserModal').modal('show');
                    } else {
                        alert("No se encontraron datos del usuario.");
                    }
                },
                error: function () {
                    alert('Error al obtener los datos del usuario.');
                }
            });
        });



        $('#editUserForm').on('submit', function (e) {
        e.preventDefault();

        const userId = $('#id').val(); // Corregido para usar el id correcto
        const formData = $(this).serialize();

        // Realiza una solicitud AJAX para actualizar los datos del usuario
        $.ajax({
            url: `/usuarios/${userId}`, // Corregido con backticks
            type: 'PUT',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                alert(response.success);
                $('#editModal').modal('hide');
                $('#usuarios').DataTable().ajax.reload();
            },
            error: function (xhr) {
                console.error(xhr);
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = 'Errores de validación:\n';
                    $.each(errors, function (key, value) {
                        errorMessage += value[0] + '\n';
                    });
                    alert(errorMessage);
                } else {
                    alert('Hubo un error en el servidor: ' + xhr.statusText);
                }
            }
        });
    });

    // abrir modal para asignacion de roles
    $(document).on('click', '.btn-role', function () {
        const userId = $(this).data('id'); // Obtiene el ID del usuario
        $('#userId').val(userId); // Asigna el ID del usuario al campo oculto

        // Realiza una solicitud AJAX para obtener todos los roles
        $.ajax({
            url: '/roles', // Ruta para obtener todos los roles
            type: 'GET',
            success: function (roles) {
                // Realiza otra solicitud AJAX para obtener los roles asignados al usuario
                $.ajax({
                    url: `/usuarios/${userId}/roles`, // Ruta para obtener los roles del usuario
                    type: 'GET',
                    success: function (userRoles) {
                        $('#rolesSwitches').empty(); // Limpia los switches de roles

                        // Agrega cada rol como un switch
                        roles.forEach(function (role) {
                            const isChecked = userRoles.includes(role.name) ? 'checked' : ''; // Verifica si el rol está asignado
                            $('#rolesSwitches').append(`
                                <div class="form-switch switch-primary d-flex align-items-center gap-3 mb-3">
                                    <input class="form-check-input" type="checkbox" role="switch" id="role${role.id}" name="roles[]" value="${role.name}" ${isChecked}>
                                    <label class="form-check-label line-height-1 fw-medium text-secondary-light" for="role${role.id}">${role.name}</label>
                                </div>
                            `);
                        });

                        // Abre el modal
                        $('#roleUserModal').modal('show');
                    },
                    error: function () {
                        alert('Error al obtener los roles asignados al usuario.');
                    }
                });
            },
            error: function () {
                alert('Error al obtener todos los roles.');
            }
        });
    });
    $('#assignRoleForm').on('submit', function (e) {
        e.preventDefault(); // Evita el envío normal del formulario

        const userId = $('#userId').val(); // Obtiene el ID del usuario
        const formData = $(this).serialize(); // Serializa los datos del formulario

        // Realiza una solicitud AJAX para asignar el rol al usuario
        $.ajax({
            url: `/usuarios/${userId}/roles`, // Ruta para asignar el rol
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Incluir CSRF Token
            },
            success: function (response) {
                alert(response.success); // Muestra el mensaje de éxito
                $('#roleUserModal').modal('hide'); // Cierra el modal
            },
            error: function (xhr) {
                console.log(xhr.responseJSON); // Muestra el error en la consola
                alert(xhr.responseJSON.error);
            }
        });
    });
});
