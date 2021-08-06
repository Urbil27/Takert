<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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
    return view('welcome');
});

Route::get('/testCarta', function () {
    return view('cartaAdmin');
});
Auth::routes();
Route::post('/crearCarta', [App\Http\Controllers\CartaController::class, 'create'])->name('crearCarta');
Route::get('/registrar-establecimiento', function () {
    return view('registrarEstablecimiento');
});
//Mostrar carta publica
Route::post('/editarProducto',[App\Http\Controllers\CartaController::class, 'editarProducto']);
Route::post('/crearEstablecimiento',[App\Http\Controllers\EstablecimientoController::class, 'create'])->name('crearEstablecimiento');
Route::get('/misEstablecimientos',[App\Http\Controllers\EstablecimientoController::class, 'misEstablecimientos'])->name('misEstablecimientos');
Route::get('/misEstablecimientos/{establecimientoId}',[App\Http\Controllers\CartaController::class, 'misCartas']);
Route::get('/misEstablecimientos/{establecimientoId}/{cartaId}',[App\Http\Controllers\CartaController::class, 'show']);
Route::post('/crearSeccion',[App\Http\Controllers\CartaController::class, 'crearSeccion']);
Route::post('/crearProducto',[App\Http\Controllers\CartaController::class, 'crearProducto']);

//Rutas de eliminación de objetos
Route::get('/borrarProducto/{productoId}',[App\Http\Controllers\CartaController::class, 'borrarProductoPub']);
Route::get('/borrarSeccion/{seccionId}',[App\Http\Controllers\CartaController::class, 'borrarSeccionPub']);
Route::get('/borrarCarta/{cartaId}',[App\Http\Controllers\CartaController::class, 'borrarCarta']);
//Rutas de edición de objetos
Route::post('/editarCarta', [App\Http\Controllers\CartaController::class, 'editarCarta']);
Route::post('/editarSeccion', [App\Http\Controllers\CartaController::class, 'editarSeccion']);
Route::post('/editarProducto', [App\Http\Controllers\CartaController::class, 'editarProducto']);
Route::get('/establecimiento/{establecimientoId}',[App\Http\Controllers\CartaController::class, 'showCartasPublic']);
Route::get('/establecimiento/{establecimientoId}/{cartaId}',[App\Http\Controllers\CartaController::class, 'showPublic']);