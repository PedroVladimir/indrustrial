<?php

namespace App\Http\Controllers;

use App\Models\ConsumoServicios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsumosServiciosController extends Controller
{
    public function index(){
        $data = ConsumoServicios::all();
        return view('consumo_servicios.index',compact('data'));
    }
    public function store(Request $request){
        $request->validate([
            'descripcion'=>'required',
            'unidad'=>'required',
        ]);
        ConsumoServicios::create($request->all());
        //return redirect()->route('materias.index')->with('success','Materias Creadas');
        return redirect()->route('consumos_servicios.index')->with('success', 'Consumo de servicio creado exitosamente.');
    }
    public function update(Request $request,$id){
        $consumo = ConsumoServicios::findOrfail($id);
        $consumo->descripcion = $request->descripcion;
        $consumo->unidad = $request->unidad;
        $consumo->estado = $request->estado;

        $consumo->save();

        return redirect()->route('consumos_servicios.index')->with('success','Consumo de servicios actualizados');
    }

    public function destroy($id){
        $consumo = ConsumoServicios::find($id);
        if(!$consumo){
            return redirect()->route('consumos_servicios.index')->with('error','El material no existe');
        }
        $consumo->delete();
            return redirect()->route('consumos_servicios.index')->with('success','Material Eliminado');
    }

    public function obtenerConsumo(){
        $consumo = DB::table('consumo_servicios')->select('descripcion','unidad')->get();
        return response()->json(['consumo'=>$consumo ?? null]);
    }
}
