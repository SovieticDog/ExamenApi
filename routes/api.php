<?php

<<<<<<< HEAD
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventosController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UsuarioController;
=======
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EventosController;

Route::prefix('v1')->group(function () {
    Route::get('eventos/titulo/{titulo}', [EventosController::class, 'findByTitulo']);
    Route::get('eventos/descripcion/{descripcion}', [EventosController::class, 'findByDescripcion']);
    Route::get('eventos/fecha/{fecha}', [EventosController::class, 'findByFecha']);
    Route::get('eventos/lugar/{lugar}', [EventosController::class, 'findByLugar']);
    Route::get('eventos/cupo/{cupo}', [EventosController::class, 'findByCupo']);
    Route::get('eventos/estado/{estado}', [EventosController::class, 'findByEstado']);
    Route::apiResource('eventos', EventosController::class);

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::get('eventos/export', [EventoController::class, 'export']);

    Route::apiResource('eventos', EnventoController::class);
});

});
use Illuminate\Http\Request;
>>>>>>> f727d9cc8915d59a3d280b05749a0f12ecefe0ea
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