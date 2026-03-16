@extends('layouts.master')

@section('main-content')
<div>
    <div class="card basic-data-table">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Materias Primas, Insumos y Materias</h5>
            <div class="ms-auto">
                <button type="button" class="btn rounded-pill btn-success-100 text-success-600 radius-8 px-20 py-11" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    Nuevo +
                </button>

            </div>
        </div>
        <div class="card-body">

      <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
        <thead>
          <tr>
            <th scope="col">
              <div class="form-check style-check d-flex align-items-center">
                <input class="form-check-input" type="checkbox">
                <label class="form-check-label">
                    ID
                </label>
              </div>
            </th>
            <th scope="col" style="text-align: center;">#Nro Rubro</th>
            <th scope="col" style="text-align: center;">Descripcion</th>
            <th scope="col" style="text-align: center;">Unidad</th>
            <th scope="col" style="text-align: center;">Acciones</th>

        </tr>
        </thead>
        <tbody>
            @foreach ($data as $data )
                <tr>
                    <td>{{$data->id}}</td>
                    <td style="text-align: center;">{{$data->id_rubro}}</td>
                    <td style="text-align: center;">{{$data->descripcion}}</td>
                    <td style="text-align: center;">{{$data->unidad}}</td>
                    <td style="text-align: center;">
                        <button type="button" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#materias_edit{{$data->id}}"><iconify-icon icon="lucide:edit"></iconify-icon></button>
                        @include('materias_primas.edit')
                        {{-- <a href="javascript:void(0)" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                            <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                        </a> --}}
                        {{-- <a href="javascript:void(0)" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                            <iconify-icon icon="lucide:edit"></iconify-icon>
                        </a> --}}
                        <form id="deleteForm{{ $data->id }}" action="{{ route('materias.destroy', $data->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#confirmationModal{{ $data->id }}">
                                <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                            </button>
                        </form>
                        @include('materias_primas.delete')

                        {{-- <a href="javascript:void(0)" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                            <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                        </a> --}}
                    </td>
                </tr>
            @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal de creación de nuevo material --}}
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Nuevo Registro</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="create_materias" action="{{route('materias.store')}}" method="POST">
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
                                            <input type="text" id="id_rubro" name="id_rubro" class="form-control" placeholder="Numero de rubro">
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
                                    </div>
                                    <div class="col-12">
                                        <label for="unidades" class="form-label">Unidades</label>
                                        <div class="icon-field">
                                            <span class="icon">
                                                <iconify-icon icon="mage:email"></iconify-icon>
                                            </span>
                                            <select id="unidad" name="unidad" class="form-control">
                                                <option value="" disabled selected>Seleccione una unidad</option>
                                                <option value="Kg">kg.</option>
                                                <option value="M2">M2.</option>
                                                <option value="Gr">Gr.</option>
                                                <option value="Ltrs">Ltrs.</option>
                                                <option value="Pza">Pza.</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="actividad" class="form-label">Actividad</label>
                                        <div class="icon-field">
                                            <span class="icon">
                                                <iconify-icon icon="f7:textformat"></iconify-icon>
                                            </span>
                                            <select id="actividad" name="actividad" class="form-control">
                                                <option value="">Seleccione una actividad</option>
                                                <!-- Las opciones se llenarán dinámicamente -->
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


@endsection
@push('js')
    <script src="{{ asset('assets/js/table.js') }}"></script>
    <script src="{{ asset('assets/js/modal.js') }}"></script>
    <script src="{{ asset('assets/js/getIdRubro.js') }}"></script>
    <script src="{{ asset('assets/js/SaveProducto.js') }}"></script>
    <script src="{{ asset('assets/js/materias/obtenerActividades.js') }}"></script>

@endpush
