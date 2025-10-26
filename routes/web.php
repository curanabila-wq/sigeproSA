<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('menu');
})->name('menu');

Route::resource("materias-primas", \App\Http\Controllers\MateriaPrimaController::class);
Route::resource("manos-obra", App\Http\Controllers\ManoObraController::class);
Route::resource("productos", App\Http\Controllers\ProductoController::class);
Route::resource("productos-manoobra", App\Http\Controllers\ProductoManoObraController::class);
Route::get('productos-manoobra/create/{productos_manoobra}', 
        [App\Http\Controllers\ProductoManoObraController::class, "createWithProduct"])
        ->name("productos-manoobra.createWithProduct");
Route::resource("productos-materiaprima", App\Http\Controllers\ProductoMateriaPrimaController::class);
Route::get('productos-materiaprima/create/{productos_materiaprima}', 
        [App\Http\Controllers\ProductoMateriaPrimaController::class, "createWithProduct"])
        ->name("productos-materiaprima.createWithProduct");

