$(document).ready(function () {
    // Realiza una solicitud AJAX para obtener todos los roles
    $.ajax({
        url: '/roles', // Ruta para obtener todos los roles
        type: 'GET',
        success: function (roles) {
            $('#rolesList').empty(); // Limpia la lista

            let adminRoleId = null;

            // Agrega cada rol a la lista
            roles.forEach(function (role) {
                $('#rolesList').append(`
                    <li class="list-group-item list-group-item-action" data-id="${role.id}">
                        ${role.name}
                    </li>
                `);

                // Guarda el ID del rol admin
                if (role.name.toLowerCase() === 'admin') {
                    adminRoleId = role.id;
                }
            });

            // Agrega evento de clic a cada rol
            $('#rolesList').on('click', '.list-group-item', function () {
                const roleId = $(this).data('id'); // Obtiene el ID del rol

                // Lógica para obtener permisos
                $.ajax({
                    url: `/roles/${roleId}/permisos`,
                    type: 'GET',
                    success: function (permissions) {
                        $('#permissionsList').empty();

                        if (permissions.length > 0) {
                            permissions.forEach(function (permission) {
                                $('#permissionsList').append(`
                                    <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                        <input class="form-check-input custom-switch" type="checkbox" role="switch" id="permission${permission.id}" value="${permission.id}" checked><br>
                                        <label class="form-check-label line-height-1 fw-medium text-secondary-light custom-label" for="permission${permission.id}">
                                            ${permission}
                                        </label>
                                    </div>
                                `);
                            });
                        } else {
                            $('#permissionsList').append('<li class="list-group-item">Sin permisos asignados</li>');
                        }
                    },
                    error: function () {
                        alert('Error al obtener los permisos del rol.');
                    }
                });
            });


            // Si se encontró el rol admin, simula un clic para cargar sus permisos automáticamente
            if (adminRoleId !== null) {
                $(`[data-id="${adminRoleId}"]`).trigger('click');
            }
        },
        error: function () {
            alert('Error al obtener los roles.');
        }
    });
});
