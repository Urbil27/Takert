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
Route::post('/create-menu', [App\Http\Controllers\MenuController::class, 'create'])->middleware("Owner")->name('createMenu');

Route::get('/register-establishment', function () {
    return redirect()->route('myEstablishments');
})->middleware('auth');

//Mostrar carta publica
Route::get('/enable-menu/{menu_id}',[App\Http\Controllers\MenuController::class, 'enableMenu']);
Route::get('/disable-menu/{menu_id}',[App\Http\Controllers\MenuController::class, 'disableMenu']);

Route::post('/edit-product',[App\Http\Controllers\MenuController::class, 'editProduct'])->middleware("OwnerProduct");
Route::post('/create-establishment',[App\Http\Controllers\EstablishmentController::class, 'create'])->middleware('auth')->name('createEstablishment');
Route::get('/my-establishments',[App\Http\Controllers\EstablishmentController::class, 'myEstablishments'])->middleware('auth')->name('myEstablishments');
Route::get('/my-establishments/{establishment_id}/add-map',[App\Http\Controllers\EstablishmentController::class, 'showMap'])->middleware("Owner");
Route::get('/my-establishments/{establishment_id}',[App\Http\Controllers\MenuController::class, 'myMenus'])->middleware("Owner");
Route::get('/my-establishments/{establishment_id}/{menu_id}',[App\Http\Controllers\MenuController::class, 'show'])->middleware("Owner");
Route::post('/create-section',[App\Http\Controllers\MenuController::class, 'createSection'])->middleware("OwnerMenu");
Route::post('/create-product',[App\Http\Controllers\MenuController::class, 'createProduct'])->middleware("OwnerSection");
Route::post('/add-top-note',[App\Http\Controllers\MenuController::class, 'createTopNote']);
Route::post('/add-bottom-note',[App\Http\Controllers\MenuController::class, 'createBottomNote']);
Route::get('/delete-top-notes/{menu_id}',[App\Http\Controllers\MenuController::class, 'deleteTopNotes']);
Route::get('/delete-bottom-notes/{menu_id}',[App\Http\Controllers\MenuController::class, 'deleteBottomNotes']);

//Rutas de eliminación de objetos
Route::get('/delete-product/{product_id}',[App\Http\Controllers\MenuController::class, 'deleteProduct'])->middleware("OwnerProduct");
Route::get('/delete-section/{section_id}',[App\Http\Controllers\MenuController::class, 'deleteSection'])->middleware("OwnerSection");
Route::get('/delete-menu/{menu_id}',[App\Http\Controllers\MenuController::class, 'deleteMenu'])->middleware("OwnerMenu");
//Rutas de desactivacion de objetos
Route::get('/hide/{product_id}',[App\Http\Controllers\MenuController::class, 'hide'])->middleware("OwnerProduct");
Route::get('/publish-product/{product_id}',[App\Http\Controllers\MenuController::class, 'publishProduct'])->middleware("OwnerProduct");

//Ruta de agotado y stock de productos
Route::get('/sold-out/{product_id}',[App\Http\Controllers\MenuController::class, 'markSoldOut'])->middleware("OwnerProduct");
Route::get('/in-stock/{product_id}',[App\Http\Controllers\MenuController::class, 'markInStock'])->middleware("OwnerProduct");

//Rutas de edición de objetos
Route::post('/edit-menu', [App\Http\Controllers\MenuController::class, 'editMenu'])->middleware("OwnerMenu");
Route::post('/edit-section', [App\Http\Controllers\MenuController::class, 'editSection'])->middleware("OwnerSection");
Route::post('/edit-product', [App\Http\Controllers\MenuController::class, 'editProduct'])->middleware("OwnerProduct");
//Enlaces publicos
Route::get('/establishments/{establishment_id}',[App\Http\Controllers\MenuController::class, 'showPublicMenus']);
Route::get('/establishments/{establishment_id}/{menu_id}',[App\Http\Controllers\MenuController::class, 'showPublic'])->middleware('MenuActive');

Route::post('/search',[App\Http\Controllers\SearchController::class, 'searchRestaurants']);
Route::post('/add-map',[App\Http\Controllers\EstablishmentController::class, 'addMap'])->name("addMap");
//Config de usuarios
Route::get('/profile-configuration',[App\Http\Controllers\UserController::class, 'showConfigurator'])->middleware('auth');
Route::post('/change-user-name',[App\Http\Controllers\UserController::class, 'updateName']);
Route::post('/change-user-email',[App\Http\Controllers\UserController::class, 'updateEmail']);
Route::post('/change-user-password',[App\Http\Controllers\UserController::class, 'updatePassword']);
Route::post('/delete-user',[App\Http\Controllers\UserController::class, 'deleteMyAccount']);

Route::get('/how-to-hire', function () {
    return view('howToHire');
});
Route::get('/privacy-policy', function () {
    return view('privacyPolicy');
});


