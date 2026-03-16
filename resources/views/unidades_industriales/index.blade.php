@extends('layouts.master')

@section('main-content')
<div class="row gy-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-4 text-xl">Formulario de Registro Ambiental Industrial (RAI)</h6>
                <p class="text-neutral-500">Proceso en pasos de registro.</p>

                <!-- Form Wizard Start -->
                <div class="form-wizard">
                    <form action="#" method="post">
                        <div class="form-wizard-header overflow-x-auto scroll-sm pb-8 my-32">
                            <ul class="list-unstyled form-wizard-list">
                                <li class="form-wizard-list__item active">
                                    <div class="form-wizard-list__line">
                                        <span class="count">1</span>
                                    </div>
                                    <span class="text text-xs fw-semibold">Creacion de Registro </span>
                                </li>
                                <li class="form-wizard-list__item">
                                    <div class="form-wizard-list__line">
                                        <span class="count">2</span>
                                    </div>
                                    <span class="text text-xs fw-semibold">Datos Generales Unidad y Representante</span>
                                </li>
                                <li class="form-wizard-list__item">
                                    <div class="form-wizard-list__line">
                                        <span class="count">3</span>
                                    </div>
                                    <span class="text text-xs fw-semibold">Informacion Tecnica de la Unidad Industrial</span>
                                </li>
                                <li class="form-wizard-list__item">
                                    <div class="form-wizard-list__line">
                                        <span class="count">4</span>
                                    </div>
                                    <span class="text text-xs fw-semibold">Archivos</span>
                                </li>
                                <li class="form-wizard-list__item">
                                    <div class="form-wizard-list__line">
                                        <span class="count">5</span>
                                    </div>
                                    <span class="text text-xs fw-semibold">Completado</span>
                                </li>
                            </ul>
                        </div>
                        <fieldset class="wizard-fieldset show">
                            {{-- <h6 class="text-md text-neutral-500">Personal Information</h6> --}}
                            <div class="row gy-3">
                                <div class="col-sm-6 d-flex align-items-center">
                                    <label class="form-label me-2">Seccion Inicial*</label>
                                    <div class="position-relative flex-grow-1">
                                        <input type="text" id="seccionInicial" class="form-control wizard-required" readonly required>
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div>

                                <div class="col-sm-6 d-flex align-items-center">
                                    <label class="form-label me-2">Fecha de Registro*</label>
                                    <div class="position-relative flex-grow-1">
                                        <input type="date" class="form-control wizard-required" name="fecha_registro" value="{{ old('fecha_registro', $fecha_registro) }}" required>
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div>
                                {{-- <div class="col-sm-4 d-flex align-items-center">
                                    <label class="form-label me-2">Gestion*</label>
                                    <div class="position-relative flex-grow-1">
                                        <input type="text" class="form-control wizard-required" name="gestion" value="{{ old('gestion', $gestion) }}" required>
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div> --}}
                                <div class="col-12">
                                    <label class="form-label d-block mb-2">Estados de registro*</label>
                                    <p class="text-neutral-500">Seleccionar Estado de Registro.</p>
                                    <div class="d-flex justify-content-center flex-wrap gap-3">
                                        @foreach($estadosRegistros as $estado)
                                            <div class="form-check checked-primary d-flex align-items-center gap-2">
                                                <input class="form-check-input wizard-required" type="radio" name="registro_estado" id="estado_{{ $estado->value }}" value="{{ $estado->value }}"
                                                    @if(old('registro_estado', $unidad->registro_estado ?? '') == $estado->value) checked @endif>
                                                <label class="form-check-label line-height-1 fw-medium text-secondary-light" for="estado_{{ $estado->value }}">
                                                    {{ $estado->label() }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="wizard-form-error text-danger mt-1" style="display: none;">Debe seleccionar un estado de registro.</div>
                                </div>

                                <br>
                                <div class="form-group text-end">
                                    <button type="button" class="form-wizard-next-btn btn btn-primary-600 px-32">Siguiente</button>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="wizard-fieldset">
                            <h6 class="text-md text-neutral-500">Informacion de la Unidad</h6>
                            <div class="row gy-3">
                                <div class="col-12">
                                    <label class="form-label">Nombre de la Unidad Industrial*</label>
                                    <div class="position-relative">
                                        <input type="text" class="form-control wizard-required" placeholder="Ingrese el nombre de la Unidad Industrial" style="text-transform: uppercase;" required >
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label d-block mb-2">Proyecto*</label>
                                    <p class="text-neutral-500">Seleccionar Estado de Proyecto.</p>
                                    <div class="d-flex justify-content-center flex-wrap gap-3">
                                        @foreach($estadosProyectos as $estado)
                                            <div class="form-check checked-primary d-flex align-items-center gap-2">
                                                <input class="form-check-input wizard-required" type="radio" name="proyectos" id="estado_{{ $estado->value }}" value="{{ $estado->value }}"
                                                    @if(old('proyectos', $unidad->proyectos ?? '') == $estado->value) checked @endif>
                                                <label class="form-check-label line-height-1 fw-medium text-secondary-light" for="estado_{{ $estado->value }}">
                                                    {{ $estado->label() }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="wizard-form-error text-danger mt-1" style="display: none;">Debe seleccionar un estado de registro.</div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Razón Social*</label>
                                    <div class="d-flex align-items-center gap-3 position-relative">
                                        <input type="text" id="razon_social" class="form-control wizard-required" placeholder="Ingrese el nombre del propietario" required style="flex: 1;">

                                        <div class="form-switch switch-primary d-flex align-items-center">
                                            <input class="form-check-input" type="checkbox" role="switch" id="representante">
                                            <label class="form-check-label line-height-1 fw-medium text-secondary-light ms-2" for="representante">
                                                Repr.
                                            </label>
                                        </div>
                                    </div>
                                    <div class="wizard-form-error mt-1"></div>
                                </div>

                                <div class="col-sm-6">
                                    <label class="form-label">Domicilio Legal*</label>
                                    <div class="d-flex align-items-center gap-3 position-relative">
                                        <input type="text" id="domicilio_l" class="form-control wizard-required" placeholder="Ingrese el nombre del propietario" required style="flex: 1;">

                                        <div class="form-switch switch-primary d-flex align-items-center">
                                            <input class="form-check-input" type="checkbox" role="switch" id="switch_domicilio">
                                            <label class="form-check-label line-height-1 fw-medium text-secondary-light ms-2" for="representante">
                                                Dom.Un.
                                            </label>
                                        </div>
                                    </div>
                                    <div class="wizard-form-error mt-1"></div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Teléfono*</label>
                                    <div class="position-relative">
                                        <input type="number" name="telefono" class="form-control wizard-required" placeholder="Ingrese número de teléfono" required>
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Email*</label>
                                    <div class="position-relative">
                                        <input type="email" name="email" class="form-control wizard-required" placeholder="Ingrese correo electrónico" required>
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div>
                            <hr>
                                <h6 class="text-md text-neutral-500">Informacion del representante</h6>

                                    <div class="col-8">
                                        <label class="form-label">Nombre del Representante*</label>
                                        <div class="position-relative">
                                            <input type="text" id="nombre_representante" class="form-control wizard-required" placeholder="Ingrese el nombre del representante" required>
                                            <div class="wizard-form-error"></div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label">Ci del Representante*</label>
                                        <div class="position-relative">
                                            <input type="text" class="form-control wizard-required" placeholder="Ingrese el ci del representante" required>
                                            <div class="wizard-form-error"></div>
                                        </div>
                                    </div>

                                    <div id="tabla-actividades" class="row">
                                        <!-- Input de búsqueda -->
                                        <div class="col-sm-12">
                                            <label class="form-label">Seleccione Id Rubro de Actividad*</label>
                                            <input type="text" class="form-control wizard" id="buscarMateria" placeholder="Buscar materia por ID Rubro" autocomplete="off">
                                            <div class="wizard-form-error"></div>
                                            <ul id="resultadosMaterias" class="list-group mt-2">
                                                <!-- Los resultados se llenarán dinámicamente aquí -->
                                            </ul>
                                        </div>

                                        <!-- Contenedor para las tablas -->
                                        <div class="col-sm-12 d-flex flex-wrap justify-content-between mt-3">
                                            <!-- Tabla de seleccionados -->
                                            <div class="col-lg-6 col-md-12 pe-lg-2 mb-3">
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered dt-responsive nowrap" id="tablaSeleccionados" style="display: none;">
                                                        <thead class="table-thead-plomo">
                                                            <tr>
                                                                <th class="col_rubros">Rubros de Actividades</th>
                                                                <th class="col_caeb">Codigo CAEB</th>
                                                                <th>Acciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <!-- Las filas se agregarán dinámicamente aquí -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <!-- Tabla de materias insumos -->
                                            <div class="col-lg-6 col-md-12 ps-lg-2 mb-3">
                                                <div class="table-responsive">
                                                    <div id="materiasInsumosSeleccionadas" style="display: none;">
                                                        <table id="tablamateriasInsumosSeleccionadas" class="table table-bordered dt-responsive nowrap">
                                                            <thead class="table-thead-plomo">
                                                                <tr>
                                                                    <th>Rubro</th>
                                                                    <th>Descripción</th>
                                                                    <th class="col_cantidad">Cantidad</th>
                                                                    <th>Unidad</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <!-- Las filas se agregarán dinámicamente aquí -->
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label class="form-label">Direccion de la Unidad Industrial*</label>
                                        <div class="position-relative">
                                            <input type="text" id="domicilio_unidad" class="form-control wizard-required" placeholder="Ingrese el nombre del propietario" required>
                                            <div class="wizard-form-error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label">Direccion Croquis*</label>
                                        <div class="position-relative">
                                            <input type="text" class="form-control wizard-required" placeholder=" Ingrese la direccion del domicilio" required>
                                            <div class="wizard-form-error"></div>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <label class="form-label">Municipio*</label>
                                        <div class="position-relative">
                                            <input type="text" class="form-control wizard-required" value="Sucre" required readonly>
                                            <div class="wizard-form-error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label">Departamento*</label>
                                        <div class="position-relative">
                                            <input type="text" class="form-control wizard-required" value="Chuquisaca" required readonly>
                                            <div class="wizard-form-error"></div>
                                        </div>
                                    </div>

                                <div class="form-group d-flex align-items-center justify-content-end gap-8">
                                    <button type="button" class="form-wizard-previous-btn btn btn-neutral-500 border-neutral-100 px-32">Regresar</button>
                                    <button type="button" class="form-wizard-next-btn btn btn-primary-600 px-32">Siguiente</button>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="wizard-fieldset">
                            <h6 class="text-md text-neutral-500">Informacion Tecnica de la Unidad Industrial</h6>

                            <div class="row">
                                {{-- <div class="col-sm-6">
                                    <label class="form-label">Materias Primas, Insumos y Materiales*</label>
                                    <div id="materiasInsumosSeleccionadas" style="display: none;">
                                        <table id="tablamateriasInsumosSeleccionadas" class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Rubro</th>
                                                    <th>Descripción</th>
                                                    <th>Cantidad</th>
                                                    <th>Unidad</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                </div> --}}

                                <div class="col-sm-6">
                                    <label class="form-label">Consumo de Agua, Energía, Combustible y Lubricantes*</label>
                                    <div class="position-relative">
                                        <table id="tablaConsumoServicios" class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Tipo de Consumo</th>
                                                    <th>Cantidad</th>
                                                    <th>Unidad</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Las filas se agregarán dinámicamente aquí -->
                                            </tbody>
                                        </table>
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div>
                            </div>


                            <div class="row gy-3">
                                <div class="col-sm-6">
                                    <label class="form-label">Potencia Instalada*</label>
                                    <div class="position-relative">
                                        <input type="number" class="form-control wizard-required" placeholder="Ingrese numeros" required>
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div>

                                <h6 class="text-md text-neutral-500">Infraestructura de servicios</h6>
                                    <div class="col-sm-4">
                                        <label class="form-label">Fuente de provisión de agua:*</label>
                                        <select name="proviciones_aguas_id" class="form-control" id="proviciones_aguas">
                                            <option value="">Seleccione una opción</option> <!-- Opción por defecto -->
                                            @foreach($provicion as $estado)
                                                <option value="{{$estado->id}}">{{$estado->descripcion}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="form-label">Energia Electrica (red publica)*</label>
                                        <div class="position-relative">
                                            <input type="text" class="form-control wizard-required" placeholder="Ingreso numero" required>
                                            <div class="wizard-form-error"></div>
                                        </div>
                                    </div>

                                <div class="col-sm-4">
                                    <label class="form-label">Energia Electrica (Generacion propia)*</label>
                                    <div class="position-relative">
                                        <input type="number" class="form-control wizard-required" placeholder="Ingrese numero" required>
                                        <div class="wizard-form-error"></div>
                                    </div>
                                </div>
                                <hr>
                                    <!-- Efluentes Industriales -->
                                    <div class="col-md-6">
                                        <h6 class="text-md text-neutral-500">Efluentes Industriales</h6>
                                        <label class="form-label">Descargas de efluentes industriales?*</label>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                <input class="form-check-input" type="checkbox" role="switch" id="efluentes_si" name="efluyentes_industriales" value="1" checked>
                                                <label class="form-check-label line-height-1 fw-medium text-secondary-light" for="efluentes_si">Sí</label>
                                            </div>
                                            <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                <input class="form-check-input" type="checkbox" role="switch" id="efluentes_no" name="efluyentes_industriales" value="0">
                                                <label class="form-check-label line-height-1 fw-medium text-secondary-light" for="efluentes_no">No</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Conexión al Alcantarillado -->
                                    <div class="col-md-6">
                                        <h6 class="text-md text-neutral-500">Conexión al Alcantarillado</h6>
                                        <label class="form-label">Lugar de descarga de efluentes:*</label>
                                        <select name="proviciones_aguas_id" class="form-control" id="proviciones_aguas">
                                            <option value="">Seleccione una opción</option>
                                            @foreach($alcantarillado as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Conexion de gas natural:*</label>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                <input class="form-check-input" type="checkbox" role="switch" id="conexiones_gas_si" name="conexiones_gas" value="1" checked>
                                                <label class="form-check-label line-height-1 fw-medium text-secondary-light" for="conexiones_gas_si">Sí</label>
                                            </div>
                                            <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                <input class="form-check-input" type="checkbox" role="switch" id="conexiones_gas_no" name="conexiones_gas" value="0">
                                                <label class="form-check-label line-height-1 fw-medium text-secondary-light" for="conexiones_gas_no">No</label>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Servicio de residuos solidos:*</label>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                <input class="form-check-input" type="checkbox" role="switch" id="servicios_residuos_si" name="servicios_residuos" value="1" checked>
                                                <label class="form-check-label line-height-1 fw-medium text-secondary-light" for="conexiones_gas_si">Sí</label>
                                            </div>
                                            <div class="form-switch switch-primary d-flex align-items-center gap-3">
                                                <input class="form-check-input" type="checkbox" role="switch" id="servicios_residuos_no" name="conexiones_gas" value="0">
                                                <label class="form-check-label line-height-1 fw-medium text-secondary-light" for="conexiones_gas_no">No</label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Lugar de disposicion de residuos:*</label>
                                        <div class="position-relative">
                                            <input type="text" name="dispocision_residuos" id="dispocision_residuos" class="form-control wizard-required" value="Botadero Municipal de Sucre, EMAS" required readonly>
                                            <div class="wizard-form-error"></div>
                                        </div>
                                    </div>
                                    <hr>
                                        <h6 class="text-md text-neutral-500">Datos del personal emplea</h6>
                                            <div class="col-sm-4">
                                                <label class="form-label">Numero de empleados de la Unidad Industrial:*</label>
                                                <div class="position-relative">
                                                    <input type="number" name="cant_empleados" id="cant_empleados" class="form-control wizard-required" placeholder="Ingrese numero" required>
                                                    <div class="wizard-form-error"></div>
                                                </div>
                                            </div>
                                        <h6 class="text-md text-neutral-500">Datos de Superficie</h6>
                                            <div class="col-sm-4">
                                                <label class="form-label">Superficie ocupada de las instalaciones[m2]*</label>
                                                <div class="position-relative">
                                                    <input type="number" name="supe_ocupada_instalada" id="supe_ocupada_instalada" class="form-control wizard-required" placeholder="Ingrese numero" required>
                                                    <div class="wizard-form-error"></div>
                                                </div>
                                            </div>

                                            <div class="col-sm-4">
                                                <label class="form-label">Superficie total del predio[m2]*</label>
                                                <div class="position-relative">
                                                    <input type="number" name="supe_ocupada_instalada" id="supe_ocupada_instalada" class="form-control wizard-required" placeholder="Ingrese numero" required>
                                                    <div class="wizard-form-error"></div>
                                                </div>
                                            </div>


                                <div class="form-group d-flex align-items-center justify-content-end gap-8">
                                    <button type="button" class="form-wizard-previous-btn btn btn-neutral-500 border-neutral-100 px-32">Anterior</button>
                                    <button type="button" class="form-wizard-next-btn btn btn-primary-600 px-32">Siguiente</button>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset class="wizard-fieldset">
                            <h6 class="text-md text-neutral-500">Anexos</h6>
                                        <div class="col-sm-12">
                                            <label class="form-label">Selecciona una opción*</label>
                                            <div>
                                                <label style="display: block; margin-bottom: 10px;">
                                                    <input class="form-check-input wizard-required" type="checkbox" name="anexo[]" value="Fotocopia de documento de identidad de la persona natural o del representante legal">
                                                    Fotocopia de documento de identidad de la persona natural o del representante legal
                                                </label>
                                                <label style="display: block; margin-bottom: 10px;">
                                                    <input class="form-check-input wizard-required" type="checkbox" name="anexo[]" value="Fotocopia legalizada del poder del representante legal">
                                                    Fotocopia legalizada del poder del Representante Legal
                                                </label>
                                                <label style="display: block; margin-bottom: 10px;">
                                                    <input class="form-check-input wizard-required" type="checkbox" name="anexo[]" value="croquis de ubicacion de unidad">
                                                    Croquis de ubicación de la Unidad Industrial
                                                </label>
                                            </div>
                                            <div class="wizard-form-error"></div>
                                        </div>
                                    <hr>

                            <div class="col-md-12">
                                <div class="card h-100 p-0">
                                    <div class="card-header border-bottom bg-base py-16 px-24">
                                    <h6 class="text-lg fw-semibold mb-0 text-neutral-500">Archivos</h6>
                                    </div>
                                    <div class="card-body p-24">
                                        <label for="file-upload-name" class="mb-16 border border-neutral-600 fw-medium text-secondary-light px-16 py-12 radius-12 d-inline-flex align-items-center gap-2 bg-hover-neutral-200">
                                            <iconify-icon icon="solar:upload-linear" class="text-xl"></iconify-icon>
                                            Click para subir archivos
                                            <input type="file" class="form-control w-auto mt-24 form-control-lg" id="file-upload-name" multiple hidden>
                                        </label>
                                        <ul id="uploaded-img-names" class=""></ul>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group d-flex align-items-center justify-content-end gap-8">
                                <button type="button" class="form-wizard-previous-btn btn btn-neutral-500 border-neutral-100 px-32">Anterior</button>
                                <button type="button" class="form-wizard-next-btn btn btn-primary-600 px-32">Siguiente</button>
                            </div><br>
                        </fieldset>


                        <fieldset class="wizard-fieldset">
                            <div class="text-center mb-40">
                                <img src="assets/images/gif/success-img3.gif" alt="" class="gif-image mb-24">
                                <h6 class="text-md text-neutral-600">Congratulations </h6>
                                <p class="text-neutral-400 text-sm mb-0">Well done! You have successfully completed.</p>
                            </div>
                            <div class="form-group d-flex align-items-center justify-content-end gap-8">
                                <button type="button" class="form-wizard-previous-btn btn btn-neutral-500 border-neutral-100 px-32">Regresar</button>
                                <button type="button" class="form-wizard-submit btn btn-primary-600 px-32">Guardar</button>
                            </div>
                        </fieldset>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
@push('js')
    <script src="{{ asset('assets/js/table.js') }}"></script>
    <script src="{{ asset('assets/js/modal.js') }}"></script>
    <script src="{{ asset('assets/js/wizard.js') }}"></script>
    <script src="{{ asset('assets/js/materias-primas.js') }}"></script>
    <script src="{{ asset('assets/js/unidades/seccion_inicial.js') }}"></script>
    <script src="{{ asset('assets/js/unidades/switch_repr.js') }}"></script>
    <script src="{{ asset('assets/js/unidades/checks.js') }}"></script>
    <script src="{{ asset('assets/js/materias/actividadesDesarrolladas.js') }}"></script>
    <script>

 // ================================================ Upload Multiple image js Start here ================================================
const uploadedImgsContainer = document.querySelector(".uploaded-imgs-container");

 // ================================================ Upload image & show it's name js start  ================================================
 document.getElementById('file-upload-name').addEventListener('change', function(event) {
   var fileInput = event.target;
   var fileList = fileInput.files;
   var ul = document.getElementById('uploaded-img-names');

   // Add show-uploaded-img-name class to the ul element if not already added
   ul.classList.add('show-uploaded-img-name');

   // Append each uploaded file name as a list item with Font Awesome and Iconify icons
   for (var i = 0; i < fileList.length; i++) {
       var li = document.createElement('li');
       li.classList.add('uploaded-image-name-list', 'text-primary-600', 'fw-semibold', 'd-flex', 'align-items-center', 'gap-2');

       // Create the Link Iconify icon element
       var iconifyIcon = document.createElement('iconify-icon');
       iconifyIcon.setAttribute('icon', 'ph:link-break-light');
       iconifyIcon.classList.add('text-xl', 'text-secondary-light');

       // Create the Cross Iconify icon element
       var crossIconifyIcon = document.createElement('iconify-icon');
       crossIconifyIcon.setAttribute('icon', 'radix-icons:cross-2');
       crossIconifyIcon.classList.add('remove-image','text-xl', 'text-secondary-light', 'text-hover-danger-600');

       // Add event listener to remove the image on click
       crossIconifyIcon.addEventListener('click', (function(liToRemove) {
           return function() {
               ul.removeChild(liToRemove); // Remove the corresponding list item
           };
       })(li)); // Pass the current list item as a parameter to the closure

       // Append both icons to the list item
       li.appendChild(iconifyIcon);

       // Append the file name text to the list item
       li.appendChild(document.createTextNode(' ' + fileList[i].name));

       li.appendChild(crossIconifyIcon);

       // Append the list item to the unordered list
       ul.appendChild(li);
   }
});

    </script>
@endpush
