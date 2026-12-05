<?php

use App\Http\Controllers\EstablishmentController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicMenuController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SectionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public pages
Route::view('/', 'home')->name('home');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy-policy');
Route::get('/search', SearchController::class)->name('search');

// Customer-facing URLs, printed in QR codes: keep them stable.
Route::get('/establishments/{establishment}', [PublicMenuController::class, 'index'])
    ->name('public.establishment');
Route::get('/establishments/{establishment}/{menu}', [PublicMenuController::class, 'show'])
    ->scopeBindings()
    ->name('public.menu');

Auth::routes(['confirm' => false, 'verify' => false]);

Route::middleware('auth')->group(function () {
    Route::controller(EstablishmentController::class)->prefix('my-establishment')->name('establishment.')->group(function () {
        Route::get('/', 'show')->name('show');
        Route::post('/', 'store')->name('store');
        Route::get('/location', 'editLocation')->name('location.edit');
        Route::put('/location', 'updateLocation')->name('location.update');
    });

    Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
    Route::controller(MenuController::class)->middleware('can:manage,menu')->group(function () {
        Route::get('/menus/{menu}', 'edit')->name('menus.edit');
        Route::patch('/menus/{menu}', 'update')->name('menus.update');
        Route::delete('/menus/{menu}', 'destroy')->name('menus.destroy');
    });

    Route::post('/menus/{menu}/sections', [SectionController::class, 'store'])
        ->middleware('can:manage,menu')
        ->name('sections.store');
    Route::controller(SectionController::class)->middleware('can:manage,section')->group(function () {
        Route::put('/sections/{section}', 'update')->name('sections.update');
        Route::delete('/sections/{section}', 'destroy')->name('sections.destroy');
    });

    Route::post('/sections/{section}/products', [ProductController::class, 'store'])
        ->middleware('can:manage,section')
        ->name('products.store');
    Route::controller(ProductController::class)->middleware('can:manage,product')->group(function () {
        Route::put('/products/{product}', 'update')->name('products.update');
        Route::patch('/products/{product}/status', 'updateStatus')->name('products.status');
        Route::delete('/products/{product}', 'destroy')->name('products.destroy');
    });

    Route::controller(ProfileController::class)->prefix('profile')->name('profile.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::patch('/', 'update')->name('update');
        Route::put('/password', 'updatePassword')->name('password.update');
        Route::delete('/', 'destroy')->name('destroy');
    });
});
