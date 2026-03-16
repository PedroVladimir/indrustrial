<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Productos extends Model
{
    use HasFactory;
    protected $table = 'productos';
    protected $fillable =  ['id_rubro', 'descripcion', 'unidad'];

    public function unidadesIndustriales(){
        return $this->hasMany(UnidadesIndustriales::class,'productos_id');
    }

    public function subProductos(){
        return $this->hasMany(SubProductos::class,'productos_id');
    }
}
