<?php

declare(strict_types=1);

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('inicio');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('categorias', CategoriaController::class);

    Route::resource('productos', ProductoController::class);

    Route::resource('proveedores', ProveedorController::class)
        ->parameters([
            'proveedores' => 'proveedor',
        ]);

    Route::resource('clientes', ClienteController::class);

    Route::resource('compras', CompraController::class)
        ->only([
            'index',
            'create',
            'store',
            'show',
        ]);

    Route::resource('ventas', VentaController::class)
        ->only([
            'index',
            'create',
            'store',
            'show',
        ]);
});