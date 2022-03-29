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

Route::get('/banned', function () {
    return view('auth.banned');
})->name('banned');

Auth::routes(['verify' => true]);
Route::post('/crearCarta', [App\Http\Controllers\CartaController::class, 'create'])->middleware("Propietario")->name('crearCarta')->middleware('verified');

Route::get('/registrar-establecimiento', function () {
    return view('registrarEstablecimiento');
})->middleware('verified')->middleware('isBanned');


Route::group(['namespace' => 'Subscriptions'], function () {
    Route::get('plans', 'SubscriptionController@index')->name('plans')->middleware('NotSubscribed');
    Route::get('/payments', 'PaymentController@index')->name('payments')->middleware('NotSubscribed');
    Route::post('/payments', 'PaymentController@store')->name('payments.store')->middleware('NotSubscribed');
    Route::post('/cancel-subscription', 'SubscriptionController@checkAndCancelSubscription')->name('cancelSubscription')->middleware('Subscribed');
});


//Mostrar carta publica

Route::post('/editarProducto', [App\Http\Controllers\CartaController::class, 'editarProducto'])->middleware("PropietarioProducto")->middleware('verified')->middleware('isBanned');
Route::post('/crearEstablecimiento', [App\Http\Controllers\EstablecimientoController::class, 'create'])->name('crearEstablecimiento')->middleware('verified')->middleware('isBanned');//mirar mas terde
Route::get('/misEstablecimientos', [App\Http\Controllers\EstablecimientoController::class, 'misEstablecimientos'])->name('misEstablecimientos')->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::get('/misEstablecimientos/{establecimientoId}/add-map', [App\Http\Controllers\EstablecimientoController::class, 'showMap'])->middleware("Propietario")->middleware('isBanned');
Route::get('/misEstablecimientos/{establecimientoId}', [App\Http\Controllers\CartaController::class, 'misCartas'])->middleware("Propietario")->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::get('/misEstablecimientos/{establecimientoId}/{cartaId}', [App\Http\Controllers\CartaController::class, 'show'])->middleware("Propietario")->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::post('/crearSeccion', [App\Http\Controllers\CartaController::class, 'crearSeccion'])->middleware("PropietarioCarta")->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::post('/crearProducto', [App\Http\Controllers\CartaController::class, 'crearProducto'])->middleware("PropietarioSeccion")->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::post('/add-top-note', [App\Http\Controllers\CartaController::class, 'createTopNote'])->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::post('/add-bottom-note', [App\Http\Controllers\CartaController::class, 'createBottomNote'])->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::get('/delete-top-notes/{cartaId}', [App\Http\Controllers\CartaController::class, 'deleteTopNotes'])->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::get('/delete-bottom-notes/{cartaId}', [App\Http\Controllers\CartaController::class, 'deleteBottomNotes'])->middleware('verified')->middleware('Subscribed')->middleware('isBanned');

Route::get('/enable-menu/{menuId}',[App\Http\Controllers\CartaController::class, 'enableMenu'])->middleware('verified')->middleware('isBanned');
Route::get('/disable-menu/{menuId}',[App\Http\Controllers\CartaController::class, 'disableMenu'])->middleware('verified')->middleware('isBanned');



//Rutas de eliminación de objetos
Route::get('/borrarProducto/{productoId}', [App\Http\Controllers\CartaController::class, 'borrarProductoPub'])->middleware("PropietarioProducto")->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::get('/borrarSeccion/{seccionId}', [App\Http\Controllers\CartaController::class, 'borrarSeccionPub'])->middleware("PropietarioSeccion")->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::get('/borrarCarta/{cartaId}', [App\Http\Controllers\CartaController::class, 'borrarCarta'])->middleware("PropietarioCarta")->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
//Rutas de desactivacion de objetos
Route::get('/ocultar/{productoId}', [App\Http\Controllers\CartaController::class, 'ocultar'])->middleware("PropietarioProducto")->middleware('Subscribed')->middleware('isBanned');
Route::get('/publicarProducto/{productoId}', [App\Http\Controllers\CartaController::class, 'publicarProducto'])->middleware("PropietarioProducto")->middleware('Subscribed')->middleware('isBanned');

//Ruta de agotado y stock de productos
Route::get('/agotado/{productoId}', [App\Http\Controllers\CartaController::class, 'marcarAgotado'])->middleware("PropietarioProducto")->middleware('Subscribed')->middleware('isBanned');
Route::get('/enStock/{productoId}', [App\Http\Controllers\CartaController::class, 'marcarEnStock'])->middleware("PropietarioProducto")->middleware('Subscribed')->middleware('isBanned');

//Rutas de edición de objetos
Route::post('/editarCarta', [App\Http\Controllers\CartaController::class, 'editarCarta'])->middleware("PropietarioCarta")->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::post('/editarSeccion', [App\Http\Controllers\CartaController::class, 'editarSeccion'])->middleware("PropietarioSeccion")->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
Route::post('/editarProducto', [App\Http\Controllers\CartaController::class, 'editarProducto'])->middleware("PropietarioProducto")->middleware('verified')->middleware('Subscribed')->middleware('isBanned');
//Enlaces publicos

Route::get('/establecimientos/{establecimientoId}',[App\Http\Controllers\CartaController::class, 'showCartasPublic']);
Route::get('/establecimientos/{establecimientoId}/{cartaId}',[App\Http\Controllers\CartaController::class, 'showPublic'])->middleware('MenuActivated');


Route::post('/find', [App\Http\Controllers\FinderController::class, 'buscarRestaurante']);
Route::post('/add-map', [App\Http\Controllers\EstablecimientoController::class, 'addMap'])->name("addMap");
//Config de usuarios
Route::get('/profile-configuration', [App\Http\Controllers\UserController::class, 'showConfigurator'])->middleware('verified');
Route::post('/change-user-name', [App\Http\Controllers\UserController::class, 'updateName']);
Route::post('/change-user-email', [App\Http\Controllers\UserController::class, 'updateEmail']);
Route::post('/change-user-password', [App\Http\Controllers\UserController::class, 'updatePassword']);
Route::post('/delete-user', [App\Http\Controllers\UserController::class, 'deleteMyAccount']);

Route::get('/como-contratar', function () {
    return view('comoContratar');
});
Route::get('/privacy-policy', function () {
    return view('privacyPolicy');
});
Route::get('/profile-configuration', function () {
    return view('profileConfiguration');
});

////////////////////////////////// -- Rutas de admin -- //////////////////////////////////

Route::get('/admin/console', [App\Http\Controllers\AdminController::class, 'showAdminConsole'])->middleware('IsAdmin');
Route::get('/admin/console/edit-user', [App\Http\Controllers\AdminController::class, 'showUserEditor'])->middleware('IsAdmin');
Route::get('/admin/console/ban-user', [App\Http\Controllers\AdminController::class, 'showUserBanTool'])->middleware('IsAdmin');
Route::get('/admin/console/gift', [App\Http\Controllers\AdminController::class, 'showGiftTool'])->middleware('IsAdmin');
Route::get('/admin/console/establecimiento/{establecimientoId}', [App\Http\Controllers\CartaController::class, 'misCartas']);
Route::get('/admin/console/establecimiento/{establecimientoId}/{cartaId}', [App\Http\Controllers\CartaController::class, 'show']);
Route::post('/admin/create-plan', [App\Http\Controllers\PlanController::class, 'create'])->middleware('IsAdmin');
Route::post('/admin/delete-plan', [App\Http\Controllers\PlanController::class, 'delete'])->middleware('IsAdmin');
Route::post('/admin/edit-plan', [App\Http\Controllers\PlanController::class, 'edit'])->middleware('IsAdmin');
Route::post('/admin/ban-user', [App\Http\Controllers\UserController::class, 'ban'])->middleware('IsAdmin');
Route::post('/admin/unban-user', [App\Http\Controllers\UserController::class, 'unban'])->middleware('IsAdmin');
Route::post('/admin/edit-user', [App\Http\Controllers\UserController::class, 'edit'])->middleware('IsAdmin');
Route::post('/admin/gift', [App\Http\Controllers\UserController::class, 'gift'])->middleware('IsAdmin');



