<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(Request $request)
{
    if ($request->ajax()) {
        try {
            // Selecciona los datos necesarios de la tabla `users`
            $usuarios = User::with('roles')->select(['id', 'name', 'email']); // Incluye los roles en la consulta

            // Configura DataTables
            return DataTables::of($usuarios)
                ->addColumn('rol', function ($user) {
                    // Mapea todos los roles del usuario y los convierte en badges
                    if ($user->roles->isEmpty()) {
                        // Si no tiene roles, muestra un badge con texto negro
                        return '<span class="badge text-sm fw-semibold text-black bg-light px-20 py-9 radius-4">Sin rol</span>';
                    }

                    // Si tiene roles, genera badges para cada uno
                    return $user->roles->pluck('name')->map(function ($role) {
                        $badgeColor = match ($role) {
                            'Admin' => 'bg-success-600', // Verde
                            'Editor' => 'bg-primary-600', // Azul
                            'Viewer' => 'bg-warning-600', // Amarillo
                            default => 'bg-lilac-100', // Color predeterminado
                        };

                        return '<span class="badge text-sm fw-semibold text-white ' . $badgeColor . ' px-20 py-9 radius-4">' . $role . '</span>';
                    })->implode(' '); // Combina múltiples badges en una sola cadena
                })
                ->addColumn('acciones', function ($user) {
                    return '
                        <button class="btn btn-sm btn-danger rol-btn" data-id="' . $user->id . '">Rol</button>
                        <button class="btn btn-sm btn-warning edit-btn" data-id="' . $user->id . '">Editar</button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="' . $user->id . '">Eliminar</button>
                    ';
                })
                ->rawColumns(['rol', 'acciones']) // Permite HTML sin procesar en las columnas `rol` y `acciones`
                ->make(true);
        } catch (\Exception $e) {
            // Manejo de errores
            return response()->json(['error' => 'Error al procesar los datos: ' . $e->getMessage()], 500);
        }
    }

    // Retorna la vista si no es una solicitud AJAX
    return view('usuarios.index');
}

    public function store(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Usuario guardado',
            'redirect' => route('usuarios.index')
        ]);

    }
    public function show($id){
    $user = User::find($id); // Encuentra el usuario
    if (!$user) {
        return response()->json(['error' => 'Usuario no encontrado'], 404);
    }
    return response()->json($user);
    }

    public function getAllRoles(){
        $roles = Role::all();
        return response()->json($roles);
    }
    public function assigRoles(Request $request, $id){
        $user = User::findOrFail($id);
        $roles = $request->input('roles', []);// Obtiene el nombre del rol desde el request

        $invalidRoles = array_filter($roles, function ($role) {
            return !Role::where('name', $role)->exists();
        });
        if (!empty($invalidRoles)) {
            return response()->json(['error' => 'Uno o más roles no existen: ' . implode(', ', $invalidRoles)], 404);
        }
        $user->syncRoles($roles);
        return response()->json(['success' => true, 'message' => 'Roles asignados correctamente.']);
    }
    public function getUserRoles($id)
{
    $user = User::findOrFail($id); // Encuentra al usuario por ID
    $roles = $user->roles->pluck('name'); // Obtiene los nombres de los roles asignados
    return response()->json($roles); // Devuelve los roles como JSON
}
    public function getAllPermisos(){
        return view('permisos.index');
    }
    public function getRolePermisos($id){
        $role =Role::findOrfail($id);
        $permisos = $role->permissions()->pluck('name');
        return response()->json($permisos);
        }
}
