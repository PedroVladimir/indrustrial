
{{-- Modal de creación de nuevo material --}}
<div class="modal fade" id="materias_edit{{$data->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Edicion de Registro</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="update_materias" action="{{route('materias.update',$data->id)}}" method="POST">
                    @method('PUT')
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
                                            <input type="text" id="id_rubro" name="id_rubro" class="form-control" value="{{old('id_rubro',$data->id_rubro)}}">
                                        </div>
                                    </div>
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
                                        <label for="unidades" class="form-label">Unidades</label>
                                        <div class="icon-field">
                                            <span class="icon">
                                                <iconify-icon icon="mage:email"></iconify-icon>
                                            </span>
                                            <select id="unidad" name="unidad" class="form-control">
                                                <option value="" disabled selected>Seleccione una unidad</option>
                                                <option value="Kg" {{ old('unidad', $data->unidad ?? '') == 'Kg' ? 'selected' : '' }}>kg</option>
                                                <option value="M2" {{ old('unidad', $data->unidad ?? '') == 'M2' ? 'selected' : '' }}>M2</option>
                                                <option value="Gr" {{ old('unidad', $data->unidad ?? '') == 'Gr' ? 'selected' : '' }}>Gr</option>
                                                <option value="Ltrs" {{ old('unidad', $data->unidad ?? '') == 'Ltrs' ? 'selected' : '' }}>Ltrs</option>
                                                <option value="Pza" {{ old('unidad', $data->unidad ?? '') == 'Pza' ? 'selected' : '' }}>Pza</option>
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
