@extends('layouts.master')

@section('main-content')
<div>
    <div class="card basic-data-table">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Productos y Subproductos</h5>
            <div class="ms-auto">
                <button type="button" class="btn rounded-pill btn-success-100 text-success-600 radius-8 px-20 py-11" data-bs-toggle="modal" data-bs-target="#nuevoproducto">
                    Nuevo +
                </button>
            </div>
        </div>

        <div class="card-body">
            <table id="productos" class="table striped-table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nro Rubro</th>
                        <th>Descripción</th>
                        {{-- <th>Subproductos</th> --}}
                        <th>Unidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
{{-- creacion de productos --}}
<div class="modal fade" id="nuevoproducto" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Nuevo producto</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="create_productos" action="{{route('productos.store')}}" method="POST">
                    @csrf
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row gy-3">
                                    <div class="col-12">
                                        <label for="id_rubro" class="form-label">Nro Rubro</label>
                                        <div class="icon-field">
                                            <span class="icon">
                                                <iconify-icon icon="f7:number"></iconify-icon>
                                            </span>
                                            <input type="text" id="id_rubro_producto" name="id_rubro" class="form-control" placeholder="Número de rubro">
                                            <select id="rubro_select" style="display:none;" class="form-control"></select>  <!-- Select escondido inicialmente -->
                                            @error('id_rubro')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="descripcion" class="form-label">Descripcion</label>
                                        <div class="icon-field">
                                            <span class="icon">
                                                <iconify-icon icon="f7:textformat"></iconify-icon>
                                            </span>
                                            <input type="text" id="descripcion" name="descripcion" class="form-control" placeholder="Descripcion">
                                        </div>
                                        @error('descripcion')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="unidades" class="form-label">Unidades</label>
                                        <div class="icon-field">
                                            <span class="icon">
                                                <iconify-icon icon="mage:email"></iconify-icon>
                                            </span>
                                            <select id="unidad" name="unidad" class="form-control">
                                                <option value="" disabled selected>Seleccione una unidad</option>
                                                <option value="Pieza">Pieza.</option>
                                                <option value="Gr">Gr.</option>
                                            </select>
                                        </div>
                                        @error('unidad')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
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

{{-- modal de edicion de productos --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Editar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="edit_productos">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_id" name="id">

                    <div class="mb-3">
                        <label for="edit_id_rubro" class="form-label">Nro Rubro</label>
                        <input type="text" id="edit_id_rubro_producto" name="id_rubro" class="form-control">
                        <select id="edit_rubro_select">

                            <option value="" disabled selected>Seleccione</option>
                            <!-- Opciones de rubros se llenarán dinámicamente -->
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_descripcion" class="form-label">Descripción</label>
                        <input type="text" id="edit_descripcion" name="descripcion" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="edit_unidad" class="form-label">Unidad</label>
                        <select id="edit_unidad" name="unidad" class="form-control">
                            <option value="Pieza">Pieza</option>
                            <option value="Gr">Gr</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary-600">Guardar cambios</button>
                    </div>

                    {{-- <button type="submit" class="btn btn-primary">Guardar cambios</button> --}}
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal for Delete Confirmation -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                ¿Estás seguro de que deseas eliminar este producto?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
    <script src="{{ asset('assets/js/productosTable.js') }}"></script>
    <script src="{{ asset('assets/js/getIdRubro.js') }}"></script>
@endpush
