
{{-- Modal de creación de nuevo material --}}
<div class="modal fade" id="consumos_edit{{$data->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Edicion de Registro</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="update_consumos" action="{{route('consumos_servicios.update',$data->id)}}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row gy-3">

                                    <div class="col-12">
                                        <label for="descripcion" class="form-label">Descripcion</label>
                                        <div class="icon-field">
                                            <span class="icon">
                                                <iconify-icon icon="f7:textformat"></iconify-icon>
                                            </span>
                                            <input type="text" id="descripcion" name="descripcion" class="form-control" value="{{old('descripcion',$data->descripcion)}}">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="unidad" class="form-label">Unidades</label>
                                        <div class="icon-field">
                                            <span class="icon">
                                                <iconify-icon icon="mage:email"></iconify-icon>
                                            </span>
                                            <select id="unidad" name="unidad" class="form-control">
                                                <option value="" disabled selected>Seleccione una unidad</option>
                                                <option value="M3" {{ old('unidad', $data->unidad ?? '') == 'M3' ? 'selected' : '' }}>M3</option>
                                                <option value="Kw" {{ old('unidad', $data->unidad ?? '') == 'Kw' ? 'selected' : '' }}>Kw</option>
                                                <option value="Ltrs" {{ old('unidad', $data->unidad ?? '') == 'Ltrs' ? 'selected' : '' }}>Ltrs</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-12">
                                        <label for="estado" class="form-label">Estado</label>
                                        <div class="icon-field">
                                            <span class="icon">
                                                <iconify-icon icon="mage:email"></iconify-icon>
                                            </span>
                                            <select id="estado" name="estado" class="form-control">
                                                <option value="" disabled selected>Seleccione una estado</option>
                                                <option value="1" {{ $data->estado == 1 ? 'selected' : '' }}>Activo</option>
                                                <option value="0" {{ $data->estado == 0 ? 'selected' : '' }}>Inactivo</option>
                                            </select>
                                            </select>
                                        </div>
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
