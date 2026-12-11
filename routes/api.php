<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogoRecursosController;
use App\Http\Controllers\Api\ChoferController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\EstadoViajeController;
use App\Http\Controllers\Api\RutaController;
use App\Http\Controllers\Api\UbicacionController;
use App\Http\Controllers\Api\VehiculoController;
use App\Http\Controllers\Api\ViajeController;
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
    Route::get('/estados-viaje', [EstadoViajeController::class, 'index']);
    Route::get('/catalogos/estatus-chofer', [CatalogoRecursosController::class, 'estatusChofer']);
    Route::get('/catalogos/estatus-vehiculo', [CatalogoRecursosController::class, 'estatusVehiculo']);
    Route::get('/catalogos/tipos-vehiculo', [CatalogoRecursosController::class, 'tiposVehiculo']);
    Route::apiResource('viajes', ViajeController::class);
    Route::post('/viajes/{viaje}/asignacion', [ViajeController::class, 'asignar']);
    Route::put('/viajes/{viaje}/asignacion', [ViajeController::class, 'asignar']);
    Route::patch('/viajes/{viaje}/estado', [ViajeController::class, 'cambiarEstado']);
});
