<?php

use App\Http\Controllers\ConsumosServiciosController;
use App\Http\Controllers\MateriasPrimasInsumosController;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\ProvicionesAguasController;
use App\Http\Controllers\UnidadesIndustrialesController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\RegisterController;
use Spatie\Permission\Contracts\Role;

Route::get('/', function () {
    return redirect()->route('login'); // Redirige a la ruta de login
});
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->middleware('auth')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::controller(MateriasPrimasInsumosController::class)->group(function(){
        Route::get('/materias', 'index')->name('materias.index');
        Route::post('/materias', 'store')->name('materias.store');
        Route::put('/materias/{id}','update')->name('materias.update');
        Route::delete('/materias/{id}', 'destroy')->name('materias.destroy');
        Route::get('/materias/lista', 'getMaterias')->name('materias.lista');
        Route::get('/materias/obtener','obtenerActividades')->name('materias.obtenerActividades');
        Route::post('/materias/materiaPrima','materiasPrimas')->name('materias.materiasPrimas');
    });
    Route::controller(ConsumosServiciosController::class)->group(function(){
        Route::get('/consumos_servicios', 'index')->name('consumos_servicios.index');
        Route::post('/consumos_servicios', 'store')->name('consumos_servicios.store');
        Route::put('/consumos_servicios/{id}','update')->name('consumos_servicios.update');
        Route::delete('/consumos_servicios/{id}', 'destroy')->name('consumos_servicios.destroy');
        Route::get('/consumos_servicios/obtener','obtenerConsumo')->name('consumos_servicios.obtenerConsumo');
    });
    Route::resource('proviciones_aguas', ProvicionesAguasController::class)->names([
        'index' => 'proviciones_aguas.index',
        'store' => 'proviciones_aguas.store',
        'update' => 'proviciones_aguas.update',
        'destroy' => 'proviciones_aguas.destroy',
    ]);
    Route::controller(UnidadesIndustrialesController::class)->group(function(){
        Route::get('/unidades_amb', 'index')->name('unidades_amb.index');
        Route::get('/unidades_amb/lista','lista')->name('unidades_amb.lista');
        Route::get('/unidades_amb/obtener','obtenerdigitos')->name('unidades_amb.obtenerdigitos');
    });
    Route::controller(ProductosController::class)->group(function(){
        Route::get('/productos', 'index')->name('productos.index');
        Route::post('/productos', 'store')->name('productos.store');
        Route::put('/productos/{id}','update')->name('productos.update');
        Route::delete('/productos/{id}', 'destroy')->name('productos.destroy');
        Route::get('/productos/getRubro', 'getIdRubro')->name('productos.getIdRubro');
        Route::get('/productos/{id}','show')->name('productos.show');
    });
    Route::controller(UserController::class)->group(function(){
        Route::get('/usuarios', 'index')->name('usuarios.index');
        Route::post('/usuarios', 'store')->name('usuarios.store');
        Route::get('/usuarios/{id}', 'show')->name('usuarios.show');
        Route::put('/usuarios/{id}','update')->name('usuarios.update');
        //roles
        Route::get('/roles','getAllRoles')->name('roles.index'); // Obtener todos los roles
        Route::post('/usuarios/{id}/roles','assigRoles')->name('usuarios.assignRole');
        Route::get('/usuarios/{id}/roles','getUserRoles')->name('usuarios.getRoles');
        Route::get('/roles/{id}/permisos','getRolePermisos')->name('roles.getPermisos'); // Obtener permisos de un rol
        //permisos
        Route::get('/permisos','getAllPermisos')->name('permisos.index'); // Obtener todos los permisos
    });

});
Auth::routes();
