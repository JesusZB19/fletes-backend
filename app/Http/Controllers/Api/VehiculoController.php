<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVehiculoRequest;
use App\Http\Requests\UpdateVehiculoRequest;
use App\Http\Resources\VehiculoResource;
use App\Models\Vehiculo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class VehiculoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return VehiculoResource::collection(
            Vehiculo::query()->with(['tipoVehiculo', 'estatusVehiculo'])->orderBy('placa')->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVehiculoRequest $request): JsonResponse
    {
        return (new VehiculoResource(
            Vehiculo::create($request->validated())->load(['tipoVehiculo', 'estatusVehiculo'])
        ))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehiculo $vehiculo): VehiculoResource
    {
        return new VehiculoResource($vehiculo->load(['tipoVehiculo', 'estatusVehiculo']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVehiculoRequest $request, Vehiculo $vehiculo): VehiculoResource
    {
        $datos = $request->validated();
        $estatusNuevo = $datos['id_estatus_vehiculo'] ?? $vehiculo->id_estatus_vehiculo;

        if (
            $estatusNuevo !== $vehiculo->id_estatus_vehiculo
            && $vehiculo->asignaciones()->whereNull('fecha_fin')->exists()
        ) {
            throw ValidationException::withMessages([
                'id_estatus_vehiculo' => 'No se puede cambiar el estatus de un vehículo con un viaje asignado. Reasigna primero el viaje.',
            ]);
        }

        $vehiculo->update($datos);

        return new VehiculoResource($vehiculo->refresh()->load(['tipoVehiculo', 'estatusVehiculo']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehiculo $vehiculo): Response
    {
        $vehiculo->delete();

        return response()->noContent();
    }
}
