<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventosController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('usuarios/buscar/nombre/{name}', [UsuarioController::class, 'findByName']);
    Route::get('usuarios/buscar/email/{email}', [UsuarioController::class, 'findByEmail']);
    Route::apiResource('usuarios', UsuarioController::class);

    Route::prefix('eventos')->group(function () {
        Route::get('buscar/usuario/{userId}', [EventosController::class, 'findByUsuario']);
        Route::get('buscar/titulo/{titulo}', [EventosController::class, 'findByTitulo']);
        Route::get('buscar/descripcion/{descripcion}', [EventosController::class, 'findByDescripcion']);
        Route::get('buscar/fecha', [EventosController::class, 'findByFecha']);
        Route::get('buscar/lugar/{lugar}', [EventosController::class, 'findByLugar']);
        Route::get('buscar/cupo/{cupo}', [EventosController::class, 'findByCupo']);
        Route::get('buscar/estado/{estado}', [EventosController::class, 'findByEstado']);
    });
    Route::apiResource('eventos', EventosController::class);

    Route::apiResource('roles', RoleController::class);

    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login']);

        Route::middleware('auth:api')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
        });
    });
});
