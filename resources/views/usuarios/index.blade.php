@extends('layouts.master')

@section('main-content')

<div>
    <div class="card basic-data-table">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Usuarios</h5>
            <button type="button" class="btn rounded-pill btn-success-100 text-success-600 radius-8 px-20 py-11" data-bs-toggle="modal" data-bs-target="#registerUserModal">
                Registrar Usuario
            </button>
        </div>

        <div class="card-body">
            <table id="usuarios" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Nro</th>
                        <th>Usuario</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

{{-- creacion de usuarios nuevos --}}
<div class="modal fade" id="registerUserModal" tabindex="-1" aria-labelledby="registerUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="registerUserModalLabel">Registrar Nuevo Usuario</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="registerUserForm">
                    @csrf
                    <div class="col-md-12">
                        <label class="form-label">Nombre</label>
                        <div class="icon-field has-validation">
                            <span class="icon">
                            <iconify-icon icon="f7:person"></iconify-icon>
                            </span>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Ingrese nombre" required>
                            <div class="invalid-feedback">
                            Nombre
                            </div>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <label class="form-label">Email</label>
                        <div class="icon-field has-validation">
                          <span class="icon">
                            <iconify-icon icon="mage:email"></iconify-icon>
                          </span>
                          <input type="email" name="email" id="email" class="form-control" placeholder="Ingrese Correo Electronico" required>
                          <div class="invalid-feedback">
                            Please provide email address
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <label class="form-label">Password</label>
                        <div class="icon-field has-validation">
                          <span class="icon">
                            <iconify-icon icon="solar:lock-password-outline"></iconify-icon>
                          </span>
                          <input type="password" name="password" id="password" class="form-control" placeholder="*******" required>
                          <div class="invalid-feedback">
                            Please provide password
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <label class="form-label">Confirm Password</label>
                        <div class="icon-field has-validation">
                          <span class="icon">
                            <iconify-icon icon="solar:lock-password-outline"></iconify-icon>
                          </span>
                          <input type="password" name="#0" class="form-control" placeholder="*******" required>
                          <div class="invalid-feedback">
                            Please confirm password
                          </div>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary-600">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE EDICIÓN -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Editar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="editid" name="id"> <!-- Campo oculto para el ID -->

                    <div class="mb-3">
                        <label for="name">Nombre</label>
                        <input type="text" id="editname" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email">Correo Electrónico</label>
                        <input type="email" id="editemail" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password">Contraseña</label>
                        <input type="password" id="passwordedit" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation">Confirmar Contraseña</label>
                        <input type="password" id="password_confirmationedit" name="password_confirmation" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE roles -->
<div class="modal fade" id="roleUserModal" tabindex="-1" aria-labelledby="roleUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="roleUserModalLabel">Asignar Roles al Usuario</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="assignRoleForm">
                    @csrf
                    <input type="hidden" id="userId" name="user_id"> <!-- Campo oculto para el ID del usuario -->
                    <div class="mb-3">
                        <label>Seleccionar Roles</label>
                        <div id="rolesSwitches">
                            <!-- Aquí se cargarán los switches dinámicamente -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary-600">Guardar asignación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@push('js')
<script src="{{ asset('assets/js/SaveProducto.js') }}"></script>
<script src="{{ asset('assets/js/usuarios/usuarios.js') }}"></script>
@endpush
