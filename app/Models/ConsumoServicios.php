<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ConsumoServicios extends Model
{
    use HasFactory;
    protected $table = 'consumo_servicios';
    protected $fillable =  ['descripcion', 'unidad','estado'];
    protected $attributes = [
        'estado' => true,
    ];
    public function unidadesIndustriales(){
        return $this->hasMany(UnidadesIndustriales::class,'consumo_servicios_id');
    }
}
