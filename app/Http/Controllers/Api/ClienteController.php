<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ClienteController extends Controller
{
    /**
     * Lista los clientes del catálogo.
     */
    public function index(): AnonymousResourceCollection
    {
        return ClienteResource::collection(Cliente::query()->orderBy('nombre')->get());
    }

    /**
     * Registra un cliente en el catálogo.
     */
    public function store(StoreClienteRequest $request): JsonResponse
    {
        $cliente = Cliente::create($request->validated());

        return (new ClienteResource($cliente))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Muestra un cliente del catálogo.
     */
    public function show(Cliente $cliente): ClienteResource
    {
        return new ClienteResource($cliente);
    }

    /**
     * Actualiza un cliente del catálogo.
     */
    public function update(UpdateClienteRequest $request, Cliente $cliente): ClienteResource
    {
        $cliente->update($request->validated());

        return new ClienteResource($cliente->refresh());
    }

    /**
     * Elimina un cliente del catálogo.
     */
    public function destroy(Cliente $cliente): Response
    {
        $cliente->delete();

        return response()->noContent();
    }
}
