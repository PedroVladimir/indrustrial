<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubProductos extends Model
{
    protected $table = 'subproductos';
    protected $fillable =  ['descripcion', 'unidad','p1_id_rubro'];
    public $timestamps = true;

    public function productos(){
        return $this->belongsTo(Productos::class);
    }

}
