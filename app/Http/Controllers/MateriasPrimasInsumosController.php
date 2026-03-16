<?php

namespace App\Http\Controllers;

use App\Http\Requests\MateriasPRimasRequest;
use Illuminate\Http\Request;
use App\Models\MateriasPrimasInsumos;
use Illuminate\Support\Facades\DB;
class MateriasPrimasInsumosController extends Controller
{
    public function index(){
        $data = MateriasPrimasInsumos::all();
        return view('materias_primas.index', compact('data'));
    }


    public function store(MateriasPRimasRequest $request)
    {
        MateriasPrimasInsumos::create($request->all());
        return redirect()->route('materias.index')->with('success', 'Materiales actualizados');
    }

    public function update(Request $request, $id){
        $materias = MateriasPrimasInsumos::findOrfail($id);
        $materias->id_rubro = $request->id_rubro;
        $materias->descripcion = $request->descripcion;
        $materias->unidad = $request->unidad;

        $materias->save();

        return redirect()->route('materias.index')->with('success','Materiales actualizados');
    }
    public function destroy($id){
        $materias = MateriasPrimasInsumos::find($id);
        if(!$materias){
            return redirect()->route('materias.index')->with('error','El material no existe');
        }
        $materias->delete();
            return redirect()->route('materias.index')->with('success','Material Eliminado');
    }

    public function getMaterias(Request $request){
    $query = $request->input('query');
    $materias = DB::table('materias_primas_materiales')
        ->select('id_rubro', 'actividad')
        ->where('id_rubro', 'like', '%' . $query . '%')
        ->distinct()
        ->get();

    // Obtener todos los detalles asociados al id_rubro
    $materiasCompletas = DB::table('materias_primas_materiales')
        ->select('id_rubro', 'descripcion', 'unidad')
        ->where('id_rubro', 'like', '%' . $query . '%')
        ->get();
        return response()->json([
            'materias' => $materias,
            'detalles' => $materiasCompletas
        ]);
    }

    public function obtenerActividades(Request $request){
        $actividades = [
            ['id' => 1, 'descripcion' => 'Fabricación de partes y piezas de carpintería para edificios y construcción'],
            ['id' => 2, 'descripcion' => 'Fabricación de muebles y partes de muebles, principalmente de madera'],
            ['id' => 3, 'descripcion' => 'Aserrado y cepillado de madera: Aserrín y viruta'],
            ['id' => 4, 'descripcion' => 'Producción de alimentos procesados'],
            ['id' => 5, 'descripcion' => 'Exportación de productos agrícolas'],
        ];

        // Filtrar las actividades por el término de búsqueda

        return response()->json($actividades); // Retornar los resultados como JSON
    }
    public function materiasPrimas(Request $request){
        $idRubros = $request->input('id_rubro',[]);
        $insumos = MateriasPrimasInsumos::whereIn('id_rubro', $idRubros)->get();
        return response()->json($insumos);
    }
}
