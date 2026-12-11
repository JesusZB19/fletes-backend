<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestinoViajeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_viaje' => $this->id_viaje,
            'id_ruta' => $this->id_ruta,
            'fecha_asignacion' => $this->fecha_asignacion?->format('Y-m-d'),
            'fecha_fin' => $this->fecha_fin?->format('Y-m-d'),
            'ruta' => new RutaResource($this->whenLoaded('ruta')),
        ];
    }
}
