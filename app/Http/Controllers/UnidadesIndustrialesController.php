<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Enums\RegistroEstadoEnum;
use App\Enums\ProyectosEnum;
use Illuminate\Support\Facades\DB;
class UnidadesIndustrialesController extends Controller
{
    public function index(){
        $provicion = DB::table('proviciones_aguas')->get();
        $estadosRegistros = RegistroEstadoEnum::cases();
        $estadosProyectos = ProyectosEnum::cases();
        $now = Carbon::now();
        $fecha_registro = $now->toDateString(); // Formato "YYYY-MM-DD"
        $gestion = $now->year; // Solo el año, por ejemplo, 2025

        $opcionesAlcantarillado = ['Sistema de alcantarrillado de la Ciudad'];
        $alcantarillado = array_combine(array_map('strtolower',$opcionesAlcantarillado),$opcionesAlcantarillado);


        return view('unidades_industriales.index',compact('estadosRegistros','estadosProyectos','fecha_registro','gestion','provicion','alcantarillado'));
    }

    public function lista(){
        return view('unidades_industriales.lista_registros');
    }

    public function obtenerdigitos(){
        $ultimo=DB::table('unidades_amb_industriales')->latest('id')->first();
        $prefijo = '010101';

        if($ultimo && isset($ultimo->seccion_inicial)){
            $ultimoNumero = (int)substr($ultimo->seccion_inicial, 6);
            $nuevoNumero = str_pad($ultimoNumero + 1, 4, '0', STR_PAD_LEFT);
        }else{
            $nuevoNumero = '0446';
        }
        return response()->json([
            'seccion_inicial' => $prefijo . $nuevoNumero,
            // 'gestion' => Carbon::now()->year,
        ]);
    }
}
