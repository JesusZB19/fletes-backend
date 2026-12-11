<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EstadoViajeResource;
use App\Models\EstadoViaje;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EstadoViajeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return EstadoViajeResource::collection(
            EstadoViaje::query()->orderBy('id')->get()
        );
    }
}
