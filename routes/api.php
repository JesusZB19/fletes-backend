<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChoferController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\RutaController;
use App\Http\Controllers\Api\UbicacionController;
use App\Http\Controllers\Api\VehiculoController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

Route::get('/health', function (): JsonResponse {
    return response()->json(['ok' => true]);
});

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::apiResource('clientes', ClienteController::class);
    Route::apiResource('choferes', ChoferController::class)->parameters(['choferes' => 'chofer']);
    Route::apiResource('vehiculos', VehiculoController::class);
    Route::apiResource('ubicaciones', UbicacionController::class)->parameters(['ubicaciones' => 'ubicacion']);
    Route::apiResource('rutas', RutaController::class);
});
