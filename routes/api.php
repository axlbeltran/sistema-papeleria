<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AutenticacionController;
use App\Http\Controllers\Api\ProductoController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AutenticacionController::class, 'login'])
    ->middleware('throttle:login-api')
    ->name('api.login');

Route::middleware([
    'auth:sanctum',
    'throttle:api-general',
])->group(function (): void {
    Route::get('/usuario', [AutenticacionController::class, 'usuario'])
        ->name('api.usuario');

    Route::post('/logout', [AutenticacionController::class, 'logout'])
        ->name('api.logout');

    Route::apiResource('productos', ProductoController::class)
        ->names([
            'index' => 'api.productos.index',
            'store' => 'api.productos.store',
            'show' => 'api.productos.show',
            'update' => 'api.productos.update',
            'destroy' => 'api.productos.destroy',
        ]);
});