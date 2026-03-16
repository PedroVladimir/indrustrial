<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class MateriasPrimasInsumos extends Model
{
    use HasFactory;
    protected $table = 'materias_primas_materiales';
    protected $fillable =  ['id_rubro', 'descripcion', 'unidad','actividad'];

    public function unidadesIndustriales(){
        return $this->hasMany(UnidadesIndustriales::class,'materias_primas_materiales_id');
    }
}
