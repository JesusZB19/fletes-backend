<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EstatusChoferResource;
use App\Http\Resources\EstatusVehiculoResource;
use App\Http\Resources\TipoVehiculoResource;
use App\Models\EstatusChofer;
use App\Models\EstatusVehiculo;
use App\Models\TipoVehiculo;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogoRecursosController extends Controller
{
    public function estatusChofer(): AnonymousResourceCollection
    {
        return EstatusChoferResource::collection(
            EstatusChofer::query()->orderBy('nombre')->get()
        );
    }

    public function estatusVehiculo(): AnonymousResourceCollection
    {
        return EstatusVehiculoResource::collection(
            EstatusVehiculo::query()->orderBy('nombre')->get()
        );
    }

    public function tiposVehiculo(): AnonymousResourceCollection
    {
        return TipoVehiculoResource::collection(
            TipoVehiculo::query()->orderBy('nombre')->get()
        );
    }
}
