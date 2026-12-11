<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChoferRequest;
use App\Http\Requests\UpdateChoferRequest;
use App\Http\Resources\ChoferResource;
use App\Models\Chofer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class ChoferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return ChoferResource::collection(
            Chofer::query()->with('estatusChofer')->orderBy('nombre')->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreChoferRequest $request): JsonResponse
    {
        return (new ChoferResource(
            Chofer::create($request->validated())->load('estatusChofer')
        ))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Chofer $chofer): ChoferResource
    {
        return new ChoferResource($chofer->load('estatusChofer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateChoferRequest $request, Chofer $chofer): ChoferResource
    {
        $datos = $request->validated();
        $estatusNuevo = $datos['id_estatus_chofer'] ?? $chofer->id_estatus_chofer;

        if (
            $estatusNuevo !== $chofer->id_estatus_chofer
            && $chofer->asignaciones()->whereNull('fecha_fin')->exists()
        ) {
            throw ValidationException::withMessages([
                'id_estatus_chofer' => 'No se puede cambiar el estatus de un chofer con un viaje asignado. Reasigna primero el viaje.',
            ]);
        }

        $chofer->update($datos);

        return new ChoferResource($chofer->refresh()->load('estatusChofer'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chofer $chofer): Response
    {
        $chofer->delete();

        return response()->noContent();
    }
}
