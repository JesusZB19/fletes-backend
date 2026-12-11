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

class ChoferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return ChoferResource::collection(Chofer::query()->orderBy('nombre')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreChoferRequest $request): JsonResponse
    {
        return (new ChoferResource(Chofer::create($request->validated())))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Chofer $chofer): ChoferResource
    {
        return new ChoferResource($chofer);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateChoferRequest $request, Chofer $chofer): ChoferResource
    {
        $chofer->update($request->validated());

        return new ChoferResource($chofer->refresh());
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
