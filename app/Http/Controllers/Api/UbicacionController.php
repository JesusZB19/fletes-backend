<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUbicacionRequest;
use App\Http\Requests\UpdateUbicacionRequest;
use App\Http\Resources\UbicacionResource;
use App\Models\Ubicacion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class UbicacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return UbicacionResource::collection(Ubicacion::query()->orderBy('nombre')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUbicacionRequest $request): JsonResponse
    {
        return (new UbicacionResource(Ubicacion::create($request->validated())))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ubicacion $ubicacion): UbicacionResource
    {
        return new UbicacionResource($ubicacion);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUbicacionRequest $request, Ubicacion $ubicacion): UbicacionResource
    {
        $ubicacion->update($request->validated());

        return new UbicacionResource($ubicacion->refresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ubicacion $ubicacion): Response
    {
        $ubicacion->delete();

        return response()->noContent();
    }
}
