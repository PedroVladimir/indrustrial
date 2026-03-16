@extends('layouts.master')

@section('main-content')
<div class="row gy-4">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <h6 class="card-title mb-0">Roles</h6>
        </div>
        <div class="card-body">
            <ul id="rolesList" class="list-group">
                <!-- Aquí se agregarán los roles dinámicamente -->
            </ul>
        </div>
      </div><!-- card end -->

    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <h6 class="card-title mb-0">Permisos</h6>
        </div>
        <div class="card-body">
            <ul id="permissionsList" class="list-group">
                <!-- Aquí se mostrarán los permisos del rol seleccionado -->
            </ul>
        </div>
      </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('assets/js/roles/roles_permisos.js') }}"></script>
@endpush
