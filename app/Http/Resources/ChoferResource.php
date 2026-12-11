<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChoferResource extends JsonResource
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
            'nombre' => $this->nombre,
            'licencia' => $this->licencia,
            'telefono' => $this->telefono,
            'id_estatus_chofer' => $this->id_estatus_chofer,
            'estatus' => $this->whenLoaded('estatusChofer', fn (): ?string => $this->estatusChofer?->nombre),
            'estatus_chofer' => new EstatusChoferResource($this->whenLoaded('estatusChofer')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
