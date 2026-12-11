<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehiculoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'placa' => $this->placa,
            'capacidad' => $this->capacidad,
            'id_tipo_vehiculo' => $this->id_tipo_vehiculo,
            'tipo' => $this->whenLoaded('tipoVehiculo', fn (): ?string => $this->tipoVehiculo?->nombre),
            'tipo_vehiculo' => new TipoVehiculoResource($this->whenLoaded('tipoVehiculo')),
            'id_estatus_vehiculo' => $this->id_estatus_vehiculo,
            'estatus' => $this->whenLoaded('estatusVehiculo', fn (): ?string => $this->estatusVehiculo?->nombre),
            'estatus_vehiculo' => new EstatusVehiculoResource($this->whenLoaded('estatusVehiculo')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
