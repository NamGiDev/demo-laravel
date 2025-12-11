<?php

use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Inertia\Inertia;

Route::middleware(['web'])->group(function () {

    // RUTA PÚBLICA (Landing Page)
    Route::get('/', function () {
        return Inertia::render('Welcome', [
            'status' => 'Conexión Exitosa'
        ]);
    });

    // Rutas protegidas por autenticación (solo usuarios logueados pueden acceder)
    //Route::middleware('auth')->group(function () {

        Route::get('/dashboard', function () {
            return Inertia::render('Dashboard');
        })->name('dashboard');

       Route::get('/products', [ProductoController::class, 'index'])->name('products.index');
    //});

});
