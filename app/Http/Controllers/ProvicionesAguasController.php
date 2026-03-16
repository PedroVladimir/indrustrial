<?php

namespace App\Http\Controllers;

use App\Models\ProvicionesAguas;
use Illuminate\Http\Request;

class ProvicionesAguasController extends Controller
{
    public function index(){
        $data = ProvicionesAguas::all();
        return view('proviciones_aguas.index',compact('data'));
    }
    public function store(Request $request){
        $request->validate([
            'descripcion'=>'required|unique:proviciones_aguas,descripcion'
        ],[
            'descripcion.unique'=>'Esta descripcion ya existe.'
        ]);
        ProvicionesAguas::create($request->all());
        //return redirect()->route('materias.index')->with('success','Materias Creadas');
        return redirect()->route('proviciones_aguas.index')->with('success', 'Consumo de servicio creado exitosamente.');

    }

    public function update(Request $request,$id){
        $proviciones = ProvicionesAguas::findOrfail($id);
        $proviciones->descripcion = $request->descripcion;
        $proviciones->estado = $request->estado;

        $proviciones->save();

        return redirect()->route('proviciones_aguas.index')->with('success','Provisiones actualizados');
    }
    public function destroy($id){
        $proviciones = ProvicionesAguas::find($id);
        if(!$proviciones){
            return redirect()->route('proviciones_aguas.index')->with('error','El material no existe');
        }
        $proviciones->delete();
            return redirect()->route('proviciones_aguas.index')->with('success','Material Eliminado');
    }
}
