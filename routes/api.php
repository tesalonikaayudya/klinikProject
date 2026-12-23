<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Auth\Middleware\Authenticate;
use App\Http\Controllers\Api;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PasienController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware(Authenticate::using('sanctum'));

    Route::get('pasien', [PasienController::class, 'index']);
    Route::post('pasien', [PasienController::class, 'store']);
    Route::get('pasien/{id}', [PasienController::class, 'show']);
    Route::get('pasien/{id}/edit', [PasienController::class, 'edit']);
    Route::put('pasien/{id}', [PasienController::class, 'update']);
    Route::delete('pasien/{id}', [PasienController::class, 'destroy']);
    Route::middleware('auth')->group(function () {
    
});

