<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRutaRequest;
use App\Http\Requests\UpdateRutaRequest;
use App\Http\Resources\RutaResource;
use App\Models\Ruta;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class RutaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return RutaResource::collection(
            Ruta::query()->with(['origen', 'destino'])->orderBy('nombre')->get()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRutaRequest $request): JsonResponse
    {
        $ruta = Ruta::create($request->validated());

        return (new RutaResource($ruta->load(['origen', 'destino'])))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ruta $ruta): RutaResource
    {
        return new RutaResource($ruta->load(['origen', 'destino']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRutaRequest $request, Ruta $ruta): RutaResource
    {
        $ruta->update($request->validated());

        return new RutaResource($ruta->refresh()->load(['origen', 'destino']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ruta $ruta): Response
    {
        $ruta->delete();

        return response()->noContent();
    }
}
