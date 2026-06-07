<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Rota auth para logar no sistema (login)
Route::prefix('/auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
});

//Rotas logadas que exige esta logado no sistema (logada)
Route::prefix('/v1')->middleware('auth:api')->group(function () {
    Route::get('logout',  [AuthController::class, 'logout']);
    Route::get('refresh',  [AuthController::class, 'refresh']);
    Route::get('me',  [AuthController::class, 'me']);
});
