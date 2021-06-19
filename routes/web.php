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
    return view('welcome');
});

Auth::routes();

Route::get('/mis-cartas', [App\Http\Controllers\CartaController::class, 'misCartas'])->name('misCartas');
Route::post('/crearCarta', [App\Http\Controllers\CartaController::class, 'create'])->name('crearCarta');
Route::get('/registrar-establecimiento', function () {
    return view('registrarEstablecimiento');
});