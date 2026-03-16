<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use Illuminate\Http\Request;
use App\Models\MateriasPrimasInsumos;
use App\Models\Productos;
use App\Models\SubProductos;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class ProductosController extends Controller
{
    public function index(Request $request){
        if($request->ajax()){
            $productos=Productos::select(['id','id_rubro','descripcion','unidad']);

            return DataTables::of($productos)
            ->addColumn('acciones',function($row){
                return '<button class="btn btn-sm btn-warning edit-btn" data-id="'.$row->id.'">Editar</button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="'.$row->id.'">Eliminar</button>';

            })
            ->rawColumns(['acciones'])
            ->make(true);
        }
        return view('productos_subproductos.index');
    }
    public function store(StoreProductoRequest $request){
        $producto = Productos::create($request->validated());
        return response()->json([
            'success'=>true,
            'message'=>'producto guardado',
            'redirect'=>route('productos.index')
        ]);
    }

    public function show($id){
        $producto = Productos::findOrFail($id);
        return response()->json($producto);
    }

    public function update($id,UpdateProductoRequest $request){
        $producto = Productos::findOrFail($id);
        $producto->update([
            'id_rubro'=>$request->id_rubro,
            'descripcion'=>$request->descripcion,
            'unidad'=>$request->unidad
        ]);
        return response()->json([
            'message' => 'Producto actualizado con éxito.',
            'redirect' => route('productos.index')
        ]);
    }

    public function destroy($id)
{
    $producto = Productos::findOrFail($id);
    $producto->delete();

    return redirect()->route('productos.index')->with('success', 'Producto eliminado con éxito.');

}

    public function getIdRubro(Request $request)
    {
        $query = $request->input('query'); // Obtener el término de búsqueda

        // Filtrar los registros de MateriasPrimasInsumos y obtener solo los valores únicos por 'id_rubro'
        $materias = MateriasPrimasInsumos::where('id_rubro', 'like', '%' . $query . '%')
            ->distinct('id_rubro') // Asegura que los 'id_rubro' sean únicos
            ->get(['id_rubro']); // Recuperar solo estos campos

        return response()->json($materias);
    }

}
