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

Auth::routes();
Route::post('/crearCarta', [App\Http\Controllers\CartaController::class, 'create'])->middleware("Propietario")->name('crearCarta');

Route::get('/registrar-establecimiento', function () {
    return redirect()->route('misEstablecimientos');
})->middleware('auth');

//Mostrar carta publica
Route::get('/enable-menu/{menuId}',[App\Http\Controllers\CartaController::class, 'enableMenu']);
Route::get('/disable-menu/{menuId}',[App\Http\Controllers\CartaController::class, 'disableMenu']);

Route::post('/editarProducto',[App\Http\Controllers\CartaController::class, 'editarProducto'])->middleware("PropietarioProducto");
Route::post('/crearEstablecimiento',[App\Http\Controllers\EstablecimientoController::class, 'create'])->middleware('auth')->name('crearEstablecimiento');
Route::get('/misEstablecimientos',[App\Http\Controllers\EstablecimientoController::class, 'misEstablecimientos'])->middleware('auth')->name('misEstablecimientos');
Route::get('/misEstablecimientos/{establecimientoId}/add-map',[App\Http\Controllers\EstablecimientoController::class, 'showMap'])->middleware("Propietario");
Route::get('/misEstablecimientos/{establecimientoId}',[App\Http\Controllers\CartaController::class, 'misCartas'])->middleware("Propietario");
Route::get('/misEstablecimientos/{establecimientoId}/{cartaId}',[App\Http\Controllers\CartaController::class, 'show'])->middleware("Propietario");
Route::post('/crearSeccion',[App\Http\Controllers\CartaController::class, 'crearSeccion'])->middleware("PropietarioCarta");
Route::post('/crearProducto',[App\Http\Controllers\CartaController::class, 'crearProducto'])->middleware("PropietarioSeccion");
Route::post('/add-top-note',[App\Http\Controllers\CartaController::class, 'createTopNote']);
Route::post('/add-bottom-note',[App\Http\Controllers\CartaController::class, 'createBottomNote']);
Route::get('/delete-top-notes/{cartaId}',[App\Http\Controllers\CartaController::class, 'deleteTopNotes']);
Route::get('/delete-bottom-notes/{cartaId}',[App\Http\Controllers\CartaController::class, 'deleteBottomNotes']);

//Rutas de eliminación de objetos
Route::get('/borrarProducto/{productoId}',[App\Http\Controllers\CartaController::class, 'borrarProductoPub'])->middleware("PropietarioProducto");
Route::get('/borrarSeccion/{seccionId}',[App\Http\Controllers\CartaController::class, 'borrarSeccionPub'])->middleware("PropietarioSeccion");
Route::get('/borrarCarta/{cartaId}',[App\Http\Controllers\CartaController::class, 'borrarCarta'])->middleware("PropietarioCarta");
//Rutas de desactivacion de objetos
Route::get('/ocultar/{productoId}',[App\Http\Controllers\CartaController::class, 'ocultar'])->middleware("PropietarioProducto");
Route::get('/publicarProducto/{productoId}',[App\Http\Controllers\CartaController::class, 'publicarProducto'])->middleware("PropietarioProducto");

//Ruta de agotado y stock de productos
Route::get('/agotado/{productoId}',[App\Http\Controllers\CartaController::class, 'marcarAgotado'])->middleware("PropietarioProducto");
Route::get('/enStock/{productoId}',[App\Http\Controllers\CartaController::class, 'marcarEnStock'])->middleware("PropietarioProducto");

//Rutas de edición de objetos
Route::post('/editarCarta', [App\Http\Controllers\CartaController::class, 'editarCarta'])->middleware("PropietarioCarta");
Route::post('/editarSeccion', [App\Http\Controllers\CartaController::class, 'editarSeccion'])->middleware("PropietarioSeccion");
Route::post('/editarProducto', [App\Http\Controllers\CartaController::class, 'editarProducto'])->middleware("PropietarioProducto");
//Enlaces publicos
Route::get('/establecimientos/{establecimientoId}',[App\Http\Controllers\CartaController::class, 'showCartasPublic']);
Route::get('/establecimientos/{establecimientoId}/{cartaId}',[App\Http\Controllers\CartaController::class, 'showPublic'])->middleware('MenuActivated');

Route::post('/find',[App\Http\Controllers\FinderController::class, 'buscarRestaurante']);
Route::post('/add-map',[App\Http\Controllers\EstablecimientoController::class, 'addMap'])->name("addMap");
//Config de usuarios
Route::get('/profile-configuration',[App\Http\Controllers\UserController::class, 'showConfigurator']);
Route::post('/change-user-name',[App\Http\Controllers\UserController::class, 'updateName']);
Route::post('/change-user-email',[App\Http\Controllers\UserController::class, 'updateEmail']);
Route::post('/change-user-password',[App\Http\Controllers\UserController::class, 'updatePassword']);
Route::post('/delete-user',[App\Http\Controllers\UserController::class, 'deleteMyAccount']);

Route::get('/como-contratar', function () {
    return view('comoContratar');
});
Route::get('/privacy-policy', function () {
    return view('privacyPolicy');
});
Route::get('/profile-configuration', function () {
    return view('profileConfiguration');
});


