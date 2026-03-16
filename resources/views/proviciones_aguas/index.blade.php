@extends('layouts.master')

@section('main-content')
<div>
    <div class="card basic-data-table">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Proviciones de aguas</h5>
            <button type="button" class="btn rounded-pill btn-success-100 text-success-600 radius-8 px-20 py-11" data-bs-toggle="modal" data-bs-target="#create_proviciones">Nuevo +</button>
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
            <th scope="col" style="text-align: center;">Descripcion</th>
            <th scope="col" style="text-align: center;">Estado</th>
            <th scope="col" style="text-align: center;">Acciones</th>

        </tr>
        </thead>
        <tbody>
            @foreach ($data as $data )
                <tr>
                    <td>{{$data->id}}</td>
                    <td style="text-align: center;">{{$data->descripcion}}</td>
                    <td style="text-align: center;">
                        @if ($data->estado == 1)
                            <span class="badge text-sm fw-semibold text-success-600 bg-success-100 px-20 py-9 radius-4 text-white">Activo</span>
                        @else
                            <span class="badge text-sm fw-semibold text-danger-600 bg-danger-100 px-20 py-9 radius-4 text-white">Inactivo</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        <button type="button" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#proviciones_edit{{$data->id}}"><iconify-icon icon="lucide:edit"></iconify-icon></button>
                        @include('proviciones_aguas.edit')

                        <form id="deleteForm{{ $data->id }}" action="{{ route('proviciones_aguas.destroy', $data->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#confirmationModal{{ $data->id }}">
                                <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                            </button>
                        </form>
                        @include('proviciones_aguas.delete')

                    </td>
                </tr>
            @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- modal de creacion de aguas --}}
<div class="modal fade" id="create_proviciones" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Nuevo Registro</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="create_materias" action="{{route('proviciones_aguas.store')}}" method="POST">
                    @csrf
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row gy-3">

                                    <div class="col-12">
                                        <label for="descripcion" class="form-label">Descripción</label>
                                        <div class="icon-field">
                                            <span class="icon">
                                                <iconify-icon icon="f7:textformat"></iconify-icon>
                                            </span>
                                            <input type="text" id="descripcion" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" placeholder="Descripción" value="{{ old('descripcion') }}" required>
                                        </div>

                                        <!-- Mensaje de error debajo del input -->
                                        @error('descripcion')
                                            <div class="text-danger mt-1">
                                                {{ $message }}
                                            </div>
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

@endsection
@push('js')
    <script src="{{ asset('assets/js/table.js') }}"></script>
    <script src="{{ asset('assets/js/modal.js') }}"></script>
    <script src="{{ asset('assets/js/getIdRubro.js') }}"></script>
@endpush
