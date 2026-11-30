<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;


    Route::prefix('v1')->group(function () {

    Route::get('usuarios/buscar/nombre/{name}', [UsuarioController::class, 'findByName']);
    Route::get('usuarios/buscar/email/{email}', [UsuarioController::class, 'findByEmail']);

    Route::apiResource('usuarios', UsuarioController::class);


    Route::prefix('v1')->group(function () {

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


});
