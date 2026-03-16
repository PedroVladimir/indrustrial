<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('unidades_amb_industriales', function (Blueprint $table) {
            $table->id();
            $table->integer('id_registro');
            $table->timestamp('fecha_registro')->useCurrent();
            $table->date('gestion');
            $table->string('registros_estados');//enum
            $table->string('nombre_unidad_industrial');
            $table->string('proyectos');//enum
            $table->string('razon_social');
            $table->string('direccion');
            $table->integer('telefono');
            $table->string('email',255);
            $table->string('nombre_representante');
            $table->integer('ci_representante');
            $table->integer('direccion_unidad_industrial');
            $table->integer('direccion_url');
            $table->string('municipio');
            $table->string('departamento');
            //potencia instalada
            $table->smallInteger('potencia');
            //energia electrica
            $table->integer('energia_publica');
            $table->integer('energia_propia');
            //descargas de efluyentes industriales
            $table->boolean('efluyentes_industriales');//si o no
            //conexion del alcantarillado
            $table->string('descarga_efluyentes');//enum
            $table->boolean('conexion_gas');
            $table->boolean('servicios_residuos');
            $table->string('dispocision_residuos');//enum
            //cantidad de personas en la unidad industrial
            $table->tinyInteger('cant_empleados');
            //datos superficies
            $table->decimal('supe_ocupada_instalada');
            $table->decimal('supe_total_predio');
            $table->tinyInteger('cantidad_materiales');
            $table->tinyInteger('capacidad_productos');
            $table->tinyInteger('porcentaje_utilizado');
            $table->foreignId('materias_primas_materiales_id')->constrained('materias_primas_materiales')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('rubros_actividades_id')->constrained('rubros_actividades')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('consumo_servicios_id')->constrained('consumo_servicios')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('proviciones_aguas_id')->constrained('proviciones_aguas')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('productos_id')->constrained('productos')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unidades_amb_industriales');
    }
};
