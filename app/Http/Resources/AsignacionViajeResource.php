<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AsignacionViajeResource extends JsonResource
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
            'id_viaje' => $this->id_viaje,
            'id_chofer' => $this->id_chofer,
            'id_vehiculo' => $this->id_vehiculo,
            'fecha_asignacion' => $this->fecha_asignacion?->format('Y-m-d'),
            'fecha_fin' => $this->fecha_fin?->format('Y-m-d'),
            'odometro_inicio' => $this->odometro_inicio,
            'odometro_fin' => $this->odometro_fin,
            'chofer' => new ChoferResource($this->whenLoaded('chofer')),
            'vehiculo' => new VehiculoResource($this->whenLoaded('vehiculo')),
        ];
    }
}
