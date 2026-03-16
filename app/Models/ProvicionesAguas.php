<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProvicionesAguas extends Model
{
    use HasFactory;
    protected $table = 'proviciones_aguas';
    protected $fillable =  ['descripcion', 'estado'];
    protected $attributes = [
        'estado' => true,
    ];
    public function unidadesIndustriales(){
        return $this->hasMany(UnidadesIndustriales::class,'proviciones_aguas_id');
    }
}
