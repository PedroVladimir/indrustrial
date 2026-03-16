<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\RegistroEstadoEnum;
use App\Enums\ProyectosEnum;
use App\Http\Controllers\ProductosController;

class UnidadesIndustriales extends Model
{
    use HasFactory;
    protected $table = 'unidades_amb_industriales';
    protected $fillable =  [
        'id_registro',
        'fecha_registro',
        'gestion',
        'registros_estados',
        'nombre_unidad_industrial',
        'proyectos',
        'razon_social',
        'direccion',
        'telefono',
        'email',
        'nombre_representante',
        'ci_representante',
        'direccion_unidad_industrial',
        'direccion_url',
        'municipio',
        'departamento',
        'potencia',
        'energia_publica',
        'energia_propia',
        'efluyentes_industriales',
        'descarga_efluyentes',
        'conexion_gas',
        'servicios_residuos',
        'dispocision_residuos',
        'cant_empleados',
        'supe_ocupada_instalada',
        'supe_total_predio',
        'cantidad_materiales',
        'capacidad_productos',
        'porcentaje_utilizado',
        'materias_primas_materiales_id',
        'rubros_actividades_id',
        'consumo_servicios_id',
        'proviciones_aguas_id',
        'productos_id'
    ];

    public function materiasPrimas(){
        return $this->belongsTo(MateriasPrimasInsumos::class,'materias_primas_materiales_id');
    }
    public function consumoServicios(){
        return $this->belongsTo(ConsumoServicios::class,'consumo_servicios_id');
    }
    public function provicionesAgua(){
        return $this->belongsTo(ProvicionesAguas::class,'proviciones_aguas_id');
    }
    public function productos(){
        return $this->belongsTo(ProductosController::class,'productos_id');
    }

    // ENUM de Registro estado
    public function RegistroEstadoAttribute(){
        return RegistroEstadoEnum::from($this->registros_estados);
    }
}
