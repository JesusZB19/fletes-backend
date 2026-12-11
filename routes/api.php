<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogoRecursosController;
use App\Http\Controllers\Api\ChoferController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\EstadoViajeController;
use App\Http\Controllers\Api\RutaController;
use App\Http\Controllers\Api\UbicacionController;
use App\Http\Controllers\Api\UsuarioController;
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
    Route::get('/catalogos/estatus-chofer', [CatalogoRecursosController::class, 'estatusChofer']);
    Route::get('/catalogos/estatus-vehiculo', [CatalogoRecursosController::class, 'estatusVehiculo']);
    Route::get('/catalogos/tipos-vehiculo', [CatalogoRecursosController::class, 'tiposVehiculo']);
    Route::middleware('rol:admin,despacho,solo consulta')->group(function (): void {
        Route::apiResource('clientes', ClienteController::class)->only(['index', 'show']);
        Route::apiResource('choferes', ChoferController::class)
            ->only(['index', 'show'])
            ->parameters(['choferes' => 'chofer']);
        Route::apiResource('vehiculos', VehiculoController::class)->only(['index', 'show']);
        Route::apiResource('ubicaciones', UbicacionController::class)
            ->only(['index', 'show'])
            ->parameters(['ubicaciones' => 'ubicacion']);
        Route::apiResource('rutas', RutaController::class)->only(['index', 'show']);
        Route::get('/estados-viaje', [EstadoViajeController::class, 'index']);
        Route::apiResource('viajes', ViajeController::class)->only(['index', 'show']);
        Route::get('/usuarios', [UsuarioController::class, 'index'])->middleware('rol:admin');
        Route::get('/usuarios/roles', [UsuarioController::class, 'roles'])->middleware('rol:admin');
    });
    Route::middleware('rol:admin,despacho')->group(function (): void {
        Route::apiResource('clientes', ClienteController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('choferes', ChoferController::class)
            ->only(['store', 'update', 'destroy'])
            ->parameters(['choferes' => 'chofer']);
        Route::apiResource('vehiculos', VehiculoController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('ubicaciones', UbicacionController::class)
            ->only(['store', 'update', 'destroy'])
            ->parameters(['ubicaciones' => 'ubicacion']);
        Route::apiResource('rutas', RutaController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('viajes', ViajeController::class)->only(['store', 'update', 'destroy']);
        Route::post('/viajes/{viaje}/asignacion', [ViajeController::class, 'asignar']);
        Route::put('/viajes/{viaje}/asignacion', [ViajeController::class, 'asignar']);
        Route::patch('/viajes/{viaje}/asignacion/odometros', [ViajeController::class, 'actualizarOdometros']);
        Route::patch(
            '/viajes/{viaje}/asignaciones/{asignacion}/odometros',
            [ViajeController::class, 'actualizarOdometrosAsignacion'],
        );
        Route::patch('/viajes/{viaje}/estado', [ViajeController::class, 'cambiarEstado']);
        Route::post('/viajes/{viaje}/destino', [ViajeController::class, 'cambiarDestino']);
    });
    Route::put('/usuarios/{usuario}/rol', [UsuarioController::class, 'actualizarRol'])
        ->middleware('rol:admin');
});
